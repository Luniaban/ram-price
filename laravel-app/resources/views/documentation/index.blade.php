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
                    <span>System Specifications & Contracts</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-brand-dark mt-3 tracking-tight">Dokumentasi Teknis & Arsitektur Sistem</h1>
                <p class="text-brand-muted text-base sm:text-lg mt-3 max-w-3xl leading-relaxed">
                    Panduan menyeluruh dari proses pengumpulan data, rekayasa fitur, pemodelan machine learning, arsitektur decoupled services, hingga deployment produksi.
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <span class="px-3.5 py-1.5 rounded-full text-xs font-mono font-semibold bg-white border border-brand-border text-brand-dark shadow-sm">
                    API Protocol: REST/JSON
                </span>
            </div>
        </div>

        <!-- Section 1: Methodology Roadmap -->
        <div class="bg-white rounded-3xl border border-brand-border/80 shadow-soft p-6 sm:p-10 space-y-6">
            <div class="border-b border-brand-border pb-4 flex items-center justify-between">
                <div>
                    <span class="text-xs font-mono font-bold text-brand-teal uppercase">Bagian 1</span>
                    <h3 class="text-xl font-extrabold text-brand-dark mt-0.5">Alur Metodologi Machine Learning</h3>
                </div>
                <span class="text-xs font-mono text-brand-muted bg-brand-bg px-2.5 py-1 rounded-lg">4-STAGE PIPELINE</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                <div class="p-6 rounded-2xl bg-brand-bg/70 border border-brand-border space-y-2 hover:border-brand-teal/40 transition-all">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-brand-teal/10 text-brand-teal flex items-center justify-center font-bold text-xs">1</span>
                        <strong class="text-brand-dark font-extrabold block">Pengumpulan Data (Data Collection)</strong>
                    </div>
                    <p class="text-xs text-brand-muted leading-relaxed pl-8">
                        Dataset bersumber dari Kaggle (<em>E-Commerce RAM Pricing Intelligence 2026</em> oleh kanchana1990) yang mencakup 2.899 listing memori DDR4 dan DDR5 pada pasar e-commerce Amerika Serikat (Maret–April 2026).
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-brand-bg/70 border border-brand-border space-y-2 hover:border-brand-teal/40 transition-all">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-brand-teal/10 text-brand-teal flex items-center justify-center font-bold text-xs">2</span>
                        <strong class="text-brand-dark font-extrabold block">Pembersihan Data (Data Cleaning)</strong>
                    </div>
                    <p class="text-xs text-brand-muted leading-relaxed pl-8">
                        Eliminasi 199 baris listing abnormal seperti aksesoris heatsink, kotak kosong, barang rongsok/for parts, unit bulk, dan DDR3, menghasilkan 2.700 baris data bersih siap latih (0 missing values).
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-brand-bg/70 border border-brand-border space-y-2 hover:border-brand-teal/40 transition-all">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-brand-teal/10 text-brand-teal flex items-center justify-center font-bold text-xs">3</span>
                        <strong class="text-brand-dark font-extrabold block">Rekayasa Fitur (Feature Engineering)</strong>
                    </div>
                    <p class="text-xs text-brand-muted leading-relaxed pl-8">
                        Penerapan regular expression (regex) pada teks judul untuk mengekstrak frekuensi bus MHz (termasuk konversi PC rate seperti PC4-21300 $\to$ 2666 MHz), deteksi SODIMM/RDIMM, dan flag error-correcting code (ECC).
                    </p>
                </div>

                <div class="p-6 rounded-2xl bg-brand-bg/70 border border-brand-border space-y-2 hover:border-brand-teal/40 transition-all">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-brand-teal/10 text-brand-teal flex items-center justify-center font-bold text-xs">4</span>
                        <strong class="text-brand-dark font-extrabold block">Transformasi Target & Evaluasi</strong>
                    </div>
                    <p class="text-xs text-brand-muted leading-relaxed pl-8">
                        Nilai harga ditransformasikan ke <code>log1p(price)</code> untuk mengatasi skewness, dievaluasi pada 20% test set (540 sampel) dengan metrik MAE, RMSE, $R^2$ log, dan Median APE (9.096%).
                    </p>
                </div>
            </div>
        </div>

        <!-- Section 2: Architecture & Deployment -->
        <div class="bg-white rounded-3xl border border-brand-border/80 shadow-soft p-6 sm:p-10 space-y-6">
            <div class="border-b border-brand-border pb-4 flex items-center justify-between">
                <div>
                    <span class="text-xs font-mono font-bold text-brand-teal uppercase">Bagian 2</span>
                    <h3 class="text-xl font-extrabold text-brand-dark mt-0.5">Arsitektur Dua Layanan (Decoupled Architecture)</h3>
                </div>
                <span class="text-xs font-mono text-brand-teal bg-brand-teal/10 px-2.5 py-1 rounded-lg">MICROSERVICES</span>
            </div>

            <p class="text-sm text-brand-muted leading-relaxed">
                Sistem mengadopsi pemisahan tugas (*separation of concerns*) yang jelas antara presentasi web dan komputasi inferensi numerik:
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                <div class="border border-brand-border rounded-2xl p-6 space-y-3 bg-brand-bg/40 hover:border-brand-teal/40 transition-all">
                    <div class="flex items-center justify-between">
                        <strong class="text-base text-brand-dark font-extrabold">Layanan Web (Laravel 10)</strong>
                        <span class="px-2.5 py-1 rounded text-xs bg-brand-teal/10 text-brand-teal font-bold font-mono">Port 8001</span>
                    </div>
                    <ul class="text-xs text-brand-muted space-y-2 list-disc list-inside leading-relaxed">
                        <li>Bertanggung jawab merender antarmuka publik responsif menggunakan Blade dan Tailwind CSS.</li>
                        <li>Memproses navigasi, validasi input formulir, dan perhitungan kurs konversi USD ke IDR.</li>
                        <li>Menyajikan visualisasi analitik pasar interaktif melalui Chart.js.</li>
                        <li>Berkomunikasi secara aman dengan Python API menggunakan Laravel HTTP Client.</li>
                    </ul>
                </div>

                <div class="border border-brand-border rounded-2xl p-6 space-y-3 bg-brand-bg/40 hover:border-brand-teal/40 transition-all">
                    <div class="flex items-center justify-between">
                        <strong class="text-base text-brand-dark font-extrabold">Layanan Inferensi (FastAPI)</strong>
                        <span class="px-2.5 py-1 rounded text-xs bg-brand-dark/10 text-brand-dark font-bold font-mono">Port 8000</span>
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
                <h4 class="text-sm font-extrabold text-brand-dark">Pilihan Arsitektur Deployment Produksi</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs text-brand-muted">
                    <div class="p-5 rounded-2xl bg-brand-bg/70 border border-brand-border">
                        <strong class="text-brand-dark font-bold block mb-1">Opsi A: Single VPS / Server</strong>
                        Laravel (Nginx + PHP-FPM) dan FastAPI (Uvicorn + Systemd) berjalan pada satu server VPS yang sama, berkomunikasi lewat internal loopback (<code>127.0.0.1:8000</code>).
                    </div>
                    <div class="p-5 rounded-2xl bg-brand-bg/70 border border-brand-border">
                        <strong class="text-brand-dark font-bold block mb-1">Opsi B: Multi-Host / Cloud</strong>
                        Laravel di-hosting pada layanan web PHP, sedangkan FastAPI di-hosting pada container engine (misalnya Railway/Docker), berkomunikasi via HTTPS dengan API token protection.
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: REST API Reference -->
        <div class="bg-white rounded-3xl border border-brand-border/80 shadow-soft p-6 sm:p-10 space-y-6">
            <div class="border-b border-brand-border pb-4 flex items-center justify-between">
                <div>
                    <span class="text-xs font-mono font-bold text-brand-teal uppercase">Bagian 3</span>
                    <h3 class="text-xl font-extrabold text-brand-dark mt-0.5">Spesifikasi Endpoint REST API</h3>
                </div>
                <span class="text-xs font-mono text-brand-muted bg-brand-bg px-2.5 py-1 rounded-lg">HTTP SPEC</span>
            </div>

            <div class="space-y-5">
                <!-- Endpoint 1 -->
                <div class="p-5 rounded-2xl bg-brand-bg/60 border border-brand-border space-y-3 hover:border-brand-teal/40 transition-all">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 font-bold font-mono text-xs">GET</span>
                            <span class="font-mono font-extrabold text-brand-dark text-sm">/health</span>
                        </div>
                        <span class="text-brand-muted text-xs">Pemeriksaan Kesiapan Layanan</span>
                    </div>
                    <p class="text-xs text-brand-muted">Mengembalikan status model, nama model, versi scikit-learn, dan versi Python.</p>
                    <div class="p-3.5 rounded-xl bg-brand-dark text-brand-cyan font-mono text-[11px] overflow-x-auto">
                        {"status": "healthy", "service": "RAM Price Prediction API", "model_loaded": true, "version": "1.0.0"}
                    </div>
                </div>

                <!-- Endpoint 2 -->
                <div class="p-5 rounded-2xl bg-brand-bg/60 border border-brand-border space-y-3 hover:border-brand-teal/40 transition-all">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-100 text-emerald-800 font-bold font-mono text-xs">GET</span>
                            <span class="font-mono font-extrabold text-brand-dark text-sm">/metadata</span>
                        </div>
                        <span class="text-brand-muted text-xs">Metadata Kategori & Opsi</span>
                    </div>
                    <p class="text-xs text-brand-muted">Mengembalikan 15 brand valid, kecepatan yang didukung per generasi, kapasitas, dan metrik.</p>
                    <div class="p-3.5 rounded-xl bg-brand-dark text-white/90 font-mono text-[11px] overflow-x-auto">
                        {"model_name": "Random Forest", "tree_count": 300, "metrics": {"mape": "9.096%", "r2": 0.897}}
                    </div>
                </div>

                <!-- Endpoint 3 -->
                <div class="p-5 rounded-2xl bg-brand-bg/60 border border-brand-border space-y-3 hover:border-brand-teal/40 transition-all">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="px-2.5 py-1 rounded-lg bg-brand-teal text-white font-bold font-mono text-xs">POST</span>
                            <span class="font-mono font-extrabold text-brand-dark text-sm">/predict</span>
                        </div>
                        <span class="text-brand-muted text-xs">Inferensi Estimasi Harga RAM</span>
                    </div>
                    <p class="text-xs text-brand-muted">Menerima payload JSON 8 fitur dan mengembalikan estimasi titik harga beserta batas bawah P10 dan batas atas P90.</p>
                    <div class="p-3.5 rounded-xl bg-brand-dark text-white/90 font-mono text-[11px] overflow-x-auto space-y-1">
                        <span class="text-brand-cyan block">// Request Payload:</span>
                        <span>{"ram_generation": "DDR5", "brand_group": "Corsair", "capacity_gb": 32, "bus_speed_mhz": 6000, ...}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
