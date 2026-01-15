@extends('layouts.admin')

@section('title', 'Jurnal Monthly')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1">Jurnal Monthly</h4>
                <p class="text-secondary mb-0">Laporan bulanan tidur pengguna</p>
            </div>
            <div class="chart-filter">
                <a href="{{ route('journal.daily') }}" class="chart-filter-btn">Daily</a>
                <a href="{{ route('journal.weekly') }}" class="chart-filter-btn">Weekly</a>
                <a href="{{ route('journal.monthly') }}" class="chart-filter-btn active">Monthly</a>
            </div>
        </div>
    </div>
</div>

<!-- Chart Section -->
<div class="row mb-4">
    <div class="col-12">
        <div class="chart-card">
            <div class="card-header">
                <h5 class="card-title">Jurnal Tidur Report</h5>
                <span class="badge bg-warning text-dark">Monthly</span>
            </div>
            <div style="height: 400px;">
                <canvas id="journalChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Statistics -->
<div class="row g-4">
    <div class="col-lg-4">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon blue">
                    <i class="bi bi-graph-up"></i>
                </div>
            </div>
            <div class="stat-value">Users</div>
            <div class="stat-label">Active This Month</div>
            <div class="mt-3">
                <canvas id="miniChart1" height="60"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon purple">
                    <i class="bi bi-moon"></i>
                </div>
            </div>
            <div class="stat-value">Sleeps</div>
            <div class="stat-label">Recorded This Month</div>
            <div class="mt-3">
                <canvas id="miniChart2" height="60"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon green">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
            <div class="stat-value">2000</div>
            <div class="stat-label">Average Sleep (min)</div>
            <div class="mt-3">
                <canvas id="miniChart3" height="60"></canvas>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Main Chart - Bar for Monthly
    const ctx = document.getElementById('journalChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($data['labels']) !!},
            datasets: [{
                label: 'Users',
                data: {!! json_encode($data['users']) !!},
                backgroundColor: 'rgba(247, 37, 133, 0.8)',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                x: {
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)'
                    },
                    ticks: {
                        color: '#a8b2d1'
                    }
                },
                y: {
                    grid: {
                        color: 'rgba(255, 255, 255, 0.05)'
                    },
                    ticks: {
                        color: '#a8b2d1'
                    }
                }
            }
        }
    });

    // Mini Charts
    const miniChartConfig = {
        type: 'line',
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { display: false },
                y: { display: false }
            },
            elements: {
                point: { radius: 0 }
            }
        }
    };

    new Chart(document.getElementById('miniChart1'), {
        ...miniChartConfig,
        data: {
            labels: ['', '', '', '', '', '', '', '', '', '', '', ''],
            datasets: [{
                data: [1000, 1200, 900, 1300, 1100, 1400, 1200, 1500, 1300, 1600, 1400, 1700],
                borderColor: '#4cc9f0',
                borderWidth: 2,
                fill: false,
                tension: 0.4
            }]
        }
    });

    new Chart(document.getElementById('miniChart2'), {
        ...miniChartConfig,
        data: {
            labels: ['', '', '', '', '', '', '', '', '', '', '', ''],
            datasets: [{
                data: [800, 1000, 1200, 900, 1100, 1300, 1000, 1200, 1400, 1100, 1300, 1500],
                borderColor: '#7209b7',
                borderWidth: 2,
                fill: false,
                tension: 0.4
            }]
        }
    });

    new Chart(document.getElementById('miniChart3'), {
        ...miniChartConfig,
        data: {
            labels: ['', '', '', '', '', '', '', '', '', '', '', ''],
            datasets: [{
                data: [1500, 1800, 1600, 2000, 1700, 2100, 1900, 2200, 2000, 2300, 2100, 2400],
                borderColor: '#00d26a',
                borderWidth: 2,
                fill: false,
                tension: 0.4
            }]
        }
    });
</script>
@endpush
@endsection
