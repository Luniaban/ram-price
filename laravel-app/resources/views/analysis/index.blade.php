@extends('layouts.app')

@section('content')
<div class="py-12 lg:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <!-- Page Header -->
        <div class="border-b border-brand-border pb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-teal">Data Intelligence</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-brand-dark mt-2 tracking-tight">Analisis Pasar RAM Empiris</h1>
            <p class="text-brand-muted text-base sm:text-lg mt-3 leading-relaxed">
                Eksplorasi dan visualisasi mendalam dari 2.700 data listing e-commerce RAM yang telah dibersihkan. Seluruh metrik di bawah ini dihitung dari data aktual.
            </p>
        </div>

        <!-- Metric Summary Cards -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            <div class="bg-brand-surface p-6 rounded-2xl border border-brand-border shadow-soft">
                <span class="block text-xs font-bold uppercase tracking-wider text-brand-muted">Harga Terendah</span>
                <span class="block text-2xl sm:text-3xl font-extrabold text-brand-dark mt-2">$10.00</span>
                <span class="block text-xs text-brand-muted mt-1">Listing DDR4 4GB/8GB bekas</span>
            </div>
            <div class="bg-brand-surface p-6 rounded-2xl border border-brand-border shadow-soft">
                <span class="block text-xs font-bold uppercase tracking-wider text-brand-teal">Harga Median</span>
                <span class="block text-2xl sm:text-3xl font-extrabold text-brand-teal mt-2">$160.00</span>
                <span class="block text-xs text-brand-muted mt-1">Nilai tengah pasar riil</span>
            </div>
            <div class="bg-brand-surface p-6 rounded-2xl border border-brand-border shadow-soft">
                <span class="block text-xs font-bold uppercase tracking-wider text-brand-muted">Rata-Rata (Mean)</span>
                <span class="block text-2xl sm:text-3xl font-extrabold text-brand-dark mt-2">$244.45</span>
                <span class="block text-xs text-brand-muted mt-1">Dipengaruhi kit kapasitas enterprise</span>
            </div>
            <div class="bg-brand-surface p-6 rounded-2xl border border-brand-border shadow-soft">
                <span class="block text-xs font-bold uppercase tracking-wider text-brand-muted">Harga Tertinggi</span>
                <span class="block text-2xl sm:text-3xl font-extrabold text-brand-dark mt-2">$6,000.00</span>
                <span class="block text-xs text-brand-muted mt-1">Server RDIMM Multi-Module Kit</span>
            </div>
        </div>

        <!-- Key Insights Banner -->
        <div class="bg-brand-teal/5 border border-brand-teal/20 rounded-2xl p-6 sm:p-8 space-y-4">
            <h3 class="text-base font-bold text-brand-teal uppercase tracking-wider">Temuan Utama Dinamika Pasar</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
                <div class="space-y-1">
                    <strong class="text-brand-dark block font-semibold">1. Kesenjangan Harga DDR4 vs DDR5</strong>
                    <p class="text-xs text-brand-muted leading-relaxed">Median harga DDR5 ($305.00) hampir 3,6 kali lipat lebih tinggi dibandingkan DDR4 ($84.99) karena adopsi standar baru dan frekuensi bus yang jauh lebih tinggi (hingga 8000 MHz).</p>
                </div>
                <div class="space-y-1">
                    <strong class="text-brand-dark block font-semibold">2. Kapasitas Sebagai Penentu Utama</strong>
                    <p class="text-xs text-brand-muted leading-relaxed">Kapasitas menyumbang lebih dari 71% pengaruh harga model, dengan lonjakan eksponensial pada kit berkapasitas di atas 64 GB.</p>
                </div>
                <div class="space-y-1">
                    <strong class="text-brand-dark block font-semibold">3. Diskon Kondisi Barang Bekas</strong>
                    <p class="text-xs text-brand-muted leading-relaxed">Barang bekas (used) mengalami depresiasi median berkisar 25% hingga 55% dibandingkan barang baru pada generasi yang sama.</p>
                </div>
            </div>
        </div>

        <!-- Interactive Visualizations Grid (Chart.js) -->
        <div class="space-y-8">
            <!-- Chart 1: Price Distribution (Full Width) -->
            <div class="bg-brand-surface p-6 sm:p-8 rounded-2xl border border-brand-border shadow-soft space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h4 class="text-base font-bold text-brand-dark">Distribusi Sebaran Harga RAM (Price Distribution)</h4>
                        <p class="text-xs text-brand-muted">Jumlah listing per rentang harga USD (menunjukkan right-skewed distribution)</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-brand-teal/10 text-brand-teal">Histogram / Tiers</span>
                        <span class="px-2.5 py-1 rounded-md text-[11px] font-mono text-brand-muted bg-brand-bg border border-brand-border">2.700 Listing</span>
                    </div>
                </div>
                <div class="relative h-72">
                    <canvas id="chartPriceDist"></canvas>
                </div>
                <div class="bg-brand-bg rounded-xl p-3 text-xs text-brand-muted flex items-start gap-2">
                    <svg class="w-4 h-4 text-brand-teal shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span><strong>Distribusi Asimetris:</strong> Sebagian besar RAM (89,6%) berada di bawah $500, namun kit memori server berkapasitas besar dapat mencapai $6.000. Inilah alasan fundamental transformasi <code>log1p(price)</code> digunakan pada model Machine Learning.</span>
                </div>
            </div>

            <!-- Two Column Chart Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Chart 2: Price by Capacity -->
                <div class="bg-brand-surface p-6 sm:p-8 rounded-2xl border border-brand-border shadow-soft space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-base font-bold text-brand-dark">Median Harga Berdasarkan Kapasitas</h4>
                            <p class="text-xs text-brand-muted">Kapasitas 4 GB hingga 256 GB (USD)</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-brand-teal/10 text-brand-teal">Bar Chart</span>
                    </div>
                    <div class="relative h-72">
                        <canvas id="chartCapacity"></canvas>
                    </div>
                </div>

                <!-- Chart 3: Generation and Condition -->
                <div class="bg-brand-surface p-6 sm:p-8 rounded-2xl border border-brand-border shadow-soft space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-base font-bold text-brand-dark">Median Harga: DDR4 vs DDR5</h4>
                            <p class="text-xs text-brand-muted">Perbandingan menurut kondisi fisik (USD)</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-brand-teal/10 text-brand-teal">Grouped Bar</span>
                    </div>
                    <div class="relative h-72">
                        <canvas id="chartGenCond"></canvas>
                    </div>
                </div>

                <!-- Chart 4: Brand Price Comparison -->
                <div class="bg-brand-surface p-6 sm:p-8 rounded-2xl border border-brand-border shadow-soft space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-base font-bold text-brand-dark">Median Harga Berdasarkan Merek</h4>
                            <p class="text-xs text-brand-muted">Urutan dari merek value hingga premium (USD)</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-brand-teal/10 text-brand-teal">Horizontal Bar</span>
                    </div>
                    <div class="relative h-80">
                        <canvas id="chartBrand"></canvas>
                    </div>
                </div>

                <!-- Chart 5: Form Factor Distribution -->
                <div class="bg-brand-surface p-6 sm:p-8 rounded-2xl border border-brand-border shadow-soft space-y-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h4 class="text-base font-bold text-brand-dark">Distribusi Listing Tipe Perangkat</h4>
                            <p class="text-xs text-brand-muted">Proporsi Desktop, Laptop, dan Server</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-brand-teal/10 text-brand-teal">Doughnut</span>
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
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const analyticsData = @json($analytics);

        // Chart 1: Price Distribution (Histogram)
        if (analyticsData.price_tiers) {
            const ctxDist = document.getElementById('chartPriceDist').getContext('2d');
            new Chart(ctxDist, {
                type: 'bar',
                data: {
                    labels: analyticsData.price_tiers.labels,
                    datasets: [{
                        label: 'Jumlah Listing',
                        data: analyticsData.price_tiers.counts,
                        backgroundColor: ['#257D7D', '#257D7D', '#257D7D', '#062A2C', '#64748B', '#D97706'],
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
                            ticks: { callback: (v) => v + ' listing' },
                            title: { display: true, text: 'Frekuensi Listing' }
                        },
                        x: {
                            title: { display: true, text: 'Rentang Harga (USD)' }
                        }
                    }
                }
            });
        }

        // Chart 2: Capacity Median
        const ctxCap = document.getElementById('chartCapacity').getContext('2d');
        new Chart(ctxCap, {
            type: 'bar',
            data: {
                labels: analyticsData.capacity_medians.labels,
                datasets: [{
                    label: 'Median Harga (USD)',
                    data: analyticsData.capacity_medians.values,
                    backgroundColor: '#257D7D',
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
                        ticks: { callback: (v) => '$' + v }
                    }
                }
            }
        });

        // Chart 3: Generation vs Condition
        const ctxGen = document.getElementById('chartGenCond').getContext('2d');
        new Chart(ctxGen, {
            type: 'bar',
            data: {
                labels: analyticsData.generation_condition.conditions,
                datasets: [
                    {
                        label: 'DDR4 (USD)',
                        data: analyticsData.generation_condition.ddr4,
                        backgroundColor: '#64748B',
                        borderRadius: 6,
                    },
                    {
                        label: 'DDR5 (USD)',
                        data: analyticsData.generation_condition.ddr5,
                        backgroundColor: '#257D7D',
                        borderRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: (ctx) => `${ctx.dataset.label}: $${ctx.parsed.y.toLocaleString()}`
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { callback: (v) => '$' + v }
                    }
                }
            }
        });

        // Chart 4: Brand Medians
        const ctxBrand = document.getElementById('chartBrand').getContext('2d');
        new Chart(ctxBrand, {
            type: 'bar',
            data: {
                labels: analyticsData.brand_medians.labels,
                datasets: [{
                    label: 'Median Harga (USD)',
                    data: analyticsData.brand_medians.values,
                    backgroundColor: '#062A2C',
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
                        ticks: { callback: (v) => '$' + v }
                    }
                }
            }
        });

        // Chart 5: Form Factor Doughnut
        const ctxForm = document.getElementById('chartFormFactor').getContext('2d');
        new Chart(ctxForm, {
            type: 'doughnut',
            data: {
                labels: analyticsData.form_factor_medians.labels,
                datasets: [{
                    data: analyticsData.form_factor_medians.counts,
                    backgroundColor: ['#062A2C', '#257D7D', '#64748B'],
                    borderWidth: 2,
                    borderColor: '#FFFFFF',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, padding: 15 }
                    },
                    tooltip: {
                        callbacks: {
                            label: (ctx) => ` ${ctx.label}: ${ctx.parsed.toLocaleString()} unit (${Math.round(ctx.parsed / 2700 * 100)}%)`
                        }
                    }
                }
            }
        });
    });
</script>
@endpush
