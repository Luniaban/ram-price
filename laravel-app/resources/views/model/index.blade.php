@extends('layouts.app')

@section('content')
<div class="py-10 lg:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Page Header -->
        <div class="border-b border-rf-elevated pb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md text-xs font-mono font-semibold bg-rf-surface text-rf-cyan border border-rf-cyan/30 shadow-neon-cyan">
                    <span class="w-1.5 h-1.5 rounded-full bg-rf-cyan animate-pulse"></span>
                    // EVALUASI & VALIDASI MODEL
                </div>
                <h1 class="font-heading text-2xl sm:text-4xl font-extrabold text-white mt-2 tracking-tight">
                    Performa & Evaluasi Model Machine Learning
                </h1>
                <p class="text-rf-textSec text-sm sm:text-base mt-2 max-w-3xl leading-relaxed">
                    Evaluasi komparatif 5 pendekatan algoritma regresi pada 20% data uji independen (540 sampel). Seluruh metrik mencerminkan hasil evaluasi aktual tanpa fabrikasi.
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <span class="px-3.5 py-2 rounded-xl text-xs font-mono font-semibold bg-rf-surface border border-rf-cyan/30 text-rf-cyan shadow-neon-cyan">
                    Test Set: 540 Observasi
                </span>
            </div>
        </div>

        <!-- Highlight Cards (Retro-Futuristic HUD) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Median APE -->
            <div class="bg-gradient-to-b from-rf-elevated to-rf-surface p-5 sm:p-6 rounded-2xl border border-rf-cyan/50 shadow-neon-cyan flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-semibold uppercase tracking-wider text-rf-cyan flex items-center justify-between">
                        <span>Median APE</span>
                        <span class="text-[10px] bg-rf-bg text-rf-cyan px-2 py-0.5 rounded border border-rf-cyan/40 font-mono">[UTAMA]</span>
                    </span>
                    <strong class="block font-heading text-2xl sm:text-3xl font-black text-white mt-2 glow-cyan">9.096%</strong>
                </div>
                <span class="block text-xs font-mono text-rf-cyan mt-3 pt-2 border-t border-rf-elevated">Galat persentase tengah Random Forest</span>
            </div>

            <!-- MAE -->
            <div class="bg-rf-surface/90 backdrop-blur-md p-5 sm:p-6 rounded-2xl border border-rf-elevated hover:border-rf-blue/40 shadow-cyber-card transition-all flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-semibold uppercase tracking-wider text-rf-muted flex items-center justify-between">
                        <span>MAE (USD)</span>
                        <span class="text-[10px] text-rf-blue font-mono">[ERROR]</span>
                    </span>
                    <strong class="block font-heading text-2xl sm:text-3xl font-extrabold text-white mt-2">$53.286</strong>
                </div>
                <span class="block text-xs font-mono text-rf-textSec mt-3 pt-2 border-t border-rf-elevated">Mean Absolute Error pada data uji</span>
            </div>

            <!-- R2 -->
            <div class="bg-rf-surface/90 backdrop-blur-md p-5 sm:p-6 rounded-2xl border border-rf-elevated hover:border-rf-cyan/40 shadow-cyber-card transition-all flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-semibold uppercase tracking-wider text-rf-muted flex items-center justify-between">
                        <span>R² (Skala Log)</span>
                        <span class="text-[10px] text-rf-success font-mono font-bold">[FIT]</span>
                    </span>
                    <strong class="block font-heading text-2xl sm:text-3xl font-extrabold text-rf-cyan mt-2">0.897</strong>
                </div>
                <span class="block text-xs font-mono text-rf-textSec mt-3 pt-2 border-t border-rf-elevated">Kesesuaian pola harga wajar (89,7%)</span>
            </div>

            <!-- Trees -->
            <div class="bg-rf-surface/90 backdrop-blur-md p-5 sm:p-6 rounded-2xl border border-rf-elevated hover:border-rf-purple/40 shadow-cyber-card transition-all flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-semibold uppercase tracking-wider text-rf-muted flex items-center justify-between">
                        <span>Ensemble Trees</span>
                        <span class="text-[10px] text-rf-purple font-mono">[FOREST]</span>
                    </span>
                    <strong class="block font-heading text-2xl sm:text-3xl font-extrabold text-white mt-2">300 Trees</strong>
                </div>
                <span class="block text-xs font-mono text-rf-textSec mt-3 pt-2 border-t border-rf-elevated">min_samples_leaf = 2</span>
            </div>
        </div>

        <!-- Evaluation Comparison Table -->
        <div class="bg-rf-surface rounded-2xl border border-rf-elevated shadow-cyber-card p-6 sm:p-7 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-rf-elevated pb-3">
                <div>
                    <h3 class="font-heading text-lg font-bold text-white">Tabel Komparasi Model pada Data Uji (Test Set 20%)</h3>
                    <p class="text-xs font-mono text-rf-textSec mt-0.5">Metrik dievaluasi pada 540 sampel independen dalam mata uang USD dan skala logaritmik.</p>
                </div>
                <span class="px-3 py-1 rounded-lg text-xs font-mono font-semibold bg-rf-bg text-rf-cyan border border-rf-cyan/30 self-start sm:self-center">
                    540 Sampel Uji
                </span>
            </div>

            <div class="overflow-x-auto pt-1 border border-rf-elevated rounded-xl">
                <table class="w-full text-left text-xs font-mono whitespace-nowrap">
                    <thead class="bg-rf-bg border-b border-rf-elevated text-rf-muted uppercase text-[11px] font-bold">
                        <tr>
                            <th class="py-3 px-3">Nama Model</th>
                            <th class="py-3 px-3 font-semibold">MAE (USD) ↓</th>
                            <th class="py-3 px-3 font-semibold">MSE (USD²) ↓</th>
                            <th class="py-3 px-3 font-semibold">RMSE (USD) ↓</th>
                            <th class="py-3 px-3 font-semibold">R² (USD) ↑</th>
                            <th class="py-3 px-3 font-semibold">R² (log) ↑</th>
                            <th class="py-3 px-3 font-bold text-rf-cyan">Median APE (%) ↓</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rf-elevated text-rf-textSec">
                        <tr class="hover:bg-rf-elevated/40 transition-colors">
                            <td class="py-3 px-3 font-medium text-white">Baseline (Median per Generasi)</td>
                            <td class="py-3 px-3">$115.749</td>
                            <td class="py-3 px-3">105,005.8</td>
                            <td class="py-3 px-3">$324.046</td>
                            <td class="py-3 px-3">0.103</td>
                            <td class="py-3 px-3">0.529</td>
                            <td class="py-3 px-3">43.779%</td>
                        </tr>
                        <tr class="hover:bg-rf-elevated/40 transition-colors">
                            <td class="py-3 px-3 font-medium text-white">Regresi Linear (Ridge)</td>
                            <td class="py-3 px-3">$55.068</td>
                            <td class="py-3 px-3">23,136.5</td>
                            <td class="py-3 px-3 text-white">$152.107</td>
                            <td class="py-3 px-3 text-white">0.802</td>
                            <td class="py-3 px-3">0.898</td>
                            <td class="py-3 px-3">12.766%</td>
                        </tr>
                        <tr class="hover:bg-rf-elevated/40 transition-colors">
                            <td class="py-3 px-3 font-medium text-white">Decision Tree</td>
                            <td class="py-3 px-3">$60.128</td>
                            <td class="py-3 px-3">60,111.3</td>
                            <td class="py-3 px-3">$245.176</td>
                            <td class="py-3 px-3">0.487</td>
                            <td class="py-3 px-3">0.890</td>
                            <td class="py-3 px-3">10.043%</td>
                        </tr>
                        <!-- Selected Model Highlight Row -->
                        <tr class="bg-rf-cyan/10 font-bold text-white border-l-4 border-l-rf-cyan">
                            <td class="py-3.5 px-3 flex items-center gap-2">
                                <span class="font-extrabold text-white">Random Forest Regressor</span>
                                <span class="px-2 py-0.5 rounded text-[10px] bg-rf-cyan text-rf-bg font-mono font-bold tracking-wider uppercase shadow-neon-cyan">Model Terpilih</span>
                            </td>
                            <td class="py-3.5 px-3 font-bold text-white">$53.286</td>
                            <td class="py-3.5 px-3 text-rf-textSec">64,503.8</td>
                            <td class="py-3.5 px-3 text-rf-textSec">$253.976</td>
                            <td class="py-3.5 px-3 text-rf-textSec">0.449</td>
                            <td class="py-3.5 px-3 font-bold text-rf-cyan">0.897</td>
                            <td class="py-3.5 px-3 font-black text-rf-cyan text-sm glow-cyan">9.096%</td>
                        </tr>
                        <tr class="hover:bg-rf-elevated/40 transition-colors">
                            <td class="py-3 px-3 font-medium text-white">Gradient Boosting (Hist)</td>
                            <td class="py-3 px-3">$52.774</td>
                            <td class="py-3 px-3">59,883.0</td>
                            <td class="py-3 px-3">$244.710</td>
                            <td class="py-3 px-3">0.489</td>
                            <td class="py-3 px-3">0.907</td>
                            <td class="py-3 px-3">8.893%</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Metric Explanation & Insights -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-rf-surface rounded-2xl border border-rf-elevated shadow-cyber-card p-6 space-y-3">
                <h4 class="font-heading text-base font-bold text-white">Rasionalitas R² (USD) vs R² (Log)</h4>
                <p class="text-xs text-rf-textSec leading-relaxed">
                    Metrik R² linier sangat sensitif terhadap kuadrat selisih (squared residuals) pada titik ekstrem. Di dalam dataset terdapat beberapa kit memori server berkisar antara $1.000 hingga $6.000. Kesalahan prediksi beberapa ratus dolar pada kit ekstrim ini memberikan penalti kuadratik yang besar pada R² linier.
                </p>
                <p class="text-xs text-rf-textSec leading-relaxed">
                    Pada skala logaritmik, proporsi kesalahan relatif dinormalisasi (R² = 0.897). Hal ini dibuktikan oleh <strong class="text-rf-cyan">Median APE sebesar 9.096%</strong>, yang menunjukkan bahwa untuk 50% listing RAM di pasar konsumen, deviasi prediksi model berada di bawah 9,1% dari harga aktual.
                </p>
            </div>

            <div class="bg-rf-surface rounded-2xl border border-rf-elevated shadow-cyber-card p-6 space-y-3">
                <h4 class="font-heading text-base font-bold text-white">Keunggulan Random Forest untuk Estimasi Ketidakpastian</h4>
                <p class="text-xs text-rf-textSec leading-relaxed">
                    Meskipun Gradient Boosting memiliki MAE yang sedikit lebih rendah ($52.77 vs $53.29), <strong class="text-rf-cyan">Random Forest dipilih</strong> karena arsitektur bagging ensemble 300 pohon keputusan memungkinkan penghitungan variansi inferensi secara langsung.
                </p>
                <p class="text-xs text-rf-textSec leading-relaxed">
                    Sistem dapat mengekstrak <strong class="text-white">persentil ke-10 (P10)</strong> dan <strong class="text-white">persentil ke-90 (P90)</strong> dari 300 pohon untuk menghadirkan interval batas bawah dan batas atas yang transparan kepada pengguna.
                </p>
            </div>
        </div>

        <!-- Interactive Visualizations Grid: Scatter & Error Distribution -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Actual vs Predicted Scatter Plot -->
            <div class="bg-rf-surface rounded-2xl border border-rf-elevated shadow-cyber-card p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-rf-elevated pb-3">
                    <div>
                        <h3 class="font-heading text-base font-bold text-white">Grafik Prediksi vs Aktual (Scatter Plot)</h3>
                        <p class="text-xs font-mono text-rf-textSec mt-0.5">Korelasi harga aktual vs estimasi Random Forest pada 20% data uji</p>
                    </div>
                    <span class="px-2.5 py-1 rounded text-xs font-mono font-semibold bg-rf-bg text-rf-cyan border border-rf-cyan/30">
                        Scatter Plot
                    </span>
                </div>
                <div class="relative h-80">
                    <canvas id="chartActualVsPred"></canvas>
                </div>
                <p class="text-xs font-mono text-rf-textSec leading-relaxed bg-rf-bg p-3.5 rounded-xl border border-rf-elevated">
                    Garis merah putus-putus mewakili kesesuaian sempurna (y = x). Kerapatan titik di sekitar garis membuktikan keandalan model pada rentang harga normal.
                </p>
            </div>

            <!-- Prediction Error Distribution (APE Tiers) -->
            <div class="bg-rf-surface rounded-2xl border border-rf-elevated shadow-cyber-card p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-rf-elevated pb-3">
                    <div>
                        <h3 class="font-heading text-base font-bold text-white">Distribusi Kesalahan Relatif (APE Tiers)</h3>
                        <p class="text-xs font-mono text-rf-textSec mt-0.5">Proporsi sampel uji berdasarkan persentase galat prediksi</p>
                    </div>
                    <span class="px-2.5 py-1 rounded text-xs font-mono font-semibold bg-rf-bg text-rf-blue border border-rf-blue/30">
                        Bar Chart
                    </span>
                </div>
                <div class="relative h-80">
                    <canvas id="chartErrorDist"></canvas>
                </div>
                <p class="text-xs font-mono text-rf-textSec leading-relaxed bg-rf-bg p-3.5 rounded-xl border border-rf-elevated">
                    Lebih dari <strong class="text-rf-success">61%</strong> sampel uji memiliki deviasi kesalahan di bawah 10%, membuktikan konsistensi prediksi model Random Forest.
                </p>
            </div>
        </div>

        <!-- Feature Importance Chart (Interactive Chart.js) -->
        <div class="bg-rf-surface rounded-2xl border border-rf-elevated shadow-cyber-card p-6 sm:p-7 space-y-4">
            <div class="flex items-center justify-between border-b border-rf-elevated pb-3">
                <div>
                    <h3 class="font-heading text-base font-bold text-white">Tingkat Pengaruh Fitur (Top 15 Feature Importances)</h3>
                    <p class="text-xs font-mono text-rf-textSec mt-0.5">Dihitung dari bobot reduksi impuritas Gini pada 300 pohon Random Forest.</p>
                </div>
                <span class="px-2.5 py-1 rounded text-xs font-mono font-semibold bg-rf-bg text-rf-purple border border-rf-purple/30">
                    Feature Weights
                </span>
            </div>

            <div class="relative h-96">
                <canvas id="chartImportance"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script id="model-eval-json" type="application/json">{!! json_encode([
    'importances' => $importances ?? [],
    'scatterPoints' => $scatterPoints ?? [],
    'errorTiers' => $errorTiers ?? []
]) !!}</script>
<script>
    /**
     * Visualisasi Evaluasi Performa Model Machine Learning (Chart.js Retro-Futuristic).
     */
    document.addEventListener('DOMContentLoaded', function () {
        const rawJsonEl = document.getElementById('model-eval-json');
        const modelData = rawJsonEl ? JSON.parse(rawJsonEl.textContent || '{}') : {};
        const rawImportances = modelData.importances || [];
        const scatterPoints = modelData.scatterPoints || [];
        const errorTiers = modelData.errorTiers || [];

        // 1. Scatter Plot Prediksi vs Aktual
        const elScatter = document.getElementById('chartActualVsPred');
        if (elScatter && scatterPoints && scatterPoints.length > 0) {
            const ctxScatter = elScatter.getContext('2d');
            
            const maxVal = Math.max(...scatterPoints.map(p => Math.max(p.x, p.y)), 1000);
            const linePoints = [
                { x: 10, y: 10 },
                { x: Math.min(maxVal, 1500), y: Math.min(maxVal, 1500) }
            ];

            new Chart(ctxScatter, {
                type: 'scatter',
                data: {
                    datasets: [
                        {
                            label: 'Sampel Data Uji',
                            data: scatterPoints,
                            backgroundColor: 'rgba(0, 229, 255, 0.65)',
                            borderColor: '#00E5FF',
                            pointRadius: 3.5,
                            pointHoverRadius: 6,
                        },
                        {
                            label: 'Ideal (y = x)',
                            data: linePoints,
                            type: 'line',
                            borderColor: '#EF4444',
                            borderWidth: 1.5,
                            borderDash: [5, 5],
                            pointRadius: 0,
                            fill: false
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: { color: '#9BA8C7', font: { family: 'JetBrains Mono' } }
                        },
                        tooltip: {
                            callbacks: {
                                label: function (ctx) {
                                    if (ctx.dataset.type === 'line') return 'Garis Ideal (y = x)';
                                    const raw = ctx.raw;
                                    const diff = (raw.y - raw.x).toFixed(2);
                                    const sign = diff >= 0 ? '+' : '';
                                    return [
                                        `Aktual: $${raw.x}`,
                                        `Prediksi: $${raw.y} (${sign}$${diff})`,
                                        `${raw.cap}GB ${raw.gen} - ${raw.brand}`
                                    ];
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            type: 'linear',
                            title: { display: true, text: 'Harga Aktual USD' },
                            ticks: { callback: (v) => '$' + v },
                            grid: { color: 'rgba(23, 35, 59, 0.8)' }
                        },
                        y: {
                            type: 'linear',
                            title: { display: true, text: 'Harga Prediksi USD' },
                            ticks: { callback: (v) => '$' + v },
                            grid: { color: 'rgba(23, 35, 59, 0.8)' }
                        }
                    }
                }
            });
        }

        // 2. Distribusi Error (APE Tiers)
        const elError = document.getElementById('chartErrorDist');
        if (elError && errorTiers && errorTiers.labels) {
            const ctxError = elError.getContext('2d');
            new Chart(ctxError, {
                type: 'bar',
                data: {
                    labels: errorTiers.labels,
                    datasets: [{
                        label: 'Jumlah Sampel Uji',
                        data: errorTiers.counts,
                        backgroundColor: [
                            'rgba(34, 197, 94, 0.85)',
                            'rgba(0, 229, 255, 0.85)',
                            'rgba(52, 120, 255, 0.85)',
                            'rgba(168, 85, 247, 0.85)',
                            'rgba(245, 158, 11, 0.85)'
                        ],
                        borderColor: [
                            '#22C55E',
                            '#00E5FF',
                            '#3478FF',
                            '#A855F7',
                            '#F59E0B'
                        ],
                        borderWidth: 1,
                        borderRadius: 6,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => ` ${ctx.parsed.y} sampel (${Math.round(ctx.parsed.y / 540 * 100)}%)`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(23, 35, 59, 0.8)' },
                            ticks: { callback: (v) => v + ' sampel' },
                            title: { display: true, text: 'Jumlah Sampel Data Uji' }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // 3. Feature Importance
        const elImp = document.getElementById('chartImportance');
        if (elImp && rawImportances) {
            const labelMap = {
                'num__capacity_gb': 'Kapasitas (GB)',
                'num__bus_speed_mhz': 'Kecepatan Bus (MHz)',
                'cat__condition_group_Bekas': 'Kondisi: Bekas',
                'cat__ram_generation_DDR4': 'Generasi: DDR4',
                'cat__condition_group_Baru': 'Kondisi: Baru',
                'cat__form_factor_Server (RDIMM)': 'Tipe: Server (RDIMM)',
                'cat__brand_group_Lainnya': 'Merek: Lainnya',
                'cat__condition_group_Open box': 'Kondisi: Open box',
                'cat__ram_generation_DDR5': 'Generasi: DDR5',
                'cat__form_factor_Laptop (SODIMM)': 'Tipe: Laptop (SODIMM)',
                'num__is_ecc': 'Dukungan ECC',
                'cat__form_factor_Desktop (UDIMM)': 'Tipe: Desktop (UDIMM)',
                'cat__brand_group_Crucial': 'Merek: Crucial',
                'cat__brand_group_Generik': 'Merek: Generik',
                'cat__brand_group_Samsung': 'Merek: Samsung'
            };

            const keys = Object.keys(rawImportances);
            const labels = keys.map(k => labelMap[k] || k);
            const values = Object.values(rawImportances).map(v => (v * 100).toFixed(2));

            const ctxImp = elImp.getContext('2d');
            new Chart(ctxImp, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Pengaruh Relatif (%)',
                        data: values,
                        backgroundColor: values.map((v, i) => i === 0 ? 'rgba(0, 229, 255, 0.9)' : (i === 1 ? 'rgba(52, 120, 255, 0.85)' : 'rgba(168, 85, 247, 0.75)')),
                        borderColor: values.map((v, i) => i === 0 ? '#00E5FF' : (i === 1 ? '#3478FF' : '#A855F7')),
                        borderWidth: 1,
                        borderRadius: 4,
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => ` ${ctx.parsed.x}% tingkat pengaruh`
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: { color: 'rgba(23, 35, 59, 0.8)' },
                            ticks: { callback: (v) => v + '%' },
                            title: { display: true, text: 'Persentase Pengaruh Gini (%)' }
                        },
                        y: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
