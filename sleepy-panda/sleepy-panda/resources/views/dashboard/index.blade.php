@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard-container">
    <!-- Top Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header">
                <h6 class="stat-label">Total Users</h6>
                <span class="stat-icon"><i class="bi bi-people-fill"></i></span>
            </div>
            <div class="stat-value">{{ number_format($totalUsers) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <h6 class="stat-label">Active Users</h6>
                <span class="stat-icon"><i class="bi bi-person-check-fill"></i></span>
            </div>
            <div class="stat-value">{{ number_format($activeUsers) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <h6 class="stat-label">Sleep Records</h6>
                <span class="stat-icon"><i class="bi bi-moon-stars-fill"></i></span>
            </div>
            <div class="stat-value">{{ number_format($totalSleepRecords) }}</div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <h6 class="stat-label">Avg Sleep Time</h6>
                <span class="stat-icon"><i class="bi bi-clock-fill"></i></span>
            </div>
            <div class="stat-value">{{ $avgSleepTime }}h</div>
        </div>
    </div>

    <!-- Main Dashboard Grid -->
    <div class="dashboard-grid">
        <!-- Left Column -->
        <div class="dashboard-column-left">
            <!-- Journal Daily Chart -->
            <div class="chart-card">
                <div class="chart-header">
                    <h5>Journal Daily</h5>
                    <div class="chart-controls">
                        <select class="chart-select" id="dailySelect">
                            <option>Daily</option>
                            <option>Weekly</option>
                            <option>Monthly</option>
                        </select>
                    </div>
                </div>
                <div class="chart-content">
                    <canvas id="journalDailyChart" height="250"></canvas>
                </div>
            </div>

            <!-- Journal Weekly Chart -->
            <div class="chart-card">
                <div class="chart-header">
                    <h5>Journal Weekly</h5>
                    <div class="chart-controls">
                        <select class="chart-select" id="weeklySelect">
                            <option>Daily</option>
                            <option>Weekly</option>
                            <option>Monthly</option>
                        </select>
                    </div>
                </div>
                <div class="chart-content">
                    <canvas id="journalWeeklyChart" height="250"></canvas>
                </div>
            </div>

            <!-- Journal Monthly Chart -->
            <div class="chart-card">
                <div class="chart-header">
                    <h5>Journal Monthly</h5>
                    <div class="chart-controls">
                        <select class="chart-select" id="monthlySelect">
                            <option>Daily</option>
                            <option>Weekly</option>
                            <option>Monthly</option>
                        </select>
                    </div>
                </div>
                <div class="chart-content">
                    <canvas id="journalMonthlyChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="dashboard-column-right">
            <!-- Insomnia Daily Report -->
            <div class="chart-card">
                <div class="chart-header">
                    <h5>Report Insomnia</h5>
                    <div class="chart-controls">
                        <select class="chart-select" id="insomniaDailySelect">
                            <option>Daily</option>
                            <option>Weekly</option>
                            <option>Monthly</option>
                        </select>
                    </div>
                </div>
                <div class="insomnia-stats">
                    <div class="insomnia-stat">
                        <div class="insomnia-value">{{ number_format($totalSleepRecords) }}</div>
                        <div class="insomnia-label">Count</div>
                    </div>
                    <div class="insomnia-stat">
                        <div class="insomnia-value">100</div>
                        <div class="insomnia-label">Avg</div>
                    </div>
                    <div class="insomnia-stat">
                        <div class="insomnia-value">30 Min</div>
                        <div class="insomnia-label">Alarm Insomnia Waktu</div>
                    </div>
                </div>
                <div class="chart-content">
                    <canvas id="insomniaDailyChart" height="200"></canvas>
                </div>
            </div>

            <!-- Insomnia Weekly Report -->
            <div class="chart-card">
                <div class="chart-header">
                    <h5>Report Insomnia</h5>
                    <div class="chart-controls">
                        <select class="chart-select" id="insomniaWeeklySelect">
                            <option>Daily</option>
                            <option>Weekly</option>
                            <option>Monthly</option>
                        </select>
                    </div>
                </div>
                <div class="insomnia-stats">
                    <div class="insomnia-stat">
                        <div class="insomnia-value">50</div>
                        <div class="insomnia-label">Count</div>
                    </div>
                    <div class="insomnia-stat">
                        <div class="insomnia-value">70</div>
                        <div class="insomnia-label">Avg</div>
                    </div>
                    <div class="insomnia-stat">
                        <div class="insomnia-value">40 Min</div>
                        <div class="insomnia-label">Alarm Insomnia Waktu</div>
                    </div>
                </div>
                <div class="chart-content">
                    <canvas id="insomniaWeeklyChart" height="200"></canvas>
                </div>
            </div>

            <!-- Insomnia Monthly Report -->
            <div class="chart-card">
                <div class="chart-header">
                    <h5>Report Insomnia</h5>
                    <div class="chart-controls">
                        <select class="chart-select" id="insomniaMonthlySelect">
                            <option>Daily</option>
                            <option>Weekly</option>
                            <option>Monthly</option>
                        </select>
                    </div>
                </div>
                <div class="insomnia-stats">
                    <div class="insomnia-stat">
                        <div class="insomnia-value">200</div>
                        <div class="insomnia-label">Count</div>
                    </div>
                    <div class="insomnia-stat">
                        <div class="insomnia-value">80</div>
                        <div class="insomnia-label">Avg</div>
                    </div>
                    <div class="insomnia-stat">
                        <div class="insomnia-value">35 Min</div>
                        <div class="insomnia-label">Alarm Insomnia Waktu</div>
                    </div>
                </div>
                <div class="chart-content">
                    <canvas id="insomniaMonthlyChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Database User Section -->
<div class="database-section">
    <div class="chart-card">
        <div class="chart-header">
            <h5>Database User</h5>
        </div>
        <div class="user-grid">
            <div class="user-stat">
                <span class="user-value">{{ number_format($totalUsers) }}</span>
                <span class="user-label">Users</span>
            </div>
            <div class="user-stat">
                <span class="user-value">{{ number_format($activeUsers) }}</span>
                <span class="user-label">Active</span>
            </div>
            <div class="user-stat">
                <span class="user-value">{{ number_format($insomniaUsers) }}</span>
                <span class="user-label">Inactive</span>
            </div>
            <div class="user-stat">
                <span class="user-value">500</span>
                <span class="user-label">Quota</span>
            </div>
        </div>
    </div>
</div>
</div>

<style>
    :root {
        --dark-bg: #0f172a;
        --card-bg: #1a2847;
        --border-color: #2d4a7c;
        --text-primary: #e0e7ff;
        --text-secondary: #a5b4fc;
        --accent-cyan: #4cc9f0;
        --accent-pink: #f72585;
        --accent-red: #ef4444;
    }

    .dashboard-container {
        background: linear-gradient(135deg, #0f172a 0%, #1a2847 100%);
        padding: 2rem;
        border-radius: 12px;
    }

    /* Statistics Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 1.5rem;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        border-color: var(--accent-cyan);
        transform: translateY(-2px);
    }

    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .stat-label {
        color: var(--text-secondary);
        font-size: 0.875rem;
        font-weight: 500;
        margin: 0;
    }

    .stat-icon {
        font-size: 1.5rem;
        color: var(--accent-cyan);
    }

    .stat-value {
        color: var(--text-primary);
        font-size: 1.75rem;
        font-weight: 700;
    }

    /* Dashboard Grid Layout */
    .dashboard-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .dashboard-column-left {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    .dashboard-column-right {
        display: flex;
        flex-direction: column;
        gap: 2rem;
    }

    /* Chart Card Styling */
    .chart-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 1.5rem;
        transition: all 0.3s ease;
    }

    .chart-card:hover {
        border-color: var(--accent-cyan);
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid var(--border-color);
    }

    .chart-header h5 {
        color: var(--text-primary);
        margin: 0;
        font-size: 1.125rem;
        font-weight: 600;
    }

    .chart-controls {
        display: flex;
        gap: 0.5rem;
    }

    .chart-select {
        background: var(--dark-bg);
        color: var(--text-secondary);
        border: 1px solid var(--border-color);
        border-radius: 6px;
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .chart-select:hover,
    .chart-select:focus {
        border-color: var(--accent-cyan);
        outline: none;
    }

    .chart-content {
        position: relative;
        height: 250px;
    }

    /* Insomnia Stats */
    .insomnia-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding: 1rem;
        background: var(--dark-bg);
        border-radius: 8px;
    }

    .insomnia-stat {
        text-align: center;
    }

    .insomnia-value {
        color: var(--accent-cyan);
        font-size: 1.5rem;
        font-weight: 700;
        margin-bottom: 0.25rem;
    }

    .insomnia-label {
        color: var(--text-secondary);
        font-size: 0.75rem;
        line-height: 1.2;
    }

    /* Database User Section */
    .database-section {
        margin-top: 2rem;
    }

    .user-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
        padding: 2rem;
        background: var(--dark-bg);
        border-radius: 8px;
    }

    .user-stat {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .user-value {
        color: var(--accent-cyan);
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .user-label {
        color: var(--text-secondary);
        font-size: 0.875rem;
    }

    /* Responsive Design */
    @media (max-width: 1200px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .user-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .user-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-container {
            padding: 1rem;
        }
    }
</style>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const chartConfig = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            },
            filler: {
                propagate: true
            }
        },
        scales: {
            x: {
                grid: {
                    color: 'rgba(76, 201, 240, 0.05)',
                    drawBorder: false
                },
                ticks: {
                    color: '#a5b4fc',
                    font: {
                        size: 12
                    }
                }
            },
            y: {
                grid: {
                    color: 'rgba(76, 201, 240, 0.05)',
                    drawBorder: false
                },
                ticks: {
                    color: '#a5b4fc',
                    font: {
                        size: 12
                    }
                },
                beginAtZero: true
            }
        }
    };

    // Journal Daily Chart
    const dailyCtx = document.getElementById('journalDailyChart');
    if (dailyCtx) {
        new Chart(dailyCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($dailyData['labels']) !!},
                datasets: [{
                    label: 'Sleep Hours',
                    data: {!! json_encode($dailyData['sleepData']) !!},
                    backgroundColor: 'rgba(76, 201, 240, 0.8)',
                    borderRadius: 6,
                    borderSkipped: false
                }, {
                    label: 'Wake Hours',
                    data: {!! json_encode($dailyData['wakeData']) !!},
                    backgroundColor: 'rgba(247, 37, 133, 0.8)',
                    borderRadius: 6,
                    borderSkipped: false
                }]
            },
            options: chartConfig
        });
    }

    // Journal Weekly Chart
    const weeklyCtx = document.getElementById('journalWeeklyChart');
    if (weeklyCtx) {
        new Chart(weeklyCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($weeklyData['labels']) !!},
                datasets: [{
                    label: 'Sleep Hours',
                    data: {!! json_encode($weeklyData['sleepData']) !!},
                    backgroundColor: 'rgba(76, 201, 240, 0.8)',
                    borderRadius: 6,
                    borderSkipped: false
                }, {
                    label: 'Wake Hours',
                    data: {!! json_encode($weeklyData['wakeData']) !!},
                    backgroundColor: 'rgba(247, 37, 133, 0.8)',
                    borderRadius: 6,
                    borderSkipped: false
                }]
            },
            options: chartConfig
        });
    }

    // Journal Monthly Chart
    const monthlyCtx = document.getElementById('journalMonthlyChart');
    if (monthlyCtx) {
        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($monthlyData['labels']) !!},
                datasets: [{
                    label: 'Sleep Hours',
                    data: {!! json_encode($monthlyData['sleepData']) !!},
                    backgroundColor: 'rgba(76, 201, 240, 0.8)',
                    borderRadius: 6,
                    borderSkipped: false
                }, {
                    label: 'Wake Hours',
                    data: {!! json_encode($monthlyData['wakeData']) !!},
                    backgroundColor: 'rgba(247, 37, 133, 0.8)',
                    borderRadius: 6,
                    borderSkipped: false
                }]
            },
            options: chartConfig
        });
    }

    // Insomnia Daily Chart
    const insomniaDailyCtx = document.getElementById('insomniaDailyChart');
    if (insomniaDailyCtx) {
        new Chart(insomniaDailyCtx, {
            type: 'line',
            data: {
                labels: {!! json_encode($insomniaDailyData['labels']) !!},
                datasets: [{
                    label: 'Insomnia Cases',
                    data: {!! json_encode($insomniaDailyData['data']) !!},
                    borderColor: 'rgba(76, 201, 240, 1)',
                    backgroundColor: 'rgba(76, 201, 240, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: 'rgba(76, 201, 240, 1)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                ...chartConfig,
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }

    // Insomnia Weekly Chart
    const insomniaWeeklyCtx = document.getElementById('insomniaWeeklyChart');
    if (insomniaWeeklyCtx) {
        new Chart(insomniaWeeklyCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($insomniaWeeklyData['labels']) !!},
                datasets: [{
                    label: 'Insomnia Cases',
                    data: {!! json_encode($insomniaWeeklyData['data']) !!},
                    backgroundColor: 'rgba(247, 37, 133, 0.8)',
                    borderRadius: 6,
                    borderSkipped: false
                }]
            },
            options: chartConfig
        });
    }

    // Insomnia Monthly Chart
    const insomniaMonthlyCtx = document.getElementById('insomniaMonthlyChart');
    if (insomniaMonthlyCtx) {
        new Chart(insomniaMonthlyCtx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($insomniaMonthlyData['labels']) !!},
                datasets: [{
                    label: 'Insomnia Cases',
                    data: {!! json_encode($insomniaMonthlyData['data']) !!},
                    backgroundColor: 'rgba(247, 37, 133, 0.8)',
                    borderRadius: 6,
                    borderSkipped: false
                }]
            },
            options: chartConfig
        });
    }

    // Chart select change handlers
    document.getElementById('dailySelect')?.addEventListener('change', function() {
        // Handle chart type change if needed
    });
</script>
@endpush

@endsection