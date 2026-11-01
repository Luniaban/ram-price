@extends('layouts.app')

@section('content')
<div class="py-10 lg:py-16 relative overflow-hidden">
    <!-- Ambient Glows -->
    <div class="absolute top-1/4 left-10 w-96 h-96 bg-brand-teal/10 rounded-full blur-3xl pointer-events-none -z-10"></div>
    <div class="absolute bottom-10 right-10 w-96 h-96 bg-brand-cyan/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <!-- Page Header -->
        <div class="border-b border-brand-border/80 pb-8 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-brand-teal/10 text-brand-teal border border-brand-teal/20">
                    <span class="w-2 h-2 rounded-full bg-brand-cyan animate-pulse"></span>
                    <span>Latar Belakang & Metodologi</span>
                </div>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-brand-dark mt-3 tracking-tight">Tentang Proyek RAM Price Intelligence</h1>
                <p class="text-brand-muted text-base sm:text-lg mt-3 max-w-3xl leading-relaxed">
                    Inisiatif rekayasa perangkat lunak dan Machine Learning untuk menghadirkan transparansi estimasi harga pasar memori RAM komputer melalui model Random Forest yang teruji secara empiris.
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <div class="px-4 py-2 rounded-2xl bg-white border border-brand-border shadow-sm text-center">
                    <span class="block text-[10px] font-mono uppercase tracking-wider text-brand-muted">Arsitektur</span>
                    <span class="block text-sm font-extrabold text-brand-teal font-mono">Microservices</span>
                </div>
                <div class="px-4 py-2 rounded-2xl bg-white border border-brand-border shadow-sm text-center">
                    <span class="block text-[10px] font-mono uppercase tracking-wider text-brand-muted">Publik</span>
                    <span class="block text-sm font-extrabold text-emerald-600 font-mono">100% Bebas Akses</span>
                </div>
            </div>
        </div>

        <!-- Hero Mascot Briefing Section -->
        <div class="bg-gradient-to-r from-brand-dark via-[#093538] to-[#062A2C] text-white rounded-3xl p-6 sm:p-10 border border-brand-teal/40 shadow-card relative overflow-hidden">
            <div class="tech-grid-dark absolute inset-0 opacity-15 pointer-events-none"></div>
            <div class="relative z-10 flex flex-col md:flex-row items-center gap-8">
                <div class="relative shrink-0">
                    <div class="w-36 h-36 sm:w-44 sm:h-44 rounded-full border border-brand-cyan/20 flex items-center justify-center relative">
                        <div class="absolute inset-2 rounded-full bg-brand-teal/20 blur-md"></div>
                        <img src="{{ asset('images/robot/ram-bot.png') }}" alt="RAM-Bot Briefing"
                             class="w-32 h-32 sm:w-40 sm:h-40 object-contain drop-shadow-2xl animate-float">
                    </div>
                </div>
                <div class="space-y-3 flex-1 text-center md:text-left">
                    <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full text-[11px] font-mono bg-white/10 text-brand-cyan">
                        <span class="w-2 h-2 rounded-full bg-brand-cyan animate-ping"></span>
                        <span>RAM-Bot Executive Briefing</span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-black text-white">Membedah Kompleksitas Valuasi Komponen Komputer</h2>
                    <p class="text-sm text-white/80 leading-relaxed">
                        "RAM Price Intelligence bukan sekadar kalkulator sederhana, melainkan hasil sintesis pemodelan 2.700 data observasi pasar riil. Model mempertimbangkan faktor non-linear seperti disparitas generasi DDR4/DDR5, form-factor SODIMM vs UDIMM, hingga kelangkaan kit server ECC untuk menghasilkan estimasi yang dapat dipertanggungjawabkan."
                    </p>
                </div>
            </div>
        </div>

        <!-- Section 1: Problem Statement & Motivation -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white p-8 rounded-3xl border border-brand-border/80 shadow-soft space-y-4 hover:border-brand-teal/30 transition-all">
                <div class="w-12 h-12 rounded-2xl bg-brand-teal/10 text-brand-teal flex items-center justify-center font-black text-lg">01</div>
                <h3 class="text-xl font-extrabold text-brand-dark">Latar Belakang & Masalah</h3>
                <p class="text-sm text-brand-muted leading-relaxed">
                    Harga memori RAM (Random Access Memory) di pasar e-commerce mengalami fluktuasi signifikan yang dipengaruhi oleh perbedaan generasi (DDR4 vs DDR5), kapasitas total, kecepatan frekuensi (MHz), kondisi barang (baru, bekas, open box), hingga jenis form factor.
                </p>
                <p class="text-sm text-brand-muted leading-relaxed">
                    Pengguna awam sering kali kesulitan menentukan apakah harga suatu listing RAM wajar atau berada di atas harga pasar yang realistis, terutama saat bertransaksi barang second-hand atau rekondisi.
                </p>
                <div class="pt-2 flex flex-wrap gap-2">
                    <span class="px-2.5 py-1 rounded-md text-xs font-medium bg-brand-bg text-brand-dark">Price Variance: 600x</span>
                    <span class="px-2.5 py-1 rounded-md text-xs font-medium bg-brand-bg text-brand-dark">Asymmetric Information</span>
                </div>
            </div>

            <div class="bg-white p-8 rounded-3xl border border-brand-border/80 shadow-soft space-y-4 hover:border-brand-teal/30 transition-all">
                <div class="w-12 h-12 rounded-2xl bg-brand-teal/10 text-brand-teal flex items-center justify-center font-black text-lg">02</div>
                <h3 class="text-xl font-extrabold text-brand-dark">Tujuan & Solusi</h3>
                <p class="text-sm text-brand-muted leading-relaxed">
                    Mengembangkan sistem kecerdasan buatan berbasis web yang mengintegrasikan model machine learning terlatih untuk memberikan estimasi harga objektif beserta interval ketidakpastian persentil ke-10 dan ke-90.
                </p>
                <p class="text-sm text-brand-muted leading-relaxed">
                    Sistem dapat diakses secara publik oleh dosen penilai, mahasiswa, dan praktisi teknologi tanpa hambatan login atau pendaftaran akun, dengan arsitektur REST API yang bersih dan terdokumentasi rapi.
                </p>
                <div class="pt-2 flex flex-wrap gap-2">
                    <span class="px-2.5 py-1 rounded-md text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">Zero Authentication Wall</span>
                    <span class="px-2.5 py-1 rounded-md text-xs font-medium bg-cyan-50 text-cyan-700 border border-cyan-200">Confidence Intervals</span>
                </div>
            </div>
        </div>

        <!-- Section 2: Machine Learning Architecture & Workflow -->
        <div class="bg-white p-8 sm:p-10 rounded-3xl border border-brand-border/80 shadow-soft space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-brand-border pb-4">
                <div>
                    <h3 class="text-2xl font-extrabold text-brand-dark">Arsitektur Alur Kerja Machine Learning</h3>
                    <p class="text-xs text-brand-muted mt-0.5">Pipeline data end-to-end dari web scraping hingga real-time inference.</p>
                </div>
                <span class="text-xs font-mono font-bold text-brand-teal bg-brand-teal/10 px-3 py-1 rounded-full self-start sm:self-center">4-STAGE PIPELINE</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 pt-2">
                <div class="p-5 rounded-2xl bg-brand-bg/70 border border-brand-border hover:border-brand-teal/40 transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-brand-teal">Tahap 1</span>
                            <span class="w-6 h-6 rounded-full bg-brand-teal/10 text-brand-teal flex items-center justify-center text-xs font-bold">1</span>
                        </div>
                        <strong class="block text-sm text-brand-dark mt-2">Data Ingestion</strong>
                        <p class="text-xs text-brand-muted mt-1 leading-relaxed">2.899 listing pasar AS (Maret–April 2026) dari marketplace daring dengan data spesifikasi dan harga nyata.</p>
                    </div>
                    <span class="text-[11px] font-mono text-brand-dark/70 mt-3 pt-2 border-t border-brand-border/60">raw_ram_data.csv</span>
                </div>

                <div class="p-5 rounded-2xl bg-brand-bg/70 border border-brand-border hover:border-brand-teal/40 transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-brand-teal">Tahap 2</span>
                            <span class="w-6 h-6 rounded-full bg-brand-teal/10 text-brand-teal flex items-center justify-center text-xs font-bold">2</span>
                        </div>
                        <strong class="block text-sm text-brand-dark mt-2">Pembersihan & Regex</strong>
                        <p class="text-xs text-brand-muted mt-1 leading-relaxed">Ekstraksi spesifikasi dari judul listing, imputasi bus speed berbasis korelasi kapasitas, dan normalisasi brand.</p>
                    </div>
                    <span class="text-[11px] font-mono text-brand-dark/70 mt-3 pt-2 border-t border-brand-border/60">ram_clean.csv (2.700)</span>
                </div>

                <div class="p-5 rounded-2xl bg-brand-bg/70 border border-brand-border hover:border-brand-teal/40 transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-brand-teal">Tahap 3</span>
                            <span class="w-6 h-6 rounded-full bg-brand-teal/10 text-brand-teal flex items-center justify-center text-xs font-bold">3</span>
                        </div>
                        <strong class="block text-sm text-brand-dark mt-2">Random Forest</strong>
                        <p class="text-xs text-brand-muted mt-1 leading-relaxed">300 trees dengan target log(1 + price). Meminimalisir skewness harga dan mencapai MAPE 9.096%.</p>
                    </div>
                    <span class="text-[11px] font-mono text-brand-dark/70 mt-3 pt-2 border-t border-brand-border/60">ram_price_pipeline.joblib</span>
                </div>

                <div class="p-5 rounded-2xl bg-brand-bg/70 border border-brand-border hover:border-brand-teal/40 transition-all flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-mono font-bold uppercase tracking-wider text-brand-teal">Tahap 4</span>
                            <span class="w-6 h-6 rounded-full bg-brand-teal/10 text-brand-teal flex items-center justify-center text-xs font-bold">4</span>
                        </div>
                        <strong class="block text-sm text-brand-dark mt-2">FastAPI Inference</strong>
                        <p class="text-xs text-brand-muted mt-1 leading-relaxed">Kalkulasi estimasi & rentang P10–P90 via microservice HTTP API, terintegrasi ke Laravel frontend.</p>
                    </div>
                    <span class="text-[11px] font-mono text-brand-dark/70 mt-3 pt-2 border-t border-brand-border/60">POST /predict (~150ms)</span>
                </div>
            </div>
        </div>

        <!-- Section 3: Technology Stack Summary -->
        <div class="bg-white p-8 sm:p-10 rounded-3xl border border-brand-border/80 shadow-soft">
            <h3 class="text-2xl font-extrabold text-brand-dark mb-6">Teknologi yang Digunakan</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-sm">
                <div class="p-4 rounded-2xl bg-brand-bg/50 border border-brand-border">
                    <span class="text-xs font-bold text-brand-teal uppercase tracking-wider block">Frontend</span>
                    <p class="font-extrabold text-brand-dark mt-1 text-base">Laravel Blade</p>
                    <p class="text-xs text-brand-muted mt-0.5">Tailwind CSS & Chart.js</p>
                </div>
                <div class="p-4 rounded-2xl bg-brand-bg/50 border border-brand-border">
                    <span class="text-xs font-bold text-brand-teal uppercase tracking-wider block">Backend</span>
                    <p class="font-extrabold text-brand-dark mt-1 text-base">Laravel 10</p>
                    <p class="text-xs text-brand-muted mt-0.5">PHP 8.1 HTTP Client</p>
                </div>
                <div class="p-4 rounded-2xl bg-brand-bg/50 border border-brand-border">
                    <span class="text-xs font-bold text-brand-teal uppercase tracking-wider block">ML Service</span>
                    <p class="font-extrabold text-brand-dark mt-1 text-base">FastAPI</p>
                    <p class="text-xs text-brand-muted mt-0.5">Python 3.12 + Uvicorn</p>
                </div>
                <div class="p-4 rounded-2xl bg-brand-bg/50 border border-brand-border">
                    <span class="text-xs font-bold text-brand-teal uppercase tracking-wider block">Model ML</span>
                    <p class="font-extrabold text-brand-dark mt-1 text-base">Scikit-Learn 1.8.0</p>
                    <p class="text-xs text-brand-muted mt-0.5">Random Forest Regressor</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
