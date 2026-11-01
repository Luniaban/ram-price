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
                    <span>Empirical Market Intelligence</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-brand-dark mt-3 tracking-tight">Analisis Pasar RAM Empiris</h1>
                <p class="text-brand-muted text-base sm:text-lg mt-3 max-w-3xl leading-relaxed">
                    Eksplorasi dan visualisasi mendalam dari 2.700 data listing e-commerce RAM yang telah dibersihkan. Seluruh metrik di bawah ini dihitung dari data aktual tanpa fabrikasi.
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <span class="px-3.5 py-1.5 rounded-full text-xs font-mono font-semibold bg-white border border-brand-border text-brand-dark shadow-sm">
                    N = 2.700 Observasi
                </span>
            </div>
        </div>

        <!-- Metric Summary Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white p-6 rounded-3xl border border-brand-border/80 shadow-soft hover:border-brand-teal/40 transition-all flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-bold uppercase tracking-wider text-brand-muted flex items-center justify-between">
                        <span>Harga Terendah</span>
                        <span class="text-[10px] text-slate-400">MIN</span>
                    </span>
                    <span class="block text-3xl sm:text-4xl font-extrabold text-brand-dark mt-3 font-mono">$10.00</span>
                </div>
                <span class="block text-xs text-brand-muted mt-3 pt-2 border-t border-brand-border/60">Listing DDR4 4GB/8GB bekas</span>
            </div>

            <div class="bg-gradient-to-br from-brand-dark to-[#093538] text-white p-6 rounded-3xl border border-brand-teal/40 shadow-card flex flex-col justify-between relative overflow-hidden">
                <div class="tech-grid-dark absolute inset-0 opacity-15 pointer-events-none"></div>
                <div class="relative z-10">
                    <span class="text-xs font-mono font-bold uppercase tracking-wider text-brand-cyan flex items-center justify-between">
                        <span>Harga Median</span>
                        <span class="text-[10px] bg-brand-cyan/20 text-brand-cyan px-1.5 py-0.5 rounded">P50</span>
                    </span>
                    <span class="block text-3xl sm:text-4xl font-black text-white mt-3 font-mono drop-shadow">$160.00</span>
                </div>
                <span class="relative z-10 block text-xs text-white/80 mt-3 pt-2 border-t border-white/10">Nilai tengah pasar riil</span>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-brand-border/80 shadow-soft hover:border-brand-teal/40 transition-all flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-bold uppercase tracking-wider text-brand-muted flex items-center justify-between">
                        <span>Rata-Rata (Mean)</span>
                        <span class="text-[10px] text-slate-400">AVG</span>
                    </span>
                    <span class="block text-3xl sm:text-4xl font-extrabold text-brand-teal mt-3 font-mono">$244.45</span>
                </div>
                <span class="block text-xs text-brand-muted mt-3 pt-2 border-t border-brand-border/60">Dipengaruhi kit kapasitas enterprise</span>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-brand-border/80 shadow-soft hover:border-brand-teal/40 transition-all flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-bold uppercase tracking-wider text-brand-muted flex items-center justify-between">
                        <span>Harga Tertinggi</span>
                        <span class="text-[10px] text-slate-400">MAX</span>
                    </span>
                    <span class="block text-3xl sm:text-4xl font-extrabold text-brand-dark mt-3 font-mono">$6,000.00</span>
                </div>
                <span class="block text-xs text-brand-muted mt-3 pt-2 border-t border-brand-border/60">Server RDIMM Multi-Module Kit</span>
            </div>
        </div>

        <!-- Key Insights Banner -->
        <div class="bg-gradient-to-r from-brand-teal/10 via-brand-cyan/5 to-transparent border border-brand-teal/30 rounded-3xl p-6 sm:p-8 space-y-4 shadow-sm">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 text-brand-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                <h3 class="text-sm font-black text-brand-dark uppercase tracking-wider">Temuan Utama Dinamika Pasar</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
                <div class="bg-white/80 backdrop-blur-sm p-4 rounded-2xl border border-brand-border/60 space-y-1.5">
                    <strong class="text-brand-dark block font-bold text-sm">1. Kesenjangan Harga DDR4 vs DDR5</strong>
                    <p class="text-xs text-brand-muted leading-relaxed">Median harga DDR5 ($305.00) hampir 3,6 kali lipat lebih tinggi dibandingkan DDR4 ($84.99) karena adopsi standar baru dan frekuensi bus yang jauh lebih tinggi (hingga 8000 MHz).</p>
                </div>
                <div class="bg-white/80 backdrop-blur-sm p-4 rounded-2xl border border-brand-border/60 space-y-1.5">
                    <strong class="text-brand-dark block font-bold text-sm">2. Kapasitas Sebagai Penentu Utama</strong>
                    <p class="text-xs text-brand-muted leading-relaxed">Kapasitas menyumbang lebih dari 71% pengaruh harga model, dengan lonjakan eksponensial pada kit berkapasitas di atas 64 GB.</p>
                </div>
                <div class="bg-white/80 backdrop-blur-sm p-4 rounded-2xl border border-brand-border/60 space-y-1.5">
                    <strong class="text-brand-dark block font-bold text-sm">3. Diskon Kondisi Barang Bekas</strong>
                    <p class="text-xs text-brand-muted leading-relaxed">Barang bekas (used) mengalami depresiasi median berkisar 25% hingga 55% dibandingkan barang baru pada generasi yang sama.</p>
                </div>
            </div>
        </div>

        <!-- Interactive Visualizations Grid (Chart.js) -->
        <div class="space-y-8">
            <!-- Chart 1: Price Distribution (Full Width) -->
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-brand-border/80 shadow-soft space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-brand-border pb-4">
                    <div>
                        <h4 class="text-lg font-extrabold text-brand-dark">Distribusi Sebaran Harga RAM (Price Distribution)</h4>
                        <p class="text-xs text-brand-muted mt-0.5">Jumlah listing per rentang harga USD (menunjukkan right-skewed distribution)</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-brand-teal/10 text-brand-teal">Histogram / Tiers</span>
                        <span class="px-2.5 py-1 rounded-md text-[11px] font-mono text-brand-muted bg-brand-bg border border-brand-border">2.700 Listing</span>
                    </div>
                </div>
                <div class="relative h-72">
                    <canvas id="chartPriceDist"></canvas>
                </div>
                <div class="bg-brand-bg/70 rounded-2xl p-4 text-xs text-brand-muted flex items-start gap-2.5 border border-brand-border/60">
                    <svg class="w-4 h-4 text-brand-teal shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span><strong class="text-brand-dark">Distribusi Asimetris:</strong> Sebagian besar RAM (89,6%) berada di bawah $500, namun kit memori server berkapasitas besar dapat mencapai $6.000. Inilah alasan fundamental transformasi <code>log1p(price)</code> digunakan pada model Machine Learning.</span>
                </div>
            </div>

            <!-- Two Column Chart Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Chart 2: Price by Capacity -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-brand-border/80 shadow-soft space-y-4">
                    <div class="flex items-center justify-between border-b border-brand-border pb-4">
                        <div>
                            <h4 class="text-base font-extrabold text-brand-dark">Median Harga Berdasarkan Kapasitas</h4>
                            <p class="text-xs text-brand-muted mt-0.5">Kapasitas 4 GB hingga 256 GB (USD)</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-brand-teal/10 text-brand-teal">Bar Chart</span>
                    </div>
                    <div class="relative h-72">
                        <canvas id="chartCapacity"></canvas>
                    </div>
                </div>

                <!-- Chart 3: Generation and Condition -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-brand-border/80 shadow-soft space-y-4">
                    <div class="flex items-center justify-between border-b border-brand-border pb-4">
                        <div>
                            <h4 class="text-base font-extrabold text-brand-dark">Median Harga: DDR4 vs DDR5</h4>
                            <p class="text-xs text-brand-muted mt-0.5">Perbandingan menurut kondisi fisik (USD)</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-brand-teal/10 text-brand-teal">Grouped Bar</span>
                    </div>
                    <div class="relative h-72">
                        <canvas id="chartGenCond"></canvas>
                    </div>
                </div>

                <!-- Chart 4: Brand Price Comparison -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-brand-border/80 shadow-soft space-y-4">
                    <div class="flex items-center justify-between border-b border-brand-border pb-4">
                        <div>
                            <h4 class="text-base font-extrabold text-brand-dark">Median Harga Berdasarkan Merek</h4>
                            <p class="text-xs text-brand-muted mt-0.5">Urutan dari merek value hingga premium (USD)</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-brand-teal/10 text-brand-teal">Horizontal Bar</span>
                    </div>
                    <div class="relative h-80">
                        <canvas id="chartBrand"></canvas>
                    </div>
                </div>

                <!-- Chart 5: Form Factor Distribution -->
                <div class="bg-white p-6 sm:p-8 rounded-3xl border border-brand-border/80 shadow-soft space-y-4">
                    <div class="flex items-center justify-between border-b border-brand-border pb-4">
                        <div>
                            <h4 class="text-base font-extrabold text-brand-dark">Distribusi Listing Tipe Perangkat</h4>
                            <p class="text-xs text-brand-muted mt-0.5">Proporsi Desktop, Laptop, dan Server</p>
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
<script id="analytics-data-json" type="application/json">{!! json_encode($analytics) !!}</script>
<script>
    /**
     * Inisialisasi Visualisasi Data Pasar RAM menggunakan Chart.js.
     * Script ini berjalan setelah seluruh struktur DOM siap (DOMContentLoaded).
     */
    document.addEventListener('DOMContentLoaded', function () {
        // Mengambil data analitik terstruktur dari script JSON aman (menghindari warning decorator pada editor)
        const rawJsonEl = document.getElementById('analytics-data-json');
        const analyticsData = rawJsonEl ? JSON.parse(rawJsonEl.textContent || '{}') : null;
        if (!analyticsData) {
            console.warn("Peringatan: Data analitik pasar tidak tersedia.");
            return;
        }

        // =========================================================================
        // Grafik 1: Distribusi Sebaran Harga RAM (Histogram Bar Chart)
        // Menunjukkan fenomena right-skewed distribution di mana sebagian besar RAM berada di bawah $500,
        // namun kit memori server enterprise dapat mencapai $6.000.
        // =========================================================================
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
                        // Palet warna resmi: Dark Teal, Secondary Teal, Slate, dan Accent Amber
                        backgroundColor: ['#257D7D', '#257D7D', '#257D7D', '#062A2C', '#64748B', '#F59E0B'],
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
                            titleFont: { family: 'Plus Jakarta Sans', weight: 'bold' },
                            bodyFont: { family: 'Plus Jakarta Sans' },
                            padding: 12,
                            cornerRadius: 8,
                            callbacks: {
                                label: (ctx) => ` ${ctx.parsed.y} unit listing (${Math.round(ctx.parsed.y / 2700 * 100)}%)`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.05)' },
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

        // =========================================================================
        // Grafik 2: Median Harga Berdasarkan Kapasitas (Bar Chart)
        // Memvisualisasikan lonjakan eksponensial nilai wajar pasar seiring bertambahnya Gigabyte (GB).
        // =========================================================================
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
                        backgroundColor: '#257D7D',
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
                                label: (ctx) => `$${ctx.parsed.y.toLocaleString()}`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.05)' },
                            ticks: { callback: (v) => '$' + v }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // =========================================================================
        // Grafik 3: Perbandingan Generasi & Kondisi Fisik (Grouped Bar Chart)
        // Membandingkan median harga DDR4 vs DDR5 pada kondisi Baru, Bekas, Open box, dan Refurbished.
        // =========================================================================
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
                            backgroundColor: '#062A2C',
                            padding: 12,
                            cornerRadius: 8,
                            callbacks: {
                                label: (ctx) => `${ctx.dataset.label}: $${ctx.parsed.y.toLocaleString()}`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.05)' },
                            ticks: { callback: (v) => '$' + v }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // =========================================================================
        // Grafik 4: Median Harga Berdasarkan Merek Produsen (Horizontal Bar Chart)
        // Menampilkan peringkat valuasi merek dari varian value/generik hingga merek performa premium.
        // =========================================================================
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
                        backgroundColor: '#062A2C',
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
                                label: (ctx) => `$${ctx.parsed.x.toLocaleString()}`
                            }
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.05)' },
                            ticks: { callback: (v) => '$' + v }
                        },
                        y: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // =========================================================================
        // Grafik 5: Distribusi Tipe Perangkat (Form Factor Doughnut Chart)
        // Menampilkan proporsi pangsa listing antara Desktop (UDIMM), Laptop (SODIMM), dan Server (RDIMM).
        // =========================================================================
        const elForm = document.getElementById('chartFormFactor');
        if (elForm && analyticsData.form_factor_medians && analyticsData.form_factor_medians.labels) {
            const ctxForm = elForm.getContext('2d');
            new Chart(ctxForm, {
                type: 'doughnut',
                data: {
                    labels: analyticsData.form_factor_medians.labels,
                    datasets: [{
                        data: analyticsData.form_factor_medians.counts,
                        backgroundColor: ['#062A2C', '#257D7D', '#64748B'],
                        borderWidth: 3,
                        borderColor: '#FFFFFF',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 12, padding: 15, font: { family: 'Plus Jakarta Sans', weight: 'bold' } }
                        },
                        tooltip: {
                            backgroundColor: '#062A2C',
                            padding: 12,
                            cornerRadius: 8,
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
