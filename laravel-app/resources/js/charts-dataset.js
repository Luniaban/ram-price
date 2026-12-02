document.addEventListener('DOMContentLoaded', () => {
    const rawEl = document.getElementById('dataset-charts-json');
    if (!rawEl || !window.Chart) return;

    const datasetCharts = JSON.parse(rawEl.textContent || '{}');

    if (datasetCharts.capacity && document.getElementById('chartDataCap')) {
        new Chart(document.getElementById('chartDataCap').getContext('2d'), {
            type: 'bar',
            data: {
                labels: datasetCharts.capacity.labels,
                datasets: [
                    {
                        label: 'Jumlah Listing',
                        data: datasetCharts.capacity.counts,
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

    if (datasetCharts.generation && document.getElementById('chartDataGen')) {
        new Chart(document.getElementById('chartDataGen').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: datasetCharts.generation.labels,
                datasets: [
                    {
                        data: datasetCharts.generation.counts,
                        backgroundColor: ['#B9FF66', '#6B6C76'],
                        borderColor: '#FFFFFF',
                        borderWidth: 3,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '66%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { color: '#191A23', padding: 16, font: { weight: '600' } },
                    },
                },
            },
        });
    }
});