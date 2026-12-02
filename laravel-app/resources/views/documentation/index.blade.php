@extends('layouts.app')

@section('content')
<div class="py-10 lg:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Page Header -->
        <div class="border-b border-ink-900 pb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md text-xs font-mono font-semibold bg-brand text-ink-900 border border-ink-900 ">
                    <span class="w-1.5 h-1.5 rounded-full bg-ink-900"></span>
                    Spesifikasi dan kontrak sistem
                </div>
                <br><br>
                <h1 class="hl-lime font-heading text-2xl sm:text-4xl font-medium text-ink-900 mt-2 tracking-tight">
                    Dokumentasi Teknis & Arsitektur Sistem
                </h1>
                <p class="text-ink-700 text-sm sm:text-base mt-2 max-w-3xl leading-relaxed">
                    Panduan menyeluruh dari proses pengumpulan data, rekayasa fitur, pemodelan machine learning, arsitektur decoupled services, hingga deployment produksi.
                </p>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <span class="px-3.5 py-2 rounded-xl text-xs font-mono font-semibold bg-white border border-ink-900 text-ink-900 ">
                    Protokol: REST / JSON
                </span>
            </div>
        </div>

        <!-- Section 1: Methodology Roadmap -->
        <div class="reveal bg-white rounded-2xl border border-ink-900 shadow-soft p-6 sm:p-7 space-y-4">
            <div class="border-b border-ink-900 pb-3 flex items-center justify-between">
                <div>
                    <span class="text-xs font-mono font-bold text-ink-900">Bagian 1</span>
                    <h3 class="font-heading text-lg font-bold text-ink-900 mt-0.5">Alur Metodologi Machine Learning</h3>
                </div>
                <span class="text-xs font-mono text-brand bg-ink-900 px-3 py-1 rounded-lg border border-ink-900">4 tahap</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm font-mono">
                <div class="p-5 rounded-xl bg-surface-subtle border border-ink-900 space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-brand text-ink-900 border border-ink-900 flex items-center justify-center font-bold text-xs ">1</span>
                        <strong class="font-heading text-ink-900 font-bold block text-sm">Pengumpulan Data (Data Collection)</strong>
                    </div>
                    <p class="text-xs text-ink-700 leading-relaxed pl-8 font-sans">
                        Dataset bersumber dari Kaggle (<em>E-Commerce RAM Pricing Intelligence 2026</em> oleh kanchana1990) yang mencakup 2.899 listing memori DDR4 dan DDR5 pada pasar e-commerce Amerika Serikat (Maret hingga April 2026).
                    </p>
                </div>

                <div class="p-5 rounded-xl bg-surface-subtle border border-ink-900 space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-brand text-ink-900 border border-ink-900 flex items-center justify-center font-bold text-xs ">2</span>
                        <strong class="font-heading text-ink-900 font-bold block text-sm">Pembersihan Data (Data Cleaning)</strong>
                    </div>
                    <p class="text-xs text-ink-700 leading-relaxed pl-8 font-sans">
                        Eliminasi 199 baris listing abnormal seperti aksesoris heatsink, kotak kosong, barang rongsok/for parts, unit bulk, dan DDR3, menghasilkan 2.700 baris data bersih siap latih (0 missing values).
                    </p>
                </div>

                <div class="p-5 rounded-xl bg-surface-subtle border border-ink-900 space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-brand text-ink-900 border border-ink-900 flex items-center justify-center font-bold text-xs ">3</span>
                        <strong class="font-heading text-ink-900 font-bold block text-sm">Rekayasa Fitur (Feature Engineering)</strong>
                    </div>
                    <p class="text-xs text-ink-700 leading-relaxed pl-8 font-sans">
                        Penerapan regular expression pada teks judul untuk mengekstrak frekuensi bus MHz (termasuk konversi PC rate ke clock MHz), deteksi SODIMM/RDIMM, dan flag error-correcting code (ECC).
                    </p>
                </div>

                <div class="p-5 rounded-xl bg-surface-subtle border border-ink-900 space-y-2">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-lg bg-brand text-ink-900 border border-ink-900 flex items-center justify-center font-bold text-xs ">4</span>
                        <strong class="font-heading text-ink-900 font-bold block text-sm">Transformasi Target & Evaluasi</strong>
                    </div>
                    <p class="text-xs text-ink-700 leading-relaxed pl-8 font-sans">
                        Nilai harga ditransformasikan ke <code>log1p(price)</code> untuk mengatasi skewness, dievaluasi pada 20% test set (540 sampel) dengan metrik MAE, RMSE, R² log (0.897), dan Median APE (9.096%).
                    </p>
                </div>
            </div>
        </div>

        <!-- Section 2: Architecture & Deployment -->
        <div class="reveal bg-white rounded-2xl border border-ink-900 shadow-soft p-6 sm:p-7 space-y-5">
            <div class="border-b border-ink-900 pb-3 flex items-center justify-between">
                <div>
                    <span class="text-xs font-mono font-bold text-ink-900">Bagian 2</span>
                    <h3 class="font-heading text-lg font-bold text-ink-900 mt-0.5">Arsitektur Dua Layanan (Decoupled Architecture)</h3>
                </div>
                <span class="text-xs font-mono text-brand bg-ink-900 px-3 py-1 rounded-lg border border-ink-900">Microservices</span>
            </div>

            <p class="text-sm text-ink-700 leading-relaxed">
                Sistem mengadopsi pemisahan tugas (separation of concerns) yang jelas antara presentasi web dan komputasi inferensi numerik:
            </p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 pt-1">
                <div class="border border-ink-900 rounded-xl p-5 space-y-3 bg-surface-subtle">
                    <div class="flex items-center justify-between">
                        <strong class="font-heading text-sm text-ink-900 font-bold">Layanan Web (Laravel 10)</strong>
                        <span class="px-2.5 py-1 rounded text-xs bg-brand text-ink-900 font-bold font-mono border border-ink-900">Port 8001</span>
                    </div>
                    <ul class="text-xs text-ink-700 space-y-2 list-disc list-inside leading-relaxed">
                        <li>Merender antarmuka publik responsif menggunakan Blade dan Tailwind CSS.</li>
                        <li>Memvalidasi input formulir PredictionRequest dan kalkulasi konversi kurs USD ke IDR.</li>
                        <li>Menyajikan visualisasi analitik pasar interaktif melalui Chart.js.</li>
                        <li>Berkomunikasi secara aman dengan Python API menggunakan Laravel HTTP Client.</li>
                    </ul>
                </div>

                <div class="border border-ink-900 rounded-xl p-5 space-y-3 bg-surface-subtle">
                    <div class="flex items-center justify-between">
                        <strong class="font-heading text-sm text-ink-900 font-bold">Layanan Inferensi (FastAPI)</strong>
                        <span class="px-2.5 py-1 rounded text-xs bg-brand text-ink-900 font-bold font-mono border border-ink-900">Port 8000</span>
                    </div>
                    <ul class="text-xs text-ink-700 space-y-2 list-disc list-inside leading-relaxed">
                        <li>Memuat model biner <code>ram_model.pkl</code> ke memori sekali saat startup via lifespan.</li>
                        <li>Menjalankan preprocessing otomatis melalui Scikit-Learn <code>ColumnTransformer</code>.</li>
                        <li>Mengeksekusi inferensi pada 300 pohon Random Forest.</li>
                        <li>Menghitung titik estimasi dan batas persentil P10 dan P90.</li>
                    </ul>
                </div>
            </div>

            <!-- Deployment Options -->
            <div class="pt-4 border-t border-ink-900 space-y-3">
                <h4 class="text-xs font-mono font-bold text-ink-900">Pilihan arsitektur deployment produksi</h4>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs text-ink-700">
                    <div class="p-4 rounded-xl bg-surface-subtle border border-ink-900 space-y-1">
                        <strong class="font-heading text-ink-900 font-bold block mb-1">Opsi A: Single Server / VPS</strong>
                        <p class="leading-relaxed">Laravel (Nginx + PHP-FPM) dan FastAPI (Uvicorn) berjalan pada server VPS yang sama, berkomunikasi lewat internal loopback (<code>127.0.0.1:8000</code>).</p>
                    </div>
                    <div class="p-4 rounded-xl bg-surface-subtle border border-ink-900 space-y-1">
                        <strong class="font-heading text-ink-900 font-bold block mb-1">Opsi B: Multi-Host / Cloud</strong>
                        <p class="leading-relaxed">Laravel di-hosting pada layanan web PHP, sedangkan FastAPI di-hosting pada container engine (misal Railway atau Docker), berkomunikasi via HTTPS.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: REST API Reference -->
        <div class="reveal bg-white rounded-2xl border border-ink-900 shadow-soft p-6 sm:p-7 space-y-5">
            <div class="border-b border-ink-900 pb-3 flex items-center justify-between">
                <div>
                    <span class="text-xs font-mono font-bold text-ink-900">Bagian 3</span>
                    <h3 class="font-heading text-lg font-bold text-ink-900 mt-0.5">Spesifikasi Endpoint REST API</h3>
                </div>
                <span class="text-xs font-mono text-brand bg-ink-900 px-3 py-1 rounded-lg border border-ink-900">Spesifikasi HTTP</span>
            </div>

            <div class="space-y-4">
                <!-- Endpoint 1 -->
                <div class="p-5 rounded-xl bg-surface-subtle border border-ink-900 space-y-2.5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="px-2.5 py-1 rounded text-xs font-mono font-bold bg-brand text-ink-900 border border-ink-900">GET</span>
                            <span class="font-mono font-bold text-ink-900 text-sm">/health</span>
                        </div>
                        <span class="text-ink-700 text-xs font-mono">Pemeriksaan Kesiapan Layanan</span>
                    </div>
                    <p class="text-xs text-ink-700">Mengembalikan status kesiapan model, nama model, versi scikit-learn, dan versi Python.</p>
                    <div class="p-3.5 rounded-lg bg-ink-900 text-brand font-mono text-xs overflow-x-auto border border-ink-900">
                        {"status": "healthy", "service": "RAM Price Intelligence ML Service", "model_loaded": true, "model_name": "Random Forest"}
                    </div>
                </div>

                <!-- Endpoint 2 -->
                <div class="p-5 rounded-xl bg-surface-subtle border border-ink-900 space-y-2.5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="px-2.5 py-1 rounded text-xs font-mono font-bold bg-brand text-ink-900 border border-ink-900">GET</span>
                            <span class="font-mono font-bold text-ink-900 text-sm">/metadata</span>
                        </div>
                        <span class="text-ink-700 text-xs font-mono">Metadata Fitur & Nilai Referensi Model</span>
                    </div>
                    <p class="text-xs text-ink-700">Mengembalikan daftar nilai kategori valid untuk generasi, brand, kondisi, unit type, form factor, serta rentang valid kapasitas dan bus speed.</p>
                    <div class="p-3.5 rounded-lg bg-ink-900 text-brand font-mono text-xs overflow-x-auto border border-ink-900">
                        {"service": "RAM Price Intelligence ML Service", "features": {"ram_generation": ["DDR4", "DDR5"], "brand_group": ["Corsair", "G.Skill", "..."], "condition_group": ["Baru", "Bekas", "Open Box"]}}
                    </div>
                </div>

                <!-- Endpoint 3 -->
                <div class="p-5 rounded-xl bg-surface-subtle border border-ink-900 space-y-2.5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <span class="px-2.5 py-1 rounded text-xs font-mono font-bold bg-brand text-ink-900 border border-ink-900">POST</span>
                            <span class="font-mono font-bold text-ink-900 text-sm">/predict</span>
                        </div>
                        <span class="text-ink-700 text-xs font-mono">Inferensi Estimasi Nilai Wajar</span>
                    </div>
                    <p class="text-xs text-ink-700">Menerima payload JSON 8 fitur hardware dan mengembalikan estimasi harga (USD dan IDR) beserta batas P10 dan P90.</p>
                    <div class="p-3.5 rounded-lg bg-ink-900 text-white font-mono text-xs overflow-x-auto space-y-1.5 border border-ink-900">
                        <span class="text-brand block">// Format Request Payload:</span>
                        <span>{"ram_generation": "DDR5", "brand_group": "Corsair", "condition_group": "Baru", "capacity_gb": 32, "bus_speed_mhz": 6000, "unit_type": "Kit (2 keping)", "form_factor": "Desktop (UDIMM)", "is_ecc": 0}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection