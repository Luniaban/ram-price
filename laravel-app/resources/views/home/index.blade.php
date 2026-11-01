@extends('layouts.app')

@section('content')
<!-- Section 1 & 2: Hero Section -->
<section class="relative overflow-hidden pt-12 pb-20 lg:pt-20 lg:pb-28">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto space-y-6">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold bg-brand-teal/10 text-brand-teal border border-brand-teal/20 shadow-xs">
                <span class="w-2 h-2 rounded-full bg-brand-teal animate-pulse"></span>
                Portofolio Machine Learning Terbuka • Scikit-Learn & Random Forest
            </div>

            <!-- Headline -->
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-brand-dark tracking-tight leading-[1.15]">
                Understand RAM Prices. <br>
                <span class="text-brand-teal">Predict with Intelligence.</span>
            </h1>

            <!-- Description -->
            <p class="text-lg sm:text-xl text-brand-muted font-normal leading-relaxed">
                An intelligent machine learning platform designed to analyze RAM market data and estimate prices based on hardware specifications.
            </p>

            <!-- Action Buttons -->
            <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
                <a href="{{ route('prediction') }}"
                   class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-8 py-4 rounded-xl text-base font-bold text-white bg-brand-teal hover:bg-brand-dark transition-all duration-200 shadow-card hover:shadow-glow hover:-translate-y-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <span>Coba Prediksi Sekarang</span>
                </a>
                <a href="{{ route('about') }}"
                   class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-8 py-4 rounded-xl text-base font-semibold text-brand-dark bg-brand-surface hover:bg-slate-50 border border-brand-border transition-all duration-200 shadow-soft">
                    <span>Eksplorasi Proyek</span>
                    <svg class="w-4 h-4 text-brand-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Section 4: Project Statistics -->
        <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            <div class="bg-brand-surface p-6 rounded-2xl border border-brand-border shadow-soft text-center hover:border-brand-teal/40 transition-all">
                <span class="block text-3xl sm:text-4xl font-extrabold text-brand-dark">{{ number_format($summary['clean_rows'] ?? 2700) }}</span>
                <span class="block text-xs sm:text-sm font-medium text-brand-muted mt-1">Listing RAM Bersih</span>
                <span class="text-[11px] text-brand-teal font-semibold mt-1 block">Pasar AS (Maret–April 2026)</span>
            </div>
            <div class="bg-brand-surface p-6 rounded-2xl border border-brand-border shadow-soft text-center hover:border-brand-teal/40 transition-all">
                <span class="block text-3xl sm:text-4xl font-extrabold text-brand-teal">300</span>
                <span class="block text-xs sm:text-sm font-medium text-brand-muted mt-1">Pohon Decision Trees</span>
                <span class="text-[11px] text-brand-muted mt-1 block">Random Forest Ensemble</span>
            </div>
            <div class="bg-brand-surface p-6 rounded-2xl border border-brand-border shadow-soft text-center hover:border-brand-teal/40 transition-all">
                <span class="block text-3xl sm:text-4xl font-extrabold text-brand-dark">9.1%</span>
                <span class="block text-xs sm:text-sm font-medium text-brand-muted mt-1">Median Relative Error</span>
                <span class="text-[11px] text-emerald-600 font-semibold mt-1 block">Tingkat Akurasi Tinggi</span>
            </div>
            <div class="bg-brand-surface p-6 rounded-2xl border border-brand-border shadow-soft text-center hover:border-brand-teal/40 transition-all">
                <span class="block text-3xl sm:text-4xl font-extrabold text-brand-teal">100%</span>
                <span class="block text-xs sm:text-sm font-medium text-brand-muted mt-1">Akses Portofolio Publik</span>
                <span class="text-[11px] text-brand-muted mt-1 block">Tanpa Login / Registrasi</span>
            </div>
        </div>
    </div>
</section>

<!-- Section 3 & 5: Project Introduction & Machine Learning Overview -->
<section class="py-16 bg-white border-y border-brand-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-brand-teal/10 text-brand-teal">
                    Pengantar Proyek & Metodologi
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-brand-dark tracking-tight leading-tight">
                    Mengubah Dataset E-Commerce Menjadi Kecerdasan Prediktif
                </h2>
                <p class="text-base text-brand-muted leading-relaxed">
                    RAM Price Intelligence mentransformasikan proyek Machine Learning Python asli ke dalam aplikasi web portofolio interaktif. Sistem memanfaatkan dataset historis dari 2.700 unit memori DDR4 dan DDR5 untuk mempelajari korelasi antara spesifikasi fisik perangkat dan harga listing di pasar.
                </p>
                <div class="space-y-3 pt-2">
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-full bg-brand-teal/10 text-brand-teal flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        </div>
                        <p class="text-sm text-brand-dark"><strong>Target Transformasi Logaritma:</strong> Menerapkan <code>log(1 + price)</code> untuk menangani distribusi harga yang menceng ke kanan (*skewed*).</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-full bg-brand-teal/10 text-brand-teal flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        </div>
                        <p class="text-sm text-brand-dark"><strong>Estimasi Ketidakpastian (P10–P90):</strong> Menghasilkan interval rentang harga wajar dari variasi prediksi 300 pohon individual.</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-full bg-brand-teal/10 text-brand-teal flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                        </div>
                        <p class="text-sm text-brand-dark"><strong>Integrasi Dua Layanan:</strong> Arsitektur terpisah antara antarmuka Laravel dan backend inferensi FastAPI.</p>
                    </div>
                </div>
            </div>

            <!-- Architecture Diagram Preview Box -->
            <div class="bg-brand-bg rounded-2xl border border-brand-border p-8 shadow-soft space-y-4">
                <div class="flex items-center justify-between pb-4 border-b border-brand-border">
                    <span class="text-xs font-bold uppercase tracking-wider text-brand-teal">Alur Data Sistem</span>
                    <span class="px-2 py-0.5 rounded text-[11px] bg-emerald-100 text-emerald-700 font-semibold">Live Architecture</span>
                </div>
                <div class="space-y-3 font-mono text-xs">
                    <div class="p-3 rounded-xl bg-white border border-brand-border flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span>
                            <span class="font-bold text-brand-dark">Browser Pengunjung</span>
                        </div>
                        <span class="text-brand-muted text-[11px]">Form Input 8 Spesifikasi</span>
                    </div>
                    <div class="text-center text-brand-teal font-bold">↓ (HTTP POST)</div>
                    <div class="p-3 rounded-xl bg-white border border-brand-border flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-red-500"></span>
                            <span class="font-bold text-brand-dark">Laravel Web App</span>
                        </div>
                        <span class="text-brand-muted text-[11px]">Validasi & Formatting USD/IDR</span>
                    </div>
                    <div class="text-center text-brand-teal font-bold">↓ (REST API :8000)</div>
                    <div class="p-3 rounded-xl bg-white border border-brand-border flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <span class="font-bold text-brand-dark">FastAPI ML Engine</span>
                        </div>
                        <span class="text-brand-muted text-[11px]">Random Forest Pipeline Inference</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 6: Feature Highlights -->
<section class="py-16 bg-brand-bg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <h2 class="text-xs font-bold uppercase tracking-wider text-brand-teal mb-2">Fitur Utama</h2>
            <h3 class="text-3xl font-extrabold text-brand-dark">Jelajahi Kapabilitas Portofolio</h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-brand-surface p-8 rounded-2xl border border-brand-border hover:border-brand-teal/40 transition-all hover:shadow-card">
                <div class="w-12 h-12 rounded-xl bg-brand-teal/10 text-brand-teal flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                </div>
                <h4 class="text-xl font-bold text-brand-dark mb-2">Prediksi Harga Interaktif</h4>
                <p class="text-sm text-brand-muted leading-relaxed mb-4">
                    Kalkulator harga RAM berbasis form terstruktur yang menghasilkan estimasi titik harga (USD), estimasi Rupiah, serta batas bawah (P10) dan batas atas (P90).
                </p>
                <a href="{{ route('prediction') }}" class="inline-flex items-center text-sm font-semibold text-brand-teal hover:underline gap-1">
                    <span>Mulai Prediksi</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>

            <div class="bg-brand-surface p-8 rounded-2xl border border-brand-border hover:border-brand-teal/40 transition-all hover:shadow-card">
                <div class="w-12 h-12 rounded-xl bg-brand-teal/10 text-brand-teal flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <h4 class="text-xl font-bold text-brand-dark mb-2">Analisis Tren Pasar</h4>
                <p class="text-sm text-brand-muted leading-relaxed mb-4">
                    Visualisasi sebaran harga pasar empiris: perbandingan median kapasitas 4GB hingga 256GB, perbandingan DDR4 vs DDR5, serta harga berdasarkan form factor.
                </p>
                <a href="{{ route('analysis') }}" class="inline-flex items-center text-sm font-semibold text-brand-teal hover:underline gap-1">
                    <span>Lihat Analisis</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>

            <div class="bg-brand-surface p-8 rounded-2xl border border-brand-border hover:border-brand-teal/40 transition-all hover:shadow-card">
                <div class="w-12 h-12 rounded-xl bg-brand-teal/10 text-brand-teal flex items-center justify-center mb-6">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                </div>
                <h4 class="text-xl font-bold text-brand-dark mb-2">Transparansi Model & Dataset</h4>
                <p class="text-sm text-brand-muted leading-relaxed mb-4">
                    Penyajian data bersih 2.700 baris, tahapan cleaning regex, tabel evaluasi perbandingan model pada test set, dan urutan tingkat pengaruh fitur (feature importances).
                </p>
                <a href="{{ route('model') }}" class="inline-flex items-center text-sm font-semibold text-brand-teal hover:underline gap-1">
                    <span>Periksa Metrik Model</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Section 7: Technology Stack Grid -->
<section class="py-16 bg-white border-y border-brand-border">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-xs font-bold uppercase tracking-wider text-brand-teal mb-2">Stack Teknologi</h2>
        <h3 class="text-2xl sm:text-3xl font-extrabold text-brand-dark mb-10">Ditenagai Ekosistem Modern</h3>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6">
            <div class="p-6 rounded-xl bg-brand-bg border border-brand-border">
                <span class="block text-sm font-bold text-brand-dark">Laravel 10</span>
                <span class="block text-xs text-brand-muted mt-1">PHP 8.1 Backend</span>
            </div>
            <div class="p-6 rounded-xl bg-brand-bg border border-brand-border">
                <span class="block text-sm font-bold text-brand-dark">Python 3.12</span>
                <span class="block text-xs text-brand-muted mt-1">Core ML Engine</span>
            </div>
            <div class="p-6 rounded-xl bg-brand-bg border border-brand-border">
                <span class="block text-sm font-bold text-brand-dark">FastAPI</span>
                <span class="block text-xs text-brand-muted mt-1">High-perf REST API</span>
            </div>
            <div class="p-6 rounded-xl bg-brand-bg border border-brand-border">
                <span class="block text-sm font-bold text-brand-dark">Scikit-Learn</span>
                <span class="block text-xs text-brand-muted mt-1">v1.8.0 Pipeline</span>
            </div>
            <div class="p-6 rounded-xl bg-brand-bg border border-brand-border">
                <span class="block text-sm font-bold text-brand-dark">Tailwind CSS</span>
                <span class="block text-xs text-brand-muted mt-1">Utility Styling</span>
            </div>
            <div class="p-6 rounded-xl bg-brand-bg border border-brand-border">
                <span class="block text-sm font-bold text-brand-dark">Chart.js</span>
                <span class="block text-xs text-brand-muted mt-1">Visualisasi Data</span>
            </div>
        </div>
    </div>
</section>

<!-- Section 8 & 9: Prediction Preview & Call-to-Action -->
<section class="py-20 bg-brand-dark text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-8">
        <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-brand-lightTeal">
            Uji Coba Langsung
        </span>
        <h2 class="text-3xl sm:text-5xl font-extrabold tracking-tight">
            Ingin Tahu Berapa Harga Wajar RAM Anda?
        </h2>
        <p class="text-slate-300 text-base sm:text-lg max-w-2xl mx-auto leading-relaxed">
            Pilih spesifikasi memori Anda sekarang dan dapatkan estimasi akurat berbasis 300 pohon keputusan Random Forest.
        </p>
        <div>
            <a href="{{ route('prediction') }}"
               class="inline-flex items-center gap-3 px-8 py-4 rounded-xl text-base font-bold text-brand-dark bg-brand-lightTeal hover:bg-white transition-all duration-200 shadow-glow">
                <svg class="w-5 h-5 text-brand-dark" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                <span>Buka Kalkulator Prediksi</span>
            </a>
        </div>
    </div>
</section>
@endsection
