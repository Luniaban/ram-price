@extends('layouts.app')

@section('content')
<div class="py-12 lg:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <!-- Page Header -->
        <div class="border-b border-brand-border pb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-teal">Data Engineering</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-brand-dark mt-2 tracking-tight">Dataset & Pipeline Preprocessing</h1>
            <p class="text-brand-muted text-base sm:text-lg mt-3 leading-relaxed">
                Dokumentasi transparansi data: sumber data mentah, proses pembersihan (*data cleaning*), rekayasa fitur dari teks judul, dan pratinjau data bersih.
            </p>
        </div>

        <!-- Metric Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-6">
            <div class="bg-brand-surface p-6 rounded-2xl border border-brand-border shadow-soft">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-muted">Sumber Data</span>
                <strong class="block text-xl font-bold text-brand-dark mt-1">Kaggle</strong>
                <p class="text-xs text-brand-muted mt-1">kanchana1990 (Pasar AS)</p>
            </div>
            <div class="bg-brand-surface p-6 rounded-2xl border border-brand-border shadow-soft">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-muted">Dimensi Mentah</span>
                <strong class="block text-xl font-bold text-brand-dark mt-1">2.899 Baris</strong>
                <p class="text-xs text-brand-muted mt-1">17 kolom awal</p>
            </div>
            <div class="bg-brand-surface p-6 rounded-2xl border border-brand-border shadow-soft">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-teal">Data Bersih (Latih)</span>
                <strong class="block text-xl font-bold text-brand-teal mt-1">2.700 Baris</strong>
                <p class="text-xs text-brand-muted mt-1">100% bebas nilai null</p>
            </div>
            <div class="bg-brand-surface p-6 rounded-2xl border border-brand-border shadow-soft">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-muted">Baris Dibuang</span>
                <strong class="block text-xl font-bold text-red-600 mt-1">199 Baris</strong>
                <p class="text-xs text-brand-muted mt-1">Barang rusak / rongsok / DDR3</p>
            </div>
        </div>

        <!-- Cleaning Steps Detail -->
        <div class="bg-brand-surface rounded-2xl border border-brand-border shadow-soft p-6 sm:p-8 space-y-6">
            <div>
                <h3 class="text-xl font-bold text-brand-dark">Tahapan Pembersihan Data (Data Cleaning Pipeline)</h3>
                <p class="text-xs text-brand-muted mt-1">Langkah-langkah yang dieksekusi pada skrip <code>train_model.py</code> sebelum model dilatih:</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-2">
                <div class="p-5 rounded-xl bg-brand-bg border border-brand-border space-y-2">
                    <span class="w-7 h-7 rounded-lg bg-red-100 text-red-700 flex items-center justify-center font-bold text-xs">1</span>
                    <strong class="block text-sm text-brand-dark">Filter Listing Bukan Unit Normal</strong>
                    <p class="text-xs text-brand-muted leading-relaxed">
                        Menghapus baris yang memuat kata kunci seperti <code>lot of</code>, <code>batch of</code>, <code>bulk</code>, <code>filler</code>, <code>box only</code>, <code>for parts</code>, <code>not working</code>, atau <code>heatsink only</code>.
                    </p>
                </div>

                <div class="p-5 rounded-xl bg-brand-bg border border-brand-border space-y-2">
                    <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-xs">2</span>
                    <strong class="block text-sm text-brand-dark">Eliminasi Generasi Usang</strong>
                    <p class="text-xs text-brand-muted leading-relaxed">
                        Listing memori DDR3 dibuang karena hanya terdapat 2 sampel di seluruh dataset, sehingga fokus model dipusatkan pada ekosistem modern DDR4 dan DDR5.
                    </p>
                </div>

                <div class="p-5 rounded-xl bg-brand-bg border border-brand-border space-y-2">
                    <span class="w-7 h-7 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs">3</span>
                    <strong class="block text-sm text-brand-dark">Rekayasa Fitur Regex dari Judul</strong>
                    <p class="text-xs text-brand-muted leading-relaxed">
                        Kecepatan bus MHz diekstrak dari format JEDEC/PC rate (misal PC4-21300 $\to$ 2666 MHz). Form factor dan dukungan ECC juga diekstrak dari teks judul listing.
                    </p>
                </div>
            </div>
        </div>

        <!-- Features Table -->
        <div class="bg-brand-surface rounded-2xl border border-brand-border shadow-soft p-6 sm:p-8 space-y-4">
            <div>
                <h3 class="text-xl font-bold text-brand-dark">Spesifikasi 8 Fitur Model Machine Learning</h3>
                <p class="text-xs text-brand-muted mt-1">Diproses melalui Scikit-Learn <code>ColumnTransformer</code> menjadi 29 dimensi fitur siap inferensi.</p>
            </div>

            <div class="overflow-x-auto pt-2">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead>
                        <tr class="border-b border-brand-border text-brand-muted uppercase text-xs">
                            <th class="py-3 px-4">Nama Fitur</th>
                            <th class="py-3 px-4">Tipe Data</th>
                            <th class="py-3 px-4">Metode Preprocessing</th>
                            <th class="py-3 px-4">Kategori / Batas Nilai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border text-brand-dark">
                        <tr>
                            <td class="py-3 px-4 font-mono font-bold text-brand-teal">ram_generation</td>
                            <td class="py-3 px-4">Kategorikal</td>
                            <td class="py-3 px-4">OneHotEncoder (2 kolom)</td>
                            <td class="py-3 px-4">DDR4, DDR5</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-mono font-bold text-brand-teal">brand_group</td>
                            <td class="py-3 px-4">Kategorikal</td>
                            <td class="py-3 px-4">OneHotEncoder (15 kolom)</td>
                            <td class="py-3 px-4">14 Merek Utama + "Lainnya"</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-mono font-bold text-brand-teal">condition_group</td>
                            <td class="py-3 px-4">Kategorikal</td>
                            <td class="py-3 px-4">OneHotEncoder (4 kolom)</td>
                            <td class="py-3 px-4">Baru, Bekas, Open box, Refurbished</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-mono font-bold text-brand-teal">capacity_gb</td>
                            <td class="py-3 px-4">Numerikal</td>
                            <td class="py-3 px-4">SimpleImputer (strategy='median')</td>
                            <td class="py-3 px-4">4 s/d 512 GB (rentang latih)</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-mono font-bold text-brand-teal">bus_speed_mhz</td>
                            <td class="py-3 px-4">Numerikal</td>
                            <td class="py-3 px-4">SimpleImputer (strategy='median')</td>
                            <td class="py-3 px-4">DDR4: 2133–3200, DDR5: 4800–8000</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-mono font-bold text-brand-teal">unit_type</td>
                            <td class="py-3 px-4">Kategorikal</td>
                            <td class="py-3 px-4">OneHotEncoder (2 kolom)</td>
                            <td class="py-3 px-4">Single, Kit (2 keping)</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-mono font-bold text-brand-teal">form_factor</td>
                            <td class="py-3 px-4">Kategorikal</td>
                            <td class="py-3 px-4">OneHotEncoder (3 kolom)</td>
                            <td class="py-3 px-4">Desktop (UDIMM), Laptop (SODIMM), Server (RDIMM)</td>
                        </tr>
                        <tr>
                            <td class="py-3 px-4 font-mono font-bold text-brand-teal">is_ecc</td>
                            <td class="py-3 px-4">Numerikal Biner</td>
                            <td class="py-3 px-4">SimpleImputer (strategy='median')</td>
                            <td class="py-3 px-4">0 (Non-ECC), 1 (ECC)</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Dataset Visual Statistics (Chart.js) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Chart 1: Capacity Distribution in Dataset -->
            <div class="bg-brand-surface rounded-2xl border border-brand-border shadow-soft p-6 sm:p-8 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-base font-bold text-brand-dark">Distribusi Kapasitas dalam Dataset</h4>
                        <p class="text-xs text-brand-muted">Frekuensi kemunculan modul RAM per kapasitas (GB)</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-brand-teal/10 text-brand-teal">Bar Chart</span>
                </div>
                <div class="relative h-64">
                    <canvas id="chartDataCap"></canvas>
                </div>
            </div>

            <!-- Chart 2: Generation Composition & Condition Breakdown -->
            <div class="bg-brand-surface rounded-2xl border border-brand-border shadow-soft p-6 sm:p-8 space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-base font-bold text-brand-dark">Proporsi Generasi RAM (DDR4 vs DDR5)</h4>
                        <p class="text-xs text-brand-muted">Keseimbangan kelas data latih (2.700 baris)</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-md text-[11px] font-semibold bg-brand-teal/10 text-brand-teal">Doughnut</span>
                </div>
                <div class="relative h-64 flex items-center justify-center">
                    <canvas id="chartDataGen"></canvas>
                </div>
            </div>
        </div>

        <!-- Data Preview Table (Real Rows from ram_clean.csv) -->
        <div class="bg-brand-surface rounded-2xl border border-brand-border shadow-soft p-6 sm:p-8 space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h3 class="text-xl font-bold text-brand-dark">Pratinjau Data Bersih (ram_clean.csv)</h3>
                    <p class="text-xs text-brand-muted mt-0.5">Menampilkan 25 baris pertama data yang digunakan untuk melatih model.</p>
                </div>
                <span class="text-xs px-2.5 py-1 rounded-md bg-brand-bg border border-brand-border font-mono">
                    Total: 2.700 Baris
                </span>
            </div>

            <div class="overflow-x-auto pt-2 border border-brand-border rounded-xl">
                <table class="w-full text-left text-xs whitespace-nowrap">
                    <thead class="bg-brand-bg border-b border-brand-border text-brand-dark font-semibold">
                        <tr>
                            <th class="py-2.5 px-3">#</th>
                            <th class="py-2.5 px-3">Generasi</th>
                            <th class="py-2.5 px-3">Merek</th>
                            <th class="py-2.5 px-3">Kondisi</th>
                            <th class="py-2.5 px-3">Kapasitas</th>
                            <th class="py-2.5 px-3">Kecepatan</th>
                            <th class="py-2.5 px-3">Unit</th>
                            <th class="py-2.5 px-3">Form Factor</th>
                            <th class="py-2.5 px-3">ECC</th>
                            <th class="py-2.5 px-3 font-bold text-brand-teal">Harga (USD)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border">
                        @forelse($preview as $idx => $row)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-2 px-3 text-brand-muted font-mono">{{ $idx + 1 }}</td>
                                <td class="py-2 px-3 font-semibold">{{ $row['ram_generation'] ?? '-' }}</td>
                                <td class="py-2 px-3">{{ $row['brand_group'] ?? '-' }}</td>
                                <td class="py-2 px-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-medium
                                        {{ ($row['condition_group'] ?? '') === 'Baru' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $row['condition_group'] ?? '-' }}
                                    </span>
                                </td>
                                <td class="py-2 px-3 font-mono">{{ (int)($row['capacity_gb'] ?? 0) }} GB</td>
                                <td class="py-2 px-3 font-mono">{{ (int)($row['bus_speed_mhz'] ?? 0) }} MHz</td>
                                <td class="py-2 px-3">{{ $row['unit_type'] ?? '-' }}</td>
                                <td class="py-2 px-3">{{ $row['form_factor'] ?? '-' }}</td>
                                <td class="py-2 px-3 font-mono">{{ $row['is_ecc'] ?? '0' }}</td>
                                <td class="py-2 px-3 font-mono font-bold text-brand-teal">${{ number_format((float)($row['price'] ?? 0), 2) }}</td>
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
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const datasetCharts = @json($datasetCharts ?? []);

        // Chart 1: Capacity Distribution in Dataset
        if (datasetCharts.capacity) {
            const ctxCap = document.getElementById('chartDataCap').getContext('2d');
            new Chart(ctxCap, {
                type: 'bar',
                data: {
                    labels: datasetCharts.capacity.labels,
                    datasets: [{
                        label: 'Jumlah Baris Data',
                        data: datasetCharts.capacity.counts,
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
                                label: (ctx) => ` ${ctx.parsed.y} sampel (${Math.round(ctx.parsed.y / 2700 * 100)}%)`
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { callback: (v) => v }
                        }
                    }
                }
            });
        }

        // Chart 2: Generation Proportion
        if (datasetCharts.generation) {
            const ctxGen = document.getElementById('chartDataGen').getContext('2d');
            new Chart(ctxGen, {
                type: 'doughnut',
                data: {
                    labels: datasetCharts.generation.labels,
                    datasets: [{
                        data: datasetCharts.generation.counts,
                        backgroundColor: ['#257D7D', '#062A2C'],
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
