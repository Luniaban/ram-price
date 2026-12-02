<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Services\DataService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class PageController extends Controller
{
    protected DataService $dataService;

    public function __construct(DataService $dataService)
    {
        $this->dataService = $dataService;
    }

    /**
     * Home Page.
     * Route: /
     */
    public function home(): View
    {
        try {
            $testimonials = Feedback::publishedTestimonials()->take(12)->get();
        } catch (Throwable $e) {
            $testimonials = collect();
        }

        return view('home.index', [
            'title' => 'RAM Price Intelligence | Machine Learning Portfolio',
            'activeNav' => 'home',
            'summary' => $this->dataService->getSummaryStats(),
            'meta' => $this->dataService->getMetadata(),
            'testimonials' => $testimonials,
        ]);
    }

    /**
     * About Project Page.
     * Route: /about
     */
    public function about(): View
    {
        return view('about.index', [
            'title' => 'Tentang Proyek | RAM Price Intelligence',
            'activeNav' => 'about',
            'summary' => $this->dataService->getSummaryStats(),
            'meta' => $this->dataService->getMetadata(),
        ]);
    }

    /**
     * RAM Price Prediction Page.
     * Route: /prediction
     */
    public function prediction(): View
    {
        $meta = $this->dataService->getMetadata();
        return view('prediction.index', [
            'title' => 'Kalkulator Prediksi Harga RAM | RAM Price Intelligence',
            'activeNav' => 'prediction',
            'meta' => $meta,
            'defaultKurs' => (int) env('DEFAULT_USD_TO_IDR', 17900),
        ]);
    }

    /**
     * Market Analysis Page.
     * Route: /analysis
     */
    public function analysis(): View
    {
        return view('analysis.index', [
            'title' => 'Analisis Tren Pasar RAM | RAM Price Intelligence',
            'activeNav' => 'analysis',
            'summary' => $this->dataService->getSummaryStats(),
            'analytics' => $this->dataService->getMarketAnalytics(),
        ]);
    }

    /**
     * Dataset Exploration Page.
     * Route: /dataset
     */
    public function dataset(): View
    {
        return view('dataset.index', [
            'title' => 'Eksplorasi Dataset & Cleaning | RAM Price Intelligence',
            'activeNav' => 'dataset',
            'summary' => $this->dataService->getSummaryStats(),
            'preview' => $this->dataService->getDatasetPreview(25),
            'datasetCharts' => $this->dataService->getDatasetCharts(),
        ]);
    }

    /**
     * Model Performance Page.
     * Route: /model
     */
    public function model(): View
    {
        $meta = $this->dataService->getMetadata();
        $modelViz = $this->dataService->getModelVisualizations();

        return view('model.index', [
            'title' => 'Performa & Evaluasi Model ML | RAM Price Intelligence',
            'activeNav' => 'model',
            'meta' => $meta,
            'metrics' => $meta['metrics_test'] ?? [],
            'importances' => $meta['importance'] ?? [],
            'scatterPoints' => $modelViz['scatter_points'] ?? [],
            'errorTiers' => $modelViz['error_tiers'] ?? [],
        ]);
    }

    /**
     * Documentation Page.
     * Route: /documentation
     */
    public function documentation(): View
    {
        return view('documentation.index', [
            'title' => 'Dokumentasi Sistem & Rekayasa | RAM Price Intelligence',
            'activeNav' => 'documentation',
            'meta' => $this->dataService->getMetadata(),
            'summary' => $this->dataService->getSummaryStats(),
        ]);
    }
}
