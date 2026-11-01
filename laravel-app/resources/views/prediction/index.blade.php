@extends('layouts.app')

@section('content')
<div class="py-10 lg:py-16 relative overflow-hidden">
    <!-- Ambient Glow Backgrounds -->
    <div class="absolute top-10 left-1/4 w-96 h-96 bg-brand-teal/10 rounded-full blur-3xl pointer-events-none -z-10"></div>
    <div class="absolute bottom-10 right-1/4 w-96 h-96 bg-brand-cyan/10 rounded-full blur-3xl pointer-events-none -z-10"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Breadcrumb & Header -->
        <div class="border-b border-brand-border/80 pb-6 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-brand-teal/10 text-brand-teal border border-brand-teal/20">
                    <span class="w-2 h-2 rounded-full bg-brand-cyan animate-pulse"></span>
                    <span>Interactive Inference Console</span>
                </div>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-brand-dark mt-2 tracking-tight">Kalkulator Prediksi Harga RAM</h1>
                <p class="text-brand-muted text-sm sm:text-base mt-1.5 max-w-2xl leading-relaxed">
                    Konfigurasikan 8 parameter spesifikasi hardware di bawah ini untuk memperoleh estimasi nilai wajar pasar (USD & IDR) serta batas dispersi empiris dari ensemble Random Forest.
                </p>
            </div>

            <!-- Service & Model Badges -->
            <div class="flex items-center gap-2.5 self-start md:self-auto shrink-0">
                <span id="service-status-badge" class="px-3.5 py-1.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200 transition-all flex items-center shadow-sm">
                    <span class="inline-block w-2 h-2 rounded-full bg-slate-400 mr-2 animate-pulse"></span>
                    Memeriksa ML Service...
                </span>
                <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-brand-teal/10 text-brand-dark border border-brand-teal/30">
                    <svg class="w-3.5 h-3.5 text-brand-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                    <span>300 Estimators Ensemble</span>
                </span>
            </div>
        </div>

        <!-- Quick Spec Presets Bar -->
        <div class="p-4 rounded-2xl bg-white border border-brand-border/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-brand-teal" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                <span class="text-xs font-bold uppercase tracking-wider text-brand-dark">Preset Cepat:</span>
                <span class="text-xs text-brand-muted hidden md:inline">Pilih konfigurasi populer untuk simulasi instan:</span>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="applyPreset('ddr5-gaming')" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-brand-bg text-brand-dark hover:bg-brand-teal hover:text-white border border-brand-border transition-all">
                    🎮 DDR5 Gaming 32GB 6000MHz
                </button>
                <button type="button" onclick="applyPreset('ddr4-budget')" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-brand-bg text-brand-dark hover:bg-brand-teal hover:text-white border border-brand-border transition-all">
                    💻 DDR4 Standard 16GB 3200MHz
                </button>
                <button type="button" onclick="applyPreset('server-workstation')" class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-brand-bg text-brand-dark hover:bg-brand-teal hover:text-white border border-brand-border transition-all">
                    🖥️ Server RDIMM 128GB ECC
                </button>
            </div>
        </div>

        <!-- Main Form & Copilot Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- LEFT 8 COLS: FORM CONSOLE -->
            <div class="lg:col-span-8 bg-white rounded-3xl border border-brand-border/90 shadow-soft p-6 sm:p-9 space-y-8 relative">
                <div class="flex items-center justify-between pb-4 border-b border-brand-border">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-brand-teal/10 flex items-center justify-center text-brand-teal">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-extrabold text-brand-dark">Spesifikasi Perangkat Keras</h2>
                            <p class="text-xs text-brand-muted">8 fitur input sesuai parameter preprocessing Scikit-Learn.</p>
                        </div>
                    </div>
                    <span class="text-xs font-mono text-brand-muted hidden sm:block">PIPELINE v1.0.0</span>
                </div>

                <!-- Error Banner Container -->
                <div id="error-box" class="hidden p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-sm animate-fadeIn">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <div class="flex-1">
                            <strong class="font-bold block text-red-900" id="error-title">Gagal Melakukan Prediksi</strong>
                            <div class="text-xs mt-1 text-red-700" id="error-message"></div>
                        </div>
                    </div>
                </div>

                <!-- Prediction Form -->
                <form id="prediction-form" class="space-y-6">
                    @csrf
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <!-- Generasi RAM -->
                        <div class="space-y-2">
                            <label for="ram_generation" class="block text-xs font-bold uppercase tracking-wider text-brand-dark flex items-center justify-between">
                                <span>Generasi RAM</span>
                                <span class="text-[10px] text-brand-teal font-mono">DDR4 / DDR5</span>
                            </label>
                            <select id="ram_generation" name="ram_generation" class="w-full px-4 py-3 rounded-xl border border-brand-border bg-white text-sm font-medium text-brand-dark focus:ring-2 focus:ring-brand-teal focus:border-brand-teal focus:outline-none transition-all shadow-sm">
                                <option value="DDR5" selected>DDR5</option>
                                <option value="DDR4">DDR4</option>
                            </select>
                        </div>

                        <!-- Form Factor -->
                        <div class="space-y-2">
                            <label for="form_factor" class="block text-xs font-bold uppercase tracking-wider text-brand-dark flex items-center justify-between">
                                <span>Tipe Perangkat (Form Factor)</span>
                                <span class="text-[10px] text-brand-muted font-mono">DIMM TYPE</span>
                            </label>
                            <select id="form_factor" name="form_factor" class="w-full px-4 py-3 rounded-xl border border-brand-border bg-white text-sm font-medium text-brand-dark focus:ring-2 focus:ring-brand-teal focus:border-brand-teal focus:outline-none transition-all shadow-sm">
                                <option value="Desktop (UDIMM)" selected>Desktop (UDIMM)</option>
                                <option value="Laptop (SODIMM)">Laptop (SODIMM)</option>
                                <option value="Server (RDIMM)">Server (RDIMM)</option>
                            </select>
                        </div>

                        <!-- Kapasitas Total (GB) -->
                        <div class="space-y-2">
                            <label for="capacity_gb" class="block text-xs font-bold uppercase tracking-wider text-brand-dark flex items-center justify-between">
                                <span>Kapasitas Total</span>
                                <span class="text-[10px] text-brand-muted font-mono">GIGABYTES</span>
                            </label>
                            <select id="capacity_gb" name="capacity_gb" class="w-full px-4 py-3 rounded-xl border border-brand-border bg-white text-sm font-medium text-brand-dark focus:ring-2 focus:ring-brand-teal focus:border-brand-teal focus:outline-none transition-all shadow-sm">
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
                            <label for="bus_speed_mhz" class="block text-xs font-bold uppercase tracking-wider text-brand-dark flex items-center justify-between">
                                <span>Kecepatan Bus</span>
                                <span class="text-[10px] text-brand-teal font-mono">CLOCK FREQ</span>
                            </label>
                            <select id="bus_speed_mhz" name="bus_speed_mhz" class="w-full px-4 py-3 rounded-xl border border-brand-border bg-white text-sm font-medium text-brand-dark focus:ring-2 focus:ring-brand-teal focus:border-brand-teal focus:outline-none transition-all shadow-sm">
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
                            <label for="brand_group" class="block text-xs font-bold uppercase tracking-wider text-brand-dark flex items-center justify-between">
                                <span>Merek Produsen</span>
                                <span class="text-[10px] text-brand-muted font-mono">OEM BRAND</span>
                            </label>
                            <select id="brand_group" name="brand_group" class="w-full px-4 py-3 rounded-xl border border-brand-border bg-white text-sm font-medium text-brand-dark focus:ring-2 focus:ring-brand-teal focus:border-brand-teal focus:outline-none transition-all shadow-sm">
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
                            <label for="condition_group" class="block text-xs font-bold uppercase tracking-wider text-brand-dark flex items-center justify-between">
                                <span>Kondisi Barang</span>
                                <span class="text-[10px] text-brand-muted font-mono">MARKET TIER</span>
                            </label>
                            <select id="condition_group" name="condition_group" class="w-full px-4 py-3 rounded-xl border border-brand-border bg-white text-sm font-medium text-brand-dark focus:ring-2 focus:ring-brand-teal focus:border-brand-teal focus:outline-none transition-all shadow-sm">
                                <option value="Baru" selected>Baru (Brand New)</option>
                                <option value="Bekas">Bekas (Used)</option>
                                <option value="Open box">Open box</option>
                                <option value="Refurbished">Refurbished</option>
                            </select>
                        </div>

                        <!-- Konfigurasi Unit -->
                        <div class="space-y-2">
                            <label for="unit_type" class="block text-xs font-bold uppercase tracking-wider text-brand-dark flex items-center justify-between">
                                <span>Konfigurasi Unit</span>
                                <span class="text-[10px] text-brand-muted font-mono">MODULE COUNT</span>
                            </label>
                            <select id="unit_type" name="unit_type" class="w-full px-4 py-3 rounded-xl border border-brand-border bg-white text-sm font-medium text-brand-dark focus:ring-2 focus:ring-brand-teal focus:border-brand-teal focus:outline-none transition-all shadow-sm">
                                <option value="Kit (2 keping)" selected>Kit (2 keping)</option>
                                <option value="Single">Single (1 keping)</option>
                            </select>
                        </div>

                        <!-- Kurs USD -> IDR -->
                        <div class="space-y-2">
                            <label for="kurs_idr" class="block text-xs font-bold uppercase tracking-wider text-brand-dark flex items-center justify-between">
                                <span>Kurs Rujukan (USD → IDR)</span>
                                <span class="text-[10px] text-brand-teal font-mono">FX CONVERSION</span>
                            </label>
                            <input type="number" id="kurs_idr" name="kurs_idr" value="{{ $defaultKurs ?? 17900 }}" min="1000" step="50"
                                   class="w-full px-4 py-3 rounded-xl border border-brand-border bg-white text-sm font-medium text-brand-dark focus:ring-2 focus:ring-brand-teal focus:border-brand-teal focus:outline-none transition-all shadow-sm">
                        </div>
                    </div>

                    <!-- ECC Checkbox Feature -->
                    <div class="p-4 rounded-2xl bg-brand-bg/60 border border-brand-border flex items-start gap-3 transition-colors hover:bg-brand-bg">
                        <input type="checkbox" id="is_ecc" name="is_ecc" value="1" class="mt-0.5 w-5 h-5 rounded text-brand-teal border-brand-border focus:ring-brand-teal accent-brand-teal cursor-pointer">
                        <label for="is_ecc" class="cursor-pointer select-none">
                            <span class="text-sm font-bold text-brand-dark block">Memiliki ECC (Error-Correcting Code)</span>
                            <span class="text-xs text-brand-muted block mt-0.5">Sistem memori server / workstation dengan toleransi kegagalan data bit otomatis.</span>
                        </label>
                    </div>

                    <!-- Actions -->
                    <div class="border-t border-brand-border pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <button type="button" id="btn-reset" class="text-xs font-bold text-brand-muted hover:text-brand-dark transition-colors inline-flex items-center gap-1.5 py-2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                            <span>Reset ke Pengaturan Awal</span>
                        </button>
                        
                        <button type="button" id="btn-predict"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-8 py-4 rounded-xl text-sm font-extrabold text-white bg-gradient-to-r from-brand-teal via-[#1e6f6f] to-brand-dark hover:from-brand-dark hover:to-brand-teal transition-all duration-300 shadow-md hover:shadow-lg hover:-translate-y-0.5 active:translate-y-0 cursor-pointer">
                            <svg class="w-5 h-5 text-brand-cyan" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            <span id="btn-predict-text">Hitung Estimasi Harga</span>
                            <svg id="btn-spinner" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>

            <!-- RIGHT 4 COLS: RAM-BOT COPILOT CARD & SCANNING ANIMATION -->
            <div class="lg:col-span-4 space-y-6">
                <!-- RAM-Bot Copilot Card -->
                <div class="bg-gradient-to-b from-brand-dark to-[#093538] text-white rounded-3xl p-6 border border-brand-teal/40 shadow-card relative overflow-hidden">
                    <div class="tech-grid-dark absolute inset-0 opacity-15 pointer-events-none"></div>
                    
                    <!-- Scanner Laser Beam (Active during inference) -->
                    <div id="robot-laser-beam" class="hidden absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-brand-cyan to-transparent animate-scanline z-20 shadow-[0_0_15px_#38BDF8]"></div>

                    <div class="relative z-10 space-y-4">
                        <!-- Top Copilot Status -->
                        <div class="flex items-center justify-between border-b border-white/10 pb-3">
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></span>
                                <span class="text-xs font-mono font-bold tracking-wider text-brand-cyan uppercase">RAM-Bot Assistant</span>
                            </div>
                            <span class="text-[10px] font-mono text-white/60 bg-white/10 px-2 py-0.5 rounded">v2.4.0</span>
                        </div>

                        <!-- 3D Mascot Avatar & Animation -->
                        <div class="relative flex items-center justify-center py-4">
                            <!-- Circular radar ripple behind mascot -->
                            <div class="absolute w-40 h-40 rounded-full border border-brand-cyan/20 animate-pulseGlow pointer-events-none"></div>
                            <div class="absolute w-28 h-28 rounded-full border border-brand-teal/30 pointer-events-none"></div>
                            
                            <img src="{{ asset('images/robot/ram-bot.png') }}" alt="RAM-Bot AI Copilot"
                                 id="ram-bot-avatar"
                                 class="w-36 h-36 object-contain drop-shadow-2xl animate-float transition-transform duration-500 hover:scale-105">
                        </div>

                        <!-- Status Commentary Box -->
                        <div id="bot-commentary-box" class="p-3.5 rounded-2xl bg-white/5 border border-white/10 text-xs space-y-1.5 transition-all">
                            <div class="flex items-center gap-1.5 text-brand-cyan font-bold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <span id="bot-status-heading">Menunggu Konfigurasi...</span>
                            </div>
                            <p class="text-white/80 leading-relaxed" id="bot-status-text">
                                Sesuaikan spesifikasi RAM pada formulir. RAM-Bot akan membaca parameter dan mengestimasinya menggunakan 300 pohon keputusan.
                            </p>
                        </div>

                        <!-- Live Spec Summary Chips -->
                        <div class="space-y-1.5 pt-2 border-t border-white/10">
                            <span class="text-[10px] font-mono uppercase tracking-wider text-white/50 block">Live Feature Vector:</span>
                            <div class="flex flex-wrap gap-1.5" id="live-chips-container">
                                <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-white/10 text-brand-cyan" id="chip-gen">DDR5</span>
                                <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-white/10 text-white" id="chip-cap">16 GB</span>
                                <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-white/10 text-white" id="chip-speed">5600 MHz</span>
                                <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-white/10 text-white" id="chip-brand">Corsair</span>
                                <span class="px-2 py-0.5 rounded text-[11px] font-mono bg-white/10 text-emerald-300" id="chip-cond">Baru</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Model Telemetry Card -->
                <div class="bg-white rounded-3xl p-5 border border-brand-border/80 shadow-soft space-y-3">
                    <span class="text-xs font-bold uppercase tracking-wider text-brand-dark block">Telemetry Pipeline</span>
                    <div class="space-y-2 text-xs">
                        <div class="flex items-center justify-between text-brand-muted">
                            <span>Target Transform:</span>
                            <span class="font-mono font-semibold text-brand-dark">log1p(price)</span>
                        </div>
                        <div class="flex items-center justify-between text-brand-muted">
                            <span>Evaluasi Model (MAPE):</span>
                            <span class="font-mono font-bold text-emerald-600">9.096%</span>
                        </div>
                        <div class="flex items-center justify-between text-brand-muted">
                            <span>Koefisien Determinasi (R²):</span>
                            <span class="font-mono font-bold text-brand-teal">0.897</span>
                        </div>
                        <div class="flex items-center justify-between text-brand-muted">
                            <span>Mean Absolute Error:</span>
                            <span class="font-mono font-semibold text-brand-dark">$53.286</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Result Card Container (Visible on successful prediction) -->
        <div id="result-container" class="hidden space-y-6 transition-all duration-500 animate-fadeIn">
            <!-- Main Price Card -->
            <div class="bg-gradient-to-br from-brand-dark via-[#093538] to-[#041a1c] text-white rounded-3xl border-2 border-brand-teal shadow-2xl p-6 sm:p-10 space-y-8 relative overflow-hidden">
                <div class="tech-grid-dark absolute inset-0 opacity-20 pointer-events-none"></div>
                <div class="absolute -top-24 -right-24 w-80 h-80 bg-brand-cyan/15 rounded-full blur-3xl pointer-events-none"></div>

                <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between border-b border-white/15 pb-5 gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-brand-cyan animate-pulse"></span>
                            <span class="text-xs font-mono font-bold uppercase tracking-wider text-brand-cyan">Inference Output Telemetry</span>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-extrabold text-white mt-1 tracking-tight" id="result-spec-title">RAM Specifications</h3>
                    </div>
                    <div class="flex items-center gap-2 self-start sm:self-center">
                        <span class="px-3 py-1.5 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>Sukses Diestimasi</span>
                        </span>
                    </div>
                </div>

                <!-- Primary Estimate Displays -->
                <div class="relative z-10 grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
                    <!-- P10 Lower Bound -->
                    <div class="p-6 rounded-2xl bg-white/5 border border-white/10 text-center flex flex-col justify-between backdrop-blur-sm">
                        <div>
                            <span class="block text-xs font-mono font-bold text-white/60 uppercase tracking-wider">Perkiraan Bawah (P10)</span>
                            <span class="block text-2xl sm:text-3xl font-extrabold text-white mt-2 font-mono" id="res-lo-usd">$0</span>
                            <span class="block text-xs font-semibold text-white/70 mt-1" id="res-lo-idr">Rp 0</span>
                        </div>
                        <span class="block text-[11px] text-white/50 mt-4 border-t border-white/10 pt-2">Batas bawah kuantil 10% estimasi pohon</span>
                    </div>

                    <!-- Main Point Estimate -->
                    <div class="p-7 rounded-2xl bg-gradient-to-b from-brand-teal to-[#155b5b] text-white text-center shadow-[0_0_30px_rgba(37,125,125,0.4)] border border-brand-cyan/40 flex flex-col justify-between relative">
                        <div class="absolute -top-3 left-1/2 -translate-x-1/2 px-3 py-0.5 rounded-full bg-brand-cyan text-brand-dark text-[10px] font-extrabold tracking-wider uppercase shadow">
                            Point Estimate
                        </div>
                        <div>
                            <span class="block text-xs font-mono font-bold text-brand-cyan uppercase tracking-wider mt-1">Estimasi Utama (Random Forest)</span>
                            <span class="block text-4xl sm:text-5xl font-black mt-2 tracking-tight text-white font-mono drop-shadow" id="res-point-usd">$0</span>
                            <span class="block text-base sm:text-lg font-bold text-brand-cyan mt-1.5 font-mono" id="res-point-idr">Rp 0</span>
                        </div>
                        <span class="block text-xs font-medium text-white/80 mt-4 border-t border-white/20 pt-2">Mean log eksponensial dari 300 pohon estimator</span>
                    </div>

                    <!-- P90 Upper Bound -->
                    <div class="p-6 rounded-2xl bg-white/5 border border-white/10 text-center flex flex-col justify-between backdrop-blur-sm">
                        <div>
                            <span class="block text-xs font-mono font-bold text-white/60 uppercase tracking-wider">Perkiraan Atas (P90)</span>
                            <span class="block text-2xl sm:text-3xl font-extrabold text-white mt-2 font-mono" id="res-hi-usd">$0</span>
                            <span class="block text-xs font-semibold text-white/70 mt-1" id="res-hi-idr">Rp 0</span>
                        </div>
                        <span class="block text-[11px] text-white/50 mt-4 border-t border-white/10 pt-2">Batas atas kuantil 90% estimasi pohon</span>
                    </div>
                </div>

                <!-- Dynamic Warning for High Capacity (>= 128GB) -->
                <div id="warning-server-capacity" class="relative z-10 hidden p-4 rounded-2xl bg-amber-500/20 border border-amber-400/40 text-amber-200 text-xs flex items-start gap-3">
                    <svg class="w-5 h-5 text-amber-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <div>
                        <strong class="font-bold text-amber-100">Peringatan Kapasitas Ekstrem:</strong>
                        Kapasitas ≥128 GB jarang di data latih (kit server). Estimasi di rentang ini memiliki variansi yang lebih tinggi.
                    </div>
                </div>

                <!-- Market Disclaimer Note -->
                <div class="relative z-10 p-4 rounded-2xl bg-white/5 border border-white/10 text-white/70 text-xs flex items-start gap-3">
                    <svg class="w-5 h-5 text-brand-cyan shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="leading-relaxed">
                        <strong class="text-white">Catatan Pasar:</strong> Ini adalah estimasi harga listing pasar Amerika Serikat (USD) pada Maret–April 2026. Nilai Rupiah dihitung berdasarkan kurs acuan tanpa memperhitungkan biaya bea cukai impor, pajak PPN/PPh, maupun margin laba toko retail lokal.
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
     * yang tampil di dalam kartu asisten 3D RAM-Bot secara reaktif.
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
     * Mencegah kombinasi frekuensi yang tidak realistis (misal DDR4 dengan 6000 MHz).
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

    // Pasang event listener untuk perubahan nilai pada kontrol formulir
    genSelect.addEventListener('change', updateSpeeds);
    capSelect.addEventListener('change', updateLiveChips);
    brandSelect.addEventListener('change', updateLiveChips);
    condSelect.addEventListener('change', updateLiveChips);
    speedSelect.addEventListener('change', updateLiveChips);

    // Otomatisasi centang ECC jika tipe perangkat adalah server (RDIMM)
    formSelect.addEventListener('change', function () {
        if (this.value === 'Server (RDIMM)') {
            eccCheckbox.checked = true;
        } else {
            eccCheckbox.checked = false;
        }
    });

    /**
     * Menetapkan konfigurasi cepat (Quick Preset) untuk pengujian instan 1-klik.
     */
    window.applyPreset = function(presetKey) {
        if (presetKey === 'ddr5-gaming') {
            genSelect.value = 'DDR5';
            updateSpeeds();
            formSelect.value = 'Desktop (UDIMM)';
            capSelect.value = '32';
            speedSelect.value = '6000';
            brandSelect.value = 'Corsair';
            condSelect.value = 'Baru';
            document.getElementById('unit_type').value = 'Kit (2 keping)';
            eccCheckbox.checked = false;
        } else if (presetKey === 'ddr4-budget') {
            genSelect.value = 'DDR4';
            updateSpeeds();
            formSelect.value = 'Desktop (UDIMM)';
            capSelect.value = '16';
            speedSelect.value = '3200';
            brandSelect.value = 'Kingston';
            condSelect.value = 'Baru';
            document.getElementById('unit_type').value = 'Kit (2 keping)';
            eccCheckbox.checked = false;
        } else if (presetKey === 'server-workstation') {
            genSelect.value = 'DDR4';
            updateSpeeds();
            formSelect.value = 'Server (RDIMM)';
            capSelect.value = '128';
            speedSelect.value = '2400';
            brandSelect.value = 'Samsung';
            condSelect.value = 'Bekas';
            document.getElementById('unit_type').value = 'Kit (2 keping)';
            eccCheckbox.checked = true;
        }
        updateLiveChips();
    };

    // Tombol Reset ke Pengaturan Awal
    document.getElementById('btn-reset').addEventListener('click', function () {
        document.getElementById('prediction-form').reset();
        updateSpeeds();
        document.getElementById('result-container').classList.add('hidden');
        document.getElementById('error-box').classList.add('hidden');
        const botHeading = document.getElementById('bot-status-heading');
        const botText = document.getElementById('bot-status-text');
        if (botHeading) botHeading.textContent = "Menunggu Konfigurasi...";
        if (botText) botText.textContent = "Sesuaikan spesifikasi RAM pada formulir. RAM-Bot akan membaca parameter dan mengestimasinya menggunakan 300 pohon keputusan.";
    });

    /**
     * Memeriksa kesiapan layanan ML FastAPI saat halaman dimuat (Health Check).
     * Memanggil GET /prediction/health via backend proxy Laravel.
     */
    async function checkMLHealth() {
        const badge = document.getElementById('service-status-badge');
        try {
            const res = await fetch("{{ route('prediction.health') }}", {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (res.ok && data.status === 'healthy') {
                badge.className = "px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-300 transition-all flex items-center shadow-sm";
                badge.innerHTML = '<span class="inline-block w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-pulse"></span>ML Engine Online';
                badge.title = "FastAPI inference engine siap melayani prediksi";
            } else {
                badge.className = "px-3.5 py-1.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-300 transition-all flex items-center shadow-sm cursor-pointer";
                badge.innerHTML = '<span class="inline-block w-2 h-2 rounded-full bg-amber-500 mr-2"></span>ML Engine Degraded (Klik Cek Ulang)';
                badge.title = data.message || "Model belum siap atau terjadi konflik port";
                badge.onclick = () => { badge.textContent = "Memeriksa..."; checkMLHealth(); };
            }
        } catch (e) {
            badge.className = "px-3.5 py-1.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-300 transition-all flex items-center shadow-sm cursor-pointer";
            badge.innerHTML = '<span class="inline-block w-2 h-2 rounded-full bg-red-500 mr-2"></span>ML Engine Offline (Klik Cek Ulang)';
            badge.title = "Tidak dapat terhubung ke FastAPI di port 8000";
            badge.onclick = () => { badge.textContent = "Memeriksa..."; checkMLHealth(); };
        }
    }
    checkMLHealth();

    // Flag pencegahan duplikasi pengiriman (double submit guard)
    let isSubmitting = false;

    /**
     * Menjalankan proses prediksi harga saat tombol ditekan.
     * Mengirimkan 8 fitur hardware RAM via POST ke endpoint Laravel /prediction/predict.
     */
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
        const laserBeam = document.getElementById('robot-laser-beam');
        const botHeading = document.getElementById('bot-status-heading');
        const botText = document.getElementById('bot-status-text');

        // Mengambil seluruh nilai spesifikasi dari formulir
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

        // Mengaktifkan status loading dan animasi pemindaian laser RAM-Bot
        isSubmitting = true;
        btn.disabled = true;
        btnText.textContent = 'Memproses Inferensi...';
        spinner.classList.remove('hidden');
        errorBox.classList.add('hidden');
        if (laserBeam) laserBeam.classList.remove('hidden');
        if (botHeading) botHeading.textContent = "RAM-Bot Memindai Parameter Hardware...";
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
            if (botHeading) botHeading.textContent = "Estimasi Berhasil Dihitung!";
            if (botText) botText.textContent = `Random Forest memperkirakan nilai wajar ${data.formatted.predicted_usd} (${data.formatted.predicted_idr}).`;

            resultContainer.classList.remove('hidden');
            resultContainer.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        } catch (err) {
            clearTimeout(timeoutId);
            console.error("Prediction request failed:", err);
            if (err.name === 'AbortError') {
                errorTitle.textContent = "Batas Waktu Tunggu Terlampaui (Client Timeout)";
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
            if (laserBeam) laserBeam.classList.add('hidden');
        }
    }

    // Pasang handler eksekusi prediksi pada event submit dan klik tombol
    document.getElementById('btn-predict').addEventListener('click', executePrediction);
    document.getElementById('prediction-form').addEventListener('submit', executePrediction);
    updateLiveChips();
</script>
@endpush
