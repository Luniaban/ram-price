@extends('layouts.app')

@section('content')
<div class="py-10 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Header & Status Bar -->
        <div class="border-b border-rf-elevated pb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-md text-xs font-mono font-semibold bg-rf-surface text-rf-cyan border border-rf-cyan/30 shadow-neon-cyan">
                    <span class="w-1.5 h-1.5 rounded-full bg-rf-cyan animate-pulse"></span>
                    // KONSOL INFERENSI INTERAKTIF
                </div>
                <h1 class="font-heading text-2xl sm:text-4xl font-extrabold text-white mt-2 tracking-tight">
                    Kalkulator Prediksi Harga RAM
                </h1>
                <p class="text-rf-textSec text-sm mt-1.5 max-w-2xl leading-relaxed">
                    Atur 8 parameter perangkat keras di bawah ini untuk menghitung estimasi nilai wajar pasar (USD dan IDR) serta rentang dispersi P10 sampai P90 dari ensemble Random Forest.
                </p>
            </div>

            <!-- Service & Model Badges -->
            <div class="flex items-center gap-2.5 self-start md:self-auto shrink-0">
                <span id="service-status-badge" class="px-3.5 py-2 rounded-xl text-xs font-mono font-medium bg-rf-surface text-rf-textSec border border-rf-elevated transition-all flex items-center shadow-cyber-card">
                    <span class="inline-block w-2 h-2 rounded-full bg-rf-muted mr-2 animate-pulse"></span>
                    Memeriksa Status ML Service...
                </span>
                <span class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-mono font-medium bg-rf-surface text-rf-cyan border border-rf-cyan/30 shadow-neon-cyan">
                    <span>300 Estimators</span>
                </span>
            </div>
        </div>

        <!-- Quick Spec Presets Bar -->
        <div class="p-4 sm:p-5 rounded-2xl bg-rf-surface border border-rf-elevated shadow-cyber-card flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
            <div class="flex items-center gap-2.5">
                <span class="text-xs font-mono font-bold uppercase tracking-wider text-rf-cyan">// Preset Cepat:</span>
                <span class="text-xs text-rf-textSec hidden md:inline">Pilih konfigurasi populer untuk simulasi instan:</span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="applyPreset('ddr5-gaming')" class="px-3.5 py-2 rounded-xl text-xs font-mono font-medium bg-rf-bg text-rf-cyan hover:bg-rf-elevated hover:text-white border border-rf-cyan/30 hover:border-rf-cyan transition-all shadow-neon-cyan">
                    DDR5 Gaming 32GB 6000MHz
                </button>
                <button type="button" onclick="applyPreset('ddr4-budget')" class="px-3.5 py-2 rounded-xl text-xs font-mono font-medium bg-rf-bg text-rf-blue hover:bg-rf-elevated hover:text-white border border-rf-blue/30 hover:border-rf-blue transition-all shadow-neon-blue">
                    DDR4 Standar 16GB 3200MHz
                </button>
                <button type="button" onclick="applyPreset('server-workstation')" class="px-3.5 py-2 rounded-xl text-xs font-mono font-medium bg-rf-bg text-rf-purple hover:bg-rf-elevated hover:text-white border border-rf-purple/30 hover:border-rf-purple transition-all shadow-neon-purple">
                    Server RDIMM 128GB ECC
                </button>
            </div>
        </div>

        <!-- Main Form & Copilot Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- LEFT 8 COLS: FORM CONSOLE -->
            <div class="lg:col-span-8 bg-rf-surface rounded-2xl border border-rf-elevated shadow-cyber-card p-6 sm:p-8 space-y-6 relative overflow-hidden">
                <div class="flex items-center justify-between pb-4 border-b border-rf-elevated">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-rf-bg text-rf-cyan border border-rf-cyan/30 flex items-center justify-center font-bold text-sm shadow-neon-cyan">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                        </div>
                        <div>
                            <h2 class="font-heading text-base font-bold text-white">Spesifikasi Perangkat Keras</h2>
                            <p class="text-xs font-mono text-rf-textSec">8 fitur input sesuai skema preprocessing pipeline Scikit-Learn.</p>
                        </div>
                    </div>
                    <span class="text-xs font-mono text-rf-cyan bg-rf-elevated px-2.5 py-1 rounded hidden sm:block border border-rf-cyan/20">Pipeline v1.8.0</span>
                </div>

                <!-- Error Banner Container -->
                <div id="error-box" class="hidden p-4 rounded-xl bg-rf-error/10 border border-rf-error/40 text-rf-error text-sm">
                    <div class="flex items-start gap-2.5">
                        <svg class="w-5 h-5 text-rf-error shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <div class="flex-1 font-mono">
                            <strong class="font-bold block text-white" id="error-title">Gagal Melakukan Prediksi</strong>
                            <div class="text-xs mt-1 text-rf-error" id="error-message"></div>
                        </div>
                    </div>
                </div>

                <!-- Prediction Form -->
                <form id="prediction-form" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Generasi RAM -->
                        <div class="space-y-2">
                            <label for="ram_generation" class="block text-xs font-mono font-semibold text-white flex items-center justify-between">
                                <span>Generasi RAM</span>
                                <span class="text-[10px] text-rf-cyan font-mono">[DDR4 / DDR5]</span>
                            </label>
                            <select id="ram_generation" name="ram_generation" class="w-full px-4 py-3 rounded-xl border border-rf-elevated bg-rf-bg text-sm font-medium text-white focus:ring-2 focus:ring-rf-cyan focus:border-rf-cyan focus:outline-none transition-colors shadow-sm">
                                <option value="DDR5" selected>DDR5</option>
                                <option value="DDR4">DDR4</option>
                            </select>
                        </div>

                        <!-- Form Factor -->
                        <div class="space-y-2">
                            <label for="form_factor" class="block text-xs font-mono font-semibold text-white flex items-center justify-between">
                                <span>Tipe Perangkat (Form Factor)</span>
                                <span class="text-[10px] text-rf-cyan font-mono">[DIMM TYPE]</span>
                            </label>
                            <select id="form_factor" name="form_factor" class="w-full px-4 py-3 rounded-xl border border-rf-elevated bg-rf-bg text-sm font-medium text-white focus:ring-2 focus:ring-rf-cyan focus:border-rf-cyan focus:outline-none transition-colors shadow-sm">
                                <option value="Desktop (UDIMM)" selected>Desktop (UDIMM)</option>
                                <option value="Laptop (SODIMM)">Laptop (SODIMM)</option>
                                <option value="Server (RDIMM)">Server (RDIMM)</option>
                            </select>
                        </div>

                        <!-- Kapasitas Total (GB) -->
                        <div class="space-y-2">
                            <label for="capacity_gb" class="block text-xs font-mono font-semibold text-white flex items-center justify-between">
                                <span>Kapasitas Total</span>
                                <span class="text-[10px] text-rf-cyan font-mono">[GIGABYTES]</span>
                            </label>
                            <select id="capacity_gb" name="capacity_gb" class="w-full px-4 py-3 rounded-xl border border-rf-elevated bg-rf-bg text-sm font-medium text-white focus:ring-2 focus:ring-rf-cyan focus:border-rf-cyan focus:outline-none transition-colors shadow-sm">
                                <option value="4">4 GB</option>
                                <option value="8">8 GB</option>
                                <option value="16" selected>16 GB</option>
                                <option value="24">24 GB</option>
                                <option value="32">32 GB</option>
                                <option value="48">48 GB</option>
                                <option value="64">64 GB</option>
                                <option value="96">96 GB</option>
                                <option value="128">128 GB</option>
                                <option value="192">192 GB</option>
                                <option value="256">256 GB</option>
                                <option value="384">384 GB</option>
                                <option value="512">512 GB</option>
                            </select>
                        </div>

                        <!-- Kecepatan Bus (MHz) -->
                        <div class="space-y-2">
                            <label for="bus_speed_mhz" class="block text-xs font-mono font-semibold text-white flex items-center justify-between">
                                <span>Kecepatan Bus</span>
                                <span class="text-[10px] text-rf-cyan font-mono">[CLOCK FREQ]</span>
                            </label>
                            <select id="bus_speed_mhz" name="bus_speed_mhz" class="w-full px-4 py-3 rounded-xl border border-rf-elevated bg-rf-bg text-sm font-medium text-white focus:ring-2 focus:ring-rf-cyan focus:border-rf-cyan focus:outline-none transition-colors shadow-sm">
                                <option value="4800">4800 MHz</option>
                                <option value="5200">5200 MHz</option>
                                <option value="5600" selected>5600 MHz</option>
                                <option value="6000">6000 MHz</option>
                                <option value="6400">6400 MHz</option>
                                <option value="7200">7200 MHz</option>
                                <option value="8000">8000 MHz</option>
                            </select>
                        </div>

                        <!-- Merek Produsen -->
                        <div class="space-y-2">
                            <label for="brand_group" class="block text-xs font-mono font-semibold text-white flex items-center justify-between">
                                <span>Merek Produsen</span>
                                <span class="text-[10px] text-rf-cyan font-mono">[OEM BRAND]</span>
                            </label>
                            <select id="brand_group" name="brand_group" class="w-full px-4 py-3 rounded-xl border border-rf-elevated bg-rf-bg text-sm font-medium text-white focus:ring-2 focus:ring-rf-cyan focus:border-rf-cyan focus:outline-none transition-colors shadow-sm">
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

                        <!-- Kondisi Barang -->
                        <div class="space-y-2">
                            <label for="condition_group" class="block text-xs font-mono font-semibold text-white flex items-center justify-between">
                                <span>Kondisi Barang</span>
                                <span class="text-[10px] text-rf-cyan font-mono">[MARKET TIER]</span>
                            </label>
                            <select id="condition_group" name="condition_group" class="w-full px-4 py-3 rounded-xl border border-rf-elevated bg-rf-bg text-sm font-medium text-white focus:ring-2 focus:ring-rf-cyan focus:border-rf-cyan focus:outline-none transition-colors shadow-sm">
                                <option value="Baru" selected>Baru (Brand New)</option>
                                <option value="Bekas">Bekas (Used)</option>
                                <option value="Open box">Open box</option>
                                <option value="Refurbished">Refurbished</option>
                            </select>
                        </div>

                        <!-- Konfigurasi Unit -->
                        <div class="space-y-2">
                            <label for="unit_type" class="block text-xs font-mono font-semibold text-white flex items-center justify-between">
                                <span>Konfigurasi Unit</span>
                                <span class="text-[10px] text-rf-cyan font-mono">[MODULE COUNT]</span>
                            </label>
                            <select id="unit_type" name="unit_type" class="w-full px-4 py-3 rounded-xl border border-rf-elevated bg-rf-bg text-sm font-medium text-white focus:ring-2 focus:ring-rf-cyan focus:border-rf-cyan focus:outline-none transition-colors shadow-sm">
                                <option value="Kit (2 keping)" selected>Kit (2 keping)</option>
                                <option value="Single">Single (1 keping)</option>
                            </select>
                        </div>

                        <!-- Kurs USD -> IDR -->
                        <div class="space-y-2">
                            <label for="kurs_idr" class="block text-xs font-mono font-semibold text-white flex items-center justify-between">
                                <span>Kurs Rujukan (USD ke IDR)</span>
                                <span class="text-[10px] text-rf-cyan font-mono">[FX RATE]</span>
                            </label>
                            <input type="number" id="kurs_idr" name="kurs_idr" value="{{ $defaultKurs ?? 17900 }}" min="1000" step="50"
                                   class="w-full px-4 py-3 rounded-xl border border-rf-elevated bg-rf-bg text-sm font-mono text-white focus:ring-2 focus:ring-rf-cyan focus:border-rf-cyan focus:outline-none transition-colors shadow-sm">
                        </div>
                    </div>

                    <!-- ECC Checkbox Feature -->
                    <div class="p-4 rounded-xl bg-rf-bg border border-rf-elevated flex items-start gap-3.5">
                        <input type="checkbox" id="is_ecc" name="is_ecc" value="1" class="mt-1 w-4 h-4 rounded text-rf-cyan border-rf-elevated bg-rf-surface focus:ring-rf-cyan cursor-pointer">
                        <label for="is_ecc" class="cursor-pointer select-none">
                            <span class="text-xs font-mono font-bold text-white block">Dukungan ECC (Error-Correcting Code)</span>
                            <span class="text-xs text-rf-textSec block mt-0.5">Digunakan pada workstation atau server untuk mendeteksi dan mengoreksi galat data memori otomatis.</span>
                        </label>
                    </div>

                    <!-- Action Buttons -->
                    <div class="border-t border-rf-elevated pt-5 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <button type="button" id="btn-reset" class="text-xs font-mono font-semibold text-rf-textSec hover:text-white transition-colors inline-flex items-center gap-2 py-2">
                            <svg class="w-4 h-4 text-rf-cyan" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            <span>Reset ke Pengaturan Awal</span>
                        </button>
                        
                        <button type="button" id="btn-predict"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-3 px-8 py-3.5 rounded-xl text-xs font-heading font-bold text-rf-bg bg-rf-cyan hover:bg-white transition-all shadow-neon-cyan hover:shadow-neon-cyan-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-rf-cyan cursor-pointer">
                            <svg class="w-4 h-4 text-rf-bg" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            <span id="btn-predict-text">Hitung Estimasi Harga</span>
                            <svg id="btn-spinner" class="hidden animate-spin h-4 w-4 text-rf-bg" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            <!-- RIGHT 4 COLS: RAM-BOT ASISTEN PANEL -->
            <div class="lg:col-span-4 space-y-6">
                <!-- RAM-Bot Assistant Card -->
                <div class="bg-rf-surface rounded-2xl p-6 border border-rf-cyan/30 shadow-cyber-glow space-y-4 relative">
                    <!-- Top Copilot Status -->
                    <div class="flex items-center justify-between border-b border-rf-elevated pb-3">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-rf-cyan animate-pulse"></span>
                            <span class="text-xs font-mono font-bold tracking-wider text-rf-cyan uppercase">Asisten RAM-Bot</span>
                        </div>
                        <span class="text-[10px] font-mono text-rf-cyan bg-rf-bg px-2 py-0.5 rounded border border-rf-cyan/30">Scikit-Learn</span>
                    </div>

                    <!-- Grounded Mascot Illustration -->
                    <div class="flex items-center justify-center py-2">
                        <div class="w-32 h-32 rounded-2xl bg-rf-bg border border-rf-elevated p-2 flex items-center justify-center relative">
                            <div class="absolute inset-0 bg-gradient-to-t from-rf-cyan/15 via-transparent to-transparent pointer-events-none rounded-2xl"></div>
                            <img src="{{ asset('images/robot/ram-bot.png') }}" alt="Asisten Evaluasi RAM"
                                 id="ram-bot-avatar"
                                 class="w-full h-full object-contain filter drop-shadow-[0_0_12px_rgba(0,229,255,0.4)]">
                        </div>
                    </div>

                    <!-- Status Commentary Box -->
                    <div id="bot-commentary-box" class="p-3.5 rounded-xl bg-rf-bg border border-rf-elevated text-xs font-mono space-y-1">
                        <div class="flex items-center gap-1.5 text-rf-cyan font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <span id="bot-status-heading">Menunggu Masukan Spesifikasi</span>
                        </div>
                        <p class="text-rf-textSec leading-relaxed" id="bot-status-text">
                            Silakan sesuaikan spesifikasi RAM pada formulir. Model akan membaca parameter dan menghitung estimasi nilai wajarnya.
                        </p>
                    </div>

                    <!-- Live Spec Summary Chips -->
                    <div class="space-y-2 pt-2 border-t border-rf-elevated">
                        <span class="text-[10px] font-mono uppercase tracking-wider text-rf-muted block">Vektor Fitur Aktif:</span>
                        <div class="flex flex-wrap gap-1.5" id="live-chips-container">
                            <span class="px-2.5 py-1 rounded text-[11px] font-mono bg-rf-bg text-rf-cyan border border-rf-cyan/30" id="chip-gen">DDR5</span>
                            <span class="px-2.5 py-1 rounded text-[11px] font-mono bg-rf-bg text-white border border-rf-elevated" id="chip-cap">16 GB</span>
                            <span class="px-2.5 py-1 rounded text-[11px] font-mono bg-rf-bg text-white border border-rf-elevated" id="chip-speed">5600 MHz</span>
                            <span class="px-2.5 py-1 rounded text-[11px] font-mono bg-rf-bg text-white border border-rf-elevated" id="chip-brand">Corsair</span>
                            <span class="px-2.5 py-1 rounded text-[11px] font-mono bg-rf-bg text-rf-success border border-rf-success/30" id="chip-cond">Baru</span>
                        </div>
                    </div>
                </div>

                <!-- Model Telemetry Card -->
                <div class="bg-rf-surface rounded-2xl p-6 border border-rf-elevated shadow-cyber-card space-y-3 font-mono">
                    <span class="text-xs font-bold uppercase tracking-wider text-rf-cyan block">// METRIK MODEL TERLATIH</span>
                    <div class="space-y-2 text-xs">
                        <div class="flex items-center justify-between text-rf-textSec">
                            <span>Target Transform:</span>
                            <span class="font-semibold text-white">log1p(price)</span>
                        </div>
                        <div class="flex items-center justify-between text-rf-textSec">
                            <span>Akurasi Median (MAPE):</span>
                            <span class="font-bold text-rf-success">9.096%</span>
                        </div>
                        <div class="flex items-center justify-between text-rf-textSec">
                            <span>Koefisien Determinasi (R²):</span>
                            <span class="font-bold text-rf-cyan">0.897</span>
                        </div>
                        <div class="flex items-center justify-between text-rf-textSec">
                            <span>Mean Absolute Error:</span>
                            <span class="font-semibold text-white">$53.286</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Result Card Container (Visible on successful prediction) -->
        <div id="result-container" class="hidden space-y-6">
            <!-- Main Price Card -->
            <div class="bg-rf-surface rounded-2xl border border-rf-cyan/40 p-6 sm:p-8 space-y-6 shadow-cyber-glow relative overflow-hidden">
                <!-- Top Accent Line -->
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-rf-cyan via-rf-blue to-rf-purple"></div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-rf-elevated pb-4 gap-2">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-rf-cyan animate-pulse"></span>
                            <span class="text-xs font-mono font-bold uppercase tracking-wider text-rf-cyan">Hasil Estimasi Nilai Wajar</span>
                        </div>
                        <h3 class="font-heading text-xl sm:text-2xl font-bold text-white mt-1 tracking-tight" id="result-spec-title">Spesifikasi RAM</h3>
                    </div>
                    <div class="flex items-center gap-2 self-start sm:self-center">
                        <span class="px-3 py-1 rounded-xl text-xs font-mono font-semibold bg-rf-bg text-rf-cyan border border-rf-cyan/30 flex items-center gap-2 shadow-neon-cyan">
                            <svg class="w-3.5 h-3.5 text-rf-cyan" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>Perhitungan Selesai</span>
                        </span>
                    </div>
                </div>

                <!-- Primary Estimate Displays -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 items-stretch">
                    <!-- P10 Lower Bound -->
                    <div class="p-5 rounded-xl bg-rf-bg border border-rf-elevated text-center flex flex-col justify-between">
                        <div>
                            <span class="block text-xs font-mono font-semibold text-rf-textSec uppercase tracking-wider">Perkiraan Bawah (P10)</span>
                            <span class="block font-heading text-2xl font-bold text-white mt-2" id="res-lo-usd">$0</span>
                            <span class="block text-xs font-mono text-rf-textSec mt-1" id="res-lo-idr">Rp 0</span>
                        </div>
                        <span class="block text-[11px] font-mono text-rf-muted mt-3 border-t border-rf-elevated pt-2">Batas bawah kuantil 10% estimasi pohon</span>
                    </div>

                    <!-- Main Point Estimate -->
                    <div class="p-6 rounded-xl bg-gradient-to-b from-rf-elevated to-rf-surface border border-rf-cyan/50 text-white text-center flex flex-col justify-between relative shadow-neon-cyan">
                        <div class="text-center">
                            <span class="inline-block px-3 py-1 rounded-full text-[10px] font-heading font-bold tracking-wider uppercase bg-rf-cyan/20 text-rf-cyan border border-rf-cyan/40 mb-2 shadow-neon-cyan">
                                Point Estimate
                            </span>
                            <span class="block text-xs font-mono font-bold text-rf-cyan uppercase tracking-wider">Estimasi Utama</span>
                            <span class="block font-heading text-3xl sm:text-5xl font-black mt-2 tracking-tight text-white glow-cyan" id="res-point-usd">$0</span>
                            <span class="block font-mono text-sm sm:text-base font-bold text-rf-cyan mt-1" id="res-point-idr">Rp 0</span>
                        </div>
                        <span class="block text-xs font-mono text-rf-textSec mt-3 border-t border-rf-elevated pt-2">Mean eksponensial dari 300 estimator</span>
                    </div>

                    <!-- P90 Upper Bound -->
                    <div class="p-5 rounded-xl bg-rf-bg border border-rf-elevated text-center flex flex-col justify-between">
                        <div>
                            <span class="block text-xs font-mono font-semibold text-rf-textSec uppercase tracking-wider">Perkiraan Atas (P90)</span>
                            <span class="block font-heading text-2xl font-bold text-white mt-2" id="res-hi-usd">$0</span>
                            <span class="block text-xs font-mono text-rf-textSec mt-1" id="res-hi-idr">Rp 0</span>
                        </div>
                        <span class="block text-[11px] font-mono text-rf-muted mt-3 border-t border-rf-elevated pt-2">Batas atas kuantil 90% estimasi pohon</span>
                    </div>
                </div>

                <!-- Dynamic Warning for High Capacity (>= 128GB) -->
                <div id="warning-server-capacity" class="hidden p-4 rounded-xl bg-rf-warning/10 border border-rf-warning/40 text-rf-warning text-xs flex items-start gap-3 font-mono">
                    <svg class="w-5 h-5 text-rf-warning shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <div>
                        <strong class="font-bold text-white block">Catatan Kapasitas Server:</strong>
                        Kapasitas 128 GB ke atas memiliki sampel lebih sedikit pada dataset latih. Estimasi pada segmen ini memiliki variansi yang lebih tinggi.
                    </div>
                </div>

                <!-- Market Disclaimer Note -->
                <div class="p-4 rounded-xl bg-rf-bg border border-rf-elevated text-rf-textSec text-xs flex items-start gap-3">
                    <svg class="w-5 h-5 text-rf-cyan shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="leading-relaxed">
                        <strong class="text-white font-mono">Transparansi Pasar:</strong> Estimasi ini merefleksikan harga listing pasar Amerika Serikat (USD) pada Maret hingga April 2026. Nilai Rupiah dikonversi berdasarkan kurs acuan tanpa menghitung biaya bea masuk impor, PPN, dan margin retail lokal.
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
    /**
     * Logika Klien Interaktif Formulir Prediksi Harga RAM & Asisten RAM-Bot.
     * Mengelola pembaruan dinamis opsi kecepatan bus, preset cepat,
     * status kesehatan microservice FastAPI, dan pengiriman inferensi AJAX.
     */

    // Pilihan kecepatan bus standar (MHz) yang diizinkan per generasi RAM
    const speedsByGen = {
        'DDR4': [2133, 2400, 2666, 3200],
        'DDR5': [4800, 5200, 5600, 6000, 6400, 7200, 8000]
    };

    // Referensi elemen DOM formulir input
    const genSelect = document.getElementById('ram_generation');
    const speedSelect = document.getElementById('bus_speed_mhz');
    const formSelect = document.getElementById('form_factor');
    const eccCheckbox = document.getElementById('is_ecc');
    const brandSelect = document.getElementById('brand_group');
    const condSelect = document.getElementById('condition_group');
    const capSelect = document.getElementById('capacity_gb');

    /**
     * Memperbarui label chip ringkasan spesifikasi (Live Feature Vector)
     */
    function updateLiveChips() {
        if (document.getElementById('chip-gen')) document.getElementById('chip-gen').textContent = genSelect.value;
        if (document.getElementById('chip-cap')) document.getElementById('chip-cap').textContent = capSelect.value + ' GB';
        if (document.getElementById('chip-speed')) document.getElementById('chip-speed').textContent = speedSelect.value + ' MHz';
        if (document.getElementById('chip-brand')) document.getElementById('chip-brand').textContent = brandSelect.value;
        if (document.getElementById('chip-cond')) document.getElementById('chip-cond').textContent = condSelect.value;
    }

    /**
     * Memperbarui daftar opsi kecepatan bus (MHz) di dropdown saat generasi RAM diubah.
     */
    function updateSpeeds() {
        const gen = genSelect.value;
        const speeds = speedsByGen[gen] || [];
        speedSelect.innerHTML = '';
        speeds.forEach((s) => {
            const opt = document.createElement('option');
            opt.value = s;
            opt.textContent = s + ' MHz';
            if ((gen === 'DDR4' && s === 3200) || (gen === 'DDR5' && s === 5600)) {
                opt.selected = true;
            }
            speedSelect.appendChild(opt);
        });
        updateLiveChips();
    }

    genSelect.addEventListener('change', updateSpeeds);
    speedSelect.addEventListener('change', updateLiveChips);
    formSelect.addEventListener('change', updateLiveChips);
    brandSelect.addEventListener('change', updateLiveChips);
    condSelect.addEventListener('change', updateLiveChips);
    capSelect.addEventListener('change', updateLiveChips);

    /**
     * Preset Cepat untuk simulasi praktis
     */
    function applyPreset(presetName) {
        if (presetName === 'ddr5-gaming') {
            genSelect.value = 'DDR5';
            updateSpeeds();
            brandSelect.value = 'Corsair';
            condSelect.value = 'Baru';
            capSelect.value = '32';
            speedSelect.value = '6000';
            document.getElementById('unit_type').value = 'Kit (2 keping)';
            formSelect.value = 'Desktop (UDIMM)';
            eccCheckbox.checked = false;
        } else if (presetName === 'ddr4-budget') {
            genSelect.value = 'DDR4';
            updateSpeeds();
            brandSelect.value = 'Kingston';
            condSelect.value = 'Baru';
            capSelect.value = '16';
            speedSelect.value = '3200';
            document.getElementById('unit_type').value = 'Kit (2 keping)';
            formSelect.value = 'Desktop (UDIMM)';
            eccCheckbox.checked = false;
        } else if (presetName === 'server-workstation') {
            genSelect.value = 'DDR4';
            updateSpeeds();
            brandSelect.value = 'Samsung';
            condSelect.value = 'Bekas';
            capSelect.value = '128';
            speedSelect.value = '2400';
            document.getElementById('unit_type').value = 'Single';
            formSelect.value = 'Server (RDIMM)';
            eccCheckbox.checked = true;
        }
        updateLiveChips();
    }

    /**
     * Memeriksa status kesehatan Microservice Machine Learning (FastAPI)
     */
    async function checkServiceHealth() {
        const badge = document.getElementById('service-status-badge');
        try {
            const res = await fetch("{{ route('prediction.health') }}");
            const data = await res.json();
            if (res.ok && data.status === 'healthy') {
                badge.className = "px-3.5 py-2 rounded-xl text-xs font-mono font-medium bg-rf-surface text-rf-cyan border border-rf-cyan/40 shadow-neon-cyan transition-colors flex items-center";
                badge.innerHTML = `<span class="inline-block w-2 h-2 rounded-full bg-rf-cyan mr-2 animate-pulse"></span> ML Engine Online (${data.model_name || 'Random Forest'})`;
            } else {
                badge.className = "px-3.5 py-2 rounded-xl text-xs font-mono font-medium bg-rf-surface text-rf-warning border border-rf-warning/40 transition-colors flex items-center";
                badge.innerHTML = `<span class="inline-block w-2 h-2 rounded-full bg-rf-warning mr-2"></span> ML Engine Terdegradasi`;
            }
        } catch (e) {
            badge.className = "px-3.5 py-2 rounded-xl text-xs font-mono font-medium bg-rf-surface text-rf-error border border-rf-error/40 transition-colors flex items-center";
            badge.innerHTML = `<span class="inline-block w-2 h-2 rounded-full bg-rf-error mr-2"></span> ML Service Offline`;
        }
    }
    checkServiceHealth();

    /**
     * Tombol Reset Formulir
     */
    document.getElementById('btn-reset').addEventListener('click', function () {
        document.getElementById('prediction-form').reset();
        updateSpeeds();
        document.getElementById('result-container').classList.add('hidden');
        document.getElementById('error-box').classList.add('hidden');
        const botHeading = document.getElementById('bot-status-heading');
        const botText = document.getElementById('bot-status-text');
        if (botHeading) botHeading.textContent = "Menunggu Masukan Spesifikasi";
        if (botText) botText.textContent = "Silakan sesuaikan spesifikasi RAM pada formulir. Model akan membaca parameter dan menghitung estimasi nilai wajarnya.";
    });

    /**
     * Eksekusi Prediksi Harga RAM
     */
    let isSubmitting = false;

    async function executePrediction(e) {
        if (e) e.preventDefault();
        if (isSubmitting) return;

        const btn = document.getElementById('btn-predict');
        const btnText = document.getElementById('btn-predict-text');
        const spinner = document.getElementById('btn-spinner');
        const errorBox = document.getElementById('error-box');
        const errorTitle = document.getElementById('error-title');
        const errorMessage = document.getElementById('error-message');
        const resultContainer = document.getElementById('result-container');
        const botHeading = document.getElementById('bot-status-heading');
        const botText = document.getElementById('bot-status-text');

        // Ekstraksi nilai formulir
        const gen = genSelect.value;
        const brand = brandSelect.value;
        const cond = condSelect.value;
        const cap = parseFloat(capSelect.value);
        const speed = parseFloat(speedSelect.value);
        const unit = document.getElementById('unit_type').value;
        const form = formSelect.value;
        const ecc = eccCheckbox.checked ? 1 : 0;
        const kurs = parseFloat(document.getElementById('kurs_idr').value) || 17900;

        const payload = {
            ram_generation: gen,
            brand_group: brand,
            condition_group: cond,
            capacity_gb: cap,
            bus_speed_mhz: speed,
            unit_type: unit,
            form_factor: form,
            is_ecc: ecc,
            kurs_idr: kurs
        };

        // Mengaktifkan status loading
        isSubmitting = true;
        btn.disabled = true;
        btnText.textContent = 'Memproses Inferensi...';
        spinner.classList.remove('hidden');
        errorBox.classList.add('hidden');
        if (botHeading) botHeading.textContent = "Memproses Spesifikasi...";
        if (botText) botText.textContent = "Mengirimkan vektor fitur ke Scikit-Learn Random Forest ensemble model...";

        // Pengatur batas waktu sisi klien (Client Timeout: 18 detik)
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 18000);

        try {
            const response = await fetch("{{ route('prediction.predict') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify(payload),
                signal: controller.signal
            });

            clearTimeout(timeoutId);
            const data = await response.json();

            // Penanganan jika API merespon dengan kegagalan
            if (!response.ok || !data.success) {
                errorTitle.textContent = data.error || "Gagal Menghitung Prediksi";
                if (data.details && Array.isArray(data.details) && data.details.length > 0) {
                    errorMessage.innerHTML = `<ul class="list-disc list-inside mt-1 space-y-0.5">${data.details.map(d => `<li>${d}</li>`).join('')}</ul>`;
                } else {
                    errorMessage.textContent = data.message || "Terjadi kesalahan saat memproses estimasi.";
                }
                errorBox.classList.remove('hidden');
                resultContainer.classList.add('hidden');
                if (botHeading) botHeading.textContent = "Inferensi Mengalami Kendala";
                if (botText) botText.textContent = "Periksa spesifikasi atau pastikan koneksi ML service FastAPI aktif.";
                return;
            }

            // Merender hasil estimasi dan batas kuantil persentil P10 dan P90
            document.getElementById('result-spec-title').textContent = `${brand} ${gen} ${cap}GB ${speed}MHz (${cond})`;
            document.getElementById('res-point-usd').textContent = data.formatted.predicted_usd;
            document.getElementById('res-point-idr').textContent = data.formatted.predicted_idr;

            document.getElementById('res-lo-usd').textContent = data.formatted.lower_usd;
            document.getElementById('res-lo-idr').textContent = data.formatted.lower_idr;

            document.getElementById('res-hi-usd').textContent = data.formatted.upper_usd;
            document.getElementById('res-hi-idr').textContent = data.formatted.upper_idr;

            // Menampilkan peringatan dinamis jika kapasitas >= 128GB
            if (data.flags && data.flags.high_capacity_warning) {
                document.getElementById('warning-server-capacity').classList.remove('hidden');
            } else {
                document.getElementById('warning-server-capacity').classList.add('hidden');
            }

            // Memperbarui status komentar RAM-Bot
            if (botHeading) botHeading.textContent = "Estimasi Berhasil Dihitung";
            if (botText) botText.textContent = `Random Forest memperkirakan nilai wajar ${data.formatted.predicted_usd} (${data.formatted.predicted_idr}).`;

            resultContainer.classList.remove('hidden');
            resultContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        } catch (err) {
            clearTimeout(timeoutId);
            console.error("Prediction request failed:", err);
            if (err.name === 'AbortError') {
                errorTitle.textContent = "Batas Waktu Tunggu Terlampaui";
                errorMessage.textContent = "Permintaan prediksi melebihi batas waktu 18 detik. Pastikan server ML FastAPI aktif pada port 8000 dan Laravel pada port 8001.";
            } else {
                errorTitle.textContent = "Koneksi Bermasalah";
                errorMessage.textContent = "Tidak dapat terhubung ke server aplikasi. Silakan periksa koneksi atau coba sesaat lagi.";
            }
            errorBox.classList.remove('hidden');
            resultContainer.classList.add('hidden');
            if (botHeading) botHeading.textContent = "Koneksi Terputus";
            if (botText) botText.textContent = "Gagal menghubungi backend prediction endpoint.";
        } finally {
            clearTimeout(timeoutId);
            isSubmitting = false;
            btn.disabled = false;
            btnText.textContent = 'Hitung Estimasi Harga';
            spinner.classList.add('hidden');
        }
    }

    // Pasang handler eksekusi prediksi pada event submit dan klik tombol
    document.getElementById('btn-predict').addEventListener('click', executePrediction);
    document.getElementById('prediction-form').addEventListener('submit', executePrediction);
    updateSpeeds();
    updateLiveChips();
</script>
@endpush
