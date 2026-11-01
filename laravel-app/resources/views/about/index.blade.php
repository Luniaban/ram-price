@extends('layouts.app')

@section('content')
<div class="py-12 lg:py-16">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <!-- Page Header -->
        <div class="border-b border-brand-border pb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-teal">Latar Belakang & Metodologi</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-brand-dark mt-2 tracking-tight">Tentang Proyek RAM Price Intelligence</h1>
            <p class="text-brand-muted text-base sm:text-lg mt-3 leading-relaxed">
                Inisiatif rekayasa perangkat lunak dan Machine Learning untuk menghadirkan transparansi estimasi harga pasar memori RAM komputer melalui model Random Forest yang teruji.
            </p>
        </div>

        <!-- Section 1: Problem Statement & Motivation -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-brand-surface p-8 rounded-2xl border border-brand-border shadow-soft space-y-4">
                <div class="w-10 h-10 rounded-xl bg-brand-teal/10 text-brand-teal flex items-center justify-center font-bold">1</div>
                <h3 class="text-xl font-bold text-brand-dark">Latar Belakang & Masalah</h3>
                <p class="text-sm text-brand-muted leading-relaxed">
                    Harga memori RAM (Random Access Memory) di pasar e-commerce mengalami fluktuasi signifikan yang dipengaruhi oleh perbedaan generasi (DDR4 vs DDR5), kapasitas total, kecepatan frekuensi (MHz), kondisi barang (baru, bekas, open box), hingga jenis form factor.
                </p>
                <p class="text-sm text-brand-muted leading-relaxed">
                    Pengguna awam sering kali kesulitan menentukan apakah harga suatu listing RAM wajar atau berada di atas harga pasar yang realistis.
                </p>
            </div>

            <div class="bg-brand-surface p-8 rounded-2xl border border-brand-border shadow-soft space-y-4">
                <div class="w-10 h-10 rounded-xl bg-brand-teal/10 text-brand-teal flex items-center justify-center font-bold">2</div>
                <h3 class="text-xl font-bold text-brand-dark">Tujuan & Solusi</h3>
                <p class="text-sm text-brand-muted leading-relaxed">
                    Mengembangkan sistem kecerdasan buatan berbasis web yang mengintegrasikan model machine learning terlatih untuk memberikan estimasi harga objektif beserta interval ketidakpastian persentil ke-10 dan ke-90.
                </p>
                <p class="text-sm text-brand-muted leading-relaxed">
                    Sistem dapat diakses secara publik oleh dosen penilai, mahasiswa, dan praktisi teknologi tanpa hambatan login atau pendaftaran akun.
                </p>
            </div>
        </div>

        <!-- Section 2: Machine Learning Architecture & Workflow -->
        <div class="bg-brand-surface p-8 rounded-2xl border border-brand-border shadow-soft space-y-6">
            <h3 class="text-2xl font-bold text-brand-dark">Arsitektur Alur Kerja Machine Learning</h3>
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 pt-2">
                <div class="p-4 rounded-xl bg-brand-bg border border-brand-border text-center">
                    <span class="block text-xs font-bold uppercase tracking-wider text-brand-teal">Tahap 1</span>
                    <strong class="block text-sm text-brand-dark mt-1">Data Ingestion</strong>
                    <span class="block text-xs text-brand-muted mt-1">2.899 listing pasar AS (Maret–April 2026)</span>
                </div>
                <div class="p-4 rounded-xl bg-brand-bg border border-brand-border text-center">
                    <span class="block text-xs font-bold uppercase tracking-wider text-brand-teal">Tahap 2</span>
                    <strong class="block text-sm text-brand-dark mt-1">Pembersihan & Regex</strong>
                    <span class="block text-xs text-brand-muted mt-1">Ekstraksi spesifikasi dari judul listing</span>
                </div>
                <div class="p-4 rounded-xl bg-brand-bg border border-brand-border text-center">
                    <span class="block text-xs font-bold uppercase tracking-wider text-brand-teal">Tahap 3</span>
                    <strong class="block text-sm text-brand-dark mt-1">Random Forest</strong>
                    <span class="block text-xs text-brand-muted mt-1">300 trees dengan target log(1 + price)</span>
                </div>
                <div class="p-4 rounded-xl bg-brand-bg border border-brand-border text-center">
                    <span class="block text-xs font-bold uppercase tracking-wider text-brand-teal">Tahap 4</span>
                    <strong class="block text-sm text-brand-dark mt-1">FastAPI Inference</strong>
                    <span class="block text-xs text-brand-muted mt-1">Kalkulasi estimasi & rentang P10–P90</span>
                </div>
            </div>
        </div>

        <!-- Section 3: Technology Stack Summary -->
        <div class="bg-brand-surface p-8 rounded-2xl border border-brand-border shadow-soft">
            <h3 class="text-2xl font-bold text-brand-dark mb-6">Teknologi yang Digunakan</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-sm">
                <div>
                    <span class="text-xs font-bold text-brand-teal uppercase">Frontend</span>
                    <p class="font-bold text-brand-dark mt-1">Laravel Blade</p>
                    <p class="text-xs text-brand-muted">Tailwind CSS & Chart.js</p>
                </div>
                <div>
                    <span class="text-xs font-bold text-brand-teal uppercase">Backend</span>
                    <p class="font-bold text-brand-dark mt-1">Laravel 10</p>
                    <p class="text-xs text-brand-muted">PHP 8.1 HTTP Client</p>
                </div>
                <div>
                    <span class="text-xs font-bold text-brand-teal uppercase">ML Service</span>
                    <p class="font-bold text-brand-dark mt-1">FastAPI</p>
                    <p class="text-xs text-brand-muted">Python 3.12 + Uvicorn</p>
                </div>
                <div>
                    <span class="text-xs font-bold text-brand-teal uppercase">Model ML</span>
                    <p class="font-bold text-brand-dark mt-1">Scikit-Learn 1.8.0</p>
                    <p class="text-xs text-brand-muted">Random Forest Regressor</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

