import Chart from 'chart.js/auto';

// Inisialisasi Chart Real-time
export function initRealtimeChart(canvasId, label, color, unit) {
    const ctx = document.getElementById(canvasId).getContext('2d');

    // Gradient Warna untuk Area di bawah garis
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, color.replace(')', ', 0.5)').replace('rgb', 'rgba'));
    gradient.addColorStop(1, color.replace(')', ', 0.0)').replace('rgb', 'rgba'));

    // Data Awal
    const initialData = Array(20).fill(null);
    const initialLabels = Array(20).fill('');

    const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: initialLabels,
            datasets: [{
                label: label,
                data: initialData,
                borderColor: color,
                backgroundColor: gradient,
                borderWidth: 2,
                tension: 0.4, // Garis melengkung (smooth)
                fill: true,
                pointRadius: 0, // Hilangkan titik agar terlihat clean
                pointHoverRadius: 5,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 1000,
                easing: 'linear'
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(15, 15, 15, 0.9)',
                    titleColor: '#fff',
                    bodyColor: '#ef4444',
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1,
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y + ' ' + unit;
                        }
                    }
                }
            },
            scales: {
                x: {
                    display: false // Sembunyikan label X agar clean
                },
                y: {
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)'
                    },
                    ticks: {
                        color: 'rgba(255, 255, 255, 0.5)'
                    }
                }
            }
        }
    });

    return chart;
}

// Fungsi Simulasi Data Real-time (Nanti diganti dengan AJAX Fetch API)
export function startSimulation(chart, min, max) {
    setInterval(() => {
        // Hapus data lama
        chart.data.datasets[0].data.shift();
        
        // Generate nilai random (Simulasi Sensor)
        const newValue = (Math.random() * (max - min) + min).toFixed(2);
        chart.data.datasets[0].data.push(newValue);
        
        // Update Chart
        chart.update();
    }, 2000); // Update setiap 2 detik
}