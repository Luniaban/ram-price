@extends('layouts.app')

@section('content')
<div class="py-12 lg:py-16">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <!-- Page Header -->
        <div class="border-b border-brand-border pb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-teal">Technical Reference</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-brand-dark mt-2 tracking-tight">Dokumentasi Teknis & Arsitektur Sistem</h1>
            <p class="text-brand-muted text-base sm:text-lg mt-3 leading-relaxed">
                Panduan menyeluruh dari proses pengumpulan data, rekayasa fitur, pemodelan machine learning, arsitektur decoupled services, hingga deployment produksi.
            </p>
        </div>

        <!-- Section 1: Methodology Roadmap -->
        <div class="bg-brand-surface rounded-2xl border border-brand-border shadow-soft p-6 sm:p-8 space-y-6">
            <div class="border-b border-brand-border pb-4">
                <span class="text-xs font-bold text-brand-teal uppercase">Bagian 1</span>
                <h3 class="text-xl font-bold text-brand-dark mt-1">Alur Metodologi Machine Learning</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                <div class="p-4 rounded-xl bg-brand-bg border border-brand-border space-y-2">
                    <strong class="text-brand-dark font-bold block">1. Pengumpulan Data (Data Collection)</strong>
                    <p class="text-xs text-brand-muted leading-relaxed">
                        Dataset bersumber dari Kaggle (<em>E-Commerce RAM Pricing Intelligence 2026</em> oleh kanchana1990) yang mencakup 2.899 listing memori DDR4 dan DDR5 pada pasar e-commerce Amerika Serikat (Maret–April 2026).
                    </p>
                </div>

                <div class="p-4 rounded-xl bg-brand-bg border border-brand-border space-y-2">
                    <strong class="text-brand-dark font-bold block">2. Pembersihan Data (Data Cleaning)</strong>
                    <p class="text-xs text-brand-muted leading-relaxed">
                        Eliminasi 199 baris listing abnormal seperti aksesoris heatsink, kotak kosong, barang rongsok/for parts, unit bulk, dan DDR3, menghasilkan 2.700 baris data bersih siap latih (0 missing values).
                    </p>
                </div>

                <div class="p-4 rounded-xl bg-brand-bg border border-brand-border space-y-2">
                    <strong class="text-brand-dark font-bold block">3. Rekayasa Fitur (Feature Engineering)</strong>
                    <p class="text-xs text-brand-muted leading-relaxed">
                        Penerapan regular expression (regex) pada teks judul untuk mengekstrak frekuensi bus MHz (termasuk konversi PC rate seperti PC4-21300 $\to$ 2666 MHz), deteksi SODIMM/RDIMM, dan flag error-correcting code (ECC).
                    </p>
                </div>

                <div class="p-4 rounded-xl bg-brand-bg border border-brand-border space-y-2">
                    <strong class="text-brand-dark font-bold block">4. Transformasi Target & Evaluasi</strong>
                    <p class="text-xs text-brand-muted leading-relaxed">
                        Nilai harga ditransformasikan ke <code>log1p(price)</code> untuk mengatasi skewness, dievaluasi pada 20% test set (540 sampel) dengan metrik MAE, RMSE, $R^2$ log, dan Median APE (9.096%).
                    </p>
                </div>
            </div>
        </div>

        <!-- Section 2: Architecture & Deployment -->
        <div class="bg-brand-surface rounded-2xl border border-brand-border shadow-soft p-6 sm:p-8 space-y-6">
            <div class="border-b border-brand-border pb-4">
                <span class="text-xs font-bold text-brand-teal uppercase">Bagian 2</span>
                <h3 class="text-xl font-bold text-brand-dark mt-1">Arsitektur Dua Layanan (Decoupled Architecture)</h3>
            </div>

            <p class="text-sm text-brand-muted leading-relaxed">
                Sistem mengadopsi pemisahan tugas (*separation of concerns*) yang jelas antara presentasi web dan komputasi inferensi numerik:
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                <div class="border border-brand-border rounded-xl p-5 space-y-3 bg-white">
                    <div class="flex items-center justify-between">
                        <strong class="text-base text-brand-dark font-bold">Layanan Web (Laravel 10)</strong>
                        <span class="px-2.5 py-1 rounded text-xs bg-brand-teal/10 text-brand-teal font-semibold">Web Server</span>
                    </div>
                    <ul class="text-xs text-brand-muted space-y-2 list-disc list-inside leading-relaxed">
                        <li>Bertanggung jawab merender antarmuka publik responsif menggunakan Blade dan Tailwind CSS.</li>
                        <li>Memproses navigasi, validasi input formulir, dan perhitungan kurs konversi USD ke IDR.</li>
                        <li>Menyajikan visualisasi analitik pasar interaktif melalui Chart.js.</li>
                        <li>Berkomunikasi secara aman dengan Python API menggunakan Laravel HTTP Client.</li>
                    </ul>
                </div>

                <div class="border border-brand-border rounded-xl p-5 space-y-3 bg-white">
                    <div class="flex items-center justify-between">
                        <strong class="text-base text-brand-dark font-bold">Layanan Inferensi (FastAPI)</strong>
                        <span class="px-2.5 py-1 rounded text-xs bg-brand-dark/10 text-brand-dark font-semibold">Microservice</span>
                    </div>
                    <ul class="text-xs text-brand-muted space-y-2 list-disc list-inside leading-relaxed">
                        <li>Memuat model biner <code>ram_model.pkl</code> ke memori sekali saat startup via lifespan.</li>
                        <li>Menjalankan preprocessing otomatis melalui Scikit-Learn <code>ColumnTransformer</code>.</li>
                        <li>Mengeksekusi inferensi pada 300 pohon Random Forest.</li>
                        <li>Menghitung titik estimasi dan batas persentil P10 dan P90.</li>
                    </ul>
                </div>
            </div>

            <!-- Deployment Options -->
            <div class="pt-4 border-t border-brand-border space-y-3">
                <h4 class="text-sm font-bold text-brand-dark">Pilihan Arsitektur Deployment Produksi</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs text-brand-muted">
                    <div class="p-4 rounded-xl bg-brand-bg border border-brand-border">
                        <strong class="text-brand-dark block mb-1">Opsi A: Single VPS / Server</strong>
                        Laravel (Nginx + PHP-FPM) dan FastAPI (Uvicorn + Systemd) berjalan pada satu server VPS yang sama, berkomunikasi lewat internal loopback (<code>127.0.0.1:8000</code>).
                    </div>
                    <div class="p-4 rounded-xl bg-brand-bg border border-brand-border">
                        <strong class="text-brand-dark block mb-1">Opsi B: Multi-Host / Cloud</strong>
                        Laravel di-hosting pada layanan web PHP, sedangkan FastAPI di-hosting pada container engine (misalnya Railway/Docker), berkomunikasi via HTTPS dengan API token protection.
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: REST API Reference -->
        <div class="bg-brand-surface rounded-2xl border border-brand-border shadow-soft p-6 sm:p-8 space-y-6">
            <div class="border-b border-brand-border pb-4">
                <span class="text-xs font-bold text-brand-teal uppercase">Bagian 3</span>
                <h3 class="text-xl font-bold text-brand-dark mt-1">Spesifikasi Endpoint REST API</h3>
            </div>

            <div class="space-y-4 font-mono text-xs">
                <!-- Endpoint 1 -->
                <div class="p-4 rounded-xl bg-brand-bg border border-brand-border space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold">GET</span>
                            <span class="font-bold text-brand-dark text-sm">/health</span>
                        </div>
                        <span class="text-brand-muted font-sans text-xs">Pemeriksaan Kesiapan Layanan</span>
                    </div>
                    <p class="font-sans text-xs text-brand-muted">Mengembalikan status model, nama model, versi scikit-learn, dan versi Python.</p>
                </div>

                <!-- Endpoint 2 -->
                <div class="p-4 rounded-xl bg-brand-bg border border-brand-border space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold">GET</span>
                            <span class="font-bold text-brand-dark text-sm">/metadata</span>
                        </div>
                        <span class="text-brand-muted font-sans text-xs">Metadata Kategori & Opsi</span>
                    </div>
                    <p class="font-sans text-xs text-brand-muted">Mengembalikan 15 brand valid, kecepatan yang didukung per generasi, kapasitas, dan metrik.</p>
                </div>

                <!-- Endpoint 3 -->
                <div class="p-4 rounded-xl bg-brand-bg border border-brand-border space-y-2">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded bg-blue-100 text-blue-800 font-bold">POST</span>
                            <span class="font-bold text-brand-dark text-sm">/predict</span>
                        </div>
                        <span class="text-brand-muted font-sans text-xs">Inferensi Estimasi Harga RAM</span>
                    </div>
                    <p class="font-sans text-xs text-brand-muted">Menerima payload JSON 8 fitur dan mengembalikan estimasi titik harga beserta batas bawah P10 dan batas atas P90.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
