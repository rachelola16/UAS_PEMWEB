@extends('layouts.admin')

@section('title', 'Jurnal Daily')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1">Jurnal Daily</h4>
                <p class="text-secondary mb-0">Laporan harian tidur pengguna</p>
            </div>
            <div class="chart-filter">
                <a href="{{ route('journal.daily') }}" class="chart-filter-btn active">Daily</a>
                <a href="{{ route('journal.weekly') }}" class="chart-filter-btn">Weekly</a>
                <a href="{{ route('journal.monthly') }}" class="chart-filter-btn">Monthly</a>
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
                <span class="badge bg-primary">Daily</span>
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
            <div class="stat-label">Active Today</div>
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
            <div class="stat-label">Recorded Today</div>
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
            <div class="stat-value">100</div>
            <div class="stat-label">Average Sleep (min)</div>
            <div class="mt-3">
                <canvas id="miniChart3" height="60"></canvas>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Main Chart
    const ctx = document.getElementById('journalChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($data['labels']) !!},
            datasets: [{
                label: 'Users',
                data: {!! json_encode($data['users']) !!},
                borderColor: '#4cc9f0',
                backgroundColor: 'rgba(76, 201, 240, 0.1)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#4cc9f0',
                pointRadius: 6,
                pointHoverRadius: 8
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
            labels: ['', '', '', '', '', '', ''],
            datasets: [{
                data: [30, 45, 35, 50, 40, 60, 55],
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
            labels: ['', '', '', '', '', '', ''],
            datasets: [{
                data: [20, 35, 45, 30, 55, 45, 60],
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
            labels: ['', '', '', '', '', '', ''],
            datasets: [{
                data: [100, 120, 90, 130, 110, 140, 100],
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
