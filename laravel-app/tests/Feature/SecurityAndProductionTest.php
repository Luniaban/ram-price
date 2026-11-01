<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SecurityAndProductionTest extends TestCase
{
    /**
     * Test responsive viewport meta tag and mobile navigation markup exist.
     */
    public function test_mobile_viewport_and_navigation_markup_present(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Viewport meta for mobile responsiveness
        $response->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1.0">', false);

        // Mobile hamburger toggle elements
        $response->assertSee('mobile-menu-btn');
        $response->assertSee('mobile-menu');
    }

    /**
     * Test strictly NO auth, register, or admin dashboard routes exist.
     */
    public function test_strictly_no_authentication_or_admin_routes(): void
    {
        $this->get('/login')->assertStatus(404);
        $this->get('/register')->assertStatus(404);
        $this->get('/admin')->assertStatus(404);
        $this->get('/dashboard')->assertStatus(404);
        $this->get('/user')->assertStatus(404);
    }

    /**
     * Test unknown route returns clean 404.
     */
    public function test_unknown_routes_return_clean_404(): void
    {
        $response = $this->get('/non-existent-portfolio-page');
        $response->assertStatus(404);
    }

    /**
     * Test prediction endpoint enforces rate limiting headers.
     */
    public function test_prediction_endpoint_has_throttle_headers(): void
    {
        Http::fake([
            '*predict*' => Http::response([
                'success' => true,
                'currency' => 'USD',
                'predicted_price' => 150.0,
                'confidence_interval' => [
                    'lower_bound_p10' => 120.0,
                    'upper_bound_p90' => 180.0,
                ],
                'metadata' => [
                    'model_name' => 'Random Forest',
                    'tree_count' => 300,
                ]
            ], 200),
        ]);

        $payload = [
            'ram_generation' => 'DDR4',
            'brand_group' => 'Corsair',
            'condition_group' => 'Baru',
            'capacity_gb' => 16,
            'bus_speed_mhz' => 3200,
            'unit_type' => 'Single',
            'form_factor' => 'Desktop (UDIMM)',
            'is_ecc' => 0,
        ];

        $response = $this->postJson('/prediction/predict', $payload);
        $response->assertStatus(200);

        // Throttle headers must exist
        $response->assertHeader('X-RateLimit-Limit');
        $response->assertHeader('X-RateLimit-Remaining');
    }

    /**
     * Test malformed and boundary inputs are rejected cleanly without system path leakage.
     */
    public function test_malformed_inputs_handled_safely_without_leaks(): void
    {
        $maliciousPayload = [
            'ram_generation' => "<script>alert('xss')</script>",
            'brand_group' => "'; DROP TABLE users; --",
            'condition_group' => -999,
            'capacity_gb' => 'invalid_string',
            'bus_speed_mhz' => 999999999,
            'unit_type' => null,
            'form_factor' => false,
            'is_ecc' => 55,
        ];

        $response = $this->postJson('/prediction/predict', $maliciousPayload);

        $response->assertStatus(422);
        $response->assertJson([
            'success' => false,
            'error' => 'Validation Error',
        ]);

        // Ensure stack traces and absolute server paths are never leaked
        $content = $response->getContent();
        $this->assertStringNotContainsString('vendor/laravel', $content);
        $this->assertStringNotContainsString('Traceback', $content);
        $this->assertStringNotContainsString('Exception in', $content);
    }

    /**
     * Test method not allowed for prediction endpoint.
     */
    public function test_prediction_endpoint_rejects_invalid_http_methods(): void
    {
        $response = $this->get('/prediction/predict');
        $response->assertStatus(405);
    }
}

