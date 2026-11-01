@extends('layouts.app')

@section('content')
<div class="py-10 lg:py-16 relative overflow-hidden">
    <!-- Ambient Glows -->
    <div class="absolute top-20 right-10 w-96 h-96 bg-brand-teal/10 rounded-full blur-3xl pointer-events-none -z-10"></div>
    <div class="absolute bottom-20 left-10 w-96 h-96 bg-brand-cyan/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <!-- Page Header -->
        <div class="border-b border-brand-border/80 pb-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-brand-teal/10 text-brand-teal border border-brand-teal/20">
                    <span class="w-2 h-2 rounded-full bg-brand-cyan animate-pulse"></span>
                    <span>Empirical Validation & Benchmark</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-brand-dark mt-3 tracking-tight">Performa & Evaluasi Model Machine Learning</h1>
                <p class="text-brand-muted text-base sm:text-lg mt-3 max-w-3xl leading-relaxed">
                    Evaluasi komparatif 5 pendekatan algoritma regresi pada 20% data uji independen (540 sampel). Seluruh angka mencerminkan hasil evaluasi aktual tanpa fabrikasi.
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <span class="px-3.5 py-1.5 rounded-full text-xs font-mono font-semibold bg-white border border-brand-border text-brand-dark shadow-sm">
                    Test Set: 540 Observasi
                </span>
            </div>
        </div>

        <!-- Highlight Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-gradient-to-br from-brand-dark to-[#093538] text-white p-6 rounded-3xl border border-brand-teal/40 shadow-card flex flex-col justify-between relative overflow-hidden">
                <div class="tech-grid-dark absolute inset-0 opacity-15 pointer-events-none"></div>
                <div class="relative z-10">
                    <span class="text-xs font-mono font-bold uppercase tracking-wider text-brand-cyan flex items-center justify-between">
                        <span>Median APE</span>
                        <span class="text-[10px] bg-brand-cyan/20 text-brand-cyan px-1.5 py-0.5 rounded">PRIMARY</span>
                    </span>
                    <span class="block text-3xl sm:text-4xl font-black text-white mt-3 font-mono drop-shadow">9.096%</span>
                </div>
                <span class="relative z-10 block text-xs text-brand-cyan mt-3 pt-2 border-t border-white/10">Error persentase tengah Random Forest</span>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-brand-border/80 shadow-soft hover:border-brand-teal/40 transition-all flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-bold uppercase tracking-wider text-brand-muted flex items-center justify-between">
                        <span>MAE (USD)</span>
                        <span class="text-[10px] text-slate-400">ERROR</span>
                    </span>
                    <span class="block text-3xl sm:text-4xl font-extrabold text-brand-dark mt-3 font-mono">$53.286</span>
                </div>
                <span class="block text-xs text-brand-muted mt-3 pt-2 border-t border-brand-border/60">Mean Absolute Error pada data uji</span>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-brand-border/80 shadow-soft hover:border-brand-teal/40 transition-all flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-bold uppercase tracking-wider text-brand-muted flex items-center justify-between">
                        <span>R² (Skala Log)</span>
                        <span class="text-[10px] text-emerald-600 font-bold">FIT</span>
                    </span>
                    <span class="block text-3xl sm:text-4xl font-extrabold text-brand-teal mt-3 font-mono">0.897</span>
                </div>
                <span class="block text-xs text-brand-muted mt-3 pt-2 border-t border-brand-border/60">Kesesuaian pola harga wajar (~90%)</span>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-brand-border/80 shadow-soft hover:border-brand-teal/40 transition-all flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-bold uppercase tracking-wider text-brand-muted flex items-center justify-between">
                        <span>Ensemble Trees</span>
                        <span class="text-[10px] text-slate-400">FOREST</span>
                    </span>
                    <span class="block text-3xl sm:text-4xl font-extrabold text-brand-dark mt-3 font-mono">300 Trees</span>
                </div>
                <span class="block text-xs text-brand-muted mt-3 pt-2 border-t border-brand-border/60">min_samples_leaf = 2</span>
            </div>
        </div>

        <!-- Evaluation Comparison Table -->
        <div class="bg-white rounded-3xl border border-brand-border/80 shadow-soft p-6 sm:p-10 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-brand-border pb-4">
                <div>
                    <h3 class="text-xl font-extrabold text-brand-dark">Tabel Komparasi Model pada Data Uji (Test Set 20%)</h3>
                    <p class="text-xs text-brand-muted mt-0.5">Metrik dievaluasi pada 540 sampel independen dalam mata uang USD dan skala logaritmik.</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-mono font-bold bg-brand-bg border border-brand-border text-brand-dark self-start sm:self-center">
                    540 Sampel Uji
                </span>
            </div>

            <div class="overflow-x-auto pt-2">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-brand-border text-brand-muted uppercase text-[11px] font-bold">
                            <th class="py-3.5 px-4">Nama Model</th>
                            <th class="py-3.5 px-4 font-semibold">MAE (USD) ↓</th>
                            <th class="py-3.5 px-4 font-semibold">MSE (USD²) ↓</th>
                            <th class="py-3.5 px-4 font-semibold">RMSE (USD) ↓</th>
                            <th class="py-3.5 px-4 font-semibold">R² (USD) ↑</th>
                            <th class="py-3.5 px-4 font-semibold">R² (log) ↑</th>
                            <th class="py-3.5 px-4 font-bold text-brand-teal">Median APE (%) ↓</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border">
                        <tr class="text-brand-muted hover:bg-brand-bg/40 transition-colors">
                            <td class="py-3.5 px-4 font-medium">Baseline (Median per Generasi)</td>
                            <td class="py-3.5 px-4 font-mono">$115.749</td>
                            <td class="py-3.5 px-4 font-mono">105,005.8</td>
                            <td class="py-3.5 px-4 font-mono">$324.046</td>
                            <td class="py-3.5 px-4 font-mono">0.103</td>
                            <td class="py-3.5 px-4 font-mono">0.529</td>
                            <td class="py-3.5 px-4 font-mono">43.779%</td>
                        </tr>
                        <tr class="text-brand-muted hover:bg-brand-bg/40 transition-colors">
                            <td class="py-3.5 px-4 font-medium">Regresi Linear (Ridge)</td>
                            <td class="py-3.5 px-4 font-mono">$55.068</td>
                            <td class="py-3.5 px-4 font-mono">23,136.5</td>
                            <td class="py-3.5 px-4 font-mono font-semibold text-brand-dark">$152.107</td>
                            <td class="py-3.5 px-4 font-mono font-semibold text-brand-dark">0.802</td>
                            <td class="py-3.5 px-4 font-mono">0.898</td>
                            <td class="py-3.5 px-4 font-mono">12.766%</td>
                        </tr>
                        <tr class="text-brand-muted hover:bg-brand-bg/40 transition-colors">
                            <td class="py-3.5 px-4 font-medium">Decision Tree</td>
                            <td class="py-3.5 px-4 font-mono">$60.128</td>
                            <td class="py-3.5 px-4 font-mono">60,111.3</td>
                            <td class="py-3.5 px-4 font-mono">$245.176</td>
                            <td class="py-3.5 px-4 font-mono">0.487</td>
                            <td class="py-3.5 px-4 font-mono">0.890</td>
                            <td class="py-3.5 px-4 font-mono">10.043%</td>
                        </tr>
                        <tr class="bg-brand-teal/10 font-semibold text-brand-dark border-l-4 border-l-brand-teal">
                            <td class="py-4 px-4 flex items-center gap-2">
                                <span class="font-extrabold text-brand-dark">Random Forest Regressor</span>
                                <span class="px-2 py-0.5 rounded text-[10px] bg-brand-teal text-white font-extrabold tracking-wider uppercase">Model Terpilih</span>
                            </td>
                            <td class="py-4 px-4 font-mono font-extrabold text-brand-dark">$53.286</td>
                            <td class="py-4 px-4 font-mono text-brand-dark">64,503.8</td>
                            <td class="py-4 px-4 font-mono text-brand-dark">$253.976</td>
                            <td class="py-4 px-4 font-mono text-brand-dark">0.449</td>
                            <td class="py-4 px-4 font-mono font-bold text-brand-teal">0.897</td>
                            <td class="py-4 px-4 font-mono font-black text-brand-teal text-base">9.096%</td>
                        </tr>
                        <tr class="text-brand-muted hover:bg-brand-bg/40 transition-colors">
                            <td class="py-3.5 px-4 font-medium">Gradient Boosting (Hist)</td>
                            <td class="py-3.5 px-4 font-mono">$52.774</td>
                            <td class="py-3.5 px-4 font-mono">59,883.0</td>
                            <td class="py-3.5 px-4 font-mono">$244.710</td>
                            <td class="py-3.5 px-4 font-mono">0.489</td>
                            <td class="py-3.5 px-4 font-mono">0.907</td>
                            <td class="py-3.5 px-4 font-mono">8.893%</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Metric Explanation & Insights -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white rounded-3xl border border-brand-border/80 shadow-soft p-6 sm:p-8 space-y-3">
                <h4 class="text-base font-extrabold text-brand-dark">Mengapa R² (USD) Rendah tetapi R² (Log) Tinggi?</h4>
                <p class="text-xs text-brand-muted leading-relaxed">
                    Metrik $R^2$ linier sangat sensitif terhadap kuadrat selisih (*squared residuals*) pada titik ekstrem. Di dalam dataset terdapat beberapa kit memori server berkisar antara \$1.000 hingga \$6.000. Kesalahan prediksi beberapa ratus dolar pada kit ekstrim ini memberikan penalti kuadratik yang besar pada $R^2$ linier.
                </p>
                <p class="text-xs text-brand-muted leading-relaxed">
                    Pada skala logaritmik, proporsi kesalahan relatif dinormalisasi ($R^2 = 0.897$). Hal ini dibuktikan oleh <strong>Median APE sebesar 9.096%</strong>, yang membuktikan bahwa untuk 50% listing RAM di pasar konsumen, deviasi prediksi model berada di bawah 9,1% dari harga aktual.
                </p>
            </div>

            <div class="bg-white rounded-3xl border border-brand-border/80 shadow-soft p-6 sm:p-8 space-y-3">
                <h4 class="text-base font-extrabold text-brand-dark">Keunggulan Random Forest untuk Estimasi Ketidakpastian</h4>
                <p class="text-xs text-brand-muted leading-relaxed">
                    Meskipun Gradient Boosting memiliki MAE yang sedikit lebih rendah (\$52.77 vs \$53.29), <strong>Random Forest dipilih</strong> karena arsitektur *bagging* ensemble 300 pohon keputusan memungkinkan penghitungan variansi inferensi secara langsung.
                </p>
                <p class="text-xs text-brand-muted leading-relaxed">
                    Sistem dapat mengekstrak <strong>persentil ke-10 (P10)</strong> dan <strong>persentil ke-90 (P90)</strong> dari 300 pohon untuk menghadirkan interval batas bawah dan batas atas yang transparan kepada pengguna.
                </p>
            </div>
        </div>

        <!-- Interactive Visualizations Grid: Scatter & Error Distribution -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Actual vs Predicted Scatter Plot -->
            <div class="bg-white rounded-3xl border border-brand-border/80 shadow-soft p-6 sm:p-8 space-y-4">
                <div class="flex items-center justify-between border-b border-brand-border pb-4">
                    <div>
                        <h3 class="text-base font-extrabold text-brand-dark">Grafik Prediksi vs Aktual (Scatter Plot)</h3>
                        <p class="text-xs text-brand-muted mt-0.5">Korelasi harga aktual vs estimasi Random Forest pada 20% data uji</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-brand-teal/10 text-brand-teal">
                        Scatter Plot
                    </span>
                </div>
                <div class="relative h-80">
                    <canvas id="chartActualVsPred"></canvas>
                </div>
                <p class="text-xs text-brand-muted leading-relaxed bg-brand-bg/60 p-3 rounded-xl border border-brand-border/60">
                    Garis merah putus-putus mewakili kesesuaian sempurna ($y = x$). Kerapatan titik di sekitar garis membuktikan keandalan model pada rentang harga normal.
                </p>
            </div>

            <!-- Prediction Error Distribution (APE Tiers) -->
            <div class="bg-white rounded-3xl border border-brand-border/80 shadow-soft p-6 sm:p-8 space-y-4">
                <div class="flex items-center justify-between border-b border-brand-border pb-4">
                    <div>
                        <h3 class="text-base font-extrabold text-brand-dark">Distribusi Kesalahan Relatif (APE Tiers)</h3>
                        <p class="text-xs text-brand-muted mt-0.5">Proporsi sampel uji berdasarkan persentase galat prediksi</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-brand-teal/10 text-brand-teal">
                        Bar Chart
                    </span>
                </div>
                <div class="relative h-80">
                    <canvas id="chartErrorDist"></canvas>
                </div>
                <p class="text-xs text-brand-muted leading-relaxed bg-brand-bg/60 p-3 rounded-xl border border-brand-border/60">
                    Lebih dari <strong>61%</strong> sampel uji memiliki deviasi kesalahan di bawah 10%, membuktikan konsistensi prediksi model Random Forest.
                </p>
            </div>
        </div>

        <!-- Feature Importance Chart (Interactive Chart.js) -->
        <div class="bg-white rounded-3xl border border-brand-border/80 shadow-soft p-6 sm:p-8 space-y-6">
            <div class="flex items-center justify-between border-b border-brand-border pb-4">
                <div>
                    <h3 class="text-lg font-extrabold text-brand-dark">Tingkat Pengaruh Fitur (Top 15 Feature Importances)</h3>
                    <p class="text-xs text-brand-muted mt-0.5">Dihitung dari bobot reduksi impuritas Gini pada 300 pohon Random Forest.</p>
                </div>
                <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-brand-teal/10 text-brand-teal">
                    Random Forest Weights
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
     * Visualisasi Evaluasi Performa Model Machine Learning (Chart.js).
     * Mengevaluasi model Random Forest pada 20% data uji independen (540 sampel).
     */
    document.addEventListener('DOMContentLoaded', function () {
        // Data hasil evaluasi yang dikirimkan oleh DataService melalui PageController
        const rawJsonEl = document.getElementById('model-eval-json');
        const modelData = rawJsonEl ? JSON.parse(rawJsonEl.textContent || '{}') : {};
        const rawImportances = modelData.importances || [];
        const scatterPoints = modelData.scatterPoints || [];
        const errorTiers = modelData.errorTiers || [];

        // =========================================================================
        // Grafik 1: Scatter Plot Prediksi vs Aktual pada Data Uji (540 Titik)
        // Menampilkan kesesuaian harga aktual ($x) dengan estimasi Random Forest ($y).
        // Garis putus-putus merah merepresentasikan garis identitas sempurna (y = x).
        // =========================================================================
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
                            backgroundColor: 'rgba(37, 125, 125, 0.7)',
                            borderColor: '#257D7D',
                            pointRadius: 4,
                            pointHoverRadius: 6,
                        },
                        {
                            label: 'Ideal (y = x)',
                            data: linePoints,
                            type: 'line',
                            borderColor: '#EF4444',
                            borderWidth: 2,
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
                        tooltip: {
                            backgroundColor: '#062A2C',
                            padding: 12,
                            cornerRadius: 8,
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
                            grid: { color: 'rgba(0,0,0,0.05)' }
                        },
                        y: {
                            type: 'linear',
                            title: { display: true, text: 'Harga Prediksi USD' },
                            ticks: { callback: (v) => '$' + v },
                            grid: { color: 'rgba(0,0,0,0.05)' }
                        }
                    }
                }
            });
        }

        // =========================================================================
        // Grafik 2: Distribusi Tingkat Galat Kesalahan Relatif (APE Tiers)
        // Membagi 540 sampel uji ke dalam tingkatan deviasi persentase kesalahan:
        // < 5% (Sangat Akurat), 5-10% (Akurat), 10-20% (Wajar), dst.
        // =========================================================================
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
                        backgroundColor: ['#059669', '#10B981', '#257D7D', '#64748B', '#F59E0B'],
                        borderRadius: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#062A2C',
                            padding: 12,
                            cornerRadius: 8,
                            callbacks: {
                                label: (ctx) => ` ${ctx.parsed.y} sampel (${Math.round(ctx.parsed.y / 540 * 100)}%)`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.05)' },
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

        // =========================================================================
        // Grafik 3: Tingkat Pengaruh Fitur (Top 15 Feature Importances)
        // Menampilkan kontribusi reduksi impuritas Gini dari 15 fitur paling berpengaruh
        // pada 300 pohon keputusan Random Forest.
        // =========================================================================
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
                        backgroundColor: values.map((v, i) => i === 0 ? '#062A2C' : (i === 1 ? '#257D7D' : '#64748B')),
                        borderRadius: 6,
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#062A2C',
                            padding: 12,
                            cornerRadius: 8,
                            callbacks: {
                                label: (ctx) => ` ${ctx.parsed.x}% tingkat pengaruh`
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.05)' },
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
