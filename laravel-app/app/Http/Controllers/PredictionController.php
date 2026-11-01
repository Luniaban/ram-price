<?php

namespace App\Http\Controllers;

use App\Http\Requests\PredictionRequest;
use App\Services\MLService;
use Illuminate\Http\JsonResponse;

class PredictionController extends Controller
{
    protected MLService $mlService;

    public function __construct(MLService $mlService)
    {
        $this->mlService = $mlService;
    }

    /**
     * Check ML Service Health.
     * Route: GET /prediction/health
     */
    public function health(): JsonResponse
    {
        $health = $this->mlService->checkHealth();
        $statusCode = ($health['status'] ?? '') === 'healthy' ? 200 : 503;
        return response()->json($health, $statusCode);
    }

    /**
     * Handle RAM Price Prediction Request.
     * Route: POST /prediction/predict
     */
    public function predict(PredictionRequest $request): JsonResponse
    {
        // 1. Prepare clean hardware specification payload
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

        // 2. Execute inference through FastAPI ML service
        $result = $this->mlService->predict($spec);

        // 3. Handle service failures / timeouts
        if (empty($result['success'])) {
            return response()->json([
                'success' => false,
                'error' => $result['error'] ?? 'Inference Error',
                'message' => $result['message'] ?? 'Gagal memperoleh estimasi dari Machine Learning.',
                'details' => $result['details'] ?? [],
            ], 503);
        }

        // 4. Calculate currency conversions (USD to IDR)
        $kurs = (float) ($request->validated('kurs_idr') ?? env('DEFAULT_USD_TO_IDR', 17900));
        $predictedUsd = (float) $result['predicted_price'];
        $loUsd = (float) $result['confidence_interval']['lower_bound_p10'];
        $hiUsd = (float) $result['confidence_interval']['upper_bound_p90'];

        $predictedIdr = $predictedUsd * $kurs;
        $loIdr = $loUsd * $kurs;
        $hiIdr = $hiUsd * $kurs;

        // 5. Build enriched response payload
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

