<?php

namespace Tests\Feature;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MLIntegrationTest extends TestCase
{
    /**
     * Test valid prediction request returns 200 with formatted USD & IDR results.
     */
    public function test_prediction_with_valid_inputs_returns_200_and_prediction(): void
    {
        Http::fake([
            '*predict*' => Http::response([
                'success' => true,
                'currency' => 'USD',
                'predicted_price' => 382.04,
                'confidence_interval' => [
                    'lower_bound_p10' => 364.36,
                    'upper_bound_p90' => 402.69,
                ],
                'metadata' => [
                    'model_name' => 'Random Forest',
                    'tree_count' => 300,
                    'input_spec' => [
                        'ram_generation' => 'DDR5',
                        'brand_group' => 'Corsair',
                        'condition_group' => 'Baru',
                        'capacity_gb' => 32.0,
                        'bus_speed_mhz' => 6000.0,
                        'unit_type' => 'Kit (2 keping)',
                        'form_factor' => 'Desktop (UDIMM)',
                        'is_ecc' => 0,
                    ]
                ]
            ], 200)
        ]);

        $payload = [
            'ram_generation' => 'DDR5',
            'brand_group' => 'Corsair',
            'condition_group' => 'Baru',
            'capacity_gb' => 32.0,
            'bus_speed_mhz' => 6000.0,
            'unit_type' => 'Kit (2 keping)',
            'form_factor' => 'Desktop (UDIMM)',
            'is_ecc' => 0,
            'kurs_idr' => 17900,
        ];

        $response = $this->postJson('/prediction/predict', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'currency' => 'USD',
            'predicted_price' => 382.04,
            'formatted' => [
                'predicted_usd' => '$382.04',
                'predicted_idr' => 'Rp 6.838.516',
                'lower_usd' => '$364.36',
                'upper_usd' => '$402.69',
            ],
            'flags' => [
                'high_capacity_warning' => false,
                'is_ecc' => false,
            ]
        ]);
    }

    /**
     * Test server kit capacity >= 128GB triggers high_capacity_warning flag.
     */
    public function test_prediction_with_high_capacity_triggers_warning_flag(): void
    {
        Http::fake([
            '*predict*' => Http::response([
                'success' => true,
                'currency' => 'USD',
                'predicted_price' => 1150.00,
                'confidence_interval' => [
                    'lower_bound_p10' => 900.00,
                    'upper_bound_p90' => 1400.00,
                ],
                'metadata' => [
                    'model_name' => 'Random Forest',
                    'tree_count' => 300,
                ]
            ], 200)
        ]);

        $payload = [
            'ram_generation' => 'DDR4',
            'brand_group' => 'Samsung',
            'condition_group' => 'Bekas',
            'capacity_gb' => 128.0,
            'bus_speed_mhz' => 2400.0,
            'unit_type' => 'Single',
            'form_factor' => 'Server (RDIMM)',
            'is_ecc' => 1,
            'kurs_idr' => 17900,
        ];

        $response = $this->postJson('/prediction/predict', $payload);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'flags' => [
                'high_capacity_warning' => true,
                'is_ecc' => true,
            ]
        ]);
    }

    /**
     * Test invalid RAM generation (e.g. DDR3) returns 422 Unprocessable Entity.
     */
    public function test_prediction_with_invalid_generation_returns_422(): void
    {
        $payload = [
            'ram_generation' => 'DDR3', // Invalid
            'brand_group' => 'Corsair',
            'condition_group' => 'Baru',
            'capacity_gb' => 16.0,
            'bus_speed_mhz' => 1600.0,
            'unit_type' => 'Single',
            'form_factor' => 'Desktop (UDIMM)',
            'is_ecc' => 0,
        ];

        $response = $this->postJson('/prediction/predict', $payload);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'error' => 'Validation Error',
        ]);
        $response->assertJsonValidationErrors(['ram_generation']);
    }

    /**
     * Test invalid brand returns 422 Unprocessable Entity.
     */
    public function test_prediction_with_invalid_brand_returns_422(): void
    {
        $payload = [
            'ram_generation' => 'DDR4',
            'brand_group' => 'NonExistentBrand123', // Invalid
            'condition_group' => 'Baru',
            'capacity_gb' => 16.0,
            'bus_speed_mhz' => 3200.0,
            'unit_type' => 'Single',
            'form_factor' => 'Desktop (UDIMM)',
            'is_ecc' => 0,
        ];

        $response = $this->postJson('/prediction/predict', $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['brand_group']);
    }

    /**
     * Test invalid capacity (zero or negative) returns 422.
     */
    public function test_prediction_with_invalid_capacity_returns_422(): void
    {
        $payload = [
            'ram_generation' => 'DDR5',
            'brand_group' => 'Corsair',
            'condition_group' => 'Baru',
            'capacity_gb' => 0, // Invalid min: 1
            'bus_speed_mhz' => 5600.0,
            'unit_type' => 'Single',
            'form_factor' => 'Desktop (UDIMM)',
            'is_ecc' => 0,
        ];

        $response = $this->postJson('/prediction/predict', $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['capacity_gb']);
    }

    /**
     * Test ML Service offline handles ConnectionException and returns 503.
     */
    public function test_prediction_handles_ml_service_offline_returns_503(): void
    {
        Http::fake([
            '*predict*' => function () {
                throw new ConnectionException('cURL error 7: Failed to connect to 127.0.0.1 port 8000: Connection refused');
            }
        ]);

        $payload = [
            'ram_generation' => 'DDR5',
            'brand_group' => 'Corsair',
            'condition_group' => 'Baru',
            'capacity_gb' => 32.0,
            'bus_speed_mhz' => 6000.0,
            'unit_type' => 'Kit (2 keping)',
            'form_factor' => 'Desktop (UDIMM)',
            'is_ecc' => 0,
        ];

        $response = $this->postJson('/prediction/predict', $payload);

        $response->assertStatus(503);
        $response->assertJson([
            'success' => false,
            'error' => 'Connection Error',
        ]);
        $response->assertSee('Layanan Machine Learning sedang offline', false);
    }

    /**
     * Test ML Service timeout handles Timeout and returns 503.
     */
    public function test_prediction_handles_ml_service_timeout_returns_503(): void
    {
        Http::fake([
            '*predict*' => function () {
                throw new ConnectionException('cURL error 28: Operation timed out after 5000 milliseconds');
            }
        ]);

        $payload = [
            'ram_generation' => 'DDR5',
            'brand_group' => 'Corsair',
            'condition_group' => 'Baru',
            'capacity_gb' => 32.0,
            'bus_speed_mhz' => 6000.0,
            'unit_type' => 'Kit (2 keping)',
            'form_factor' => 'Desktop (UDIMM)',
            'is_ecc' => 0,
        ];

        $response = $this->postJson('/prediction/predict', $payload);

        $response->assertStatus(503);
        $response->assertJson([
            'success' => false,
            'error' => 'Timeout Error',
        ]);
        $response->assertSee('batas waktu tunggu', false);
    }

    /**
     * Test health check endpoint when service is healthy.
     */
    public function test_health_check_endpoint_returns_status(): void
    {
        Http::fake([
            '*health*' => Http::response([
                'status' => 'healthy',
                'service' => 'RAM Price Intelligence ML Service',
                'model_loaded' => true,
                'model_name' => 'Random Forest',
            ], 200)
        ]);

        $response = $this->getJson('/prediction/health');

        $response->assertStatus(200);
        $response->assertJson([
            'status' => 'healthy',
            'model_loaded' => true,
        ]);
    }
}
