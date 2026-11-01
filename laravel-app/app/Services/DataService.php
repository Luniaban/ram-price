<?php

namespace App\Services;

class DataService
{
    protected ?array $metadata = null;
    protected ?array $visualizationData = null;

    /**
     * Load metadata from meta.json.
     */
    public function getMetadata(): array
    {
        if ($this->metadata !== null) {
            return $this->metadata;
        }

        $path = resource_path('data/meta.json');
        if (file_exists($path)) {
            $this->metadata = json_decode(file_get_contents($path), true) ?? [];
        } else {
            $this->metadata = [];
        }

        return $this->metadata;
    }

    /**
     * Load visualization data from visualization_data.json.
     */
    public function getVisualizationData(): array
    {
        if ($this->visualizationData !== null) {
            return $this->visualizationData;
        }

        $path = resource_path('data/visualization_data.json');
        if (file_exists($path)) {
            $this->visualizationData = json_decode(file_get_contents($path), true) ?? [];
        } else {
            $this->visualizationData = [];
        }

        return $this->visualizationData;
    }

    /**
     * Get overall dataset summary statistics.
     */
    public function getSummaryStats(): array
    {
        return [
            'raw_rows' => 2899,
            'clean_rows' => 2700,
            'dropped_rows' => 199,
            'feature_count' => 8,
            'price_min' => 10.00,
            'price_q1' => 89.99,
            'price_median' => 160.00,
            'price_mean' => 244.45,
            'price_q3' => 324.96,
            'price_max' => 6000.00,
            'ddr4_count' => 1269,
            'ddr4_median' => 84.99,
            'ddr5_count' => 1431,
            'ddr5_median' => 305.00,
        ];
    }

    /**
     * Get Market Analytics data for Chart.js.
     */
    public function getMarketAnalytics(): array
    {
        $viz = $this->getVisualizationData();

        return [
            'price_tiers' => $viz['price_tiers'] ?? [
                'labels' => ['< $50', '$50 - $99', '$100 - $199', '$200 - $499', '$500 - $999', '≥ $1,000'],
                'counts' => [354, 546, 619, 901, 253, 27]
            ],
            'capacity_medians' => [
                'labels' => ['4 GB', '8 GB', '16 GB', '24 GB', '32 GB', '48 GB', '64 GB', '96 GB', '128 GB', '192 GB', '256 GB'],
                'values' => [44.95, 72.99, 152.95, 277.50, 329.99, 497.00, 600.00, 800.00, 1152.49, 2047.00, 3275.00],
            ],
            'generation_condition' => [
                'conditions' => ['Baru', 'Bekas', 'Open box', 'Refurbished'],
                'ddr4' => [96.95, 43.72, 59.99, 64.99],
                'ddr5' => [349.99, 265.00, 319.00, 184.94],
            ],
            'brand_medians' => [
                'labels' => ['A-Tech', 'Generik', 'BytecRAM', 'Micron', 'OWC', 'Samsung', 'SK hynix', 'RigidRAM', 'Lainnya', 'Kingston', 'Crucial', 'TeamGroup', 'Corsair', 'Patriot', 'G.Skill'],
                'values' => [84.99, 90.00, 96.95, 100.00, 110.99, 127.00, 140.00, 152.95, 199.00, 268.99, 268.99, 319.99, 375.99, 376.24, 379.48],
            ],
            'form_factor_medians' => [
                'labels' => ['Desktop (UDIMM)', 'Laptop (SODIMM)', 'Server (RDIMM)'],
                'values' => [231.98, 96.95, 258.95],
                'counts' => [1741, 846, 113],
            ]
        ];
    }

    /**
     * Get dataset statistics and distributions for the Dataset page charts.
     */
    public function getDatasetCharts(): array
    {
        $viz = $this->getVisualizationData();

        return [
            'generation' => $viz['generation_distribution'] ?? [
                'labels' => ['DDR5', 'DDR4'],
                'counts' => [1431, 1269]
            ],
            'condition' => $viz['condition_group'] ?? [
                'labels' => ['Baru', 'Bekas', 'Open box', 'Refurbished'],
                'counts' => [1474, 771, 440, 15]
            ],
            'capacity' => $viz['capacity_distribution'] ?? [
                'labels' => ['4 GB', '8 GB', '16 GB', '24 GB', '32 GB', '48 GB', '64 GB', '96 GB', '128 GB', '256 GB'],
                'counts' => [221, 612, 849, 10, 762, 42, 157, 19, 18, 2]
            ],
            'form_factor' => $viz['form_factor_distribution'] ?? [
                'labels' => ['Desktop (UDIMM)', 'Laptop (SODIMM)', 'Server (RDIMM)'],
                'counts' => [1741, 846, 113]
            ],
        ];
    }

    /**
     * Get model visualization data (scatter points & error tiers).
     */
    public function getModelVisualizations(): array
    {
        $viz = $this->getVisualizationData();

        return [
            'scatter_points' => $viz['scatter_points'] ?? [],
            'error_tiers' => $viz['error_tiers'] ?? [
                'labels' => ['< 5% (Sangat Akurat)', '5% - 10% (Akurat)', '10% - 20% (Wajar)', '20% - 35% (Deviasi Sedang)', '> 35% (Outlier/Server)'],
                'counts' => [239, 91, 115, 54, 41]
            ]
        ];
    }

    /**
     * Get sample records from ram_clean.csv for the Dataset preview table.
     */
    public function getDatasetPreview(int $limit = 25): array
    {
        $path = resource_path('data/ram_clean.csv');
        $rows = [];
        if (!file_exists($path)) {
            return $rows;
        }

        if (($handle = fopen($path, 'r')) !== false) {
            $headers = fgetcsv($handle);
            $count = 0;
            while (($data = fgetcsv($handle)) !== false && $count < $limit) {
                if (count($headers) === count($data)) {
                    $rows[] = array_combine($headers, $data);
                    $count++;
                }
            }
            fclose($handle);
        }

        return $rows;
    }
}

