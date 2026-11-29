@extends('layouts.app')

@section('content')
<!-- Hero Section (High-Impact Retro-Futurism) -->
<section class="relative pt-12 pb-20 lg:pt-16 lg:pb-28 border-b border-rf-elevated overflow-hidden">
    <!-- Cyber Geometric Background Elements -->
    <div class="absolute -top-24 right-1/4 w-96 h-96 bg-gradient-to-br from-rf-cyan/15 to-rf-blue/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute top-1/2 -left-20 w-80 h-80 bg-rf-purple/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            <!-- Left Column: Context, Headline & Action -->
            <div class="lg:col-span-7 space-y-6 text-center lg:text-left">
                <!-- Status Badge -->
                <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full text-xs font-mono bg-rf-surface/80 text-rf-cyan border border-rf-cyan/40 shadow-neon-cyan">
                    <span class="w-2 h-2 rounded-full bg-rf-cyan animate-pulse"></span>
                    <span>Model Random Forest Regressor (300 Estimators, Median Error 9.1%)</span>
                </div>

                <!-- Main Headline -->
                <h1 class="font-heading text-3xl sm:text-5xl lg:text-6xl font-black tracking-tight leading-tight text-white">
                    Understand RAM Prices. <span class="text-rf-cyan glow-cyan block sm:inline">Predict with Intelligence.</span>
                </h1>

                <!-- Supporting Description -->
                <p class="text-base sm:text-lg text-rf-textSec font-normal leading-relaxed max-w-2xl mx-auto lg:mx-0">
                    Platform analitik data dan estimasi harga perangkat keras memori RAM (DDR4 dan DDR5) menggunakan model ensemble Random Forest yang dilatih pada 2.700 catatan pasar e-commerce riil dengan visualisasi Retro-Futurism modern.
                </p>

                <!-- Action Buttons -->
                <div class="pt-2 flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                    <a href="{{ route('prediction') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-7 py-4 rounded-xl text-xs font-heading font-bold text-rf-bg bg-rf-cyan hover:bg-white transition-all shadow-neon-cyan hover:shadow-neon-cyan-lg">
                        <svg class="w-4 h-4 text-rf-bg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                        <span>Coba Prediksi Sekarang</span>
                    </a>
                    <a href="{{ route('about') }}"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-4 rounded-xl text-xs font-mono font-semibold text-rf-text bg-rf-surface hover:bg-rf-elevated border border-rf-elevated hover:border-rf-cyan/50 transition-all">
                        <span>// Latar Belakang Proyek</span>
                        <svg class="w-4 h-4 text-rf-cyan" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>

                <!-- Empirical Trust Marks -->
                <div class="pt-4 flex flex-wrap items-center justify-center lg:justify-start gap-6 text-xs font-mono text-rf-textSec">
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-rf-cyan"></span>
                        <span>2.700 Data Observasi Kaggle</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-rf-blue"></span>
                        <span>Tanpa Dinding Autentikasi</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-rf-purple"></span>
                        <span>Inferensi Cepat (&lt; 200ms)</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Retro-Futuristic Mascot Visual -->
            <div class="lg:col-span-5 flex items-center justify-center">
                <div class="w-full max-w-sm rounded-2xl bg-rf-surface/90 border border-rf-cyan/30 p-4 shadow-cyber-glow relative group">
                    <!-- Corner HUD Marks -->
                    <div class="absolute -top-1.5 -left-1.5 w-3 h-3 border-t-2 border-l-2 border-rf-cyan"></div>
                    <div class="absolute -top-1.5 -right-1.5 w-3 h-3 border-t-2 border-r-2 border-rf-cyan"></div>
                    <div class="absolute -bottom-1.5 -left-1.5 w-3 h-3 border-b-2 border-l-2 border-rf-cyan"></div>
                    <div class="absolute -bottom-1.5 -right-1.5 w-3 h-3 border-b-2 border-r-2 border-rf-cyan"></div>

                    <!-- Mascot Image Container -->
                    <div class="rounded-xl overflow-hidden bg-rf-bg aspect-square flex items-center justify-center p-3 border border-rf-elevated relative">
                        <div class="absolute inset-0 bg-gradient-to-t from-rf-cyan/10 via-transparent to-transparent pointer-events-none"></div>
                        <img src="{{ asset('images/robot/ram-bot.png') }}"
                             alt="Maskot RAM-Bot Asisten Analisis Nilai RAM"
                             class="w-full h-full object-contain filter drop-shadow-[0_0_15px_rgba(0,229,255,0.4)]"
                             loading="eager">
                    </div>

                    <!-- Grounded Card Info -->
                    <div class="pt-4 text-center">
                        <div class="flex items-center justify-center gap-2 text-xs font-heading font-bold text-white uppercase tracking-wider">
                            <span class="w-2 h-2 rounded-full bg-rf-cyan animate-pulse"></span>
                            <span>RAM-Bot: AI Hardware Valuation</span>
                        </div>
                        <p class="text-xs font-mono text-rf-textSec mt-1">Mengolah 8 variabel spesifikasi hardware memori secara empiris</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 2: Empirical Project Statistics (Retro-Futuristic Metric HUD) -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-8 relative z-20">
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Metric 1 -->
        <div class="bg-rf-surface/90 backdrop-blur-md p-5 sm:p-6 rounded-xl border border-rf-elevated hover:border-rf-cyan/40 shadow-cyber-card transition-all text-center">
            <span class="block text-xs font-mono uppercase tracking-widest text-rf-muted">Dataset Terverifikasi</span>
            <span class="block font-heading text-2xl sm:text-3xl font-extrabold text-white mt-1">2.700</span>
            <span class="block text-xs font-mono text-rf-cyan mt-1">Data Bersih Kaggle</span>
        </div>

        <!-- Metric 2 -->
        <div class="bg-rf-surface/90 backdrop-blur-md p-5 sm:p-6 rounded-xl border border-rf-elevated hover:border-rf-blue/40 shadow-cyber-card transition-all text-center">
            <span class="block text-xs font-mono uppercase tracking-widest text-rf-muted">Arsitektur Model</span>
            <span class="block font-heading text-2xl sm:text-3xl font-extrabold text-rf-cyan mt-1">300</span>
            <span class="block text-xs font-mono text-rf-textSec mt-1">Pohon Keputusan Ensemble</span>
        </div>

        <!-- Metric 3 -->
        <div class="bg-rf-surface/90 backdrop-blur-md p-5 sm:p-6 rounded-xl border border-rf-elevated hover:border-rf-purple/40 shadow-cyber-card transition-all text-center">
            <span class="block text-xs font-mono uppercase tracking-widest text-rf-muted">Median Galat (MAPE)</span>
            <span class="block font-heading text-2xl sm:text-3xl font-extrabold text-rf-success mt-1">9.1%</span>
            <span class="block text-xs font-mono text-rf-textSec mt-1">Akurasi Uji Independen</span>
        </div>

        <!-- Metric 4 -->
        <div class="bg-rf-surface/90 backdrop-blur-md p-5 sm:p-6 rounded-xl border border-rf-elevated hover:border-rf-cyan/40 shadow-cyber-card transition-all text-center">
            <span class="block text-xs font-mono uppercase tracking-widest text-rf-muted">Akses Publik</span>
            <span class="block font-heading text-2xl sm:text-3xl font-extrabold text-white mt-1">100%</span>
            <span class="block text-xs font-mono text-rf-cyan mt-1">Bebas Akses Tanpa Akun</span>
        </div>
    </div>
</section>

<!-- Section 3: Machine Learning Methodology & Architecture -->
<section class="py-16 sm:py-24 border-b border-rf-elevated mt-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            
            <!-- Left: Methodology Narrative -->
            <div class="space-y-5">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md text-xs font-mono font-semibold bg-rf-surface text-rf-cyan border border-rf-cyan/30 shadow-neon-cyan">
                    // METODOLOGI MACHINE LEARNING
                </div>
                <h2 class="font-heading text-2xl sm:text-3xl font-extrabold text-white tracking-tight leading-snug">
                    Pemodelan Regresi Empiris Berdasarkan Data Nyata Pasar
                </h2>
                <p class="text-sm sm:text-base text-rf-textSec leading-relaxed">
                    Sistem ini mengolah observasi 2.700 listing RAM e-commerce Amerika Serikat untuk menangkap hubungan nonlinear antara variabel spesifikasi fisik dan dinamika harga pasar.
                </p>

                <div class="space-y-3.5 pt-2">
                    <div class="flex items-start gap-3.5 p-4 rounded-xl bg-rf-surface/80 border border-rf-elevated hover:border-rf-cyan/30 transition-all">
                        <div class="w-8 h-8 rounded-lg bg-rf-bg text-rf-cyan border border-rf-cyan/30 flex items-center justify-center shrink-0 font-mono font-bold text-xs shadow-neon-cyan">
                            01
                        </div>
                        <div>
                            <strong class="text-sm font-bold text-white block">Transformasi Target Logaritma (log1p)</strong>
                            <p class="text-xs text-rf-textSec mt-0.5 leading-relaxed">Menggunakan formula y = ln(1 + price) untuk mereduksi skewness ekstrem dari kit RAM server berkapasitas sangat tinggi.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 p-4 rounded-xl bg-rf-surface/80 border border-rf-elevated hover:border-rf-cyan/30 transition-all">
                        <div class="w-8 h-8 rounded-lg bg-rf-bg text-rf-cyan border border-rf-cyan/30 flex items-center justify-center shrink-0 font-mono font-bold text-xs shadow-neon-cyan">
                            02
                        </div>
                        <div>
                            <strong class="text-sm font-bold text-white block">Rentang Ketidakpastian Dispersi (P10 dan P90)</strong>
                            <p class="text-xs text-rf-textSec mt-0.5 leading-relaxed">Selain estimasi titik harga (point estimate), model mengekstrak batas bawah persentil ke-10 dan batas atas persentil ke-90 dari sebaran 300 pohon keputusan.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 p-4 rounded-xl bg-rf-surface/80 border border-rf-elevated hover:border-rf-cyan/30 transition-all">
                        <div class="w-8 h-8 rounded-lg bg-rf-bg text-rf-cyan border border-rf-cyan/30 flex items-center justify-center shrink-0 font-mono font-bold text-xs shadow-neon-cyan">
                            03
                        </div>
                        <div>
                            <strong class="text-sm font-bold text-white block">Arsitektur Terpisah Dua Layanan (BFF)</strong>
                            <p class="text-xs text-rf-textSec mt-0.5 leading-relaxed">Frontend web Laravel (port 8001) memvalidasi input, sementara FastAPI Python (port 8000) menjalankan inferensi model Scikit-Learn secara terisolasi.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Clean Architecture Diagram -->
            <div class="bg-rf-surface rounded-2xl p-6 sm:p-8 text-white border border-rf-cyan/30 shadow-cyber-glow space-y-5">
                <div class="flex items-center justify-between pb-3 border-b border-rf-elevated">
                    <span class="text-xs font-mono font-bold uppercase tracking-wider text-rf-cyan">// Alur Komunikasi Dua Layanan</span>
                    <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-rf-elevated text-rf-cyan border border-rf-cyan/40">
                        MICROSERVICES
                    </span>
                </div>

                <div class="space-y-2.5 font-mono text-xs">
                    <div class="p-3.5 rounded-lg bg-rf-bg border border-rf-elevated flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-rf-cyan animate-pulse"></span>
                            <div>
                                <span class="font-bold text-white block">Peramban Klien (Browser)</span>
                                <span class="text-[11px] text-rf-textSec">Mengisi formulir 8 spesifikasi RAM</span>
                            </div>
                        </div>
                        <span class="text-[10px] px-2 py-0.5 rounded bg-rf-elevated text-rf-cyan">Client</span>
                    </div>

                    <div class="text-center text-rf-cyan font-mono font-bold text-xs py-1">
                        ↓ HTTP POST /prediction/predict
                    </div>

                    <div class="p-3.5 rounded-lg bg-rf-bg border border-rf-elevated flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-rf-blue animate-pulse"></span>
                            <div>
                                <span class="font-bold text-white block">Layanan Web Laravel (Port 8001)</span>
                                <span class="text-[11px] text-rf-textSec">Validasi PredictionRequest & konversi IDR</span>
                            </div>
                        </div>
                        <span class="text-[10px] px-2 py-0.5 rounded bg-rf-elevated text-rf-blue">Port 8001</span>
                    </div>

                    <div class="text-center text-rf-cyan font-mono font-bold text-xs py-1">
                        ↓ REST Client (:8000/predict)
                    </div>

                    <div class="p-3.5 rounded-lg bg-rf-bg border border-rf-elevated flex items-center justify-between">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-rf-purple animate-pulse"></span>
                            <div>
                                <span class="font-bold text-white block">Microservice FastAPI (Port 8000)</span>
                                <span class="text-[11px] text-rf-textSec">Inferensi Random Forest (300 Trees)</span>
                            </div>
                        </div>
                        <span class="text-[10px] px-2 py-0.5 rounded bg-rf-elevated text-rf-purple">Port 8000</span>
                    </div>
                </div>

                <p class="text-center text-xs font-mono text-rf-muted pt-1">
                    Hasil kalkulasi estimasi dikembalikan ke antarmuka dalam waktu kurang dari 200 milidetik.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Section 4: Main System Capabilities (3 Solid Cards) -->
<section class="py-16 sm:py-24 border-b border-rf-elevated">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12 space-y-2">
            <span class="text-xs font-mono font-bold uppercase tracking-widest text-rf-cyan">// FITUR UTAMA</span>
            <h3 class="font-heading text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Eksplorasi Platform Portofolio</h3>
            <p class="text-sm text-rf-textSec">Akses fitur prediksi interaktif, analisis sebaran pasar, dan evaluasi keterbukaan model.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Card 1 -->
            <div class="bg-rf-surface/80 p-6 sm:p-7 rounded-2xl border border-rf-elevated hover:border-rf-cyan/50 shadow-cyber-card transition-all flex flex-col justify-between group">
                <div class="space-y-3.5">
                    <div class="w-12 h-12 rounded-xl bg-rf-bg text-rf-cyan flex items-center justify-center border border-rf-cyan/30 shadow-neon-cyan group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <h4 class="font-heading text-lg font-bold text-white group-hover:text-rf-cyan transition-colors">Kalkulator Estimasi Harga</h4>
                    <p class="text-sm text-rf-textSec leading-relaxed">
                        Formulir interaktif dengan 8 parameter perangkat keras. Menghitung estimasi titik harga (USD), padanan Rupiah, dan rentang keyakinan P10 hingga P90.
                    </p>
                </div>
                <div class="pt-5 border-t border-rf-elevated mt-6">
                    <a href="{{ route('prediction') }}" class="inline-flex items-center text-xs font-mono font-bold text-rf-cyan hover:text-white gap-2 transition-colors">
                        <span>Buka Kalkulator Prediksi</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-rf-surface/80 p-6 sm:p-7 rounded-2xl border border-rf-elevated hover:border-rf-blue/50 shadow-cyber-card transition-all flex flex-col justify-between group">
                <div class="space-y-3.5">
                    <div class="w-12 h-12 rounded-xl bg-rf-bg text-rf-blue flex items-center justify-center border border-rf-blue/30 shadow-neon-blue group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    </div>
                    <h4 class="font-heading text-lg font-bold text-white group-hover:text-rf-blue transition-colors">Analisis Data Pasar</h4>
                    <p class="text-sm text-rf-textSec leading-relaxed">
                        Visualisasi sebaran harga pasar aktual: perbandingan median kapasitas 4GB hingga 256GB, disparitas harga DDR4 vs DDR5, dan sebaran 15 grup merek.
                    </p>
                </div>
                <div class="pt-5 border-t border-rf-elevated mt-6">
                    <a href="{{ route('analysis') }}" class="inline-flex items-center text-xs font-mono font-bold text-rf-blue hover:text-white gap-2 transition-colors">
                        <span>Lihat Analisis Pasar</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-rf-surface/80 p-6 sm:p-7 rounded-2xl border border-rf-elevated hover:border-rf-purple/50 shadow-cyber-card transition-all flex flex-col justify-between group">
                <div class="space-y-3.5">
                    <div class="w-12 h-12 rounded-xl bg-rf-bg text-rf-purple flex items-center justify-center border border-rf-purple/30 shadow-neon-purple group-hover:scale-110 transition-transform">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    </div>
                    <h4 class="font-heading text-lg font-bold text-white group-hover:text-rf-purple transition-colors">Performa & Evaluasi Model</h4>
                    <p class="text-sm text-rf-textSec leading-relaxed">
                        Transparansi perbandingan 5 algoritma regresi, diagram scatter plot prediksi vs aktual pada 540 data uji, dan urutan bobot pengaruh fitur.
                    </p>
                </div>
                <div class="pt-5 border-t border-rf-elevated mt-6">
                    <a href="{{ route('model') }}" class="inline-flex items-center text-xs font-mono font-bold text-rf-purple hover:text-white gap-2 transition-colors">
                        <span>Periksa Metrik Model</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 5: Technology Stack Grid -->
<section class="py-16 sm:py-20 border-b border-rf-elevated">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-3">
        <span class="text-xs font-mono font-bold uppercase tracking-widest text-rf-cyan">// KOMPOSISI STACK</span>
        <h3 class="font-heading text-2xl sm:text-3xl font-extrabold text-white">Teknologi yang Digunakan</h3>
        <p class="text-sm text-rf-textSec max-w-xl mx-auto mb-8">Pemanfaatan framework web teruji dan pustaka komputasi numerik standar industri.</p>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4 pt-2">
            <div class="p-5 rounded-xl bg-rf-surface border border-rf-elevated hover:border-rf-cyan/40 transition-all text-center">
                <span class="block text-sm font-bold text-white">Laravel 10</span>
                <span class="block text-xs text-rf-cyan font-mono mt-1">PHP 8.1 / 8.4</span>
            </div>
            <div class="p-5 rounded-xl bg-rf-surface border border-rf-elevated hover:border-rf-cyan/40 transition-all text-center">
                <span class="block text-sm font-bold text-white">Python 3.12</span>
                <span class="block text-xs text-rf-blue font-mono mt-1">Data Processing</span>
            </div>
            <div class="p-5 rounded-xl bg-rf-surface border border-rf-elevated hover:border-rf-cyan/40 transition-all text-center">
                <span class="block text-sm font-bold text-white">FastAPI</span>
                <span class="block text-xs text-rf-purple font-mono mt-1">Microservice</span>
            </div>
            <div class="p-5 rounded-xl bg-rf-surface border border-rf-elevated hover:border-rf-cyan/40 transition-all text-center">
                <span class="block text-sm font-bold text-white">Scikit-Learn</span>
                <span class="block text-xs text-rf-cyan font-mono mt-1">Random Forest</span>
            </div>
            <div class="p-5 rounded-xl bg-rf-surface border border-rf-elevated hover:border-rf-cyan/40 transition-all text-center">
                <span class="block text-sm font-bold text-white">Tailwind CSS</span>
                <span class="block text-xs text-rf-magenta font-mono mt-1">Retro-Futurism</span>
            </div>
            <div class="p-5 rounded-xl bg-rf-surface border border-rf-elevated hover:border-rf-cyan/40 transition-all text-center">
                <span class="block text-sm font-bold text-white">Chart.js</span>
                <span class="block text-xs text-rf-cyan font-mono mt-1">Cyber Charts</span>
            </div>
        </div>
    </div>
</section>

<!-- Section 6: Direct Call to Action -->
<section class="py-16 sm:py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-b from-rf-surface/40 to-rf-bg pointer-events-none"></div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6 relative z-10">
        <h2 class="font-heading text-2xl sm:text-4xl font-extrabold tracking-tight leading-snug text-white">
            Cek Estimasi Nilai Wajar Modul RAM Anda
        </h2>

        <p class="text-rf-textSec text-sm sm:text-base max-w-2xl mx-auto leading-relaxed">
            Gunakan kalkulator inferensi untuk memperoleh estimasi titik harga pasar beserta interval dispersi empiris dari ensemble Random Forest.
        </p>

        <div class="pt-3">
            <a href="{{ route('prediction') }}"
               class="inline-flex items-center gap-3 px-8 py-4 rounded-xl text-xs font-heading font-bold text-rf-bg bg-rf-cyan hover:bg-white transition-all shadow-neon-cyan hover:shadow-neon-cyan-lg">
                <svg class="w-4 h-4 text-rf-bg" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                </svg>
                <span>Buka Kalkulator Estimasi</span>
            </a>
        </div>
    </div>
</section>
@endsection
