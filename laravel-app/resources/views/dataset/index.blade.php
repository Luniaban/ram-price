@extends('layouts.app')

@section('content')
<div class="py-10 lg:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Page Header -->
        <div class="border-b border-rf-elevated pb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md text-xs font-mono font-semibold bg-rf-surface text-rf-cyan border border-rf-cyan/30 shadow-neon-cyan">
                    <span class="w-1.5 h-1.5 rounded-full bg-rf-cyan animate-pulse"></span>
                    // TRANSPARANSI DATA & PIPELINE
                </div>
                <h1 class="font-heading text-2xl sm:text-4xl font-extrabold text-white mt-2 tracking-tight">
                    Dataset & Pipeline Preprocessing
                </h1>
                <p class="text-rf-textSec text-sm sm:text-base mt-2 max-w-3xl leading-relaxed">
                    Dokumentasi data: sumber data mentah, proses pembersihan (data cleaning), rekayasa fitur dari teks judul, dan pratinjau data bersih.
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <span class="px-3.5 py-2 rounded-xl text-xs font-mono font-semibold bg-rf-surface text-rf-success border border-rf-success/30 shadow-cyber-card flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-rf-success animate-pulse"></span>
                    <span>Dataset Siap Latih</span>
                </span>
            </div>
        </div>

        <!-- Metric Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-rf-surface/90 backdrop-blur-md p-5 rounded-2xl border border-rf-elevated hover:border-rf-cyan/40 shadow-cyber-card transition-all flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-semibold uppercase tracking-wider text-rf-muted flex items-center justify-between">
                        <span>Sumber Data</span>
                        <span class="text-[10px] text-rf-cyan font-mono">[ORIGIN]</span>
                    </span>
                    <strong class="block font-heading text-2xl font-bold text-white mt-2">Kaggle</strong>
                </div>
                <p class="text-xs font-mono text-rf-textSec mt-3 pt-2 border-t border-rf-elevated">kanchana1990 (Pasar AS)</p>
            </div>

            <div class="bg-rf-surface/90 backdrop-blur-md p-5 rounded-2xl border border-rf-elevated hover:border-rf-blue/40 shadow-cyber-card transition-all flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-semibold uppercase tracking-wider text-rf-muted flex items-center justify-between">
                        <span>Dimensi Mentah</span>
                        <span class="text-[10px] text-rf-blue font-mono">[RAW]</span>
                    </span>
                    <strong class="block font-heading text-2xl font-bold text-white mt-2">2.899 Baris</strong>
                </div>
                <p class="text-xs font-mono text-rf-textSec mt-3 pt-2 border-t border-rf-elevated">17 kolom atribut awal</p>
            </div>

            <div class="bg-gradient-to-b from-rf-elevated to-rf-surface p-5 rounded-2xl border border-rf-cyan/50 shadow-neon-cyan flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-semibold uppercase tracking-wider text-rf-cyan flex items-center justify-between">
                        <span>Data Bersih (Latih)</span>
                        <span class="text-[10px] bg-rf-bg text-rf-cyan px-2 py-0.5 rounded border border-rf-cyan/40 font-mono">[CLEAN]</span>
                    </span>
                    <strong class="block font-heading text-2xl font-bold text-white mt-2 glow-cyan">2.700 Baris</strong>
                </div>
                <p class="text-xs font-mono text-rf-success mt-3 pt-2 border-t border-rf-elevated">100% bebas nilai kosong (null)</p>
            </div>

            <div class="bg-rf-surface/90 backdrop-blur-md p-5 rounded-2xl border border-rf-elevated hover:border-rf-error/40 shadow-cyber-card transition-all flex flex-col justify-between">
                <div>
                    <span class="text-xs font-mono font-semibold uppercase tracking-wider text-rf-muted flex items-center justify-between">
                        <span>Baris Dieliminasi</span>
                        <span class="text-[10px] text-rf-error font-mono">[FILTERED]</span>
                    </span>
                    <strong class="block font-heading text-2xl font-bold text-rf-error mt-2">199 Baris</strong>
                </div>
                <p class="text-xs font-mono text-rf-textSec mt-3 pt-2 border-t border-rf-elevated">Barang rusak, rongsok, atau DDR3</p>
            </div>
        </div>

        <!-- Cleaning Steps Detail -->
        <div class="bg-rf-surface rounded-2xl border border-rf-elevated shadow-cyber-card p-6 sm:p-7 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-rf-elevated pb-3">
                <div>
                    <h3 class="font-heading text-lg font-bold text-white">Tahapan Pembersihan Data (Data Cleaning Pipeline)</h3>
                    <p class="text-xs font-mono text-rf-textSec mt-0.5">Langkah eksekusi pada skrip pemrosesan sebelum model dilatih:</p>
                </div>
                <span class="text-xs font-mono font-semibold text-rf-cyan bg-rf-bg px-3 py-1 rounded-lg self-start sm:self-center border border-rf-cyan/30">
                    3 LANGKAH UTAMA
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 pt-1">
                <div class="p-5 rounded-xl bg-rf-bg border border-rf-elevated space-y-2">
                    <span class="w-7 h-7 rounded-lg bg-rf-error/20 text-rf-error border border-rf-error/40 flex items-center justify-center font-mono font-bold text-xs">1</span>
                    <strong class="font-heading block text-sm font-bold text-white">Filter Listing Bukan Unit Normal</strong>
                    <p class="text-xs text-rf-textSec leading-relaxed">
                        Menghapus baris yang memuat kata kunci anomali seperti <code>lot of</code>, <code>bulk</code>, <code>box only</code>, <code>for parts</code>, <code>not working</code>, atau <code>heatsink only</code>.
                    </p>
                </div>

                <div class="p-5 rounded-xl bg-rf-bg border border-rf-elevated space-y-2">
                    <span class="w-7 h-7 rounded-lg bg-rf-warning/20 text-rf-warning border border-rf-warning/40 flex items-center justify-center font-mono font-bold text-xs">2</span>
                    <strong class="font-heading block text-sm font-bold text-white">Eliminasi Generasi Usang</strong>
                    <p class="text-xs text-rf-textSec leading-relaxed">
                        Listing memori DDR3 dieliminasi karena hanya terdapat 2 sampel di seluruh dataset, sehingga fokus model dipusatkan pada ekosistem modern DDR4 dan DDR5.
                    </p>
                </div>

                <div class="p-5 rounded-xl bg-rf-bg border border-rf-elevated space-y-2">
                    <span class="w-7 h-7 rounded-lg bg-rf-cyan/20 text-rf-cyan border border-rf-cyan/40 flex items-center justify-center font-mono font-bold text-xs shadow-neon-cyan">3</span>
                    <strong class="font-heading block text-sm font-bold text-white">Rekayasa Fitur Regex dari Judul</strong>
                    <p class="text-xs text-rf-textSec leading-relaxed">
                        Kecepatan bus MHz diekstrak dari format JEDEC atau PC rate (misal PC4-21300 ke 2666 MHz). Form factor dan flag ECC juga diekstrak dari teks judul listing.
                    </p>
                </div>
            </div>
        </div>

        <!-- Features Table -->
        <div class="bg-rf-surface rounded-2xl border border-rf-elevated shadow-cyber-card p-6 sm:p-7 space-y-4">
            <div class="border-b border-rf-elevated pb-3">
                <h3 class="font-heading text-lg font-bold text-white">Spesifikasi 8 Fitur Model Machine Learning</h3>
                <p class="text-xs font-mono text-rf-textSec mt-0.5">Diproses melalui Scikit-Learn <code>ColumnTransformer</code> menjadi 29 dimensi fitur siap inferensi.</p>
            </div>

            <div class="overflow-x-auto pt-1">
                <table class="w-full text-left text-xs font-mono">
                    <thead>
                        <tr class="border-b border-rf-elevated text-rf-muted uppercase text-[11px] font-bold">
                            <th class="py-3 px-3">Nama Fitur</th>
                            <th class="py-3 px-3">Tipe Data</th>
                            <th class="py-3 px-3">Metode Preprocessing</th>
                            <th class="py-3 px-3">Kategori / Batas Nilai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rf-elevated text-rf-textSec">
                        <tr class="hover:bg-rf-elevated/40 transition-colors">
                            <td class="py-3 px-3 font-bold text-rf-cyan">ram_generation</td>
                            <td class="py-3 px-3">Kategorikal</td>
                            <td class="py-3 px-3 text-xs">OneHotEncoder (2 kolom)</td>
                            <td class="py-3 px-3 font-bold text-white">DDR4, DDR5</td>
                        </tr>
                        <tr class="hover:bg-rf-elevated/40 transition-colors">
                            <td class="py-3 px-3 font-bold text-rf-cyan">brand_group</td>
                            <td class="py-3 px-3">Kategorikal</td>
                            <td class="py-3 px-3 text-xs">OneHotEncoder (15 kolom)</td>
                            <td class="py-3 px-3">14 Merek Utama + "Lainnya"</td>
                        </tr>
                        <tr class="hover:bg-rf-elevated/40 transition-colors">
                            <td class="py-3 px-3 font-bold text-rf-cyan">condition_group</td>
                            <td class="py-3 px-3">Kategorikal</td>
                            <td class="py-3 px-3 text-xs">OneHotEncoder (4 kolom)</td>
                            <td class="py-3 px-3">Baru, Bekas, Open box, Refurbished</td>
                        </tr>
                        <tr class="hover:bg-rf-elevated/40 transition-colors">
                            <td class="py-3 px-3 font-bold text-rf-cyan">capacity_gb</td>
                            <td class="py-3 px-3">Numerikal</td>
                            <td class="py-3 px-3 text-xs">SimpleImputer (strategy='median')</td>
                            <td class="py-3 px-3">4 sampai 512 GB (rentang latih)</td>
                        </tr>
                        <tr class="hover:bg-rf-elevated/40 transition-colors">
                            <td class="py-3 px-3 font-bold text-rf-cyan">bus_speed_mhz</td>
                            <td class="py-3 px-3">Numerikal</td>
                            <td class="py-3 px-3 text-xs">SimpleImputer (strategy='median')</td>
                            <td class="py-3 px-3">DDR4: 2133 sampai 3200, DDR5: 4800 sampai 8000</td>
                        </tr>
                        <tr class="hover:bg-rf-elevated/40 transition-colors">
                            <td class="py-3 px-3 font-bold text-rf-cyan">unit_type</td>
                            <td class="py-3 px-3">Kategorikal</td>
                            <td class="py-3 px-3 text-xs">OneHotEncoder (2 kolom)</td>
                            <td class="py-3 px-3">Single, Kit (2 keping)</td>
                        </tr>
                        <tr class="hover:bg-rf-elevated/40 transition-colors">
                            <td class="py-3 px-3 font-bold text-rf-cyan">form_factor</td>
                            <td class="py-3 px-3">Kategorikal</td>
                            <td class="py-3 px-3 text-xs">OneHotEncoder (3 kolom)</td>
                            <td class="py-3 px-3">Desktop (UDIMM), Laptop (SODIMM), Server (RDIMM)</td>
                        </tr>
                        <tr class="hover:bg-rf-elevated/40 transition-colors">
                            <td class="py-3 px-3 font-bold text-rf-cyan">is_ecc</td>
                            <td class="py-3 px-3">Numerikal Biner</td>
                            <td class="py-3 px-3 text-xs">SimpleImputer (strategy='median')</td>
                            <td class="py-3 px-3">0 (Non-ECC), 1 (ECC)</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Dataset Visual Statistics (Chart.js) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Chart 1: Capacity Distribution in Dataset -->
            <div class="bg-rf-surface rounded-2xl border border-rf-elevated shadow-cyber-card p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-rf-elevated pb-3">
                    <div>
                        <h4 class="font-heading text-base font-bold text-white">Distribusi Kapasitas dalam Dataset</h4>
                        <p class="text-xs font-mono text-rf-textSec mt-0.5">Frekuensi kemunculan modul RAM per kapasitas (GB)</p>
                    </div>
                    <span class="px-2.5 py-1 rounded text-xs font-mono font-semibold bg-rf-bg text-rf-cyan border border-rf-cyan/30">Bar Chart</span>
                </div>
                <div class="relative h-64">
                    <canvas id="chartDataCap"></canvas>
                </div>
            </div>

            <!-- Chart 2: Generation Composition & Condition Breakdown -->
            <div class="bg-rf-surface rounded-2xl border border-rf-elevated shadow-cyber-card p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-rf-elevated pb-3">
                    <div>
                        <h4 class="font-heading text-base font-bold text-white">Proporsi Generasi RAM (DDR4 vs DDR5)</h4>
                        <p class="text-xs font-mono text-rf-textSec mt-0.5">Keseimbangan kelas data latih (2.700 baris)</p>
                    </div>
                    <span class="px-2.5 py-1 rounded text-xs font-mono font-semibold bg-rf-bg text-rf-purple border border-rf-purple/30">Doughnut</span>
                </div>
                <div class="relative h-64 flex items-center justify-center">
                    <canvas id="chartDataGen"></canvas>
                </div>
            </div>
        </div>

        <!-- Data Preview Table (Real Rows from ram_clean.csv) -->
        <div class="bg-rf-surface rounded-2xl border border-rf-elevated shadow-cyber-card p-6 sm:p-7 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-rf-elevated pb-3">
                <div>
                    <h3 class="font-heading text-lg font-bold text-white">Pratinjau Data Bersih (ram_clean.csv)</h3>
                    <p class="text-xs font-mono text-rf-textSec mt-0.5">Menampilkan 25 baris pertama data yang digunakan untuk melatih model.</p>
                </div>
                <span class="text-xs px-3 py-1 rounded-lg bg-rf-bg font-mono font-semibold text-rf-cyan border border-rf-cyan/30 self-start sm:self-center">
                    Total: 2.700 Baris
                </span>
            </div>

            <div class="overflow-x-auto pt-1 border border-rf-elevated rounded-xl">
                <table class="w-full text-left text-xs whitespace-nowrap font-mono">
                    <thead class="bg-rf-bg border-b border-rf-elevated text-rf-muted font-bold uppercase text-[11px]">
                        <tr>
                            <th class="py-3 px-3">#</th>
                            <th class="py-3 px-3">Generasi</th>
                            <th class="py-3 px-3">Merek</th>
                            <th class="py-3 px-3">Kondisi</th>
                            <th class="py-3 px-3">Kapasitas</th>
                            <th class="py-3 px-3">Kecepatan</th>
                            <th class="py-3 px-3">Unit</th>
                            <th class="py-3 px-3">Form Factor</th>
                            <th class="py-3 px-3">ECC</th>
                            <th class="py-3 px-3 font-bold text-rf-cyan">Harga (USD)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rf-elevated text-rf-textSec">
                        @forelse($preview as $idx => $row)
                            <tr class="hover:bg-rf-elevated/40 transition-colors">
                                <td class="py-2.5 px-3 text-rf-muted">{{ $idx + 1 }}</td>
                                <td class="py-2.5 px-3 font-bold text-white">{{ $row['ram_generation'] ?? '-' }}</td>
                                <td class="py-2.5 px-3 text-rf-textSec">{{ $row['brand_group'] ?? '-' }}</td>
                                <td class="py-2.5 px-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-medium
                                        {{ ($row['condition_group'] ?? '') === 'Baru' ? 'bg-rf-success/15 text-rf-success border border-rf-success/30' : 'bg-rf-bg text-rf-textSec border border-rf-elevated' }}">
                                        {{ $row['condition_group'] ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-2.5 px-3 text-white">{{ (int)($row['capacity_gb'] ?? 0) }} GB</td>
                                <td class="py-2.5 px-3 text-rf-cyan">{{ (int)($row['bus_speed_mhz'] ?? 0) }} MHz</td>
                                <td class="py-2.5 px-3 text-rf-textSec">{{ $row['unit_type'] ?? '-' }}</td>
                                <td class="py-2.5 px-3 text-rf-textSec">{{ $row['form_factor'] ?? '-' }}</td>
                                <td class="py-2.5 px-3 text-rf-textSec">{{ $row['is_ecc'] ?? '0' }}</td>
                                <td class="py-2.5 px-3 font-bold text-rf-cyan glow-cyan">${{ number_format((float)($row['price'] ?? 0), 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-6 text-center text-rf-muted">Tidak ada data pratinjau yang ditemukan.</td>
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
     * Visualisasi Agregasi Komposisi Dataset (Chart.js Retro-Futurism).
     */
    document.addEventListener('DOMContentLoaded', function () {
        const rawJsonEl = document.getElementById('dataset-charts-json');
        const datasetCharts = rawJsonEl ? JSON.parse(rawJsonEl.textContent || '{}') : {};

        // 1. Distribusi Kapasitas dalam Dataset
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
                        backgroundColor: 'rgba(0, 229, 255, 0.85)',
                        borderColor: '#00E5FF',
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
                                label: (ctx) => ` ${ctx.parsed.y} baris sampel`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: 'rgba(23, 35, 59, 0.8)' },
                            title: { display: true, text: 'Jumlah Observasi' }
                        },
                        x: {
                            grid: { display: false },
                            title: { display: true, text: 'Kapasitas (GB)' }
                        }
                    }
                }
            });
        }

        // 2. Proporsi Generasi RAM (DDR4 vs DDR5)
        const elGen = document.getElementById('chartDataGen');
        if (elGen && datasetCharts.generation && datasetCharts.generation.labels) {
            const ctxGen = elGen.getContext('2d');
            new Chart(ctxGen, {
                type: 'doughnut',
                data: {
                    labels: datasetCharts.generation.labels,
                    datasets: [{
                        data: datasetCharts.generation.counts,
                        backgroundColor: [
                            'rgba(168, 85, 247, 0.85)',
                            'rgba(0, 229, 255, 0.85)'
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
                                label: (ctx) => ` ${ctx.label}: ${ctx.parsed} baris (${Math.round(ctx.parsed / 2700 * 100)}%)`
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
