@extends('layouts.app')

@section('content')
<!-- Top Gradient Banner -->
<section class="about-hero-gradient border-b border-gray-200/70 py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="max-w-3xl space-y-2.5">
                <span class="block text-xs sm:text-sm font-semibold text-ink-700">
                    Dataset &amp; Preprocessing
                </span>
                <h1 class="font-heading text-3xl sm:text-4xl font-medium text-ink-900 tracking-tight leading-tight">
                    Dataset &amp; Pipeline Preprocessing
                </h1>
                <p class="text-sm sm:text-base text-ink-700 leading-relaxed">
                    Transparansi struktur data mentah, proses pembersihan anomali berbasis regex, definisi 8 fitur input model, serta pratinjau data bersih siap latih.
                </p>
            </div>
            <div class="shrink-0">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold bg-white/90 border border-gray-200/90 text-ink-900 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    2.700 Baris Siap Latih
                </span>
            </div>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">

    <!-- 1. Ringkasan Dimensi Data -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="stagger-item bg-white p-6 rounded-2xl border border-gray-200/90 shadow-card">
            <span class="text-xs font-medium text-ink-500">Sumber Data</span>
            <span class="block font-heading text-2xl font-medium text-ink-900 mt-1.5">Kaggle</span>
            <span class="block text-xs text-ink-500 mt-1">kanchana1990 • Pasar AS</span>
        </div>

        <div class="stagger-item bg-white p-6 rounded-2xl border border-gray-200/90 shadow-card">
            <span class="text-xs font-medium text-ink-500">Dimensi Mentah</span>
            <span class="block font-heading text-2xl font-medium text-ink-900 mt-1.5">2.899 Baris</span>
            <span class="block text-xs text-ink-500 mt-1">17 kolom atribut awal</span>
        </div>

        <div class="stagger-item p-6 rounded-2xl pill-active-gradient border shadow-card">
            <span class="text-xs font-semibold text-ink-700">Data Bersih (Latih)</span>
            <span class="block font-heading text-2xl font-medium text-ink-900 mt-1.5">2.700 Baris</span>
            <span class="block text-xs text-ink-700 mt-1">100% bebas nilai kosong</span>
        </div>

        <div class="stagger-item bg-white p-6 rounded-2xl border border-gray-200/90 shadow-card">
            <span class="text-xs font-medium text-ink-500">Baris Dieliminasi</span>
            <span class="block font-heading text-2xl font-medium text-ink-900 mt-1.5">199 Baris</span>
            <span class="block text-xs text-ink-500 mt-1">Barang rusak, bulk, atau DDR3</span>
        </div>
    </section>

    <!-- 2. Tahapan Pembersihan Data -->
    <section class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/90 shadow-soft space-y-6">
        <div>
            <h2 class="font-heading text-lg sm:text-xl font-bold text-ink-900">
                Tahapan Pembersihan &amp; Rekayasa Fitur
            </h2>
            <p class="text-xs sm:text-sm text-ink-500 mt-1">
                Standarisasi atribut mentah menjadi fitur numerik dan kategorikal sebelum pelatihan model.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="p-5 rounded-2xl bg-surface-subtle border border-gray-200/80 flex flex-col justify-between space-y-4">
                <div class="space-y-1.5">
                    <span class="text-xs font-mono text-ink-400">Tahap 01</span>
                    <h3 class="font-heading text-base font-bold text-ink-900">Filter Listing Bukan Unit Normal</h3>
                    <p class="text-xs text-ink-500 leading-relaxed">
                        Menghapus 87 baris data dengan kategori kondisi "For parts or not working" serta iklan grosir (<em>bulk lot</em>) agar model tidak mempelajari harga rongsokan.
                    </p>
                </div>
                <div>
                    <span class="inline-block px-3 py-1 rounded-lg bg-ink-900 text-white text-[11px] font-semibold">
                        Outlier Removal
                    </span>
                </div>
            </div>

            <div class="p-5 rounded-2xl bg-surface-subtle border border-gray-200/80 flex flex-col justify-between space-y-4">
                <div class="space-y-1.5">
                    <span class="text-xs font-mono text-ink-400">Tahap 02</span>
                    <h3 class="font-heading text-base font-bold text-ink-900">Eliminasi Generasi Usang</h3>
                    <p class="text-xs text-ink-500 leading-relaxed">
                        Menghapus 93 baris generasi DDR3 ke bawah (DDR2, SDRAM) dan baris tidak lengkap, menyisakan pasar aktif DDR4 dan DDR5.
                    </p>
                </div>
                <div>
                    <span class="inline-block px-3 py-1 rounded-lg bg-ink-900 text-white text-[11px] font-semibold">
                        Domain Filtering
                    </span>
                </div>
            </div>

            <div class="p-5 rounded-2xl bg-surface-subtle border border-gray-200/80 flex flex-col justify-between space-y-4">
                <div class="space-y-1.5">
                    <span class="text-xs font-mono text-ink-400">Tahap 03</span>
                    <h3 class="font-heading text-base font-bold text-ink-900">Rekayasa Fitur Regex dari Judul</h3>
                    <p class="text-xs text-ink-500 leading-relaxed">
                        Mengekstrak <code class="font-mono text-ink-900 bg-white px-1 py-0.5 rounded border border-gray-200">bus_speed_mhz</code>, mendeteksi modul laptop (SODIMM) vs server (RDIMM), serta menambahkan flag biner <code class="font-mono text-ink-900 bg-white px-1 py-0.5 rounded border border-gray-200">is_ecc</code>.
                    </p>
                </div>
                <div>
                    <span class="inline-block px-3 py-1 rounded-lg bg-ink-900 text-white text-[11px] font-semibold">
                        Regex Extraction
                    </span>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Spesifikasi 8 Fitur Model -->
    <section class="bg-white rounded-3xl border border-gray-200/90 shadow-soft overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-gray-200/80">
            <h2 class="font-heading text-lg sm:text-xl font-bold text-ink-900">
                Spesifikasi 8 Fitur Model Machine Learning
            </h2>
            <p class="text-xs sm:text-sm text-ink-500 mt-1">
                Skema fitur masukan yang digunakan oleh pipeline Scikit-Learn saat pelatihan maupun inferensi API.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-surface-subtle text-ink-500 font-semibold border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-3.5">Nama Fitur</th>
                        <th class="px-6 py-3.5">Tipe Data</th>
                        <th class="px-6 py-3.5">Rentang / Kategori</th>
                        <th class="px-6 py-3.5">Peran Teknis</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200/80 text-ink-700">
                    <tr class="hover:bg-gray-50/80">
                        <td class="px-6 py-3.5 font-mono font-semibold text-ink-900">ram_generation</td>
                        <td class="px-6 py-3.5">Kategorikal</td>
                        <td class="px-6 py-3.5">DDR4, DDR5</td>
                        <td class="px-6 py-3.5">Membedakan tingkat harga arsitektur memori</td>
                    </tr>
                    <tr class="hover:bg-gray-50/80">
                        <td class="px-6 py-3.5 font-mono font-semibold text-ink-900">brand_group</td>
                        <td class="px-6 py-3.5">Kategorikal</td>
                        <td class="px-6 py-3.5">15 kategori (Corsair, G.Skill, Kingston, dll.)</td>
                        <td class="px-6 py-3.5">Mengakomodasi premi harga antar merek</td>
                    </tr>
                    <tr class="hover:bg-gray-50/80">
                        <td class="px-6 py-3.5 font-mono font-semibold text-ink-900">condition_group</td>
                        <td class="px-6 py-3.5">Kategorikal</td>
                        <td class="px-6 py-3.5">Baru, Bekas, Open box, Refurbished</td>
                        <td class="px-6 py-3.5">Menghitung depresiasi harga barang bekas</td>
                    </tr>
                    <tr class="hover:bg-gray-50/80">
                        <td class="px-6 py-3.5 font-mono font-semibold text-ink-900">capacity_gb</td>
                        <td class="px-6 py-3.5">Numerik</td>
                        <td class="px-6 py-3.5">4 GB – 512 GB</td>
                        <td class="px-6 py-3.5">Variabel pendorong harga paling dominan (bobot ~61.5%)</td>
                    </tr>
                    <tr class="hover:bg-gray-50/80">
                        <td class="px-6 py-3.5 font-mono font-semibold text-ink-900">bus_speed_mhz</td>
                        <td class="px-6 py-3.5">Numerik</td>
                        <td class="px-6 py-3.5">2133 MHz – 8000 MHz</td>
                        <td class="px-6 py-3.5">Kecepatan transfer modul (imputasi median per generasi)</td>
                    </tr>
                    <tr class="hover:bg-gray-50/80">
                        <td class="px-6 py-3.5 font-mono font-semibold text-ink-900">unit_type</td>
                        <td class="px-6 py-3.5">Kategorikal</td>
                        <td class="px-6 py-3.5">Single, Kit (2 keping)</td>
                        <td class="px-6 py-3.5">Membedakan keping tunggal vs bundel multi-keping</td>
                    </tr>
                    <tr class="hover:bg-gray-50/80">
                        <td class="px-6 py-3.5 font-mono font-semibold text-ink-900">form_factor</td>
                        <td class="px-6 py-3.5">Kategorikal</td>
                        <td class="px-6 py-3.5">Desktop (UDIMM), Laptop (SODIMM), Server (RDIMM)</td>
                        <td class="px-6 py-3.5">Membedakan ukuran fisik dan segmen perangkat</td>
                    </tr>
                    <tr class="hover:bg-gray-50/80">
                        <td class="px-6 py-3.5 font-mono font-semibold text-ink-900">is_ecc</td>
                        <td class="px-6 py-3.5">Numerik Biner</td>
                        <td class="px-6 py-3.5">0 (Non-ECC), 1 (ECC)</td>
                        <td class="px-6 py-3.5">Menandai fitur koreksi galat pada memori workstation/server</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- 4. Visualisasi Statistik Dataset -->
    <section class="reveal grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/90 shadow-soft">
            <h3 class="font-heading text-base font-bold text-ink-900 mb-1">Komposisi Kapasitas dalam Dataset</h3>
            <p class="text-xs text-ink-500 mb-5">Jumlah baris per kategori kapasitas (GB)</p>
            <div class="relative h-64 w-full">
                <canvas id="chartDataCap" aria-label="Grafik komposisi kapasitas RAM dalam dataset" role="img"></canvas>
            </div>
        </div>

        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/90 shadow-soft">
            <h3 class="font-heading text-base font-bold text-ink-900 mb-1">Proporsi Generasi DDR4 vs DDR5</h3>
            <p class="text-xs text-ink-500 mb-5">Keseimbangan komposisi data latih bersih (N = 2.700)</p>
            <div class="relative h-64 w-full">
                <canvas id="chartDataGen" aria-label="Grafik proporsi generasi DDR4 vs DDR5" role="img"></canvas>
            </div>
        </div>
    </section>

    <!-- 5. Pratinjau Data Bersih -->
    <section class="bg-white rounded-3xl border border-gray-200/90 shadow-soft overflow-hidden">
        <div class="p-6 sm:p-8 border-b border-gray-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="font-heading text-lg sm:text-xl font-bold text-ink-900">
                    Pratinjau Data Bersih (<span class="font-mono text-base font-semibold">ram_clean.csv</span>)
                </h2>
                <p class="text-xs text-ink-500 mt-1">
                    Menampilkan 25 sampel data siap latih dengan target harga pasar aktual (USD).
                </p>
            </div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-ink-700 self-start sm:self-auto">
                25 Sampel Pertama
            </span>
        </div>

        <div class="overflow-x-auto max-h-[480px]">
            <table class="w-full text-left text-xs whitespace-nowrap">
                <thead class="bg-surface-subtle text-ink-500 font-semibold border-b border-gray-200 sticky top-0">
                    <tr>
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">Generasi</th>
                        <th class="px-4 py-3">Merek</th>
                        <th class="px-4 py-3">Kondisi</th>
                        <th class="px-4 py-3 text-right">Kapasitas</th>
                        <th class="px-4 py-3 text-right">Kecepatan</th>
                        <th class="px-4 py-3">Tipe Unit</th>
                        <th class="px-4 py-3">Form Factor</th>
                        <th class="px-4 py-3 text-center">ECC</th>
                        <th class="px-4 py-3 text-right">Harga Aktual</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200/70 text-ink-700 font-mono">
                    @forelse($preview as $idx => $row)
                    <tr class="hover:bg-gray-50/90">
                        <td class="px-4 py-2.5 text-ink-400">{{ $idx + 1 }}</td>
                        <td class="px-4 py-2.5 font-sans">
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold {{ ($row['ram_generation'] ?? '') === 'DDR5' ? 'bg-cyan-50 text-sky-700 border border-cyan-200/80' : 'bg-gray-100 text-ink-700' }}">
                                {{ $row['ram_generation'] ?? '-' }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5 font-sans font-medium text-ink-900">{{ $row['brand_group'] ?? '-' }}</td>
                        <td class="px-4 py-2.5 font-sans">{{ $row['condition_group'] ?? '-' }}</td>
                        <td class="px-4 py-2.5 text-right font-semibold text-ink-900">{{ $row['capacity_gb'] ?? 0 }} GB</td>
                        <td class="px-4 py-2.5 text-right">{{ $row['bus_speed_mhz'] ?? 0 }} MHz</td>
                        <td class="px-4 py-2.5 font-sans">{{ $row['unit_type'] ?? '-' }}</td>
                        <td class="px-4 py-2.5 font-sans">{{ $row['form_factor'] ?? '-' }}</td>
                        <td class="px-4 py-2.5 text-center">{{ ($row['is_ecc'] ?? 0) == 1 ? 'Ya' : 'Tidak' }}</td>
                        <td class="px-4 py-2.5 text-right font-bold text-ink-900">${{ number_format((float)($row['price'] ?? 0), 2) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="px-6 py-8 text-center font-sans text-ink-500">
                            Data pratinjau tidak tersedia. Pastikan berkas ram_clean.csv berada di direktori resources/data/.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

<script id="dataset-charts-json" type="application/json">
    {!! json_encode($datasetCharts ?? []) !!}
</script>
@endsection