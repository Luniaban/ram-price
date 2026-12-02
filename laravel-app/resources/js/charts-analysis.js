document.addEventListener('DOMContentLoaded', () => {
    const rawEl = document.getElementById('analytics-data-json');
    if (!rawEl || !window.Chart) return;

    const analyticsData = JSON.parse(rawEl.textContent || '{}');

    // 1. Price Distribution
    if (analyticsData.price_tiers && document.getElementById('chartPriceDist')) {
        new Chart(document.getElementById('chartPriceDist').getContext('2d'), {
            type: 'bar',
            data: {
                labels: analyticsData.price_tiers.labels,
                datasets: [
                    {
                        label: 'Jumlah Listing',
                        data: analyticsData.price_tiers.counts,
                        backgroundColor: 'rgba(185, 255, 102, 0.9)',
                        borderColor: '#191A23',
                        borderWidth: 1,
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

    // 2. Median Price by Capacity
    if (analyticsData.capacity_medians && document.getElementById('chartCapacity')) {
        new Chart(document.getElementById('chartCapacity').getContext('2d'), {
            type: 'line',
            data: {
                labels: analyticsData.capacity_medians.labels,
                datasets: [
                    {
                        label: 'Median Harga (USD)',
                        data: analyticsData.capacity_medians.values,
                        borderColor: '#191A23',
                        backgroundColor: 'rgba(185, 255, 102, 0.35)',
                        borderWidth: 2.5,
                        pointBackgroundColor: '#191A23',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        fill: true,
                        tension: 0.35,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: { label: (ctx) => ` $${ctx.parsed.y.toFixed(2)}` },
                    },
                },
                scales: {
                    x: { grid: { display: false } },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#E5E5E5' },
                        ticks: { callback: (val) => '$' + val },
                    },
                },
            },
        });
    }

    // 3. DDR4 vs DDR5 by Condition
    if (analyticsData.generation_condition && document.getElementById('chartGenCond')) {
        new Chart(document.getElementById('chartGenCond').getContext('2d'), {
            type: 'bar',
            data: {
                labels: analyticsData.generation_condition.conditions,
                datasets: [
                    {
                        label: 'DDR4 (Median USD)',
                        data: analyticsData.generation_condition.ddr4,
                        backgroundColor: '#9CA3AF',
                        borderRadius: 6,
                    },
                    {
                        label: 'DDR5 (Median USD)',
                        data: analyticsData.generation_condition.ddr5,
                        backgroundColor: '#B9FF66',
                        borderRadius: 6,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { labels: { color: '#191A23', font: { weight: '600' } } },
                    tooltip: {
                        callbacks: { label: (ctx) => ` ${ctx.dataset.label}: $${ctx.parsed.y.toFixed(2)}` },
                    },
                },
                scales: {
                    x: { grid: { display: false } },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#E5E5E5' },
                        ticks: { callback: (val) => '$' + val },
                    },
                },
            },
        });
    }

    // 4. Top 10 Brands
    if (analyticsData.brand_medians && document.getElementById('chartBrand')) {
        new Chart(document.getElementById('chartBrand').getContext('2d'), {
            type: 'bar',
            data: {
                labels: analyticsData.brand_medians.labels,
                datasets: [
                    {
                        label: 'Median Harga (USD)',
                        data: analyticsData.brand_medians.values,
                        backgroundColor: 'rgba(25, 26, 35, 0.85)',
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
                        callbacks: { label: (ctx) => ` $${ctx.parsed.x.toFixed(2)}` },
                    },
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { color: '#E5E5E5' },
                        ticks: { callback: (val) => '$' + val },
                    },
                    y: { grid: { display: false } },
                },
            },
        });
    }

    // 5. Form Factor Distribution
    if (analyticsData.form_factor_medians && document.getElementById('chartFormFactor')) {
        new Chart(document.getElementById('chartFormFactor').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: analyticsData.form_factor_medians.labels,
                datasets: [
                    {
                        data: analyticsData.form_factor_medians.counts,
                        backgroundColor: ['#B9FF66', '#191A23', '#9CA3AF'],
                        borderColor: '#FFFFFF',
                        borderWidth: 3,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '64%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#191A23', padding: 14, font: { weight: '600' } },
                    },
                },
            },
        });
    }
});