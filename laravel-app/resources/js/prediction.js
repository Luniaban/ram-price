document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('prediction-form');
    if (!form) return;

    const healthUrl = form.dataset.healthUrl;
    const predictUrl = form.dataset.predictUrl;
    const csrfToken = form.dataset.csrf;

    const speedsByGen = {
        DDR4: [2133, 2400, 2666, 3200],
        DDR5: [4800, 5200, 5600, 6000, 6400, 7200, 8000],
    };

    const genInput = document.getElementById('ram_generation');
    const capInput = document.getElementById('capacity_gb');
    const capExtraSelect = document.getElementById('capacity_extra');
    const speedSelect = document.getElementById('bus_speed_mhz');
    const brandSelect = document.getElementById('brand_group');
    const condSelect = document.getElementById('condition_group');
    const formSelect = document.getElementById('form_factor');
    const eccCheckbox = document.getElementById('is_ecc');

    let curveChart = null;
    let isSubmitting = false;

    function initCurveChart(loVal = 2150000, midVal = 2450000, hiVal = 2790000) {
        const canvas = document.getElementById('predictionCurveChart');
        if (!canvas || !window.Chart) return;

        const ctx = canvas.getContext('2d');
        const gradientStroke = ctx.createLinearGradient(0, 0, canvas.width || 400, 0);
        gradientStroke.addColorStop(0, '#B9FF66');
        gradientStroke.addColorStop(0.5, '#191A23');
        gradientStroke.addColorStop(1, '#9CA3AF');

        const dataPoints = [
            Math.round(loVal * 0.92),
            Math.round(loVal),
            Math.round((loVal + midVal) / 2),
            Math.round(midVal),
            Math.round((midVal + hiVal) / 2),
            Math.round(hiVal),
        ];

        if (curveChart) {
            curveChart.data.datasets[0].data = dataPoints;
            curveChart.update();
            return;
        }

        curveChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Min', 'P10', 'Kuantil 30%', 'Estimasi Utama', 'Kuantil 70%', 'P90'],
                datasets: [
                    {
                        label: 'Estimasi Harga (IDR)',
                        data: dataPoints,
                        borderColor: gradientStroke,
                        borderWidth: 3,
                        tension: 0.42,
                        fill: false,
                        pointRadius: [0, 3, 0, 6, 0, 3],
                        pointHoverRadius: 6,
                        pointBackgroundColor: ['#B9FF66', '#B9FF66', '#191A23', '#191A23', '#6B6C76', '#9CA3AF'],
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (context) => ' Rp ' + Number(context.parsed.y).toLocaleString('id-ID'),
                        },
                    },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 11 }, color: '#6B7280' },
                        title: {
                            display: true,
                            text: 'Distribusi Kuantil Pohon',
                            font: { size: 11, weight: '600' },
                            color: '#191A23',
                        },
                    },
                    y: {
                        grid: { color: '#E5E5E5' },
                        ticks: { display: false },
                        title: {
                            display: true,
                            text: 'Harga (IDR)',
                            font: { size: 11, weight: '600' },
                            color: '#191A23',
                        },
                    },
                },
            },
        });
    }

    function updateSpecBadge() {
        const badge = document.getElementById('result-spec-badge');
        if (badge) {
            badge.textContent = `${brandSelect.value} ${genInput.value} ${capInput.value}GB ${speedSelect.value}MHz`;
        }
    }

    function setGeneration(gen) {
        genInput.value = gen;
        document.querySelectorAll('.gen-pill').forEach((btn) => {
            const active = btn.dataset.gen === gen;
            btn.className = active
                ? 'gen-pill py-2.5 px-4 rounded-lg text-xs font-bold transition-all pill-active-gradient text-ink-900 border shadow-xs'
                : 'gen-pill py-2.5 px-4 rounded-lg text-xs font-semibold transition-all text-ink-500 hover:text-ink-900 border border-transparent';
        });

        const speeds = speedsByGen[gen] || [];
        speedSelect.innerHTML = '';
        speeds.forEach((s) => {
            const opt = document.createElement('option');
            opt.value = s;
            opt.textContent = `${s} MT/s (MHz)`;
            if ((gen === 'DDR4' && s === 3200) || (gen === 'DDR5' && s === 6000)) {
                opt.selected = true;
            }
            speedSelect.appendChild(opt);
        });
        updateSpecBadge();
    }

    function setCapacity(cap) {
        capInput.value = String(cap);
        if (capExtraSelect) capExtraSelect.value = String(cap);

        document.querySelectorAll('.cap-pill').forEach((btn) => {
            const active = btn.dataset.cap === String(cap);
            btn.className = active
                ? 'cap-pill py-2.5 px-3 rounded-xl text-xs font-bold pill-active-gradient text-ink-900 border shadow-xs transition-all'
                : 'cap-pill py-2.5 px-3 rounded-xl text-xs font-semibold bg-gray-100/80 text-ink-700 border border-gray-200/80 hover:border-gray-300 transition-all';
        });
        updateSpecBadge();
    }

    async function checkServiceHealth() {
        const badge = document.getElementById('service-status-badge');
        if (!badge || !healthUrl) return;

        try {
            const res = await fetch(healthUrl);
            const data = await res.json();
            if (res.ok && data.status === 'healthy') {
                badge.className =
                    'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-700 border border-emerald-200/80';
                badge.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> API Online`;
            } else {
                badge.className =
                    'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-amber-50 text-amber-700 border border-amber-200/80';
                badge.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> API Terdegradasi`;
            }
        } catch (e) {
            badge.className =
                'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-medium bg-red-50 text-red-700 border border-red-200/80';
            badge.innerHTML = `<span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> API Offline`;
        }
    }

    function parseNumericIdr(formattedStr, fallback) {
        if (!formattedStr) return fallback;
        const digits = String(formattedStr).replace(/[^\d]/g, '');
        return digits ? parseInt(digits, 10) : fallback;
    }

    async function executePrediction(e) {
        if (e) e.preventDefault();
        if (isSubmitting || !predictUrl) return;

        const btn = document.getElementById('btn-predict');
        const btnText = document.getElementById('btn-predict-text');
        const spinner = document.getElementById('btn-spinner');
        const errorBox = document.getElementById('error-box');
        const errorTitle = document.getElementById('error-title');
        const errorMessage = document.getElementById('error-message');

        const cap = parseFloat(capInput.value);
        const payload = {
            ram_generation: genInput.value,
            brand_group: brandSelect.value,
            condition_group: condSelect.value,
            capacity_gb: cap,
            bus_speed_mhz: parseFloat(speedSelect.value),
            unit_type: document.getElementById('unit_type').value,
            form_factor: formSelect.value,
            is_ecc: eccCheckbox.checked ? 1 : 0,
            kurs_idr: parseFloat(document.getElementById('kurs_idr').value) || 17900,
        };

        isSubmitting = true;
        btn.disabled = true;
        btnText.textContent = 'Menghitung...';
        spinner.classList.remove('hidden');
        errorBox.classList.add('hidden');

        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 18000);

        try {
            const response = await fetch(predictUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify(payload),
                signal: controller.signal,
            });

            clearTimeout(timeoutId);
            const data = await response.json();

            if (!response.ok || !data.success) {
                errorTitle.textContent = data.error || 'Gagal Menghitung Prediksi';
                if (data.details && Array.isArray(data.details) && data.details.length > 0) {
                    errorMessage.innerHTML = `<ul class="list-disc list-inside mt-1 space-y-0.5">${data.details
                        .map((d) => `<li>${d}</li>`)
                        .join('')}</ul>`;
                } else {
                    errorMessage.textContent = data.message || 'Terjadi kesalahan saat memproses estimasi.';
                }
                errorBox.classList.remove('hidden');
                return;
            }

            updateSpecBadge();
            document.getElementById('res-point-idr').textContent = data.formatted.predicted_idr;
            document.getElementById(
                'res-point-usd-pill'
            ).textContent = `Estimasi Pasar AS: ${data.formatted.predicted_usd} (Median Error 9.1%)`;

            document.getElementById('res-lo-idr').textContent = data.formatted.lower_idr;
            document.getElementById('res-lo-usd').textContent = data.formatted.lower_usd;
            document.getElementById('res-mid-idr').textContent = data.formatted.predicted_idr;
            document.getElementById('res-mid-usd').textContent = data.formatted.predicted_usd;
            document.getElementById('res-hi-idr').textContent = data.formatted.upper_idr;
            document.getElementById('res-hi-usd').textContent = data.formatted.upper_usd;

            const loNum = parseNumericIdr(data.formatted.lower_idr, 2150000);
            const midNum = parseNumericIdr(data.formatted.predicted_idr, 2450000);
            const hiNum = parseNumericIdr(data.formatted.upper_idr, 2790000);
            initCurveChart(loNum, midNum, hiNum);

            const isHighCap = (data.flags && data.flags.high_capacity_warning) || cap >= 128;
            document.getElementById('warning-server-capacity').classList.toggle('hidden', !isHighCap);
            document.getElementById('res-confidence-label').textContent = isHighCap
                ? 'Sedang (Segmen Enterprise)'
                : 'Tinggi (R² 89.7%)';
            document.getElementById('res-volatility-label').textContent = isHighCap
                ? 'Tinggi (Variansi Server)'
                : 'Normal (300 Estimators)';
        } catch (err) {
            clearTimeout(timeoutId);
            errorTitle.textContent =
                err.name === 'AbortError' ? 'Batas Waktu Tunggu Terlampaui' : 'Koneksi Bermasalah';
            errorMessage.textContent = 'Pastikan layanan Laravel (8001) dan FastAPI (8000) aktif.';
            errorBox.classList.remove('hidden');
        } finally {
            clearTimeout(timeoutId);
            isSubmitting = false;
            btn.disabled = false;
            btnText.textContent = 'Hitung Prediksi';
            spinner.classList.add('hidden');
        }
    }

    // Event Listeners
    document.querySelectorAll('.gen-pill').forEach((btn) => {
        btn.addEventListener('click', () => setGeneration(btn.dataset.gen));
    });

    document.querySelectorAll('.cap-pill').forEach((btn) => {
        btn.addEventListener('click', () => setCapacity(btn.dataset.cap));
    });

    if (capExtraSelect) {
        capExtraSelect.addEventListener('change', () => setCapacity(capExtraSelect.value));
    }

    speedSelect.addEventListener('change', updateSpecBadge);
    brandSelect.addEventListener('change', updateSpecBadge);

    const resetBtn = document.getElementById('btn-reset');
    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            form.reset();
            setGeneration('DDR5');
            setCapacity('32');
            document.getElementById('error-box').classList.add('hidden');
            document.getElementById('warning-server-capacity').classList.add('hidden');
        });
    }

    const predictBtn = document.getElementById('btn-predict');
    if (predictBtn) {
        predictBtn.addEventListener('click', executePrediction);
    }
    form.addEventListener('submit', executePrediction);

    // Init
    setGeneration('DDR5');
    setCapacity('32');
    initCurveChart();
    checkServiceHealth();
});