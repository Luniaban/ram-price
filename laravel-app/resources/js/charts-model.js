document.addEventListener('DOMContentLoaded', () => {
    const rawEl = document.getElementById('model-eval-json');
    if (!rawEl || !window.Chart) return;

    const evalData = JSON.parse(rawEl.textContent || '{}');

    // 1. Actual vs Predicted Scatter
    const scatterRaw = evalData.scatterPoints || [];
    if (scatterRaw.length > 0 && document.getElementById('chartActualVsPred')) {
        const points = scatterRaw.map((p) => ({
            x: Number(p.x ?? p.actual ?? 0),
            y: Number(p.y ?? p.predicted ?? 0),
        }));
        const maxVal = Math.max(...points.map((p) => Math.max(p.x, p.y)), 500);
        const linePoints = [
            { x: 0, y: 0 },
            { x: maxVal, y: maxVal },
        ];

        new Chart(document.getElementById('chartActualVsPred').getContext('2d'), {
            type: 'scatter',
            data: {
                datasets: [
                    {
                        label: 'Sampel Uji (USD)',
                        data: points,
                        backgroundColor: 'rgba(185, 255, 102, 0.9)',
                        borderColor: '#191A23',
                        pointRadius: 3.5,
                    },
                    {
                        type: 'line',
                        label: 'Garis Ideal (y = x)',
                        data: linePoints,
                        borderColor: '#191A23',
                        borderWidth: 1.5,
                        borderDash: [5, 5],
                        pointRadius: 0,
                        fill: false,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { color: '#191A23', font: { weight: '600' } } },
                    tooltip: {
                        callbacks: {
                            label: (ctx) =>
                                ` Aktual: $${ctx.parsed.x.toFixed(2)} | Prediksi: $${ctx.parsed.y.toFixed(2)}`,
                        },
                    },
                },
                scales: {
                    x: {
                        title: {
                            display: true,
                            text: 'Harga Aktual (USD)',
                            color: '#191A23',
                            font: { size: 11, weight: '600' },
                        },
                        grid: { color: '#E5E5E5' },
                        ticks: { callback: (v) => '$' + v },
                    },
                    y: {
                        title: {
                            display: true,
                            text: 'Harga Prediksi (USD)',
                            color: '#191A23',
                            font: { size: 11, weight: '600' },
                        },
                        grid: { color: '#E5E5E5' },
                        ticks: { callback: (v) => '$' + v },
                    },
                },
            },
        });
    }

    // 2. Error Tiers Bar Chart
    const errorTiers = evalData.errorTiers || {};
    if (errorTiers.labels && document.getElementById('chartErrorDist')) {
        new Chart(document.getElementById('chartErrorDist').getContext('2d'), {
            type: 'bar',
            data: {
                labels: errorTiers.labels,
                datasets: [
                    {
                        label: 'Jumlah Sampel Uji',
                        data: errorTiers.counts,
                        backgroundColor: ['#B9FF66', '#191A23', '#6B6C76', '#F59E0B', '#EF4444'],
                        borderRadius: 6,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false } },
                    y: { beginAtZero: true, grid: { color: '#E5E5E5' } },
                },
            },
        });
    }

    // 3. Feature Importance Horizontal Bar
    const rawImpData = evalData.importances || [];
    const impList = Array.isArray(rawImpData)
        ? rawImpData
        : Object.entries(rawImpData).map(([feature, importance]) => ({ feature, importance }));

    if (impList.length > 0 && document.getElementById('chartImportance')) {
        const labelMap = {
            capacity_gb: 'Kapasitas Memori (GB)',
            num__capacity_gb: 'Kapasitas Memori (GB)',
            ram_generation: 'Generasi (DDR4 / DDR5)',
            cat__ram_generation_DDR4: 'Generasi: DDR4',
            cat__ram_generation_DDR5: 'Generasi: DDR5',
            condition_group: 'Kondisi Fisik Produk',
            cat__condition_group_Baru: 'Kondisi: Baru',
            cat__condition_group_Bekas: 'Kondisi: Bekas',
            cat__condition_group_Open_box: 'Kondisi: Open box',
            'cat__condition_group_Open box': 'Kondisi: Open box',
            bus_speed_mhz: 'Kecepatan Bus (MHz)',
            num__bus_speed_mhz: 'Kecepatan Bus (MHz)',
            brand_group: 'Merek Produsen',
            cat__brand_group_Lainnya: 'Merek: Lainnya',
            cat__brand_group_Crucial: 'Merek: Crucial',
            cat__brand_group_Generik: 'Merek: Generik',
            cat__brand_group_Samsung: 'Merek: Samsung',
            form_factor: 'Form Factor (Desktop/Laptop/Server)',
            'cat__form_factor_Server (RDIMM)': 'Form Factor: Server (RDIMM)',
            'cat__form_factor_Laptop (SODIMM)': 'Form Factor: Laptop (SODIMM)',
            'cat__form_factor_Desktop (UDIMM)': 'Form Factor: Desktop (UDIMM)',
            is_ecc: 'Dukungan ECC',
            num__is_ecc: 'Dukungan ECC',
            unit_type: 'Konfigurasi Unit (Single/Kit)',
        };

        const topImp = impList.slice(0, 12);
        const labels = topImp.map((item) => labelMap[item.feature] || item.feature);
        const values = topImp.map((item) => Number((item.importance * 100).toFixed(2)));

        new Chart(document.getElementById('chartImportance').getContext('2d'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Kontribusi Bobot (%)',
                        data: values,
                        backgroundColor: 'rgba(185, 255, 102, 0.9)',
                        borderColor: '#191A23',
                        borderWidth: 1,
                        borderRadius: 5,
                    },
                ],
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: { label: (ctx) => ` ${ctx.parsed.x}%` },
                    },
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { color: '#E5E5E5' },
                        ticks: { callback: (v) => v + '%' },
                    },
                    y: { grid: { display: false } },
                },
            },
        });
    }
});