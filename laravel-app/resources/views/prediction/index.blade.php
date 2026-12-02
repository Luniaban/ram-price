@extends('layouts.app')

@section('content')
<div class="py-10 lg:py-14 bg-surface-subtle/60 min-h-[calc(100vh-5rem)]">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

        <!-- Centered Page Title -->
        <div class="text-center space-y-2 max-w-2xl mx-auto">
            <h1 class="font-heading text-3xl sm:text-4xl font-medium text-ink-900 tracking-tight">
                Kalkulator Prediksi Harga RAM
            </h1>
            <p class="text-sm text-ink-500">
                Sesuaikan spesifikasi modul memori untuk menghitung estimasi nilai wajar pasar berbasis Random Forest.
            </p>
        </div>

        <!-- Error Banner -->
        <div id="error-box" class="hidden max-w-4xl mx-auto p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm">
            <strong class="font-bold block" id="error-title">Gagal Melakukan Prediksi</strong>
            <div class="text-xs mt-1" id="error-message"></div>
        </div>

        <!-- Main 2-Column Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">

            <!-- LEFT CARD: Atur Spesifikasi Modul -->
                <div class="reveal lg:col-span-6 bg-white rounded-3xl border border-gray-200/90 shadow-soft p-6 sm:p-8 flex flex-col justify-between">
                    <form id="prediction-form"
                        data-health-url="{{ route('prediction.health') }}"
                        data-predict-url="{{ route('prediction.predict') }}"
                        data-csrf="{{ csrf_token() }}"
                        class="space-y-5">
                        @csrf

                        <div class="flex items-center justify-between">
                            <h2 class="font-heading text-lg font-bold text-ink-900">
                                Atur Spesifikasi Modul
                            </h2>
                            <span id="service-status-badge" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-gray-100 text-ink-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-gray-400 animate-pulse"></span>
                                Mengecek API...
                            </span>
                        </div>

                        <input type="hidden" id="ram_generation" name="ram_generation" value="DDR5">
                        <input type="hidden" id="capacity_gb" name="capacity_gb" value="32">

                        <!-- Tipe RAM -->
                        <div class="space-y-2">
                            <label class="block text-xs font-semibold text-ink-700">Tipe RAM</label>
                            <div class="grid grid-cols-2 p-1 rounded-xl bg-gray-100/90 border border-gray-200/80 gap-1">
                                <button type="button" data-gen="DDR5"
                                    class="gen-pill py-2.5 px-4 rounded-lg text-xs font-bold transition-all pill-active-gradient text-ink-900 border shadow-xs">
                                    DDR5
                                </button>
                                <button type="button" data-gen="DDR4"
                                    class="gen-pill py-2.5 px-4 rounded-lg text-xs font-semibold transition-all text-ink-500 hover:text-ink-900 border border-transparent">
                                    DDR4
                                </button>
                            </div>
                        </div>

                        <!-- Kapasitas -->
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <label class="block text-xs font-semibold text-ink-700">Kapasitas</label>
                                <select id="capacity_extra" aria-label="Pilih kapasitas lainnya"
                                    class="text-xs font-medium text-ink-600 bg-transparent border-none focus:ring-0 cursor-pointer underline">
                                    <option value="4">4 GB</option>
                                    <option value="8">8 GB</option>
                                    <option value="16">16 GB</option>
                                    <option value="24">24 GB</option>
                                    <option value="32" selected>32 GB (Populer)</option>
                                    <option value="48">48 GB</option>
                                    <option value="64">64 GB</option>
                                    <option value="96">96 GB</option>
                                    <option value="128">128 GB (Server)</option>
                                    <option value="192">192 GB (Server)</option>
                                    <option value="256">256 GB (Server)</option>
                                    <option value="384">384 GB (Server)</option>
                                    <option value="512">512 GB (Server)</option>
                                </select>
                            </div>
                            <div class="grid grid-cols-3 gap-2.5">
                                <button type="button" data-cap="16"
                                    class="cap-pill py-2.5 px-3 rounded-xl text-xs font-semibold bg-gray-100/80 text-ink-700 border border-gray-200/80 hover:border-gray-300 transition-all">
                                    16GB
                                </button>
                                <button type="button" data-cap="32"
                                    class="cap-pill py-2.5 px-3 rounded-xl text-xs font-bold pill-active-gradient text-ink-900 border shadow-xs transition-all">
                                    32GB
                                </button>
                                <button type="button" data-cap="64"
                                    class="cap-pill py-2.5 px-3 rounded-xl text-xs font-semibold bg-gray-100/80 text-ink-700 border border-gray-200/80 hover:border-gray-300 transition-all">
                                    64GB
                                </button>
                            </div>
                        </div>

                        <!-- Kecepatan & Merek/Seri -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="bus_speed_mhz" class="block text-xs font-semibold text-ink-700">Kecepatan</label>
                                <select id="bus_speed_mhz" name="bus_speed_mhz"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-gray-50/70 text-sm font-medium text-ink-900 focus:bg-white focus:border-sky-400 focus:outline-none transition-colors">
                                    <option value="4800">4800 MT/s (MHz)</option>
                                    <option value="5200">5200 MT/s (MHz)</option>
                                    <option value="5600">5600 MT/s (MHz)</option>
                                    <option value="6000" selected>6000 MT/s (MHz)</option>
                                    <option value="6400">6400 MT/s (MHz)</option>
                                    <option value="7200">7200 MT/s (MHz)</option>
                                    <option value="8000">8000 MT/s (MHz)</option>
                                </select>
                            </div>

                            <div class="space-y-1.5">
                                <label for="brand_group" class="block text-xs font-semibold text-ink-700">Merek / Seri</label>
                                <select id="brand_group" name="brand_group"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-white text-sm font-medium text-ink-900 focus:border-sky-400 focus:outline-none transition-colors">
                                    @php
                                    $brands = $meta['categories']['brand_group'] ?? [
                                    'Corsair', 'G.Skill', 'Kingston', 'Crucial', 'Samsung',
                                    'SK hynix', 'TeamGroup', 'A-Tech', 'BytecRAM', 'Generik',
                                    'Lainnya', 'Micron', 'OWC', 'Patriot', 'RigidRAM'
                                    ];
                                    @endphp
                                    @foreach($brands as $brand)
                                    <option value="{{ $brand }}" {{ $brand === 'Corsair' ? 'selected' : '' }}>{{ $brand }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Kondisi & Form Factor -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="condition_group" class="block text-xs font-semibold text-ink-700">Kondisi Modul</label>
                                <select id="condition_group" name="condition_group"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-white text-sm font-medium text-ink-900 focus:border-sky-400 focus:outline-none transition-colors">
                                    <option value="Baru" selected>Baru (Brand New)</option>
                                    <option value="Bekas">Bekas (Used)</option>
                                    <option value="Open box">Open box</option>
                                    <option value="Refurbished">Refurbished</option>
                                </select>
                            </div>

                            <div class="space-y-1.5">
                                <label for="form_factor" class="block text-xs font-semibold text-ink-700">Tipe Perangkat</label>
                                <select id="form_factor" name="form_factor"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-white text-sm font-medium text-ink-900 focus:border-sky-400 focus:outline-none transition-colors">
                                    <option value="Desktop (UDIMM)" selected>Desktop (UDIMM)</option>
                                    <option value="Laptop (SODIMM)">Laptop (SODIMM)</option>
                                    <option value="Server (RDIMM)">Server (RDIMM)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Konfigurasi Unit & Kurs IDR -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label for="unit_type" class="block text-xs font-semibold text-ink-700">Konfigurasi Unit</label>
                                <select id="unit_type" name="unit_type"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-white text-sm font-medium text-ink-900 focus:border-sky-400 focus:outline-none transition-colors">
                                    <option value="Kit (2 keping)" selected>Kit (2 keping)</option>
                                    <option value="Single">Single (1 keping)</option>
                                </select>
                            </div>

                            <div class="space-y-1.5">
                                <label for="kurs_idr" class="block text-xs font-semibold text-ink-700">Kurs Rujukan (USD → IDR)</label>
                                <input type="number" id="kurs_idr" name="kurs_idr" value="{{ $defaultKurs ?? 17900 }}" min="1000" step="50"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 bg-white text-sm font-mono text-ink-900 focus:border-sky-400 focus:outline-none transition-colors">
                            </div>
                        </div>

                        <!-- ECC Option -->
                        <div class="flex items-center justify-between pt-1">
                            <label for="is_ecc" class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                                <input type="checkbox" id="is_ecc" name="is_ecc" value="1"
                                    class="w-4 h-4 rounded text-ink-900 border-gray-300 focus:ring-ink-900">
                                <span class="text-xs font-medium text-ink-700">Dukungan ECC (Server / Workstation)</span>
                            </label>

                            <button type="button" id="btn-reset" class="text-xs font-medium text-ink-400 hover:text-ink-900 transition-colors">
                                Reset
                            </button>
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-2">
                            <button type="button" id="btn-predict"
                                class="animated-button w-full inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-xl text-sm font-semibold text-white bg-ink-900 hover:bg-gray-800 disabled:opacity-60 disabled:cursor-not-allowed transition-all shadow-sm cursor-pointer">
                                <span id="btn-predict-text">Hitung Prediksi</span>
                                <svg id="btn-spinner" class="hidden animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- RIGHT CARD: Hasil Estimasi Harga -->
                    <div class="reveal lg:col-span-6 bg-white rounded-3xl border border-gray-200/90 shadow-soft p-6 sm:p-8 flex flex-col justify-between space-y-6">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-ink-500">Hasil Estimasi Harga</span>
                                <span id="result-spec-badge" class="text-xs font-mono text-ink-500 bg-gray-100 px-2.5 py-1 rounded-lg">
                                    Corsair DDR5 32GB 6000MHz
                                </span>
                            </div>

                            <div>
                                <div class="font-heading text-4xl sm:text-5xl font-medium text-ink-900 tracking-tight" id="res-point-idr">
                                    Rp 2.450.000
                                </div>
                                <div class="mt-2.5 flex flex-wrap items-center gap-2">
                                    <span id="res-point-usd-pill" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200/70">
                                        Estimasi USD: $136.87 (Median Error 9.1%)
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Smooth Gradient Curve Chart -->
                        <div class="space-y-2">
                            <div class="relative h-52 w-full">
                                <canvas id="predictionCurveChart"></canvas>
                            </div>
                            <div class="grid grid-cols-3 gap-2 pt-2 border-t border-gray-100 text-center">
                                <div class="p-2 rounded-xl bg-surface-subtle">
                                    <span class="block text-[11px] text-ink-500">Batas Bawah (P10)</span>
                                    <span class="block text-xs font-bold text-ink-900 mt-0.5" id="res-lo-idr">Rp 2.150.000</span>
                                    <span class="block text-[10px] font-mono text-ink-400" id="res-lo-usd">$120.11</span>
                                </div>
                                <div class="p-2 rounded-xl pill-active-gradient border">
                                    <span class="block text-[11px] font-semibold text-ink-700">Nilai Wajar</span>
                                    <span class="block text-xs font-medium text-ink-900 mt-0.5" id="res-mid-idr">Rp 2.450.000</span>
                                    <span class="block text-[10px] font-mono text-ink-700" id="res-mid-usd">$136.87</span>
                                </div>
                                <div class="p-2 rounded-xl bg-surface-subtle">
                                    <span class="block text-[11px] text-ink-500">Batas Atas (P90)</span>
                                    <span class="block text-xs font-bold text-ink-900 mt-0.5" id="res-hi-idr">Rp 2.790.000</span>
                                    <span class="block text-[10px] font-mono text-ink-400" id="res-hi-usd">$155.87</span>
                                </div>
                            </div>
                        </div>

                        <!-- Dynamic Server Warning -->
                        <div id="warning-server-capacity" class="hidden p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs">
                            <strong class="font-bold">Catatan Kapasitas Server:</strong> Kapasitas 128 GB ke atas memiliki sampel lebih sedikit pada dataset latih sehingga variansi harga lebih lebar.
                        </div>

                        <!-- Bottom Confidence & Market Volatility Indicators -->
                        <div class="space-y-1.5 pt-2 border-t border-gray-100 text-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-ink-500">Tingkat Keyakinan Model:</span>
                                <span class="font-bold text-ink-900" id="res-confidence-label">Tinggi (R² 89.7%)</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-ink-500">Dispersi Pasar (P10–P90):</span>
                                <span class="font-bold text-ink-900" id="res-volatility-label">Normal (300 Estimators)</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        @endsection