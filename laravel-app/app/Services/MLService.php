<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

/**
 * Service Penghubung Integrasi Machine Learning (MLService).
 *
 * Kelas ini bertindak sebagai jembatan komunikasi HTTP antara backend Laravel
 * dan microservice Python FastAPI yang menjalankan model Random Forest.
 * Bertanggung jawab atas:
 * 1. Pengecekan status kesehatan (health check) layanan Python.
 * 2. Pengambilan metadata konfigurasi model (kategori, kecepatan bus, metrik).
 * 3. Pengiriman spesifikasi hardware untuk kalkulasi inferensi estimasi harga.
 * 4. Pengaturan batas waktu tunggu (connection & response timeout) secara ketat.
 * 5. Deteksi dini konflik port pada server lokal PHP single-threaded untuk mencegah deadlock.
 */
class MLService
{
    /** @var string URL basis layanan FastAPI (default: http://127.0.0.1:8000) */
    protected string $baseUrl;

    /** @var int Batas waktu tunggu respon komputasi inferensi (dalam detik) */
    protected int $timeout;

    /** @var int Batas waktu tunggu inisiasi jabat tangan TCP koneksi (dalam detik) */
    protected int $connectTimeout;

    /**
     * Inisialisasi konfigurasi koneksi ML Service.
     * Mengambil parameter dari config/services.php atau berkas lingkungan .env.
     */
    public function __construct()
    {
        $this->baseUrl = config('services.ml.url', env('ML_SERVICE_URL', 'http://127.0.0.1:8000'));
        $this->timeout = (int) config('services.ml.timeout', env('ML_SERVICE_TIMEOUT', 15));
        $this->connectTimeout = (int) config('services.ml.connect_timeout', env('ML_SERVICE_CONNECT_TIMEOUT', 3));
    }

    /**
     * Mendeteksi potensi deadlock server lokal akibat konflik port.
     *
     * Pada lingkungan pengembangan lokal menggunakan perintah `php artisan serve`,
     * PHP CLI bawaan beroperasi secara single-threaded (hanya dapat melayani satu request dalam satu waktu).
     * Jika Laravel berjalan pada port yang sama dengan ML_SERVICE_URL (misalnya sama-sama di port 8000),
     * panggilan HTTP keluar dari Laravel akan mencoba menghubungi dirinya sendiri dan mengakibatkan
     * server terkunci (deadlock) hingga batas waktu timeout terlampaui.
     *
     * @return array|null Array informasi error jika konflik terdeteksi, atau null jika aman.
     */
    protected function detectPortConflict(): ?array
    {
        try {
            // Abaikan pengecekan saat dijalankan melalui CLI (seperti PHPUnit)
            if (app()->runningInConsole()) {
                return null;
            }

            $currentHost = request()->getHttpHost(); // Contoh: "127.0.0.1:8000"
            $targetUrl = parse_url($this->baseUrl);
            $targetHost = ($targetUrl['host'] ?? '127.0.0.1') . ':' . ($targetUrl['port'] ?? 80);

            $normCurrent = str_replace('localhost', '127.0.0.1', $currentHost);
            $normTarget = str_replace('localhost', '127.0.0.1', $targetHost);

            if ($normCurrent === $normTarget) {
                Log::error("MLService Port Conflict: Laravel berjalan pada port yang sama dengan ML_SERVICE_URL ({$targetHost}). Hal ini memicu deadlock single-thread.");
                return [
                    'success' => false,
                    'error' => 'Port Conflict Detected',
                    'message' => "Konflik Port: Laravel berjalan pada port yang sama dengan ML Service ({$targetHost}). Hal ini menyebabkan deadlock pada server PHP single-thread. Jalankan Laravel pada port 8001 (php artisan serve --port=8001) dan FastAPI pada port 8000.",
                ];
            }
        } catch (Exception $e) {
            // Abaikan pengecualian jika konteks request tidak tersedia
        }
        return null;
    }

    /**
     * Memeriksa status kesehatan dan kesiapan model pada layanan FastAPI.
     * Endpoint target: GET /health
     *
     * @return array Status kesiapan layanan ('healthy', 'degraded', atau 'offline').
     */
    public function checkHealth(): array
    {
        // 1. Cek potensi konflik port sebelum mengirim request jaringan
        if ($conflict = $this->detectPortConflict()) {
            return [
                'status' => 'degraded',
                'model_loaded' => false,
                'message' => $conflict['message'],
            ];
        }

        try {
            // 2. Mengirim request HTTP GET dengan batasan connectTimeout 3s dan timeout 15s
            $response = Http::connectTimeout($this->connectTimeout)
                ->timeout($this->timeout)
                ->get("{$this->baseUrl}/health");

            if ($response->successful()) {
                return $response->json();
            }

            return [
                'status' => 'degraded',
                'model_loaded' => false,
                'message' => 'Layanan ML mengembalikan status error: ' . $response->status(),
            ];
        } catch (ConnectionException $e) {
            // Terjadi ketika koneksi ditolak (server FastAPI mati atau belum dijalankan)
            Log::warning("MLService health check connection error: " . $e->getMessage());
            return [
                'status' => 'offline',
                'model_loaded' => false,
                'message' => 'Layanan Machine Learning tidak dapat dihubungi (Connection Refused). Pastikan FastAPI aktif pada port 8000.',
            ];
        } catch (Exception $e) {
            Log::warning("MLService health check unexpected error: " . $e->getMessage());
            return [
                'status' => 'offline',
                'model_loaded' => false,
                'message' => 'Layanan Machine Learning mengalami gangguan: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Mengambil metadata model dari layanan Machine Learning.
     * Endpoint target: GET /metadata
     *
     * Mengembalikan daftar 15 merek valid, pemetaan kecepatan bus MHz per generasi,
     * serta ringkasan evaluasi performa model data uji.
     *
     * @return array Metadata model atau array kosong jika terjadi kegagalan.
     */
    public function getMetadata(): array
    {
        if ($conflict = $this->detectPortConflict()) {
            return ['success' => false, 'metadata' => []];
        }

        try {
            $response = Http::connectTimeout($this->connectTimeout)
                ->timeout($this->timeout)
                ->get("{$this->baseUrl}/metadata");

            if ($response->successful()) {
                return $response->json();
            }
            return ['success' => false, 'metadata' => []];
        } catch (Exception $e) {
            Log::warning("MLService getMetadata failed: " . $e->getMessage());
            return ['success' => false, 'metadata' => []];
        }
    }

    /**
     * Mengirimkan spesifikasi perangkat keras RAM ke layanan FastAPI untuk diprediksi.
     * Endpoint target: POST /predict
     *
     * @param array $spec 8 fitur spesifikasi hardware RAM.
     * @return array Respon JSON hasil prediksi atau pesan kegagalan terstruktur.
     */
    public function predict(array $spec): array
    {
        // 1. Verifikasi pencegahan deadlock konflik port
        if ($conflict = $this->detectPortConflict()) {
            return $conflict;
        }

        try {
            // 2. Eksekusi pengiriman payload JSON ke endpoint inferensi FastAPI
            $response = Http::connectTimeout($this->connectTimeout)
                ->timeout($this->timeout)
                ->asJson()
                ->post("{$this->baseUrl}/predict", $spec);

            // 3. Jika FastAPI mengembalikan status 200 OK
            if ($response->successful()) {
                return $response->json();
            }

            // 4. Jika FastAPI mengembalikan status error (misal 422 Unprocessable Entity)
            $errorBody = $response->json();
            return [
                'success' => false,
                'error' => 'ML API Error (' . $response->status() . ')',
                'message' => $errorBody['message'] ?? 'Gagal memproses prediksi di ML Service.',
                'details' => $errorBody['details'] ?? [],
            ];
        } catch (ConnectionException $e) {
            // 5. Menangani batas waktu tunggu (Timeout) atau koneksi putus
            Log::error("MLService predict ConnectionException: " . $e->getMessage());
            $isTimeout = str_contains(strtolower($e->getMessage()), 'timed out') || str_contains(strtolower($e->getMessage()), 'timeout');
            return [
                'success' => false,
                'error' => $isTimeout ? 'Timeout Error' : 'Connection Error',
                'message' => $isTimeout
                    ? 'Layanan Machine Learning mengalami batas waktu tunggu (Timeout > ' . $this->timeout . 's).'
                    : 'Layanan Machine Learning sedang offline atau port tidak dapat dijangkau. Pastikan FastAPI aktif pada port 8000.',
            ];
        } catch (Exception $e) {
            // 6. Menangani kesalahan umum lainnya
            Log::error("MLService predict Exception: " . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Service Unavailable',
                'message' => 'Terjadi kesalahan sistem saat menghubungi layanan Machine Learning: ' . $e->getMessage(),
            ];
        }
    }
}
