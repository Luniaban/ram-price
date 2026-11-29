@extends('layouts.app')

@section('content')
<div class="py-10 lg:py-16">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Page Header -->
        <div class="border-b border-rf-elevated pb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md text-xs font-mono font-semibold bg-rf-surface text-rf-cyan border border-rf-cyan/30 shadow-neon-cyan">
                    <span class="w-1.5 h-1.5 rounded-full bg-rf-cyan animate-pulse"></span>
                    // LATAR BELAKANG & METODOLOGI
                </div>
                <h1 class="font-heading text-2xl sm:text-4xl font-extrabold text-white mt-2 tracking-tight">
                    Tentang Proyek RAM Price Intelligence
                </h1>
                <p class="text-rf-textSec text-sm sm:text-base mt-2 max-w-3xl leading-relaxed">
                    Inisiatif rekayasa perangkat lunak dan Machine Learning untuk menghadirkan transparansi estimasi harga pasar memori RAM komputer melalui model Random Forest yang teruji secara empiris.
                </p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <div class="px-4 py-2.5 rounded-xl bg-rf-surface border border-rf-elevated shadow-cyber-card text-center">
                    <span class="block text-[10px] font-mono uppercase tracking-wider text-rf-muted">Arsitektur</span>
                    <span class="block text-sm font-bold text-rf-cyan font-mono">Microservices</span>
                </div>
                <div class="px-4 py-2.5 rounded-xl bg-rf-surface border border-rf-elevated shadow-cyber-card text-center">
                    <span class="block text-[10px] font-mono uppercase tracking-wider text-rf-muted">Akses</span>
                    <span class="block text-sm font-bold text-rf-success font-mono">100% Publik</span>
                </div>
            </div>
        </div>

        <!-- Hero Briefing Banner (Retro-Futuristic HUD) -->
        <div class="bg-rf-surface rounded-2xl p-6 sm:p-8 border border-rf-cyan/30 shadow-cyber-glow relative overflow-hidden">
            <div class="flex flex-col md:flex-row items-center gap-6 relative z-10">
                <div class="w-28 h-28 sm:w-36 sm:h-36 shrink-0 rounded-2xl bg-rf-bg border border-rf-elevated p-2 flex items-center justify-center relative shadow-neon-cyan">
                    <div class="absolute inset-0 bg-gradient-to-t from-rf-cyan/15 via-transparent to-transparent pointer-events-none rounded-2xl"></div>
                    <img src="{{ asset('images/robot/ram-bot.png') }}" alt="RAM-Bot Maskot"
                         class="w-full h-full object-contain filter drop-shadow-[0_0_12px_rgba(0,229,255,0.4)]">
                </div>
                <div class="space-y-2 flex-1 text-center md:text-left">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded text-xs font-mono bg-rf-bg text-rf-cyan border border-rf-cyan/30">
                        <span>// Latar Belakang Proyek</span>
                    </div>
                    <h2 class="font-heading text-xl sm:text-2xl font-bold text-white">Membedah Kompleksitas Valuasi Komponen Komputer</h2>
                    <p class="text-xs sm:text-sm text-rf-textSec leading-relaxed">
                        RAM Price Intelligence merupakan hasil pemodelan 2.700 data observasi pasar e-commerce riil. Model mempertimbangkan faktor non-linear seperti perbedaan generasi DDR4 dan DDR5, faktor bentuk SODIMM laptop vs UDIMM desktop, serta modul server ECC untuk menghasilkan estimasi harga yang dapat dipertanggungjawabkan secara ilmiah.
                    </p>
                </div>
            </div>
        </div>

        <!-- Section 1: Problem Statement & Motivation -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-rf-surface p-6 sm:p-8 rounded-2xl border border-rf-elevated shadow-cyber-card space-y-3.5">
                <div class="w-9 h-9 rounded-xl bg-rf-bg text-rf-cyan border border-rf-cyan/30 flex items-center justify-center font-mono font-bold text-sm shadow-neon-cyan">01</div>
                <h3 class="font-heading text-lg font-bold text-white">Latar Belakang & Masalah</h3>
                <p class="text-sm text-rf-textSec leading-relaxed">
                    Harga memori RAM di pasar online mengalami dispersi yang tinggi karena dipengaruhi oleh generasi (DDR4 vs DDR5), kapasitas total (GB), frekuensi bus (MHz), kondisi barang (baru, bekas, open box), hingga form factor.
                </p>
                <p class="text-sm text-rf-textSec leading-relaxed">
                    Calon pembeli sering kali kesulitan mengevaluasi apakah harga listing tertentu wajar atau berada di atas harga pasar realistis, terutama untuk komponen bekas atau rekondisi.
                </p>
                <div class="pt-2 flex flex-wrap gap-2 text-xs font-mono">
                    <span class="px-3 py-1 rounded-lg bg-rf-bg text-rf-textSec border border-rf-elevated">Variansi Harga Luas ($10 - $6000)</span>
                    <span class="px-3 py-1 rounded-lg bg-rf-bg text-rf-textSec border border-rf-elevated">Asimetri Informasi Pasar</span>
                </div>
            </div>

            <div class="bg-rf-surface p-6 sm:p-8 rounded-2xl border border-rf-elevated shadow-cyber-card space-y-3.5">
                <div class="w-9 h-9 rounded-xl bg-rf-bg text-rf-blue border border-rf-blue/30 flex items-center justify-center font-mono font-bold text-sm shadow-neon-blue">02</div>
                <h3 class="font-heading text-lg font-bold text-white">Solusi & Pendekatan</h3>
                <p class="text-sm text-rf-textSec leading-relaxed">
                    Mengembangkan sistem berbasis web yang mengintegrasikan model Machine Learning terlatih untuk memberikan estimasi nilai wajar beserta interval ketidakpastian persentil ke-10 dan ke-90.
                </p>
                <p class="text-sm text-rf-textSec leading-relaxed">
                    Platform dirancang terbuka bagi akademisi, mahasiswa, dan peminat teknologi tanpa registrasi akun, dengan arsitektur REST API yang terisolasi dan mudah diuji.
                </p>
                <div class="pt-2 flex flex-wrap gap-2 text-xs font-mono">
                    <span class="px-3 py-1 rounded-lg bg-rf-bg text-rf-success border border-rf-success/30">Akses Terbuka Tanpa Login</span>
                    <span class="px-3 py-1 rounded-lg bg-rf-bg text-rf-cyan border border-rf-cyan/30">Confidence Intervals P10 - P90</span>
                </div>
            </div>
        </div>

        <!-- Section 2: Machine Learning Architecture & Workflow -->
        <div class="bg-rf-surface p-6 sm:p-8 rounded-2xl border border-rf-elevated shadow-cyber-card space-y-5">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-rf-elevated pb-3">
                <div>
                    <h3 class="font-heading text-xl font-bold text-white">Alur Kerja Machine Learning</h3>
                    <p class="text-xs font-mono text-rf-textSec mt-0.5">Pipeline data end-to-end dari data mentah hingga inferensi real-time.</p>
                </div>
                <span class="text-xs font-mono font-semibold text-rf-cyan bg-rf-bg px-3 py-1 rounded-lg self-start sm:self-center border border-rf-cyan/30">
                    4-STAGE PIPELINE
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pt-1">
                <div class="p-5 rounded-xl bg-rf-bg border border-rf-elevated flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-rf-cyan">Tahap 1</span>
                            <span class="w-6 h-6 rounded-lg bg-rf-surface text-rf-cyan border border-rf-cyan/30 flex items-center justify-center text-xs font-mono font-bold">1</span>
                        </div>
                        <strong class="font-heading block text-sm text-white mt-2">Data Ingestion</strong>
                        <p class="text-xs text-rf-textSec mt-1 leading-relaxed">2.899 listing pasar AS (Maret hingga April 2026) dari marketplace daring dengan data spesifikasi riil.</p>
                    </div>
                    <span class="text-[11px] font-mono text-rf-muted mt-3 pt-2 border-t border-rf-elevated">raw_ram_data.csv</span>
                </div>

                <div class="p-5 rounded-xl bg-rf-bg border border-rf-elevated flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-rf-blue">Tahap 2</span>
                            <span class="w-6 h-6 rounded-lg bg-rf-surface text-rf-blue border border-rf-blue/30 flex items-center justify-center text-xs font-mono font-bold">2</span>
                        </div>
                        <strong class="font-heading block text-sm text-white mt-2">Pembersihan & Regex</strong>
                        <p class="text-xs text-rf-textSec mt-1 leading-relaxed">Ekstraksi spesifikasi dari teks listing, penanganan nilai hilang, dan eliminasi data anomali non-RAM.</p>
                    </div>
                    <span class="text-[11px] font-mono text-rf-muted mt-3 pt-2 border-t border-rf-elevated">ram_clean.csv (2.700)</span>
                </div>

                <div class="p-5 rounded-xl bg-rf-bg border border-rf-elevated flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-rf-purple">Tahap 3</span>
                            <span class="w-6 h-6 rounded-lg bg-rf-surface text-rf-purple border border-rf-purple/30 flex items-center justify-center text-xs font-mono font-bold">3</span>
                        </div>
                        <strong class="font-heading block text-sm text-white mt-2">Random Forest</strong>
                        <p class="text-xs text-rf-textSec mt-1 leading-relaxed">Ensemble 300 pohon keputusan dengan target log1p(price) untuk memitigasi skewness harga pasar.</p>
                    </div>
                    <span class="text-[11px] font-mono text-rf-muted mt-3 pt-2 border-t border-rf-elevated">ram_model.pkl (Scikit-Learn)</span>
                </div>

                <div class="p-5 rounded-xl bg-rf-bg border border-rf-elevated flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-mono font-bold uppercase tracking-wider text-rf-cyan">Tahap 4</span>
                            <span class="w-6 h-6 rounded-lg bg-rf-surface text-rf-cyan border border-rf-cyan/30 flex items-center justify-center text-xs font-mono font-bold">4</span>
                        </div>
                        <strong class="font-heading block text-sm text-white mt-2">FastAPI Inference</strong>
                        <p class="text-xs text-rf-textSec mt-1 leading-relaxed">Kalkulasi point estimate dan interval P10 sampai P90 via microservice HTTP API terisolasi.</p>
                    </div>
                    <span class="text-[11px] font-mono text-rf-muted mt-3 pt-2 border-t border-rf-elevated">POST /predict (~150ms)</span>
                </div>
            </div>
        </div>

        <!-- Section 3: Technology Stack Summary -->
        <div class="bg-rf-surface p-6 sm:p-8 rounded-2xl border border-rf-elevated shadow-cyber-card">
            <h3 class="font-heading text-xl font-bold text-white mb-4">Teknologi yang Digunakan</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm font-mono">
                <div class="p-5 rounded-xl bg-rf-bg border border-rf-elevated">
                    <span class="text-xs font-bold text-rf-cyan uppercase tracking-wider block">Frontend</span>
                    <p class="font-heading font-bold text-white mt-1.5 text-base">Laravel Blade</p>
                    <p class="text-xs text-rf-textSec mt-0.5">Tailwind CSS & Chart.js</p>
                </div>
                <div class="p-5 rounded-xl bg-rf-bg border border-rf-elevated">
                    <span class="text-xs font-bold text-rf-blue uppercase tracking-wider block">Backend</span>
                    <p class="font-heading font-bold text-white mt-1.5 text-base">Laravel 10</p>
                    <p class="text-xs text-rf-textSec mt-0.5">PHP 8.1 / 8.4 HTTP Client</p>
                </div>
                <div class="p-5 rounded-xl bg-rf-bg border border-rf-elevated">
                    <span class="text-xs font-bold text-rf-purple uppercase tracking-wider block">ML Service</span>
                    <p class="font-heading font-bold text-white mt-1.5 text-base">FastAPI</p>
                    <p class="text-xs text-rf-textSec mt-0.5">Python 3.12 + Uvicorn</p>
                </div>
                <div class="p-5 rounded-xl bg-rf-bg border border-rf-elevated">
                    <span class="text-xs font-bold text-rf-cyan uppercase tracking-wider block">Model ML</span>
                    <p class="font-heading font-bold text-white mt-1.5 text-base">Scikit-Learn 1.9.1</p>
                    <p class="text-xs text-rf-textSec mt-0.5">Random Forest Regressor</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
