<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class MLService
{
    protected string $baseUrl;
    protected int $timeout;
    protected int $connectTimeout;

    public function __construct()
    {
        $this->baseUrl = config('services.ml.url', env('ML_SERVICE_URL', 'http://127.0.0.1:8000'));
        $this->timeout = (int) config('services.ml.timeout', env('ML_SERVICE_TIMEOUT', 15));
        $this->connectTimeout = (int) config('services.ml.connect_timeout', env('ML_SERVICE_CONNECT_TIMEOUT', 3));
    }

    /**
     * Detect if Laravel is accidentally calling itself on the same port,
     * which causes a single-threaded PHP server deadlock.
     */
    protected function detectPortConflict(): ?array
    {
        try {
            if (app()->runningInConsole()) {
                return null;
            }

            $currentHost = request()->getHttpHost(); // e.g. "127.0.0.1:8000"
            $targetUrl = parse_url($this->baseUrl);
            $targetHost = ($targetUrl['host'] ?? '127.0.0.1') . ':' . ($targetUrl['port'] ?? 80);

            $normCurrent = str_replace('localhost', '127.0.0.1', $currentHost);
            $normTarget = str_replace('localhost', '127.0.0.1', $targetHost);

            if ($normCurrent === $normTarget) {
                Log::error("MLService Port Conflict: Laravel is running on the same port as ML_SERVICE_URL ({$targetHost}). This triggers single-thread self-deadlock.");
                return [
                    'success' => false,
                    'error' => 'Port Conflict Detected',
                    'message' => "Konflik Port: Laravel berjalan pada port yang sama dengan ML Service ({$targetHost}). Hal ini menyebabkan deadlock pada server PHP single-thread. Jalankan Laravel pada port 8001 (php artisan serve --port=8001) dan FastAPI pada port 8000.",
                ];
            }
        } catch (Exception $e) {
            // Ignore if request context is unavailable
        }
        return null;
    }

    /**
     * Check ML Service Health.
     */
    public function checkHealth(): array
    {
        if ($conflict = $this->detectPortConflict()) {
            return [
                'status' => 'degraded',
                'model_loaded' => false,
                'message' => $conflict['message'],
            ];
        }

        try {
            $response = Http::connectTimeout($this->connectTimeout)
                ->timeout($this->timeout)
                ->get("{$this->baseUrl}/health");

            if ($response->successful()) {
                return $response->json();
            }
            return [
                'status' => 'degraded',
                'model_loaded' => false,
                'message' => 'ML Service mengembalikan status error: ' . $response->status(),
            ];
        } catch (ConnectionException $e) {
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
     * Get Model Metadata.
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
     * Predict RAM Price based on specification.
     */
    public function predict(array $spec): array
    {
        if ($conflict = $this->detectPortConflict()) {
            return $conflict;
        }

        try {
            $response = Http::connectTimeout($this->connectTimeout)
                ->timeout($this->timeout)
                ->asJson()
                ->post("{$this->baseUrl}/predict", $spec);

            if ($response->successful()) {
                return $response->json();
            }

            $errorBody = $response->json();
            return [
                'success' => false,
                'error' => 'ML API Error (' . $response->status() . ')',
                'message' => $errorBody['message'] ?? 'Gagal memproses prediksi di ML Service.',
                'details' => $errorBody['details'] ?? [],
            ];
        } catch (ConnectionException $e) {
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
            Log::error("MLService predict Exception: " . $e->getMessage());
            return [
                'success' => false,
                'error' => 'Service Unavailable',
                'message' => 'Terjadi kesalahan sistem saat menghubungi layanan Machine Learning: ' . $e->getMessage(),
            ];
        }
    }
}
