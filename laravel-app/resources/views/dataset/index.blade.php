@extends('layouts.app')

@section('content')
<div class="py-10 lg:py-16 relative overflow-hidden">
    <!-- Ambient Glows -->
    <div class="absolute top-20 left-10 w-96 h-96 bg-brand-teal/10 rounded-full blur-3xl pointer-events-none -z-10"></div>
    <div class="absolute bottom-20 right-10 w-96 h-96 bg-brand-cyan/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <!-- Page Header -->
        <div class="border-b border-brand-border/80 pb-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-brand-teal/10 text-brand-teal border border-brand-teal/20">
                    <span class="w-2 h-2 rounded-full bg-brand-cyan animate-pulse"></span>
                    <span>Data Engineering & Provenance</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-brand-dark mt-3 tracking-tight">Dataset & Pipeline Preprocessing</h1>
                <p class="text-brand-muted text-base sm:text-lg mt-3 max-w-3xl leading-relaxed">
                    Dokumentasi transparansi data: sumber data mentah, proses pembersihan (*data cleaning*), rekayasa fitur dari teks judul, dan pratinjau data bersih.
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <span class="px-3.5 py-1.5 rounded-full text-xs font-mono font-semibold bg-emerald-50 text-emerald-700 border border-emerald-300 shadow-sm flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span>Dataset Siap Latih</span>
                </span>
            </div>
        </div>

        <!-- Metric Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white p-6 rounded-3xl border border-brand-border/80 shadow-soft hover:border-brand-teal/40 transition-all flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-bold uppercase tracking-wider text-brand-muted flex items-center justify-between">
                        <span>Sumber Data</span>
                        <span class="text-[10px] text-slate-400">ORIGIN</span>
                    </span>
                    <strong class="block text-2xl font-black text-brand-dark mt-3">Kaggle</strong>
                </div>
                <p class="text-xs text-brand-muted mt-3 pt-2 border-t border-brand-border/60">kanchana1990 (Pasar AS)</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-brand-border/80 shadow-soft hover:border-brand-teal/40 transition-all flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-bold uppercase tracking-wider text-brand-muted flex items-center justify-between">
                        <span>Dimensi Mentah</span>
                        <span class="text-[10px] text-slate-400">RAW</span>
                    </span>
                    <strong class="block text-2xl font-black text-brand-dark mt-3 font-mono">2.899 Baris</strong>
                </div>
                <p class="text-xs text-brand-muted mt-3 pt-2 border-t border-brand-border/60">17 kolom atribut awal</p>
            </div>

            <div class="bg-gradient-to-br from-brand-dark to-[#093538] text-white p-6 rounded-3xl border border-brand-teal/40 shadow-card flex flex-col justify-between relative overflow-hidden">
                <div class="tech-grid-dark absolute inset-0 opacity-15 pointer-events-none"></div>
                <div class="relative z-10">
                    <span class="text-xs font-mono font-bold uppercase tracking-wider text-brand-cyan flex items-center justify-between">
                        <span>Data Bersih (Latih)</span>
                        <span class="text-[10px] bg-brand-cyan/20 text-brand-cyan px-1.5 py-0.5 rounded">CLEAN</span>
                    </span>
                    <strong class="block text-2xl font-black text-white mt-3 font-mono drop-shadow">2.700 Baris</strong>
                </div>
                <p class="relative z-10 text-xs text-emerald-300 mt-3 pt-2 border-t border-white/10">100% bebas nilai null</p>
            </div>

            <div class="bg-white p-6 rounded-3xl border border-brand-border/80 shadow-soft hover:border-brand-teal/40 transition-all flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-bold uppercase tracking-wider text-brand-muted flex items-center justify-between">
                        <span>Baris Dibuang</span>
                        <span class="text-[10px] text-red-500 font-bold">FILTERED</span>
                    </span>
                    <strong class="block text-2xl font-black text-red-600 mt-3 font-mono">199 Baris</strong>
                </div>
                <p class="text-xs text-brand-muted mt-3 pt-2 border-t border-brand-border/60">Barang rusak / rongsok / DDR3</p>
            </div>
        </div>

        <!-- Cleaning Steps Detail -->
        <div class="bg-white rounded-3xl border border-brand-border/80 shadow-soft p-6 sm:p-10 space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-brand-border pb-4">
                <div>
                    <h3 class="text-xl font-extrabold text-brand-dark">Tahapan Pembersihan Data (Data Cleaning Pipeline)</h3>
                    <p class="text-xs text-brand-muted mt-0.5">Langkah-langkah yang dieksekusi pada skrip <code>train_model.py</code> sebelum model dilatih:</p>
                </div>
                <span class="text-xs font-mono text-brand-teal bg-brand-teal/10 px-3 py-1 rounded-full self-start sm:self-center">3 CRITICAL STEPS</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
                <div class="p-6 rounded-2xl bg-brand-bg/70 border border-brand-border space-y-3 hover:border-brand-teal/40 transition-all">
                    <span class="w-8 h-8 rounded-xl bg-red-100 text-red-700 flex items-center justify-center font-bold text-xs">1</span>
                    <strong class="block text-sm font-extrabold text-brand-dark">Filter Listing Bukan Unit Normal</strong>
                    <p class="text-xs text-brand-muted leading-relaxed">
                        Menghapus baris yang memuat kata kunci seperti <code>lot of</code>, <code>batch of</code>, <code>bulk</code>, <code>filler</code>, <code>box only</code>, <code>for parts</code>, <code>not working</code>, atau <code>heatsink only</code>.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-brand-bg/70 border border-brand-border space-y-3 hover:border-brand-teal/40 transition-all">
                    <span class="w-8 h-8 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-xs">2</span>
                    <strong class="block text-sm font-extrabold text-brand-dark">Eliminasi Generasi Usang</strong>
                    <p class="text-xs text-brand-muted leading-relaxed">
                        Listing memori DDR3 dibuang karena hanya terdapat 2 sampel di seluruh dataset, sehingga fokus model dipusatkan pada ekosistem modern DDR4 dan DDR5.
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-brand-bg/70 border border-brand-border space-y-3 hover:border-brand-teal/40 transition-all">
                    <span class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs">3</span>
                    <strong class="block text-sm font-extrabold text-brand-dark">Rekayasa Fitur Regex dari Judul</strong>
                    <p class="text-xs text-brand-muted leading-relaxed">
                        Kecepatan bus MHz diekstrak dari format JEDEC/PC rate (misal PC4-21300 $\to$ 2666 MHz). Form factor dan dukungan ECC juga diekstrak dari teks judul listing.
                    </p>
                </div>
            </div>
        </div>

        <!-- Features Table -->
        <div class="bg-white rounded-3xl border border-brand-border/80 shadow-soft p-6 sm:p-10 space-y-4">
            <div class="border-b border-brand-border pb-4">
                <h3 class="text-xl font-extrabold text-brand-dark">Spesifikasi 8 Fitur Model Machine Learning</h3>
                <p class="text-xs text-brand-muted mt-0.5">Diproses melalui Scikit-Learn <code>ColumnTransformer</code> menjadi 29 dimensi fitur siap inferensi.</p>
            </div>

            <div class="overflow-x-auto pt-2">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-brand-border text-brand-muted uppercase text-[11px] font-bold">
                            <th class="py-3 px-4">Nama Fitur</th>
                            <th class="py-3 px-4">Tipe Data</th>
                            <th class="py-3 px-4">Metode Preprocessing</th>
                            <th class="py-3 px-4">Kategori / Batas Nilai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border text-brand-dark">
                        <tr class="hover:bg-brand-bg/40 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-brand-teal">ram_generation</td>
                            <td class="py-3 px-4 font-medium">Kategorikal</td>
                            <td class="py-3 px-4 font-mono text-xs">OneHotEncoder (2 kolom)</td>
                            <td class="py-3 px-4 font-semibold">DDR4, DDR5</td>
                        </tr>
                        <tr class="hover:bg-brand-bg/40 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-brand-teal">brand_group</td>
                            <td class="py-3 px-4 font-medium">Kategorikal</td>
                            <td class="py-3 px-4 font-mono text-xs">OneHotEncoder (15 kolom)</td>
                            <td class="py-3 px-4">14 Merek Utama + "Lainnya"</td>
                        </tr>
                        <tr class="hover:bg-brand-bg/40 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-brand-teal">condition_group</td>
                            <td class="py-3 px-4 font-medium">Kategorikal</td>
                            <td class="py-3 px-4 font-mono text-xs">OneHotEncoder (4 kolom)</td>
                            <td class="py-3 px-4">Baru, Bekas, Open box, Refurbished</td>
                        </tr>
                        <tr class="hover:bg-brand-bg/40 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-brand-teal">capacity_gb</td>
                            <td class="py-3 px-4 font-medium">Numerikal</td>
                            <td class="py-3 px-4 font-mono text-xs">SimpleImputer (strategy='median')</td>
                            <td class="py-3 px-4">4 s/d 512 GB (rentang latih)</td>
                        </tr>
                        <tr class="hover:bg-brand-bg/40 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-brand-teal">bus_speed_mhz</td>
                            <td class="py-3 px-4 font-medium">Numerikal</td>
                            <td class="py-3 px-4 font-mono text-xs">SimpleImputer (strategy='median')</td>
                            <td class="py-3 px-4">DDR4: 2133–3200, DDR5: 4800–8000</td>
                        </tr>
                        <tr class="hover:bg-brand-bg/40 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-brand-teal">unit_type</td>
                            <td class="py-3 px-4 font-medium">Kategorikal</td>
                            <td class="py-3 px-4 font-mono text-xs">OneHotEncoder (2 kolom)</td>
                            <td class="py-3 px-4">Single, Kit (2 keping)</td>
                        </tr>
                        <tr class="hover:bg-brand-bg/40 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-brand-teal">form_factor</td>
                            <td class="py-3 px-4 font-medium">Kategorikal</td>
                            <td class="py-3 px-4 font-mono text-xs">OneHotEncoder (3 kolom)</td>
                            <td class="py-3 px-4">Desktop (UDIMM), Laptop (SODIMM), Server (RDIMM)</td>
                        </tr>
                        <tr class="hover:bg-brand-bg/40 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-brand-teal">is_ecc</td>
                            <td class="py-3 px-4 font-medium">Numerikal Biner</td>
                            <td class="py-3 px-4 font-mono text-xs">SimpleImputer (strategy='median')</td>
                            <td class="py-3 px-4">0 (Non-ECC), 1 (ECC)</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Dataset Visual Statistics (Chart.js) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Chart 1: Capacity Distribution in Dataset -->
            <div class="bg-white rounded-3xl border border-brand-border/80 shadow-soft p-6 sm:p-8 space-y-4">
                <div class="flex items-center justify-between border-b border-brand-border pb-4">
                    <div>
                        <h4 class="text-base font-extrabold text-brand-dark">Distribusi Kapasitas dalam Dataset</h4>
                        <p class="text-xs text-brand-muted mt-0.5">Frekuensi kemunculan modul RAM per kapasitas (GB)</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-brand-teal/10 text-brand-teal">Bar Chart</span>
                </div>
                <div class="relative h-64">
                    <canvas id="chartDataCap"></canvas>
                </div>
            </div>

            <!-- Chart 2: Generation Composition & Condition Breakdown -->
            <div class="bg-white rounded-3xl border border-brand-border/80 shadow-soft p-6 sm:p-8 space-y-4">
                <div class="flex items-center justify-between border-b border-brand-border pb-4">
                    <div>
                        <h4 class="text-base font-extrabold text-brand-dark">Proporsi Generasi RAM (DDR4 vs DDR5)</h4>
                        <p class="text-xs text-brand-muted mt-0.5">Keseimbangan kelas data latih (2.700 baris)</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-brand-teal/10 text-brand-teal">Doughnut</span>
                </div>
                <div class="relative h-64 flex items-center justify-center">
                    <canvas id="chartDataGen"></canvas>
                </div>
            </div>
        </div>

        <!-- Data Preview Table (Real Rows from ram_clean.csv) -->
        <div class="bg-white rounded-3xl border border-brand-border/80 shadow-soft p-6 sm:p-8 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-brand-border pb-4">
                <div>
                    <h3 class="text-xl font-extrabold text-brand-dark">Pratinjau Data Bersih (ram_clean.csv)</h3>
                    <p class="text-xs text-brand-muted mt-0.5">Menampilkan 25 baris pertama data yang digunakan untuk melatih model.</p>
                </div>
                <span class="text-xs px-3 py-1 rounded-full bg-brand-bg border border-brand-border font-mono font-bold text-brand-dark self-start sm:self-center">
                    Total: 2.700 Baris
                </span>
            </div>

            <div class="overflow-x-auto pt-2 border border-brand-border rounded-2xl">
                <table class="w-full text-left text-xs whitespace-nowrap">
                    <thead class="bg-brand-bg border-b border-brand-border text-brand-dark font-bold">
                        <tr>
                            <th class="py-3 px-3.5">#</th>
                            <th class="py-3 px-3.5">Generasi</th>
                            <th class="py-3 px-3.5">Merek</th>
                            <th class="py-3 px-3.5">Kondisi</th>
                            <th class="py-3 px-3.5">Kapasitas</th>
                            <th class="py-3 px-3.5">Kecepatan</th>
                            <th class="py-3 px-3.5">Unit</th>
                            <th class="py-3 px-3.5">Form Factor</th>
                            <th class="py-3 px-3.5">ECC</th>
                            <th class="py-3 px-3.5 font-bold text-brand-teal">Harga (USD)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border">
                        @forelse($preview as $idx => $row)
                            <tr class="hover:bg-brand-bg/50 transition-colors">
                                <td class="py-2.5 px-3.5 text-brand-muted font-mono">{{ $idx + 1 }}</td>
                                <td class="py-2.5 px-3.5 font-bold">{{ $row['ram_generation'] ?? '-' }}</td>
                                <td class="py-2.5 px-3.5">{{ $row['brand_group'] ?? '-' }}</td>
                                <td class="py-2.5 px-3.5">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold
                                        {{ ($row['condition_group'] ?? '') === 'Baru' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $row['condition_group'] ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-3.5 font-mono">{{ (int)($row['capacity_gb'] ?? 0) }} GB</td>
                                <td class="py-2.5 px-3.5 font-mono">{{ (int)($row['bus_speed_mhz'] ?? 0) }} MHz</td>
                                <td class="py-2.5 px-3.5">{{ $row['unit_type'] ?? '-' }}</td>
                                <td class="py-2.5 px-3.5">{{ $row['form_factor'] ?? '-' }}</td>
                                <td class="py-2.5 px-3.5 font-mono">{{ $row['is_ecc'] ?? '0' }}</td>
                                <td class="py-2.5 px-3.5 font-mono font-bold text-brand-teal">${{ number_format((float)($row['price'] ?? 0), 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-6 text-center text-brand-muted">Tidak ada data pratinjau yang ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script id="dataset-charts-json" type="application/json">{!! json_encode($datasetCharts ?? []) !!}</script>
<script>
    /**
     * Visualisasi Agregasi Komposisi Dataset (Chart.js).
     * Menampilkan profil sebaran fitur pada 2.700 baris data bersih ram_clean.csv.
     */
    document.addEventListener('DOMContentLoaded', function () {
        const rawJsonEl = document.getElementById('dataset-charts-json');
        const datasetCharts = rawJsonEl ? JSON.parse(rawJsonEl.textContent || '{}') : {};

        // =========================================================================
        // Grafik 1: Distribusi Kapasitas dalam Dataset (Bar Chart)
        // Menampilkan frekuensi kemunculan sampel listing berdasarkan besaran Gigabyte (GB).
        // =========================================================================
        const elCap = document.getElementById('chartDataCap');
        if (elCap && datasetCharts.capacity && datasetCharts.capacity.labels) {
            const ctxCap = elCap.getContext('2d');
            new Chart(ctxCap, {
                type: 'bar',
                data: {
                    labels: datasetCharts.capacity.labels,
                    datasets: [{
                        label: 'Jumlah Baris Data',
                        data: datasetCharts.capacity.counts,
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
                                label: (ctx) => ` ${ctx.parsed.y} sampel (${Math.round(ctx.parsed.y / 2700 * 100)}%)`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(0,0,0,0.05)' },
                            ticks: { callback: (v) => v }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        // =========================================================================
        // Grafik 2: Proporsi Generasi RAM DDR4 vs DDR5 (Doughnut Chart)
        // Menampilkan keseimbangan kelas data latih antara DDR5 (1.431 baris) dan DDR4 (1.269 baris).
        // =========================================================================
        const elGen = document.getElementById('chartDataGen');
        if (elGen && datasetCharts.generation && datasetCharts.generation.labels) {
            const ctxGen = elGen.getContext('2d');
            new Chart(ctxGen, {
                type: 'doughnut',
                data: {
                    labels: datasetCharts.generation.labels,
                    datasets: [{
                        data: datasetCharts.generation.counts,
                        backgroundColor: ['#257D7D', '#062A2C'],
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
                                label: (ctx) => ` ${ctx.label}: ${ctx.parsed.toLocaleString()} baris (${Math.round(ctx.parsed / 2700 * 100)}%)`
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
