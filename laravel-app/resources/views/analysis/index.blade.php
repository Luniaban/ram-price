@extends('layouts.app')

@section('content')
<!-- Top Gradient Banner -->
<section class="about-hero-gradient border-b border-gray-200/70 py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="max-w-3xl space-y-2.5">
                <span class="block text-xs sm:text-sm font-semibold text-ink-700">
                    Analisis Pasar Empiris
                </span>
                <h1 class="font-heading text-3xl sm:text-4xl font-medium text-ink-900 tracking-tight leading-tight">
                    Analisis Sebaran Harga Pasar RAM
                </h1>
                <p class="text-sm sm:text-base text-ink-700 leading-relaxed">
                    Statistik deskriptif dan visualisasi pola harga berdasarkan 2.700 observasi pasar perangkat keras memori DDR4 dan DDR5.
                </p>
            </div>
            <div class="shrink-0">
                <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-semibold bg-white/90 border border-gray-200/90 text-ink-900 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-sky-500"></span>
                    N = 2.700 Observasi
                </span>
            </div>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12">

    <!-- 1. Ringkasan Metrik Statistik -->
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="stagger-item bg-white p-6 rounded-2xl border border-gray-200/90 shadow-card">
            <span class="text-xs font-medium text-ink-500">Harga Terendah</span>
            <span class="block font-heading text-2xl font-medium text-ink-900 mt-1.5">$10.00</span>
            <span class="block text-xs text-ink-500 mt-1">Listing DDR4 4GB / 8GB bekas</span>
        </div>

        <div class="stagger-item p-6 rounded-2xl pill-active-gradient border shadow-card">
            <span class="text-xs font-semibold text-ink-700">Harga Median</span>
            <span class="block font-heading text-2xl font-medium text-ink-900 mt-1.5">$160.00</span>
            <span class="block text-xs text-ink-700 mt-1">Nilai tengah pasar riil</span>
        </div>

        <div class="stagger-item bg-white p-6 rounded-2xl border border-gray-200/90 shadow-card">
            <span class="text-xs font-medium text-ink-500">Rata-Rata (Mean)</span>
            <span class="block font-heading text-2xl font-medium text-ink-900 mt-1.5">$244.45</span>
            <span class="block text-xs text-ink-500 mt-1">Dipengaruhi kit kapasitas enterprise</span>
        </div>

        <div class="stagger-item bg-white p-6 rounded-2xl border border-gray-200/90 shadow-card">
            <span class="text-xs font-medium text-ink-500">Harga Tertinggi</span>
            <span class="block font-heading text-2xl font-medium text-ink-900 mt-1.5">$6,000.00</span>
            <span class="block text-xs text-ink-500 mt-1">Kit modul server enterprise</span>
        </div>
    </section>

    <!-- 2. Temuan Utama Pasar -->
    <section class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/90 shadow-soft space-y-6">
        <div>
            <h2 class="font-heading text-lg sm:text-xl font-bold text-ink-900">
                Temuan Utama Dinamika Pasar
            </h2>
            <p class="text-xs sm:text-sm text-ink-500 mt-1">
                Ringkasan pola harga hasil eksplorasi data pada segmen konsumen hingga workstation.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="p-5 rounded-2xl bg-surface-subtle border border-gray-200/80 space-y-2">
                <span class="inline-block px-2.5 py-0.5 rounded-md bg-ink-900 text-white text-[11px] font-semibold">
                    Generasi
                </span>
                <h3 class="font-heading text-base font-bold text-ink-900">Disparitas DDR4 vs DDR5</h3>
                <p class="text-xs text-ink-500 leading-relaxed">
                    Median harga pasar DDR5 baru ($220.00) lebih dari dua kali lipat dibandingkan DDR4 baru ($84.99), mencerminkan biaya IC manajemen daya (PMIC) serta frekuensi transfer yang lebih tinggi.
                </p>
            </div>

            <div class="p-5 rounded-2xl bg-surface-subtle border border-gray-200/80 space-y-2">
                <span class="inline-block px-2.5 py-0.5 rounded-md bg-ink-900 text-white text-[11px] font-semibold">
                    Kapasitas
                </span>
                <h3 class="font-heading text-base font-bold text-ink-900">Faktor Penentu Utama</h3>
                <p class="text-xs text-ink-500 leading-relaxed">
                    Lonjakan harga tidak berjalan linier murni; transisi ke kit berkapasitas tinggi (64 GB hingga 256 GB) memicu kenaikan harga eksponensial karena kepadatan keping memori.
                </p>
            </div>

            <div class="p-5 rounded-2xl bg-surface-subtle border border-gray-200/80 space-y-2">
                <span class="inline-block px-2.5 py-0.5 rounded-md bg-ink-900 text-white text-[11px] font-semibold">
                    Kondisi Fisik
                </span>
                <h3 class="font-heading text-base font-bold text-ink-900">Depresiasi Unit Bekas</h3>
                <p class="text-xs text-ink-500 leading-relaxed">
                    Modul kondisi bekas (<em>Used</em>) menawarkan penghematan rata-rata sekitar 35% hingga 45% dibandingkan unit baru bersegel pada kapasitas setara.
                </p>
            </div>
        </div>
    </section>

    <!-- 3. Grafik Visualisasi Pasar -->
    <section class="reveal space-y-6">
        <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/90 shadow-soft">
            <div class="mb-5">
                <h3 class="font-heading text-base sm:text-lg font-bold text-ink-900">Distribusi Jumlah Listing per Rentang Harga (USD)</h3>
                <p class="text-xs text-ink-500 mt-0.5">Mayoritas transaksi ritel berada pada rentang $50 hingga $299 (skewness positif pada segmen server)</p>
            </div>
            <div class="relative h-72 w-full">
                <canvas id="chartPriceDist" aria-label="Grafik distribusi jumlah listing per rentang harga USD" role="img"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/90 shadow-soft">
                <div class="mb-5">
                    <h3 class="font-heading text-base font-bold text-ink-900">Median Harga Berdasarkan Kapasitas (GB)</h3>
                    <p class="text-xs text-ink-500 mt-0.5">Kenaikan median harga dari modul 4 GB hingga 256 GB (USD)</p>
                </div>
                <div class="relative h-64 w-full">
                    <canvas id="chartCapacity"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/90 shadow-soft">
                <div class="mb-5">
                    <h3 class="font-heading text-base font-bold text-ink-900">Perbandingan Median DDR4 vs DDR5 per Kondisi</h3>
                    <p class="text-xs text-ink-500 mt-0.5">Dampak status kondisi produk terhadap nilai pasar (USD)</p>
                </div>
                <div class="relative h-64 w-full">
                    <canvas id="chartGenCond"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/90 shadow-soft">
                <div class="mb-5">
                    <h3 class="font-heading text-base font-bold text-ink-900">Median Harga Top 10 Merek di Pasar</h3>
                    <p class="text-xs text-ink-500 mt-0.5">Perbedaan posisi harga antara merek konsumen &amp; server (USD)</p>
                </div>
                <div class="relative h-64 w-full">
                    <canvas id="chartBrand"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-gray-200/90 shadow-soft">
                <div class="mb-5">
                    <h3 class="font-heading text-base font-bold text-ink-900">Proporsi Segmen Perangkat (Form Factor)</h3>
                    <p class="text-xs text-ink-500 mt-0.5">Distribusi Desktop UDIMM, Laptop SODIMM, dan Server RDIMM</p>
                </div>
                <div class="relative h-64 w-full">
                    <canvas id="chartFormFactor"></canvas>
                </div>
            </div>
        </div>
    </section>

</div>

<script id="analytics-data-json" type="application/json">
    {!! json_encode($analytics ?? []) !!}
</script>
@endsection