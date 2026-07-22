<div class="chart-container-wrapper" style="position: relative; height: 320px; width: 100%;">
    <canvas id="kondisiRealtimeChart"></canvas>
</div>

<div class="row mt-4 text-center g-2">
    <div class="col-4">
        <div class="p-2 rounded" style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.15);">
            <div class="text-success small fw-600 mb-1">
                <span class="d-inline-block w-2 h-2 rounded-circle bg-success me-1"></span>Baik
            </div>
            <h4 class="mb-0 text-success fw-700" id="stat-baik">{{ $kondisiBaik }}</h4>
        </div>
    </div>
    <div class="col-4">
        <div class="p-2 rounded" style="background: rgba(245, 158, 11, 0.08); border: 1px solid rgba(245, 158, 11, 0.15);">
            <div class="text-warning small fw-600 mb-1">
                <span class="d-inline-block w-2 h-2 rounded-circle bg-warning me-1"></span>Rusak Ringan
            </div>
            <h4 class="mb-0 text-warning fw-700" id="stat-rusak-ringan">{{ $kondisiRusakRingan }}</h4>
        </div>
    </div>
    <div class="col-4">
        <div class="p-2 rounded" style="background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.15);">
            <div class="text-danger small fw-600 mb-1">
                <span class="d-inline-block w-2 h-2 rounded-circle bg-danger me-1"></span>Rusak Berat
            </div>
            <h4 class="mb-0 text-danger fw-700" id="stat-rusak-berat">{{ $kondisiRusakBerat }}</h4>
        </div>
    </div>
</div>

{{-- Load Chart.js from CDN --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('kondisiRealtimeChart').getContext('2d');
    
    // Gradient definitions
    const gradBaik = ctx.createLinearGradient(0, 0, 0, 300);
    gradBaik.addColorStop(0, 'rgba(16, 185, 129, 0.35)');
    gradBaik.addColorStop(1, 'rgba(16, 185, 129, 0)');

    const gradRingan = ctx.createLinearGradient(0, 0, 0, 300);
    gradRingan.addColorStop(0, 'rgba(245, 158, 11, 0.35)');
    gradRingan.addColorStop(1, 'rgba(245, 158, 11, 0)');

    const gradBerat = ctx.createLinearGradient(0, 0, 0, 300);
    gradBerat.addColorStop(0, 'rgba(239, 68, 68, 0.35)');
    gradBerat.addColorStop(1, 'rgba(239, 68, 68, 0)');

    const chartData = {
        labels: [new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' })],
        datasets: [
            {
                label: 'Kondisi Baik',
                data: [{{ $kondisiBaik }}],
                borderColor: '#10b981',
                backgroundColor: gradBaik,
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#10b981',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
            },
            {
                label: 'Rusak Ringan',
                data: [{{ $kondisiRusakRingan }}],
                borderColor: '#f59e0b',
                backgroundColor: gradRingan,
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#f59e0b',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
            },
            {
                label: 'Rusak Berat',
                data: [{{ $kondisiRusakBerat }}],
                borderColor: '#ef4444',
                backgroundColor: gradBerat,
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#ef4444',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
            }
        ]
    };

    const config = {
        type: 'line',
        data: chartData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                    padding: 12,
                    backgroundColor: '#0f172a',
                    titleColor: '#fff',
                    bodyColor: '#cbd5e1',
                    borderColor: 'rgba(255,255,255,0.1)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    usePointStyle: true,
                }
            },
            scales: {
                x: {
                    grid: {
                        color: 'rgba(241, 245, 249, 0.8)',
                    },
                    ticks: {
                        color: '#94a3b8',
                        font: {
                            family: 'Plus Jakarta Sans',
                            size: 11
                        }
                    }
                },
                y: {
                    grid: {
                        color: 'rgba(241, 245, 249, 0.8)',
                    },
                    ticks: {
                        color: '#94a3b8',
                        precision: 0,
                        font: {
                            family: 'Plus Jakarta Sans',
                            size: 11
                        }
                    },
                    suggestedMin: 0
                }
            },
            interaction: {
                mode: 'nearest',
                axis: 'x',
                intersect: false
            }
        }
    };

    const conditionsChart = new Chart(ctx, config);

    // Function to fetch real-time updates and shift chart data
    async function updateRealtimeStats() {
        try {
            const response = await fetch('{{ route('dashboard.stats') }}');
            if (!response.ok) throw new Error('Network error');
            const data = await response.json();

            // Update numerical elements
            document.getElementById('stat-baik').textContent = data.kondisiBaik;
            document.getElementById('stat-rusak-ringan').textContent = data.kondisiRusakRingan;
            document.getElementById('stat-rusak-berat').textContent = data.kondisiRusakBerat;

            // Push new data points
            const maxPoints = 8;
            if (chartData.labels.length >= maxPoints) {
                chartData.labels.shift();
                chartData.datasets[0].data.shift();
                chartData.datasets[1].data.shift();
                chartData.datasets[2].data.shift();
            }

            chartData.labels.push(data.timestamp);
            chartData.datasets[0].data.push(data.kondisiBaik);
            chartData.datasets[1].data.push(data.kondisiRusakRingan);
            chartData.datasets[2].data.push(data.kondisiRusakBerat);

            conditionsChart.update('none'); // Update without full layout animation to keep it smooth
        } catch (error) {
            console.error('Realtime chart fetch failed:', error);
        }
    }

    // Poll every 5 seconds
    setInterval(updateRealtimeStats, 5000);
});
</script>
