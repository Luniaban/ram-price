@extends('layouts.app')

@section('content')
<!-- Hero Section (Futuristic Deep Dark Teal with 3D Robot Mascot) -->
<section class="relative bg-brand-dark text-white overflow-hidden tech-grid-dark pt-12 pb-24 lg:pt-20 lg:pb-32 border-b border-brand-teal/20">
    <!-- Ambient glowing energy spheres -->
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-brand-teal/30 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/2 -right-32 w-[32rem] h-[32rem] bg-brand-cyan/15 rounded-full blur-[100px] pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            <!-- Left Column: Headline, Description & CTAs -->
            <div class="lg:col-span-7 space-y-7 text-center lg:text-left">
                <!-- AI Robotics Status Badge -->
                <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full text-xs font-semibold bg-white/5 border border-brand-teal/30 backdrop-blur-md shadow-soft">
                    <span class="w-2.5 h-2.5 rounded-full bg-brand-cyan shadow-glow-cyan animate-pulse"></span>
                    <span class="text-slate-200">Autonomous Valuation Engine</span>
                    <span class="text-brand-lightTeal font-mono">• Random Forest 300 Trees</span>
                </div>

                <!-- Main Headline -->
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[1.12] text-white">
                    INTELLIGENCE BEHIND <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-cyan via-brand-lightTeal to-white">
                        EVERY RAM PRICE.
                    </span>
                </h1>

                <!-- Supporting Description -->
                <p class="text-base sm:text-lg text-slate-300 font-normal leading-relaxed max-w-2xl mx-auto lg:mx-0">
                    <strong>Understand RAM Prices. Predict with Intelligence.</strong> An intelligent Machine Learning platform for analyzing RAM market trends and estimating memory prices using real data and predictive analytics.
                </p>

                <!-- Action Buttons -->
                <div class="pt-2 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                    <a href="{{ route('prediction') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-8 py-4 rounded-xl text-base font-bold text-white bg-gradient-to-r from-brand-teal to-brand-dark hover:from-brand-lightTeal hover:to-brand-teal border border-brand-teal/50 transition-all duration-300 shadow-glow hover:shadow-glow-cyan hover:-translate-y-0.5">
                        <svg class="w-5 h-5 text-brand-cyan" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        <span>Coba Prediksi Sekarang</span>
                    </a>
                    <a href="{{ route('about') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-4 rounded-xl text-base font-semibold text-slate-200 bg-white/5 hover:bg-white/10 border border-white/10 hover:border-brand-teal/40 backdrop-blur-md transition-all duration-300 shadow-soft">
                        <span>Eksplorasi Proyek</span>
                        <svg class="w-4 h-4 text-brand-lightTeal" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Trust Points -->
                <div class="pt-4 flex flex-wrap items-center justify-center lg:justify-start gap-6 text-xs text-slate-400 font-medium">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <span>2.700 Data Riil Kaggle</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <span>Tanpa Registrasi / Akun</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <span>Latensi Inferensi &lt; 200ms</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: 3D Robot Mascot (Floating & Glowing) -->
            <div class="lg:col-span-5 relative flex items-center justify-center">
                <!-- Ambient circular halo -->
                <div class="absolute w-80 h-80 sm:w-96 sm:h-96 rounded-full bg-gradient-to-tr from-brand-teal/40 via-brand-cyan/20 to-transparent blur-2xl animate-pulse-glow"></div>

                <!-- Floating Mascot Card -->
                <div class="relative w-full max-w-md animate-float">
                    <!-- Glassmorphism backdrop frame -->
                    <div class="relative rounded-3xl p-3 bg-gradient-to-b from-white/10 to-white/5 border border-white/15 backdrop-blur-xl shadow-2xl overflow-hidden group">
                        <!-- Corner tech accents -->
                        <div class="absolute top-3 left-3 w-3 h-3 border-t-2 border-l-2 border-brand-cyan"></div>
                        <div class="absolute top-3 right-3 w-3 h-3 border-t-2 border-r-2 border-brand-cyan"></div>
                        <div class="absolute bottom-3 left-3 w-3 h-3 border-b-2 border-l-2 border-brand-cyan"></div>
                        <div class="absolute bottom-3 right-3 w-3 h-3 border-b-2 border-r-2 border-brand-cyan"></div>

                        <!-- 3D Mascot Image -->
                        <div class="relative rounded-2xl overflow-hidden bg-brand-dark/60 aspect-square flex items-center justify-center">
                            <img src="{{ asset('images/robot/ram-bot.png') }}"
                                 alt="RAM-Bot Official 3D Mascot - RAM Price Intelligence"
                                 class="w-full h-full object-cover transform hover:scale-105 transition-transform duration-700"
                                 loading="eager">

                            <!-- Holographic Scanline Overlay -->
                            <div class="ai-scanner-beam pointer-events-none opacity-40"></div>
                        </div>

                        <!-- Floating Micro Stat Overlay Top-Right -->
                        <div class="absolute top-6 right-6 px-3 py-1.5 rounded-xl bg-brand-dark/85 backdrop-blur-md border border-brand-teal/30 shadow-card flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                            <span class="text-[11px] font-mono font-bold text-white">9.1% Error Rate</span>
                        </div>

                        <!-- Floating Assistant Label Bottom -->
                        <div class="p-4 text-center">
                            <div class="flex items-center justify-center gap-2 text-xs font-bold text-white uppercase tracking-wider">
                                <span class="w-1.5 h-1.5 rounded-full bg-brand-cyan"></span>
                                <span>RAM-Bot v1.0 • AI Memory Analyst</span>
                            </div>
                            <p class="text-[11px] text-slate-300 mt-0.5">Memproses 8 parameter hardware secara matematis</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 2: Empirical Project Statistics (Clean Card Surfaces) -->
<section class="relative -mt-10 z-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <div class="bg-brand-surface p-6 rounded-2xl border border-brand-border shadow-soft text-center hover:border-brand-teal/40 transition-all duration-300 hover:-translate-y-1">
            <span class="block text-xs font-bold uppercase tracking-wider text-brand-muted">Dataset Empiris</span>
            <span class="block text-3xl sm:text-4xl font-extrabold text-brand-dark mt-1">2.700</span>
            <span class="block text-xs text-brand-teal font-medium mt-1">Listing RAM Bersih (Kaggle)</span>
        </div>

        <div class="bg-brand-surface p-6 rounded-2xl border border-brand-border shadow-soft text-center hover:border-brand-teal/40 transition-all duration-300 hover:-translate-y-1">
            <span class="block text-xs font-bold uppercase tracking-wider text-brand-muted">Arsitektur Model</span>
            <span class="block text-3xl sm:text-4xl font-extrabold text-brand-teal mt-1">300</span>
            <span class="block text-xs text-brand-muted font-medium mt-1">Decision Trees (Random Forest)</span>
        </div>

        <div class="bg-brand-surface p-6 rounded-2xl border border-brand-border shadow-soft text-center hover:border-brand-teal/40 transition-all duration-300 hover:-translate-y-1">
            <span class="block text-xs font-bold uppercase tracking-wider text-brand-muted">Median Kesalahan</span>
            <span class="block text-3xl sm:text-4xl font-extrabold text-emerald-600 mt-1">9.1%</span>
            <span class="block text-xs text-brand-muted font-medium mt-1">Median APE pada Data Uji</span>
        </div>

        <div class="bg-brand-surface p-6 rounded-2xl border border-brand-border shadow-soft text-center hover:border-brand-teal/40 transition-all duration-300 hover:-translate-y-1">
            <span class="block text-xs font-bold uppercase tracking-wider text-brand-muted">Akses Publik</span>
            <span class="block text-3xl sm:text-4xl font-extrabold text-brand-dark mt-1">100%</span>
            <span class="block text-xs text-brand-teal font-medium mt-1">Tanpa Login / Bebas Akun</span>
        </div>
    </div>
</section>

<!-- Section 3: Project Introduction & Methodology -->
<section class="py-20 bg-white border-b border-brand-border tech-grid-light">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div class="space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full text-xs font-bold bg-brand-teal/10 text-brand-teal border border-brand-teal/20">
                    <span class="w-2 h-2 rounded-full bg-brand-teal"></span>
                    Metodologi Machine Learning
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark tracking-tight leading-tight">
                    Mengubah Data Listing Menjadi Kecerdasan Prediktif Real-Time
                </h2>
                <p class="text-base text-brand-muted leading-relaxed">
                    RAM Price Intelligence mentransformasikan proyek Machine Learning Python asli ke dalam aplikasi web portofolio interaktif berstandar industri. Sistem memanfaatkan dataset historis dari 2.700 modul memori DDR4 dan DDR5 untuk mempelajari relasi nonlinear antara spesifikasi fisik perangkat keras dan nilai valuasi pasar.
                </p>

                <div class="space-y-4 pt-2">
                    <div class="flex items-start gap-3.5 p-4 rounded-xl bg-brand-bg/70 border border-brand-border">
                        <div class="w-8 h-8 rounded-lg bg-brand-teal/10 text-brand-teal flex items-center justify-center shrink-0 font-bold text-sm">
                            01
                        </div>
                        <div>
                            <strong class="text-sm font-bold text-brand-dark block">Target Transformasi Logaritma (log1p)</strong>
                            <p class="text-xs text-brand-muted mt-0.5 leading-relaxed">Menerapkan <code class="text-brand-teal font-mono">y = ln(1 + price)</code> untuk menormalkan distribusi harga yang sangat condong ke kanan (right-skewed) akibat kit server berharga tinggi.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 p-4 rounded-xl bg-brand-bg/70 border border-brand-border">
                        <div class="w-8 h-8 rounded-lg bg-brand-teal/10 text-brand-teal flex items-center justify-center shrink-0 font-bold text-sm">
                            02
                        </div>
                        <div>
                            <strong class="text-sm font-bold text-brand-dark block">Estimasi Ketidakpastian Dispersi (P10 – P90)</strong>
                            <p class="text-xs text-brand-muted mt-0.5 leading-relaxed">Menghitung batas bawah persentil ke-10 dan batas atas persentil ke-90 dari variasi inferensi 300 pohon keputusan individual secara transparan.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 p-4 rounded-xl bg-brand-bg/70 border border-brand-border">
                        <div class="w-8 h-8 rounded-lg bg-brand-teal/10 text-brand-teal flex items-center justify-center shrink-0 font-bold text-sm">
                            03
                        </div>
                        <div>
                            <strong class="text-sm font-bold text-brand-dark block">Arsitektur Terpisah Dua Layanan (BFF + FastAPI)</strong>
                            <p class="text-xs text-brand-muted mt-0.5 leading-relaxed">Pemisahan fungsional antara frontend Laravel (presentasi UI & form validation) dengan backend Python FastAPI (inferensi model scikit-learn terisolasi).</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Architecture Diagram Visualization Box -->
            <div class="bg-gradient-to-br from-brand-dark to-[#083538] rounded-3xl p-8 text-white border border-brand-teal/30 shadow-card space-y-6 relative overflow-hidden">
                <div class="flex items-center justify-between pb-4 border-b border-white/10">
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-brand-cyan shadow-glow-cyan animate-pulse"></span>
                        <span class="text-xs font-mono uppercase tracking-wider text-slate-300">Live Dual-Service Architecture</span>
                    </div>
                    <span class="px-2.5 py-1 rounded-md text-[10px] font-mono bg-brand-teal/30 text-brand-cyan border border-brand-cyan/20">
                        Zero Deadlock
                    </span>
                </div>

                <!-- Pipeline Nodes Flow -->
                <div class="space-y-3 font-mono text-xs">
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-md flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-3 h-3 rounded-full bg-sky-400"></span>
                            <div>
                                <span class="font-bold text-white block">Visitor Web Browser</span>
                                <span class="text-[11px] text-slate-400">Form Input 8 Fitur RAM</span>
                            </div>
                        </div>
                        <span class="text-[11px] px-2 py-0.5 rounded bg-sky-500/20 text-sky-300">Client UI</span>
                    </div>

                    <div class="text-center text-brand-cyan font-bold text-sm flex items-center justify-center gap-1">
                        <span>↓</span> <span class="text-[10px] tracking-wider text-slate-400">HTTP POST /prediction/predict</span>
                    </div>

                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-md flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-3 h-3 rounded-full bg-rose-400"></span>
                            <div>
                                <span class="font-bold text-white block">Laravel 10 Backend (Port 8001)</span>
                                <span class="text-[11px] text-slate-400">PredictionRequest Validasi & Kurs IDR</span>
                            </div>
                        </div>
                        <span class="text-[11px] px-2 py-0.5 rounded bg-rose-500/20 text-rose-300">Port 8001</span>
                    </div>

                    <div class="text-center text-brand-cyan font-bold text-sm flex items-center justify-center gap-1">
                        <span>↓</span> <span class="text-[10px] tracking-wider text-slate-400">REST API Proxy (:8000/predict)</span>
                    </div>

                    <div class="p-4 rounded-2xl bg-white/5 border border-white/10 backdrop-blur-md flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <span class="w-3 h-3 rounded-full bg-emerald-400"></span>
                            <div>
                                <span class="font-bold text-white block">FastAPI ML Engine (Port 8000)</span>
                                <span class="text-[11px] text-slate-400">Random Forest (300 Trees) • Pipeline Inferensi</span>
                            </div>
                        </div>
                        <span class="text-[11px] px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-300">Port 8000</span>
                    </div>
                </div>

                <div class="pt-2 text-center text-xs text-slate-400">
                    Inferensi point-estimate + interval P10-P90 dikembalikan dalam &lt; 200 milidetik.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 4: Main Project Capabilities (3 Glass Cards) -->
<section class="py-20 bg-brand-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14 space-y-2">
            <span class="text-xs font-bold uppercase tracking-widest text-brand-teal">Kapabilitas Sistem</span>
            <h3 class="text-3xl font-extrabold text-brand-dark tracking-tight">Tiga Fitur Inti Platform</h3>
            <p class="text-sm text-brand-muted">Jelajahi kapabilitas prediksi, analisis pasar, dan transparansi algoritma.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div class="bg-brand-surface p-8 rounded-3xl border border-brand-border hover:border-brand-teal/40 transition-all duration-300 hover:shadow-card hover:-translate-y-1 flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="w-14 h-14 rounded-2xl bg-brand-teal/10 text-brand-teal flex items-center justify-center border border-brand-teal/20">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-brand-dark">Kalkulator Prediksi AI</h4>
                    <p class="text-sm text-brand-muted leading-relaxed">
                        Form kalkulator interaktif terstruktur dengan 8 spesifikasi hardware. Menghasilkan estimasi titik harga (USD), ekuivalen Rupiah, dan rentang keyakinan P10-P90.
                    </p>
                </div>
                <div class="pt-6 border-t border-brand-border mt-6">
                    <a href="{{ route('prediction') }}" class="inline-flex items-center text-sm font-bold text-brand-teal hover:text-brand-dark gap-1.5 group">
                        <span>Uji Coba Prediksi</span>
                        <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-brand-surface p-8 rounded-3xl border border-brand-border hover:border-brand-teal/40 transition-all duration-300 hover:shadow-card hover:-translate-y-1 flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="w-14 h-14 rounded-2xl bg-brand-teal/10 text-brand-teal flex items-center justify-center border border-brand-teal/20">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-brand-dark">Analisis Pasar Empiris</h4>
                    <p class="text-sm text-brand-muted leading-relaxed">
                        Visualisasi sebaran harga pasar aktual: perbandingan median kapasitas 4GB hingga 256GB, disparitas harga DDR4 vs DDR5, dan perbandingan 15 kelompok merek.
                    </p>
                </div>
                <div class="pt-6 border-t border-brand-border mt-6">
                    <a href="{{ route('analysis') }}" class="inline-flex items-center text-sm font-bold text-brand-teal hover:text-brand-dark gap-1.5 group">
                        <span>Lihat Analisis Pasar</span>
                        <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-brand-surface p-8 rounded-3xl border border-brand-border hover:border-brand-teal/40 transition-all duration-300 hover:shadow-card hover:-translate-y-1 flex flex-col justify-between">
                <div class="space-y-4">
                    <div class="w-14 h-14 rounded-2xl bg-brand-teal/10 text-brand-teal flex items-center justify-center border border-brand-teal/20">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <h4 class="text-xl font-bold text-brand-dark">Transparansi Model & Evaluasi</h4>
                    <p class="text-sm text-brand-muted leading-relaxed">
                        Akses terbuka ke tabel perbandingan 5 algoritma regresi, diagram scatter plot prediksi vs aktual data uji, dan urutan tingkat pengaruh fitur (Feature Importances).
                    </p>
                </div>
                <div class="pt-6 border-t border-brand-border mt-6">
                    <a href="{{ route('model') }}" class="inline-flex items-center text-sm font-bold text-brand-teal hover:text-brand-dark gap-1.5 group">
                        <span>Periksa Performa Model</span>
                        <svg class="w-4 h-4 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 5: Technology Stack Grid -->
<section class="py-20 bg-white border-y border-brand-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <span class="text-xs font-bold uppercase tracking-widest text-brand-teal">Stack Teknologi</span>
        <h3 class="text-3xl font-extrabold text-brand-dark">Arsitektur Modern & Teruji</h3>
        <p class="text-sm text-brand-muted max-w-xl mx-auto mb-10">Kombinasi teknologi web enterprise dan library machine learning standar industri.</p>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6 pt-4">
            <div class="p-6 rounded-2xl bg-brand-bg border border-brand-border hover:border-brand-teal/40 transition-colors">
                <span class="block text-base font-bold text-brand-dark">Laravel 10</span>
                <span class="block text-xs text-brand-muted font-mono mt-1">PHP 8.1 / BFF</span>
            </div>
            <div class="p-6 rounded-2xl bg-brand-bg border border-brand-border hover:border-brand-teal/40 transition-colors">
                <span class="block text-base font-bold text-brand-dark">Python 3.12</span>
                <span class="block text-xs text-brand-muted font-mono mt-1">ML Pipeline</span>
            </div>
            <div class="p-6 rounded-2xl bg-brand-bg border border-brand-border hover:border-brand-teal/40 transition-colors">
                <span class="block text-base font-bold text-brand-dark">FastAPI</span>
                <span class="block text-xs text-brand-muted font-mono mt-1">REST Inference</span>
            </div>
            <div class="p-6 rounded-2xl bg-brand-bg border border-brand-border hover:border-brand-teal/40 transition-colors">
                <span class="block text-base font-bold text-brand-dark">Scikit-Learn</span>
                <span class="block text-xs text-brand-muted font-mono mt-1">v1.8.0 Model</span>
            </div>
            <div class="p-6 rounded-2xl bg-brand-bg border border-brand-border hover:border-brand-teal/40 transition-colors">
                <span class="block text-base font-bold text-brand-dark">Tailwind CSS</span>
                <span class="block text-xs text-brand-muted font-mono mt-1">Glassmorphism</span>
            </div>
            <div class="p-6 rounded-2xl bg-brand-bg border border-brand-border hover:border-brand-teal/40 transition-colors">
                <span class="block text-base font-bold text-brand-dark">Chart.js</span>
                <span class="block text-xs text-brand-muted font-mono mt-1">Data Visuals</span>
            </div>
        </div>
    </div>
</section>

<!-- Section 6: Final Call to Action -->
<section class="relative py-24 bg-brand-dark text-white overflow-hidden tech-grid-dark">
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[40rem] h-[40rem] bg-brand-teal/20 rounded-full blur-[120px] pointer-events-none"></div>

    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-8">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold bg-white/10 text-brand-cyan border border-brand-cyan/20">
            <span class="w-2 h-2 rounded-full bg-brand-cyan animate-pulse"></span>
            Siap Mencoba Prediksi?
        </span>

        <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
            Ketahui Nilai Wajar Modul RAM Anda Sekarang.
        </h2>

        <p class="text-slate-300 text-base sm:text-lg max-w-2xl mx-auto leading-relaxed">
            Dapatkan estimasi harga objektif berbasis 300 pohon keputusan Random Forest yang telah dilatih pada data empiris e-commerce.
        </p>

        <div>
            <a href="{{ route('prediction') }}"
               class="inline-flex items-center gap-3 px-9 py-4.5 rounded-xl text-base font-bold text-brand-dark bg-gradient-to-r from-brand-cyan to-brand-lightTeal hover:from-white hover:to-white transition-all duration-300 shadow-glow hover:shadow-glow-cyan hover:-translate-y-0.5">
                <svg class="w-5 h-5 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
                <span>Buka Kalkulator Prediksi</span>
            </a>
        </div>
    </div>
</section>
@endsection
