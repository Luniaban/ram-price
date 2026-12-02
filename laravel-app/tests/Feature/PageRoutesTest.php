<?php

namespace Tests\Feature;

use Tests\TestCase;

class PageRoutesTest extends TestCase
{
    /**
     * Test Home route returns 200 and key sections (Positivus UI).
     */
    public function test_home_page_returns_200(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Ketahui harga wajar RAM sebelum membeli');
        $response->assertSee('Random Forest');
        $response->assertSee('2.700');
        $response->assertSee('300');
        $response->assertSee('9,1%');
        $response->assertSee('Coba kalkulator');
    }

    /**
     * Test About route returns 200 and content.
     */
    public function test_about_page_returns_200(): void
    {
        $response = $this->get('/about');
        $response->assertStatus(200);
        $response->assertSee('Tentang Proyek RAM Price Intelligence');
        $response->assertSee('Latar Belakang & Masalah', false);
        $response->assertSee('Random Forest');
    }

    /**
     * Test Prediction route returns 200 and form elements (Positivus UI).
     */
    public function test_prediction_page_returns_200(): void
    {
        $response = $this->get('/prediction');
        $response->assertStatus(200);
        $response->assertSee('Kalkulator Prediksi Harga RAM');
        $response->assertSee('Tipe RAM');
        $response->assertSee('Kapasitas');
        $response->assertSee('Kecepatan');
        $response->assertSee('Merek / Seri');
        $response->assertSee('Hitung Prediksi');
    }

    /**
     * Test Analysis route returns 200 and charts (Positivus UI).
     */
    public function test_analysis_page_returns_200(): void
    {
        $response = $this->get('/analysis');
        $response->assertStatus(200);
        $response->assertSee('Analisis Sebaran Harga Pasar RAM');
        $response->assertSee('$10.00');
        $response->assertSee('$160.00');
        $response->assertSee('$244.45');
        $response->assertSee('$6,000.00');
        $response->assertSee('chartPriceDist');
        $response->assertSee('chartCapacity');
        $response->assertSee('chartGenCond');
        $response->assertSee('chartBrand');
        $response->assertSee('chartFormFactor');
    }

    /**
     * Test Dataset route returns 200 and data table.
     */
    public function test_dataset_page_returns_200(): void
    {
        $response = $this->get('/dataset');
        $response->assertStatus(200);
        $response->assertSee('Dataset &amp; Pipeline Preprocessing', false);
        $response->assertSee('2.899 Baris');
        $response->assertSee('2.700 Baris');
        $response->assertSee('ram_clean.csv');
        $response->assertSee('chartDataCap');
        $response->assertSee('chartDataGen');
        $response->assertSee('DDR4');
        $response->assertSee('DDR5');
    }

    /**
     * Test Model route returns 200 and performance metrics.
     */
    public function test_model_page_returns_200(): void
    {
        $response = $this->get('/model');
        $response->assertStatus(200);
        $response->assertSee('Performa &amp; Evaluasi Model Machine Learning', false);
        $response->assertSee('9.096%');
        $response->assertSee('$53.286');
        $response->assertSee('0.897');
        $response->assertSee('RMSE ($)', false);
        $response->assertSee('chartActualVsPred');
        $response->assertSee('chartErrorDist');
        $response->assertSee('chartImportance');
    }

    /**
     * Test Documentation route returns 200 and architecture sections.
     */
    public function test_documentation_page_returns_200(): void
    {
        $response = $this->get('/documentation');
        $response->assertStatus(200);
        $response->assertSee('Dokumentasi Teknis & Arsitektur Sistem', false);
        $response->assertSee('/health');
        $response->assertSee('/metadata');
        $response->assertSee('/predict');
    }
}
