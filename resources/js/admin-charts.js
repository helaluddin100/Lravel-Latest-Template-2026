import Chart from 'chart.js/auto';

function chartColors() {
    const dark = document.documentElement.classList.contains('dark');

    return {
        grid: dark ? 'rgba(148, 163, 184, 0.12)' : 'rgba(148, 163, 184, 0.35)',
        ticks: dark ? '#94a3b8' : '#64748b',
    };
}

function initAdminCharts() {
    const revEl = document.getElementById('admin-chart-revenue');
    const ordEl = document.getElementById('admin-chart-orders');
    if (!revEl || !ordEl) {
        return;
    }

    const { grid, ticks } = chartColors();

    const months = ['May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan', 'Feb', 'Mar', 'Apr'];

    const revenueData = [12000, 15000, 14000, 18000, 21000, 24000, 22000, 26000, 29000, 32000, 35000, 88000];
    const ordersData = [2, 3, 2, 4, 3, 5, 4, 6, 5, 7, 8, 20];

    const revCtx = revEl.getContext('2d');
    const grad = revCtx.createLinearGradient(0, 0, 0, 280);
    grad.addColorStop(0, 'rgba(59, 130, 246, 0.45)');
    grad.addColorStop(1, 'rgba(59, 130, 246, 0)');

    new Chart(revEl, {
        type: 'line',
        data: {
            labels: months,
            datasets: [
                {
                    data: revenueData,
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: grad,
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2,
                    pointRadius: 0,
                    pointHoverRadius: 4,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            plugins: { legend: { display: false }, tooltip: { enabled: true } },
            scales: {
                x: {
                    grid: { color: grid },
                    ticks: { color: ticks, maxRotation: 0 },
                },
                y: {
                    grid: { color: grid },
                    ticks: {
                        color: ticks,
                        callback: (v) => `$${Number(v) / 1000}k`,
                    },
                },
            },
        },
    });

    new Chart(ordEl, {
        type: 'bar',
        data: {
            labels: months,
            datasets: [
                {
                    data: ordersData,
                    backgroundColor: 'rgb(34, 197, 94)',
                    borderRadius: 6,
                    borderSkipped: false,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { color: ticks, maxRotation: 0 },
                },
                y: {
                    grid: { color: grid },
                    ticks: { color: ticks, stepSize: 5 },
                },
            },
        },
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAdminCharts);
} else {
    initAdminCharts();
}
