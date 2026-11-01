@extends('layouts.app')

@section('content')
<div class="py-12 lg:py-16">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <!-- Page Header -->
        <div class="border-b border-brand-border pb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-teal">Interactive Feature</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-brand-dark mt-2 tracking-tight">Kalkulator Prediksi Harga RAM</h1>
            <p class="text-brand-muted text-base sm:text-lg mt-3 leading-relaxed">
                Tentukan konfigurasi perangkat keras RAM di bawah ini untuk memperoleh estimasi harga pasar wajar dalam USD dan Rupiah serta rentang dispersi model.
            </p>
        </div>

        <!-- Prediction Form Card -->
        <div class="bg-brand-surface rounded-2xl border border-brand-border shadow-soft p-6 sm:p-10 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-5 border-b border-brand-border gap-2">
                <div>
                    <h2 class="text-xl font-bold text-brand-dark">Spesifikasi Perangkat Keras</h2>
                    <p class="text-xs text-brand-muted mt-0.5">8 fitur spesifikasi yang diproses oleh Scikit-Learn Pipeline.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span id="service-status-badge" class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200 transition-colors">
                        <span class="inline-block w-2 h-2 rounded-full bg-slate-400 mr-1.5 animate-pulse"></span>
                        Memeriksa ML Service...
                    </span>
                    <span class="hidden sm:inline-block px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                        Random Forest (300 Trees)
                    </span>
                </div>
            </div>

            <!-- Error Banner Container -->
            <div id="error-box" class="hidden p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <div>
                        <strong class="font-bold block" id="error-title">Gagal Melakukan Prediksi</strong>
                        <p class="text-xs mt-1" id="error-message"></p>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form id="prediction-form" class="space-y-8">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Column 1 -->
                    <div class="space-y-5">
                        <div>
                            <label for="ram_generation" class="block text-xs font-bold uppercase tracking-wider text-brand-dark mb-2">Generasi RAM</label>
                            <select id="ram_generation" name="ram_generation" class="w-full px-4 py-3 rounded-xl border border-brand-border bg-white text-sm focus:ring-2 focus:ring-brand-teal focus:outline-none transition-all">
                                <option value="DDR5" selected>DDR5</option>
                                <option value="DDR4">DDR4</option>
                            </select>
                        </div>

                        <div>
                            <label for="form_factor" class="block text-xs font-bold uppercase tracking-wider text-brand-dark mb-2">Tipe Perangkat (Form Factor)</label>
                            <select id="form_factor" name="form_factor" class="w-full px-4 py-3 rounded-xl border border-brand-border bg-white text-sm focus:ring-2 focus:ring-brand-teal focus:outline-none transition-all">
                                <option value="Desktop (UDIMM)" selected>Desktop (UDIMM)</option>
                                <option value="Laptop (SODIMM)">Laptop (SODIMM)</option>
                                <option value="Server (RDIMM)">Server (RDIMM)</option>
                            </select>
                        </div>

                        <div>
                            <label for="capacity_gb" class="block text-xs font-bold uppercase tracking-wider text-brand-dark mb-2">Kapasitas Total (GB)</label>
                            <select id="capacity_gb" name="capacity_gb" class="w-full px-4 py-3 rounded-xl border border-brand-border bg-white text-sm focus:ring-2 focus:ring-brand-teal focus:outline-none transition-all">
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
                    </div>

                    <!-- Column 2 -->
                    <div class="space-y-5">
                        <div>
                            <label for="bus_speed_mhz" class="block text-xs font-bold uppercase tracking-wider text-brand-dark mb-2">Kecepatan Bus (MHz)</label>
                            <select id="bus_speed_mhz" name="bus_speed_mhz" class="w-full px-4 py-3 rounded-xl border border-brand-border bg-white text-sm focus:ring-2 focus:ring-brand-teal focus:outline-none transition-all">
                                <!-- Populated dynamically based on Generation -->
                                <option value="4800">4800 MHz</option>
                                <option value="5200">5200 MHz</option>
                                <option value="5600" selected>5600 MHz</option>
                                <option value="6000">6000 MHz</option>
                                <option value="6400">6400 MHz</option>
                                <option value="7200">7200 MHz</option>
                                <option value="8000">8000 MHz</option>
                            </select>
                        </div>

                        <div>
                            <label for="unit_type" class="block text-xs font-bold uppercase tracking-wider text-brand-dark mb-2">Konfigurasi Unit</label>
                            <select id="unit_type" name="unit_type" class="w-full px-4 py-3 rounded-xl border border-brand-border bg-white text-sm focus:ring-2 focus:ring-brand-teal focus:outline-none transition-all">
                                <option value="Kit (2 keping)" selected>Kit (2 keping)</option>
                                <option value="Single">Single (1 keping)</option>
                            </select>
                        </div>

                        <div class="pt-4">
                            <label class="inline-flex items-center gap-3 cursor-pointer select-none">
                                <input type="checkbox" id="is_ecc" name="is_ecc" value="1" class="w-5 h-5 rounded text-brand-teal border-brand-border focus:ring-brand-teal">
                                <span class="text-sm font-semibold text-brand-dark">Memiliki ECC (Error-Correcting Code)</span>
                            </label>
                            <span class="block text-xs text-brand-muted mt-1 ml-8">Umumnya digunakan pada sistem server enterprise.</span>
                        </div>
                    </div>

                    <!-- Column 3 -->
                    <div class="space-y-5">
                        <div>
                            <label for="brand_group" class="block text-xs font-bold uppercase tracking-wider text-brand-dark mb-2">Merek Produsen</label>
                            <select id="brand_group" name="brand_group" class="w-full px-4 py-3 rounded-xl border border-brand-border bg-white text-sm focus:ring-2 focus:ring-brand-teal focus:outline-none transition-all">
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

                        <div>
                            <label for="condition_group" class="block text-xs font-bold uppercase tracking-wider text-brand-dark mb-2">Kondisi Barang</label>
                            <select id="condition_group" name="condition_group" class="w-full px-4 py-3 rounded-xl border border-brand-border bg-white text-sm focus:ring-2 focus:ring-brand-teal focus:outline-none transition-all">
                                <option value="Baru" selected>Baru (Brand New)</option>
                                <option value="Bekas">Bekas (Used)</option>
                                <option value="Open box">Open box</option>
                                <option value="Refurbished">Refurbished</option>
                            </select>
                        </div>

                        <div>
                            <label for="kurs_idr" class="block text-xs font-bold uppercase tracking-wider text-brand-dark mb-2">Kurs Rujukan (USD → IDR)</label>
                            <input type="number" id="kurs_idr" name="kurs_idr" value="{{ $defaultKurs ?? 17900 }}" min="1000" step="50"
                                   class="w-full px-4 py-3 rounded-xl border border-brand-border bg-white text-sm focus:ring-2 focus:ring-brand-teal focus:outline-none transition-all">
                            <span class="block text-xs text-brand-muted mt-1">Nilai awal kurs rujukan awal Oktober 2026.</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="border-t border-brand-border pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <button type="button" id="btn-reset" class="text-xs font-semibold text-brand-muted hover:text-brand-dark underline transition-colors">
                        Reset ke Pengaturan Awal
                    </button>
                    <button type="button" id="btn-predict"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-8 py-3.5 rounded-xl text-sm font-bold text-white bg-brand-teal hover:bg-brand-dark transition-all duration-200 shadow-sm hover:shadow hover:-translate-y-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                        <span id="btn-predict-text">Hitung Estimasi Harga</span>
                        <svg id="btn-spinner" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Result Card Container (Visible on successful prediction) -->
        <div id="result-container" class="hidden space-y-6 transition-all duration-300">
            <!-- Main Price Card -->
            <div class="bg-brand-surface rounded-2xl border-2 border-brand-teal/40 shadow-card p-6 sm:p-10 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-brand-border pb-4 gap-2">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-brand-teal">Hasil Estimasi Model</span>
                        <h3 class="text-2xl font-extrabold text-brand-dark" id="result-spec-title">RAM Specifications</h3>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 self-start sm:self-center">
                        Sukses Diestimasi
                    </span>
                </div>

                <!-- Primary Estimate Displays -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- P10 Lower Bound -->
                    <div class="p-5 rounded-xl bg-brand-bg border border-brand-border text-center">
                        <span class="block text-xs font-bold text-brand-muted uppercase tracking-wider">Perkiraan Bawah (P10)</span>
                        <span class="block text-2xl font-extrabold text-brand-dark mt-2" id="res-lo-usd">$0</span>
                        <span class="block text-xs font-semibold text-brand-muted mt-1" id="res-lo-idr">Rp 0</span>
                    </div>

                    <!-- Main Point Estimate -->
                    <div class="p-6 rounded-xl bg-brand-teal text-white text-center shadow-glow">
                        <span class="block text-xs font-bold text-brand-lightTeal uppercase tracking-wider">Estimasi Utama (Random Forest)</span>
                        <span class="block text-3xl sm:text-4xl font-extrabold mt-2" id="res-point-usd">$0</span>
                        <span class="block text-sm font-bold text-white/90 mt-1" id="res-point-idr">Rp 0</span>
                    </div>

                    <!-- P90 Upper Bound -->
                    <div class="p-5 rounded-xl bg-brand-bg border border-brand-border text-center">
                        <span class="block text-xs font-bold text-brand-muted uppercase tracking-wider">Perkiraan Atas (P90)</span>
                        <span class="block text-2xl font-extrabold text-brand-dark mt-2" id="res-hi-usd">$0</span>
                        <span class="block text-xs font-semibold text-brand-muted mt-1" id="res-hi-idr">Rp 0</span>
                    </div>
                </div>

                <!-- Dynamic Warning for High Capacity (>= 128GB) -->
                <div id="warning-server-capacity" class="hidden p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs flex items-start gap-3">
                    <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <div>
                        <strong class="font-bold">Peringatan Kapasitas Ekstrem:</strong>
                        Kapasitas ≥128 GB jarang di data latih (kit server). Estimasi di rentang ini memiliki variansi yang lebih tinggi.
                    </div>
                </div>

                <!-- Market Disclaimer Note -->
                <div class="p-4 rounded-xl bg-blue-50/70 border border-blue-200 text-blue-900 text-xs flex items-start gap-3">
                    <svg class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <p class="leading-relaxed">
                        <strong>Catatan Pasar:</strong> Ini adalah estimasi harga listing pasar Amerika Serikat (USD) pada Maret–April 2026. Nilai Rupiah dihitung berdasarkan kurs acuan tanpa memperhitungkan biaya bea cukai impor, pajak PPN/PPh, maupun margin laba toko retail lokal.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Dynamic Speed options per Generation
    const speedsByGen = {
        'DDR4': [2133, 2400, 2666, 3200],
        'DDR5': [4800, 5200, 5600, 6000, 6400, 7200, 8000]
    };

    const genSelect = document.getElementById('ram_generation');
    const speedSelect = document.getElementById('bus_speed_mhz');
    const formSelect = document.getElementById('form_factor');
    const eccCheckbox = document.getElementById('is_ecc');

    function updateSpeeds() {
        const gen = genSelect.value;
        const speeds = speedsByGen[gen] || [];
        speedSelect.innerHTML = '';
        speeds.forEach((s, idx) => {
            const opt = document.createElement('option');
            opt.value = s;
            opt.textContent = s + ' MHz';
            if ((gen === 'DDR4' && s === 3200) || (gen === 'DDR5' && s === 5600)) {
                opt.selected = true;
            }
            speedSelect.appendChild(opt);
        });
    }

    genSelect.addEventListener('change', updateSpeeds);

    formSelect.addEventListener('change', function () {
        if (this.value === 'Server (RDIMM)') {
            eccCheckbox.checked = true;
        } else {
            eccCheckbox.checked = false;
        }
    });

    document.getElementById('btn-reset').addEventListener('click', function () {
        document.getElementById('prediction-form').reset();
        updateSpeeds();
        document.getElementById('result-container').classList.add('hidden');
        document.getElementById('error-box').classList.add('hidden');
    });

    // Health Check on Page Load
    async function checkMLHealth() {
        const badge = document.getElementById('service-status-badge');
        try {
            const res = await fetch("{{ route('prediction.health') }}", {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (res.ok && data.status === 'healthy') {
                badge.className = "px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-300";
                badge.innerHTML = '<span class="inline-block w-2 h-2 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>ML Engine Online';
                badge.title = "FastAPI inference engine siap melayani prediksi";
            } else {
                badge.className = "px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-300 cursor-pointer";
                badge.innerHTML = '<span class="inline-block w-2 h-2 rounded-full bg-amber-500 mr-1.5"></span>ML Engine Degraded (Klik Cek Ulang)';
                badge.title = data.message || "Model belum siap atau terjadi konflik port";
                badge.onclick = () => { badge.textContent = "Memeriksa..."; checkMLHealth(); };
            }
        } catch (e) {
            badge.className = "px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-300 cursor-pointer";
            badge.innerHTML = '<span class="inline-block w-2 h-2 rounded-full bg-red-500 mr-1.5"></span>ML Engine Offline (Klik Cek Ulang)';
            badge.title = "Tidak dapat terhubung ke FastAPI di port 8000";
            badge.onclick = () => { badge.textContent = "Memeriksa..."; checkMLHealth(); };
        }
    }
    checkMLHealth();

    // Guard against duplicate submission
    let isSubmitting = false;

    // Prediction Trigger (Calls Laravel Backend API -> FastAPI)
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

        // Form values
        const gen = genSelect.value;
        const brand = document.getElementById('brand_group').value;
        const cond = document.getElementById('condition_group').value;
        const cap = parseFloat(document.getElementById('capacity_gb').value);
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

        // Loading state
        isSubmitting = true;
        btn.disabled = true;
        btnText.textContent = 'Memproses Inferensi...';
        spinner.classList.remove('hidden');
        errorBox.classList.add('hidden');

        // Setup 18s client timeout (greater than backend 15s to allow backend error response)
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 18000);

        try {
            // Forward request to Laravel backend proxy endpoint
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

            if (!response.ok || !data.success) {
                errorTitle.textContent = data.error || "Gagal Menghitung Prediksi";
                if (data.details && Array.isArray(data.details) && data.details.length > 0) {
                    errorMessage.innerHTML = `<ul class="list-disc list-inside mt-1 space-y-0.5">${data.details.map(d => `<li>${d}</li>`).join('')}</ul>`;
                } else {
                    errorMessage.textContent = data.message || "Terjadi kesalahan saat memproses estimasi.";
                }
                errorBox.classList.remove('hidden');
                resultContainer.classList.add('hidden');
                return;
            }

            // Render Results from Laravel's response
            document.getElementById('result-spec-title').textContent = `${brand} ${gen} ${cap}GB ${speed}MHz (${cond})`;
            document.getElementById('res-point-usd').textContent = data.formatted.predicted_usd;
            document.getElementById('res-point-idr').textContent = data.formatted.predicted_idr;

            document.getElementById('res-lo-usd').textContent = data.formatted.lower_usd;
            document.getElementById('res-lo-idr').textContent = data.formatted.lower_idr;

            document.getElementById('res-hi-usd').textContent = data.formatted.upper_usd;
            document.getElementById('res-hi-idr').textContent = data.formatted.upper_idr;

            if (data.flags && data.flags.high_capacity_warning) {
                document.getElementById('warning-server-capacity').classList.remove('hidden');
            } else {
                document.getElementById('warning-server-capacity').classList.add('hidden');
            }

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
        } finally {
            clearTimeout(timeoutId);
            isSubmitting = false;
            btn.disabled = false;
            btnText.textContent = 'Hitung Estimasi Harga';
            spinner.classList.add('hidden');
        }
    }

    document.getElementById('btn-predict').addEventListener('click', executePrediction);
    document.getElementById('prediction-form').addEventListener('submit', executePrediction);
</script>
@endpush
