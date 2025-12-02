@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-chart-line"></i> Activity Analytics</h2>
                <a href="{{ route('admin.logs.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Logs
                </a>
            </div>

            <!-- Time Period Filter -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.logs.analytics') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="period" class="form-label">Time Period</label>
                            <select name="period" id="period" class="form-select">
                                <option value="7" {{ request('period', '7') == '7' ? 'selected' : '' }}>Last 7 Days</option>
                                <option value="30" {{ request('period') == '30' ? 'selected' : '' }}>Last 30 Days</option>
                                <option value="90" {{ request('period') == '90' ? 'selected' : '' }}>Last 90 Days</option>
                                <option value="365" {{ request('period') == '365' ? 'selected' : '' }}>Last Year</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-sync"></i> Refresh
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Key Metrics -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-gradient-primary text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title">Total Activities</h6>
                                    <h3>{{ number_format($metrics['total_activities'] ?? 0) }}</h3>
                                    <small>Last {{ $period }} days</small>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-chart-bar fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-gradient-success text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title">Active Users</h6>
                                    <h3>{{ number_format($metrics['active_users'] ?? 0) }}</h3>
                                    <small>Unique users</small>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-users fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-gradient-info text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title">Daily Average</h6>
                                    <h3>{{ number_format($metrics['daily_average'] ?? 0) }}</h3>
                                    <small>Activities per day</small>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-calendar-alt fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-gradient-warning text-white">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="card-title">Error Rate</h6>
                                    <h3>{{ number_format($metrics['error_rate'] ?? 0, 1) }}%</h3>
                                    <small>Errors vs total</small>
                                </div>
                                <div class="align-self-center">
                                    <i class="fas fa-exclamation-triangle fa-2x opacity-75"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Activity Trends Chart -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Activity Trends (Last {{ $period }} days)</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="activityTrendsChart" height="100"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Activity Types Distribution -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Activity Types</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="activityTypesChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <!-- Severity Distribution -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Severity Distribution</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="severityChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Top Users -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Most Active Users</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>User</th>
                                            <th class="text-end">Activities</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($analytics['top_users'] ?? [] as $user)
                                        <tr>
                                            <td>
                                                <strong>{{ $user->name }}</strong><br>
                                                <small class="text-muted">{{ $user->email }}</small>
                                            </td>
                                            <td class="text-end">
                                                <span class="badge bg-primary">{{ $user->activity_count }}</span>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="2" class="text-center text-muted">No data available</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Critical Events -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Recent Critical Events</h5>
                        </div>
                        <div class="card-body">
                            <div class="timeline">
                                @forelse($analytics['critical_events'] ?? [] as $event)
                                <div class="timeline-item mb-3">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            @if($event->severity == 'critical')
                                                <i class="fas fa-exclamation-circle text-danger"></i>
                                            @elseif($event->severity == 'error')
                                                <i class="fas fa-times-circle text-warning"></i>
                                            @else
                                                <i class="fas fa-info-circle text-info"></i>
                                            @endif
                                        </div>
                                        <div class="flex-grow-1 ms-2">
                                            <div class="small text-muted">{{ $event->created_at->diffForHumans() }}</div>
                                            <div class="fw-bold">{{ $event->description }}</div>
                                            @if($event->user)
                                                <div class="small text-muted">by {{ $event->user->name }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @empty
                                <div class="text-center text-muted">
                                    <i class="fas fa-check-circle fa-2x mb-2"></i><br>
                                    No critical events
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hourly Activity Heatmap -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Hourly Activity Heatmap</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="hourlyHeatmapChart" height="60"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Activity Trends Chart
const trendsCtx = document.getElementById('activityTrendsChart').getContext('2d');
new Chart(trendsCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode($analytics['daily_trends']['labels'] ?? []) !!},
        datasets: [{
            label: 'Activities',
            data: {!! json_encode($analytics['daily_trends']['data'] ?? []) !!},
            borderColor: 'rgb(75, 192, 192)',
            backgroundColor: 'rgba(75, 192, 192, 0.1)',
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});

// Activity Types Chart
const typesCtx = document.getElementById('activityTypesChart').getContext('2d');
new Chart(typesCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode($analytics['activity_types']['labels'] ?? []) !!},
        datasets: [{
            data: {!! json_encode($analytics['activity_types']['data'] ?? []) !!},
            backgroundColor: [
                '#FF6384',
                '#36A2EB',
                '#FFCE56',
                '#4BC0C0',
                '#9966FF',
                '#FF9F40',
                '#FF6384',
                '#C9CBCF'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Severity Chart
const severityCtx = document.getElementById('severityChart').getContext('2d');
new Chart(severityCtx, {
    type: 'pie',
    data: {
        labels: {!! json_encode($analytics['severity']['labels'] ?? []) !!},
        datasets: [{
            data: {!! json_encode($analytics['severity']['data'] ?? []) !!},
            backgroundColor: [
                '#28a745', // info - green
                '#ffc107', // warning - yellow
                '#dc3545', // error - red
                '#343a40'  // critical - dark
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Hourly Heatmap Chart
const heatmapCtx = document.getElementById('hourlyHeatmapChart').getContext('2d');
new Chart(heatmapCtx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($analytics['hourly_activity']['labels'] ?? []) !!},
        datasets: [{
            label: 'Activities by Hour',
            data: {!! json_encode($analytics['hourly_activity']['data'] ?? []) !!},
            backgroundColor: function(context) {
                const value = context.parsed.y;
                const max = Math.max(...{!! json_encode($analytics['hourly_activity']['data'] ?? []) !!});
                const alpha = value / max;
                return `rgba(54, 162, 235, ${alpha})`;
            }
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true
            },
            x: {
                title: {
                    display: true,
                    text: 'Hour of Day'
                }
            }
        }
    }
});
</script>

<style>
.bg-gradient-primary {
    background: linear-gradient(45deg, #007bff, #0056b3);
}
.bg-gradient-success {
    background: linear-gradient(45deg, #28a745, #1e7e34);
}
.bg-gradient-info {
    background: linear-gradient(45deg, #17a2b8, #117a8b);
}
.bg-gradient-warning {
    background: linear-gradient(45deg, #ffc107, #d39e00);
}
.opacity-75 {
    opacity: 0.75;
}
.timeline-item {
    border-left: 2px solid #e9ecef;
    padding-left: 15px;
}
</style>
@endsection