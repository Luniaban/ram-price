<?php

namespace App\Http\Controllers;

use App\Http\Requests\PredictionRequest;
use App\Services\MLService;
use Illuminate\Http\JsonResponse;

/**
 * Controller Manajemen Prediksi Harga RAM.
 *
 * Mengendalikan alur logika bisnis interaktif untuk kalkulasi estimasi harga RAM:
 * 1. Menyediakan endpoint pengecekan kesehatan ML Service (GET /prediction/health).
 * 2. Menerima data formulir spesifikasi pengguna via POST /prediction/predict.
 * 3. Meneruskan data yang telah tervalidasi ke MLService (FastAPI).
 * 4. Melakukan konversi kurs mata uang dari USD ke Rupiah (IDR).
 * 5. Menambahkan domain flags (seperti peringatan kapasitas server >= 128GB).
 * 6. Mengembalikan respon JSON terformat lengkap ke antarmuka Blade.
 */
class PredictionController extends Controller
{
    /** @var MLService Layanan integrasi microservice Machine Learning */
    protected MLService $mlService;

    /**
     * Dependency injection untuk MLService.
     */
    public function __construct(MLService $mlService)
    {
        $this->mlService = $mlService;
    }

    /**
     * Memeriksa status kesiapan layanan inferensi Machine Learning.
     * Rute: GET /prediction/health
     *
     * Digunakan oleh JavaScript di halaman prediksi untuk memperbarui indikator
     * badge status "ML Engine Online" atau "ML Engine Degraded" secara dinamis.
     *
     * @return JsonResponse Data status dan kode HTTP 200 (sehat) atau 503 (gangguan).
     */
    public function health(): JsonResponse
    {
        $health = $this->mlService->checkHealth();
        $statusCode = ($health['status'] ?? '') === 'healthy' ? 200 : 503;
        return response()->json($health, $statusCode);
    }

    /**
     * Memproses permintaan prediksi harga RAM.
     * Rute: POST /prediction/predict
     *
     * @param PredictionRequest $request Request tervalidasi berisi 8 fitur hardware RAM.
     * @return JsonResponse Payload lengkap hasil prediksi titik harga, rentang P10-P90, dan konversi kurs.
     */
    public function predict(PredictionRequest $request): JsonResponse
    {
        // 1. Menyusun payload 8 fitur perangkat keras yang bersih dan siap diproses model
        $spec = [
            'ram_generation' => $request->validated('ram_generation'),
            'brand_group' => $request->validated('brand_group'),
            'condition_group' => $request->validated('condition_group'),
            'capacity_gb' => (float) $request->validated('capacity_gb'),
            'bus_speed_mhz' => (float) $request->validated('bus_speed_mhz'),
            'unit_type' => $request->validated('unit_type'),
            'form_factor' => $request->validated('form_factor'),
            'is_ecc' => $request->boolean('is_ecc') ? 1 : 0,
        ];

        // 2. Mengeksekusi inferensi melalui microservice Python FastAPI
        $result = $this->mlService->predict($spec);

        // 3. Menangani kegagalan inferensi atau batas waktu tunggu (Timeout)
        if (empty($result['success'])) {
            return response()->json([
                'success' => false,
                'error' => $result['error'] ?? 'Inference Error',
                'message' => $result['message'] ?? 'Gagal memperoleh estimasi dari Machine Learning.',
                'details' => $result['details'] ?? [],
            ], 503);
        }

        // 4. Menghitung konversi nilai mata uang dari USD ke Rupiah (IDR)
        // Nilai kurs dapat dikustomisasi oleh pengguna pada formulir (default: Rp 17.900)
        $kurs = (float) ($request->validated('kurs_idr') ?? env('DEFAULT_USD_TO_IDR', 17900));
        $predictedUsd = (float) $result['predicted_price'];
        $loUsd = (float) $result['confidence_interval']['lower_bound_p10'];
        $hiUsd = (float) $result['confidence_interval']['upper_bound_p90'];

        $predictedIdr = $predictedUsd * $kurs;
        $loIdr = $loUsd * $kurs;
        $hiIdr = $hiUsd * $kurs;

        // 5. Menyusun respon JSON yang telah diperkaya (Enriched Payload) untuk Blade
        return response()->json([
            'success' => true,
            'currency' => 'USD',
            'exchange_rate' => $kurs,
            'predicted_price' => $predictedUsd,
            'predicted_price_idr' => round($predictedIdr),
            'formatted' => [
                'predicted_usd' => '$' . number_format($predictedUsd, 2, '.', ','),
                'predicted_idr' => 'Rp ' . number_format($predictedIdr, 0, ',', '.'),
                'lower_usd' => '$' . number_format($loUsd, 2, '.', ','),
                'lower_idr' => 'Rp ' . number_format($loIdr, 0, ',', '.'),
                'upper_usd' => '$' . number_format($hiUsd, 2, '.', ','),
                'upper_idr' => 'Rp ' . number_format($hiIdr, 0, ',', '.'),
            ],
            'confidence_interval' => [
                'lower_bound_p10' => $loUsd,
                'upper_bound_p90' => $hiUsd,
            ],
            'flags' => [
                // Flag peringatan jika kapasitas ekstrem (>= 128GB jarang di data latih/kit server)
                'high_capacity_warning' => $spec['capacity_gb'] >= 128,
                'is_ecc' => $spec['is_ecc'] === 1,
            ],
            'metadata' => [
                'model_name' => $result['metadata']['model_name'] ?? 'Random Forest',
                'tree_count' => $result['metadata']['tree_count'] ?? 300,
                'input_spec' => $spec,
            ],
        ]);
    }
}
