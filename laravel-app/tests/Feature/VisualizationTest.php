<?php

namespace Tests\Feature;

use App\Services\DataService;
use Tests\TestCase;

class VisualizationTest extends TestCase
{
    protected DataService $dataService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->dataService = app(DataService::class);
    }

    /**
     * Test DataService loads and returns market analytics with price tiers.
     */
    public function test_data_service_returns_market_analytics(): void
    {
        $analytics = $this->dataService->getMarketAnalytics();

        $this->assertArrayHasKey('price_tiers', $analytics);
        $this->assertArrayHasKey('capacity_medians', $analytics);
        $this->assertArrayHasKey('generation_condition', $analytics);
        $this->assertArrayHasKey('brand_medians', $analytics);
        $this->assertArrayHasKey('form_factor_medians', $analytics);

        $this->assertCount(6, $analytics['price_tiers']['labels']);
        $this->assertCount(6, $analytics['price_tiers']['counts']);
        $this->assertEquals(2700, array_sum($analytics['price_tiers']['counts']));
    }

    /**
     * Test DataService returns dataset distribution charts data.
     */
    public function test_data_service_returns_dataset_charts(): void
    {
        $charts = $this->dataService->getDatasetCharts();

        $this->assertArrayHasKey('generation', $charts);
        $this->assertArrayHasKey('capacity', $charts);
        $this->assertArrayHasKey('form_factor', $charts);

        // Verify DDR4 (1269) + DDR5 (1431) = 2700
        $this->assertEquals(2700, array_sum($charts['generation']['counts']));
    }

    /**
     * Test DataService returns model visualization data (scatter points and error tiers).
     */
    public function test_data_service_returns_model_visualizations(): void
    {
        $viz = $this->dataService->getModelVisualizations();

        $this->assertArrayHasKey('scatter_points', $viz);
        $this->assertArrayHasKey('error_tiers', $viz);

        $this->assertNotEmpty($viz['scatter_points']);
        $this->assertArrayHasKey('x', $viz['scatter_points'][0]);
        $this->assertArrayHasKey('y', $viz['scatter_points'][0]);

        $this->assertCount(5, $viz['error_tiers']['labels']);
        $this->assertCount(5, $viz['error_tiers']['counts']);
        $this->assertEquals(540, array_sum($viz['error_tiers']['counts']));
    }

    /**
     * Test Market Analysis page renders all 5 required charts.
     */
    public function test_analysis_page_renders_all_visualizations(): void
    {
        $response = $this->get(route('analysis'));

        $response->assertStatus(200);
        $response->assertViewHas('analytics');
        $response->assertSee('chartPriceDist');
        $response->assertSee('chartCapacity');
        $response->assertSee('chartGenCond');
        $response->assertSee('chartBrand');
        $response->assertSee('chartFormFactor');
    }

    /**
     * Test Dataset page renders distribution charts and preview records.
     */
    public function test_dataset_page_renders_distribution_charts(): void
    {
        $response = $this->get(route('dataset'));

        $response->assertStatus(200);
        $response->assertViewHas('datasetCharts');
        $response->assertViewHas('preview');
        $response->assertSee('chartDataCap');
        $response->assertSee('chartDataGen');
    }

    /**
     * Test Model Performance page renders scatter plot and error distribution.
     */
    public function test_model_page_renders_evaluation_charts(): void
    {
        $response = $this->get(route('model'));

        $response->assertStatus(200);
        $response->assertViewHas('scatterPoints');
        $response->assertViewHas('errorTiers');
        $response->assertViewHas('importances');
        $response->assertSee('chartActualVsPred');
        $response->assertSee('chartErrorDist');
        $response->assertSee('chartImportance');
    }
}

