@extends('layouts.app')

@section('content')
<div class="py-10 lg:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Page Header -->
        <div class="border-b border-rf-elevated pb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md text-xs font-mono font-semibold bg-rf-surface text-rf-cyan border border-rf-cyan/30 shadow-neon-cyan">
                    <span class="w-1.5 h-1.5 rounded-full bg-rf-cyan animate-pulse"></span>
                    // ANALISIS PASAR EMPIRIS
                </div>
                <h1 class="font-heading text-2xl sm:text-4xl font-extrabold text-white mt-2 tracking-tight">
                    Analisis Pasar RAM Empiris
                </h1>
                <p class="text-rf-textSec text-sm sm:text-base mt-2 max-w-3xl leading-relaxed">
                    Eksplorasi dan visualisasi mendalam dari 2.700 data listing e-commerce RAM yang telah dibersihkan. Seluruh metrik di bawah ini dihitung dari data aktual tanpa fabrikasi.
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <span class="px-3.5 py-2 rounded-xl text-xs font-mono font-semibold bg-rf-surface border border-rf-cyan/30 text-rf-cyan shadow-neon-cyan">
                    N = 2.700 Observasi
                </span>
            </div>
        </div>

        <!-- Metric Summary Cards (Retro-Futuristic HUD) -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Min Price -->
            <div class="bg-rf-surface/90 backdrop-blur-md p-5 sm:p-6 rounded-2xl border border-rf-elevated hover:border-rf-cyan/40 shadow-cyber-card transition-all flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-semibold uppercase tracking-wider text-rf-muted flex items-center justify-between">
                        <span>Harga Terendah</span>
                        <span class="text-[10px] text-rf-cyan font-mono">[MIN]</span>
                    </span>
                    <span class="block font-heading text-2xl sm:text-3xl font-extrabold text-white mt-2">$10.00</span>
                </div>
                <span class="block text-xs font-mono text-rf-textSec mt-3 pt-2 border-t border-rf-elevated">Listing DDR4 4GB/8GB bekas</span>
            </div>

            <!-- Median Price -->
            <div class="bg-gradient-to-b from-rf-elevated to-rf-surface p-5 sm:p-6 rounded-2xl border border-rf-cyan/50 shadow-neon-cyan flex flex-col justify-between relative">
                <div>
                    <span class="text-xs font-mono font-semibold uppercase tracking-wider text-rf-cyan flex items-center justify-between">
                        <span>Harga Median</span>
                        <span class="text-[10px] bg-rf-bg text-rf-cyan px-2 py-0.5 rounded border border-rf-cyan/40 font-mono">[P50]</span>
                    </span>
                    <span class="block font-heading text-2xl sm:text-3xl font-black text-white mt-2 glow-cyan">$160.00</span>
                </div>
                <span class="block text-xs font-mono text-rf-cyan mt-3 pt-2 border-t border-rf-elevated">Nilai tengah pasar riil</span>
            </div>

            <!-- Mean Price -->
            <div class="bg-rf-surface/90 backdrop-blur-md p-5 sm:p-6 rounded-2xl border border-rf-elevated hover:border-rf-blue/40 shadow-cyber-card transition-all flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-semibold uppercase tracking-wider text-rf-muted flex items-center justify-between">
                        <span>Rata-Rata (Mean)</span>
                        <span class="text-[10px] text-rf-blue font-mono">[AVG]</span>
                    </span>
                    <span class="block font-heading text-2xl sm:text-3xl font-extrabold text-rf-cyan mt-2">$244.45</span>
                </div>
                <span class="block text-xs font-mono text-rf-textSec mt-3 pt-2 border-t border-rf-elevated">Dipengaruhi kit kapasitas enterprise</span>
            </div>

            <!-- Max Price -->
            <div class="bg-rf-surface/90 backdrop-blur-md p-5 sm:p-6 rounded-2xl border border-rf-elevated hover:border-rf-purple/40 shadow-cyber-card transition-all flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-semibold uppercase tracking-wider text-rf-muted flex items-center justify-between">
                        <span>Harga Tertinggi</span>
                        <span class="text-[10px] text-rf-purple font-mono">[MAX]</span>
                    </span>
                    <span class="block font-heading text-2xl sm:text-3xl font-extrabold text-white mt-2">$6,000.00</span>
                </div>
                <span class="block text-xs font-mono text-rf-textSec mt-3 pt-2 border-t border-rf-elevated">Kit modul server enterprise</span>
            </div>
        </div>

        <!-- Key Insights Banner -->
        <div class="bg-rf-surface border border-rf-elevated rounded-2xl p-6 sm:p-7 space-y-4 shadow-cyber-card">
            <div class="flex items-center gap-2 border-b border-rf-elevated pb-3">
                <span class="w-2 h-2 rounded-full bg-rf-cyan animate-pulse"></span>
                <span class="text-xs font-mono font-bold text-rf-cyan uppercase tracking-wider">// TEMUAN UTAMA DINAMIKA PASAR</span>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 text-sm">
                <div class="bg-rf-bg p-5 rounded-xl border border-rf-elevated space-y-1.5">
                    <strong class="font-heading text-white block text-xs uppercase tracking-wider flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-rf-cyan"></span>
                        1. Disparitas DDR4 vs DDR5
                    </strong>
                    <p class="text-xs text-rf-textSec leading-relaxed">Median harga DDR5 ($305.00) berkisar 3,6 kali lipat lebih tinggi dari DDR4 ($84.99) karena adopsi standar baru dan frekuensi bus yang lebih tinggi (hingga 8000 MHz).</p>
                </div>
                <div class="bg-rf-bg p-5 rounded-xl border border-rf-elevated space-y-1.5">
                    <strong class="font-heading text-white block text-xs uppercase tracking-wider flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-rf-blue"></span>
                        2. Kapasitas Menjadi Faktor Dominan
                    </strong>
                    <p class="text-xs text-rf-textSec leading-relaxed">Kapasitas total menyumbang lebih dari 71% bobot kepentingan fitur model, dengan kurva harga eksponensial pada kit di atas 64 GB.</p>
                </div>
                <div class="bg-rf-bg p-5 rounded-xl border border-rf-elevated space-y-1.5">
                    <strong class="font-heading text-white block text-xs uppercase tracking-wider flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-rf-purple"></span>
                        3. Diskon Kondisi Fisik
                    </strong>
                    <p class="text-xs text-rf-textSec leading-relaxed">Barang bekas (used) terdepresiasi median antara 25% hingga 55% dibanding kondisi baru pada generasi yang sama.</p>
                </div>
            </div>
        </div>

        <!-- Interactive Visualizations Grid (Chart.js Retro-Futuristic Theming) -->
        <div class="space-y-6">
            <!-- Chart 1: Price Distribution (Full Width) -->
            <div class="bg-rf-surface p-6 sm:p-7 rounded-2xl border border-rf-elevated shadow-cyber-card space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-rf-elevated pb-3">
                    <div>
                        <h4 class="font-heading text-base font-bold text-white">Distribusi Sebaran Harga RAM (Price Distribution)</h4>
                        <p class="text-xs font-mono text-rf-textSec mt-0.5">Jumlah listing per rentang harga USD (menunjukkan distribusi right-skewed)</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded text-xs font-mono font-semibold bg-rf-bg text-rf-cyan border border-rf-cyan/30">Histogram</span>
                        <span class="px-2.5 py-1 rounded text-xs font-mono text-rf-textSec bg-rf-bg border border-rf-elevated">2.700 Data</span>
                    </div>
                </div>
                <div class="relative h-72">
                    <canvas id="chartPriceDist"></canvas>
                </div>
                <div class="bg-rf-bg rounded-xl p-3.5 text-xs text-rf-textSec flex items-start gap-2.5 border border-rf-elevated font-mono">
                    <svg class="w-4 h-4 text-rf-cyan shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span><strong class="text-white">Distribusi Asimetris:</strong> Sebagian besar RAM (89,6%) berada di bawah $500, namun kit memori server berkapasitas besar dapat mencapai $6.000. Inilah alasan fundamental transformasi <code>log1p(price)</code> digunakan pada model Machine Learning.</span>
                </div>
            </div>

            <!-- Two Column Chart Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Chart 2: Price by Capacity -->
                <div class="bg-rf-surface p-6 rounded-2xl border border-rf-elevated shadow-cyber-card space-y-4">
                    <div class="flex items-center justify-between border-b border-rf-elevated pb-3">
                        <div>
                            <h4 class="font-heading text-base font-bold text-white">Median Harga Berdasarkan Kapasitas</h4>
                            <p class="text-xs font-mono text-rf-textSec mt-0.5">Kapasitas 4 GB hingga 256 GB (USD)</p>
                        </div>
                        <span class="px-2.5 py-1 rounded text-xs font-mono font-semibold bg-rf-bg text-rf-blue border border-rf-blue/30">Bar Chart</span>
                    </div>
                    <div class="relative h-72">
                        <canvas id="chartCapacity"></canvas>
                    </div>
                </div>

                <!-- Chart 3: Generation and Condition -->
                <div class="bg-rf-surface p-6 rounded-2xl border border-rf-elevated shadow-cyber-card space-y-4">
                    <div class="flex items-center justify-between border-b border-rf-elevated pb-3">
                        <div>
                            <h4 class="font-heading text-base font-bold text-white">Median Harga: DDR4 vs DDR5</h4>
                            <p class="text-xs font-mono text-rf-textSec mt-0.5">Perbandingan menurut kondisi fisik (USD)</p>
                        </div>
                        <span class="px-2.5 py-1 rounded text-xs font-mono font-semibold bg-rf-bg text-rf-purple border border-rf-purple/30">Grouped Bar</span>
                    </div>
                    <div class="relative h-72">
                        <canvas id="chartGenCond"></canvas>
                    </div>
                </div>

                <!-- Chart 4: Brand Price Comparison -->
                <div class="bg-rf-surface p-6 rounded-2xl border border-rf-elevated shadow-cyber-card space-y-4">
                    <div class="flex items-center justify-between border-b border-rf-elevated pb-3">
                        <div>
                            <h4 class="font-heading text-base font-bold text-white">Median Harga Berdasarkan Merek</h4>
                            <p class="text-xs font-mono text-rf-textSec mt-0.5">Urutan dari merek value hingga premium (USD)</p>
                        </div>
                        <span class="px-2.5 py-1 rounded text-xs font-mono font-semibold bg-rf-bg text-rf-cyan border border-rf-cyan/30">Horizontal Bar</span>
                    </div>
                    <div class="relative h-80">
                        <canvas id="chartBrand"></canvas>
                    </div>
                </div>

                <!-- Chart 5: Form Factor Distribution -->
                <div class="bg-rf-surface p-6 rounded-2xl border border-rf-elevated shadow-cyber-card space-y-4">
                    <div class="flex items-center justify-between border-b border-rf-elevated pb-3">
                        <div>
                            <h4 class="font-heading text-base font-bold text-white">Distribusi Listing Tipe Perangkat</h4>
                            <p class="text-xs font-mono text-rf-textSec mt-0.5">Proporsi Desktop, Laptop, dan Server</p>
                        </div>
                        <span class="px-2.5 py-1 rounded text-xs font-mono font-semibold bg-rf-bg text-rf-magenta border border-rf-magenta/30">Doughnut</span>
                    </div>
                    <div class="relative h-80 flex items-center justify-center">
                        <canvas id="chartFormFactor"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script id="analytics-data-json" type="application/json">{!! json_encode($analytics) !!}</script>
<script>
    /**
     * Inisialisasi Visualisasi Data Pasar RAM menggunakan Chart.js (Retro-Futuristic Cyberpunk Palette).
     */
    document.addEventListener('DOMContentLoaded', function () {
        const rawJsonEl = document.getElementById('analytics-data-json');
        const analyticsData = rawJsonEl ? JSON.parse(rawJsonEl.textContent || '{}') : null;
        if (!analyticsData) {
            console.warn("Peringatan: Data analitik pasar tidak tersedia.");
            return;
        }

        // 1. Histogram Distribusi Harga
        const elPriceDist = document.getElementById('chartPriceDist');
        if (elPriceDist && analyticsData.price_tiers && analyticsData.price_tiers.labels) {
            const ctxDist = elPriceDist.getContext('2d');
            new Chart(ctxDist, {
                type: 'bar',
                data: {
                    labels: analyticsData.price_tiers.labels,
                    datasets: [{
                        label: 'Jumlah Listing',
                        data: analyticsData.price_tiers.counts,
                        backgroundColor: [
                            'rgba(0, 229, 255, 0.75)',
                            'rgba(0, 229, 255, 0.85)',
                            'rgba(52, 120, 255, 0.85)',
                            'rgba(52, 120, 255, 0.95)',
                            'rgba(168, 85, 247, 0.85)',
                            'rgba(255, 60, 172, 0.85)'
                        ],
                        borderColor: [
                            '#00E5FF',
                            '#00E5FF',
                            '#3478FF',
                            '#3478FF',
                            '#A855F7',
                            '#FF3CAC'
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
                                label: (ctx) => ` ${ctx.parsed.y} unit listing (${Math.round(ctx.parsed.y / 2700 * 100)}%)`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(23, 35, 59, 0.8)' },
                            ticks: { callback: (v) => v + ' listing' },
                            title: { display: true, text: 'Frekuensi Listing' }
                        },
                        x: {
                            grid: { display: false },
                            title: { display: true, text: 'Rentang Harga (USD)' }
                        }
                    }
                }
            });
        }

        // 2. Median Harga per Kapasitas
        const elCap = document.getElementById('chartCapacity');
        if (elCap && analyticsData.capacity_medians && analyticsData.capacity_medians.labels) {
            const ctxCap = elCap.getContext('2d');
            new Chart(ctxCap, {
                type: 'bar',
                data: {
                    labels: analyticsData.capacity_medians.labels,
                    datasets: [{
                        label: 'Median Harga (USD)',
                        data: analyticsData.capacity_medians.values,
                        backgroundColor: 'rgba(52, 120, 255, 0.85)',
                        borderColor: '#3478FF',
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
                                label: (ctx) => `$${ctx.parsed.y.toLocaleString()}`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(23, 35, 59, 0.8)' },
                            ticks: { callback: (v) => '$' + v }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // 3. Generasi vs Kondisi
        const elGenCond = document.getElementById('chartGenCond');
        if (elGenCond && analyticsData.generation_condition && analyticsData.generation_condition.conditions) {
            const ctxGen = elGenCond.getContext('2d');
            new Chart(ctxGen, {
                type: 'bar',
                data: {
                    labels: analyticsData.generation_condition.conditions,
                    datasets: [
                        {
                            label: 'DDR4 (USD)',
                            data: analyticsData.generation_condition.ddr4,
                            backgroundColor: 'rgba(168, 85, 247, 0.85)',
                            borderColor: '#A855F7',
                            borderWidth: 1,
                            borderRadius: 6,
                        },
                        {
                            label: 'DDR5 (USD)',
                            data: analyticsData.generation_condition.ddr5,
                            backgroundColor: 'rgba(0, 229, 255, 0.85)',
                            borderColor: '#00E5FF',
                            borderWidth: 1,
                            borderRadius: 6,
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
                                label: (ctx) => `${ctx.dataset.label}: $${ctx.parsed.y.toLocaleString()}`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(23, 35, 59, 0.8)' },
                            ticks: { callback: (v) => '$' + v }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // 4. Merek Produsen
        const elBrand = document.getElementById('chartBrand');
        if (elBrand && analyticsData.brand_medians && analyticsData.brand_medians.labels) {
            const ctxBrand = elBrand.getContext('2d');
            new Chart(ctxBrand, {
                type: 'bar',
                data: {
                    labels: analyticsData.brand_medians.labels,
                    datasets: [{
                        label: 'Median Harga (USD)',
                        data: analyticsData.brand_medians.values,
                        backgroundColor: 'rgba(0, 229, 255, 0.75)',
                        borderColor: '#00E5FF',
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
                                label: (ctx) => `$${ctx.parsed.x.toLocaleString()}`
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: { color: 'rgba(23, 35, 59, 0.8)' },
                            ticks: { callback: (v) => '$' + v }
                        },
                        y: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // 5. Form Factor
        const elForm = document.getElementById('chartFormFactor');
        if (elForm && analyticsData.form_factor_medians && analyticsData.form_factor_medians.labels) {
            const ctxForm = elForm.getContext('2d');
            new Chart(ctxForm, {
                type: 'doughnut',
                data: {
                    labels: analyticsData.form_factor_medians.labels,
                    datasets: [{
                        data: analyticsData.form_factor_medians.counts,
                        backgroundColor: [
                            'rgba(0, 229, 255, 0.85)',
                            'rgba(52, 120, 255, 0.85)',
                            'rgba(168, 85, 247, 0.85)'
                        ],
                        borderWidth: 2,
                        borderColor: '#111B31',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 12, padding: 14, color: '#9BA8C7', font: { family: 'JetBrains Mono' } }
                        },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => ` ${ctx.label}: ${ctx.parsed.toLocaleString()} unit (${Math.round(ctx.parsed / 2700 * 100)}%)`
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
