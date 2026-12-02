@extends('layouts.app')

@section('content')
<div class="py-10 lg:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Page Header -->
        <div class="reveal border-b border-ink-900 pb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="space-y-3">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md text-xs font-mono font-semibold bg-brand text-ink-900 border border-ink-900">
                    <span class="w-1.5 h-1.5 rounded-full bg-ink-900"></span>
                    Latar belakang dan metodologi
                </div>
                <div>
                    <h1 class="hl-lime font-heading text-2xl sm:text-4xl font-medium text-ink-900 tracking-tight">
                        Tentang Proyek RAM Price Intelligence
                    </h1>
                </div>
                <p class="text-ink-700 text-sm sm:text-base max-w-3xl leading-relaxed">
                    Inisiatif rekayasa perangkat lunak dan Machine Learning untuk menghadirkan transparansi estimasi harga pasar memori RAM komputer melalui model Random Forest yang teruji secara empiris.
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <div class="px-4 py-2.5 rounded-xl bg-white border border-ink-900 shadow-soft text-center">
                    <span class="block text-[10px] font-mono text-ink-500">Arsitektur</span>
                    <span class="block text-sm font-bold text-ink-900 font-mono">Microservices</span>
                </div>
                <div class="px-4 py-2.5 rounded-xl bg-white border border-ink-900 shadow-soft text-center">
                    <span class="block text-[10px] font-mono text-ink-500">Akses</span>
                    <span class="block text-sm font-bold text-ink-900 font-mono">100% Publik</span>
                </div>
            </div>
        </div>

        <!-- Hero Briefing Banner (Retro-Futuristic HUD) -->
        <div class="bg-white rounded-2xl p-6 sm:p-8 border border-ink-900 shadow-soft relative overflow-hidden">
            <div class="flex flex-col md:flex-row items-center gap-6 relative z-10">
                <div class="w-28 h-28 sm:w-36 sm:h-36 shrink-0 rounded-2xl bg-surface-subtle border border-ink-900 p-2 flex items-center justify-center relative ">
                    <div class="absolute inset-0 bg-gradient-to-t from-brand/30 via-transparent to-transparent pointer-events-none rounded-2xl"></div>
                    <img src="{{ asset('images/robot/ram-bot.svg') }}" alt="RAM-Bot Maskot"
                        class="w-full h-full object-contain ">
                </div>
                <div class="space-y-2 flex-1 text-center md:text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded text-xs font-mono bg-ink-900 text-brand border border-ink-900">
                        <span>Latar Belakang Proyek</span>
                    </div>
                    <h2 class="font-heading text-xl sm:text-2xl font-bold text-ink-900">Membedah Kompleksitas Valuasi Komponen Komputer</h2>
                    <p class="text-xs sm:text-sm text-ink-700 leading-relaxed">
                        RAM Price Intelligence merupakan hasil pemodelan 2.700 data observasi pasar e-commerce riil. Model mempertimbangkan faktor non-linear seperti perbedaan generasi DDR4 dan DDR5, faktor bentuk SODIMM laptop vs UDIMM desktop, serta modul server ECC untuk menghasilkan estimasi harga yang dapat dipertanggungjawabkan secara ilmiah.
                    </p>
                </div>
            </div>
        </div>

        <!-- Section 1: Problem Statement & Motivation -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-ink-900 shadow-soft space-y-3.5">
                <div class="w-9 h-9 rounded-xl bg-ink-900 text-brand border border-ink-900 flex items-center justify-center font-mono font-bold text-sm ">01</div>
                <h3 class="font-heading text-lg font-bold text-ink-900">Latar Belakang & Masalah</h3>
                <p class="text-sm text-ink-700 leading-relaxed">
                    Harga memori RAM di pasar online mengalami dispersi yang tinggi karena dipengaruhi oleh generasi (DDR4 vs DDR5), kapasitas total (GB), frekuensi bus (MHz), kondisi barang (baru, bekas, open box), hingga form factor.
                </p>
                <p class="text-sm text-ink-700 leading-relaxed">
                    Calon pembeli sering kali kesulitan mengevaluasi apakah harga listing tertentu wajar atau berada di atas harga pasar realistis, terutama untuk komponen bekas atau rekondisi.
                </p>
                <div class="pt-2 flex flex-wrap gap-2 text-xs font-mono">
                    <span class="px-3 py-1 rounded-lg bg-surface-subtle text-ink-700 border border-ink-900">Variansi Harga Luas ($10 - $6000)</span>
                    <span class="px-3 py-1 rounded-lg bg-surface-subtle text-ink-700 border border-ink-900">Asimetri Informasi Pasar</span>
                </div>
            </div>

            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-ink-900 shadow-soft space-y-3.5">
                <div class="w-9 h-9 rounded-xl bg-ink-900 text-brand border border-ink-900 flex items-center justify-center font-mono font-bold text-sm ">02</div>
                <h3 class="font-heading text-lg font-bold text-ink-900">Solusi & Pendekatan</h3>
                <p class="text-sm text-ink-700 leading-relaxed">
                    Mengembangkan sistem berbasis web yang mengintegrasikan model Machine Learning terlatih untuk memberikan estimasi nilai wajar beserta interval ketidakpastian persentil ke-10 dan ke-90.
                </p>
                <p class="text-sm text-ink-700 leading-relaxed">
                    Platform dirancang terbuka bagi akademisi, mahasiswa, dan peminat teknologi tanpa registrasi akun, dengan arsitektur REST API yang terisolasi dan mudah diuji.
                </p>
                <div class="pt-2 flex flex-wrap gap-2 text-xs font-mono">
                    <span class="px-3 py-1 rounded-lg bg-brand text-ink-900 border border-ink-900">Akses Terbuka Tanpa Login</span>
                    <span class="px-3 py-1 rounded-lg bg-ink-900 text-brand border border-ink-900">Confidence Intervals P10 - P90</span>
                </div>
            </div>
        </div>

        <!-- Section 2: Machine Learning Architecture & Workflow -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-ink-900 shadow-soft space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-ink-900 pb-3">
                <div>
                    <h3 class="font-heading text-xl font-bold text-ink-900">Alur Kerja Machine Learning</h3>
                    <p class="text-xs font-mono text-ink-700 mt-0.5">Pipeline data end-to-end dari data mentah hingga inferensi real-time.</p>
                </div>
                <span class="text-xs font-mono font-semibold text-brand bg-ink-900 px-3 py-1 rounded-lg self-start sm:self-center border border-ink-900">
                    Pipeline 4 tahap
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-1">
                <div class="p-5 rounded-xl bg-surface-subtle border border-ink-900 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-mono font-bold text-ink-900">Tahap 1</span>
                            <span class="w-6 h-6 rounded-lg bg-brand text-ink-900 border border-ink-900 flex items-center justify-center text-xs font-mono font-bold">1</span>
                        </div>
                        <strong class="font-heading block text-sm text-ink-900 mt-2">Data Ingestion</strong>
                        <p class="text-xs text-ink-700 mt-1 leading-relaxed">2.899 listing pasar AS (Maret hingga April 2026) dari marketplace daring dengan data spesifikasi riil.</p>
                    </div>
                    <span class="text-[11px] font-mono text-ink-500 mt-3 pt-2 border-t border-ink-900">raw_ram_data.csv</span>
                </div>

                <div class="p-5 rounded-xl bg-surface-subtle border border-ink-900 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-mono font-bold text-ink-900">Tahap 2</span>
                            <span class="w-6 h-6 rounded-lg bg-brand text-ink-900 border border-ink-900 flex items-center justify-center text-xs font-mono font-bold">2</span>
                        </div>
                        <strong class="font-heading block text-sm text-ink-900 mt-2">Pembersihan & Regex</strong>
                        <p class="text-xs text-ink-700 mt-1 leading-relaxed">Ekstraksi spesifikasi dari teks listing, penanganan nilai hilang, dan eliminasi data anomali non-RAM.</p>
                    </div>
                    <span class="text-[11px] font-mono text-ink-500 mt-3 pt-2 border-t border-ink-900">ram_clean.csv (2.700)</span>
                </div>

                <div class="p-5 rounded-xl bg-surface-subtle border border-ink-900 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-mono font-bold text-ink-900">Tahap 3</span>
                            <span class="w-6 h-6 rounded-lg bg-brand text-ink-900 border border-ink-900 flex items-center justify-center text-xs font-mono font-bold">3</span>
                        </div>
                        <strong class="font-heading block text-sm text-ink-900 mt-2">Random Forest</strong>
                        <p class="text-xs text-ink-700 mt-1 leading-relaxed">Ensemble 300 pohon keputusan dengan target log1p(price) untuk memitigasi skewness harga pasar.</p>
                    </div>
                    <span class="text-[11px] font-mono text-ink-500 mt-3 pt-2 border-t border-ink-900">ram_model.pkl (Scikit-Learn)</span>
                </div>

                <div class="p-5 rounded-xl bg-surface-subtle border border-ink-900 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-mono font-bold text-ink-900">Tahap 4</span>
                            <span class="w-6 h-6 rounded-lg bg-brand text-ink-900 border border-ink-900 flex items-center justify-center text-xs font-mono font-bold">4</span>
                        </div>
                        <strong class="font-heading block text-sm text-ink-900 mt-2">FastAPI Inference</strong>
                        <p class="text-xs text-ink-700 mt-1 leading-relaxed">Kalkulasi point estimate dan interval P10 sampai P90 via microservice HTTP API terisolasi.</p>
                    </div>
                    <span class="text-[11px] font-mono text-ink-500 mt-3 pt-2 border-t border-ink-900">POST /predict (~150ms)</span>
                </div>
            </div>
        </div>

        <!-- Section 3: Technology Stack Summary -->
        <div class="bg-white p-6 sm:p-8 rounded-2xl border border-ink-900 shadow-soft">
            <h3 class="font-heading text-xl font-bold text-ink-900 mb-4">Teknologi yang Digunakan</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm font-mono">
                <div class="p-5 rounded-xl bg-surface-subtle border border-ink-900">
                    <span class="text-xs font-bold text-ink-900 block">Frontend</span>
                    <p class="font-heading font-bold text-ink-900 mt-1.5 text-base">Laravel Blade</p>
                    <p class="text-xs text-ink-700 mt-0.5">Tailwind CSS & Chart.js</p>
                </div>
                <div class="p-5 rounded-xl bg-surface-subtle border border-ink-900">
                    <span class="text-xs font-bold text-ink-900 block">Backend</span>
                    <p class="font-heading font-bold text-ink-900 mt-1.5 text-base">Laravel 10</p>
                    <p class="text-xs text-ink-700 mt-0.5">PHP 8.1 / 8.4 HTTP Client</p>
                </div>
                <div class="p-5 rounded-xl bg-surface-subtle border border-ink-900">
                    <span class="text-xs font-bold text-ink-900 block">ML Service</span>
                    <p class="font-heading font-bold text-ink-900 mt-1.5 text-base">FastAPI</p>
                    <p class="text-xs text-ink-700 mt-0.5">Python 3.12 + Uvicorn</p>
                </div>
                <div class="p-5 rounded-xl bg-surface-subtle border border-ink-900">
                    <span class="text-xs font-bold text-ink-900 block">Model ML</span>
                    <p class="font-heading font-bold text-ink-900 mt-1.5 text-base">Scikit-Learn 1.9.1</p>
                    <p class="text-xs text-ink-700 mt-0.5">Random Forest Regressor</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection