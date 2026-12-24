@extends('admin.main.app')
@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
    /* Compact Styles */
    .bg-primary-soft {
        background-color: rgba(13, 110, 253, 0.1);
    }

    .bg-success-soft {
        background-color: rgba(25, 135, 84, 0.1);
    }

    .bg-danger-soft {
        background-color: rgba(220, 53, 69, 0.1);
    }

    .bg-warning-soft {
        background-color: rgba(255, 193, 7, 0.1);
    }

    .bg-info-soft {
        background-color: rgba(13, 202, 240, 0.1);
    }

    .bg-secondary-soft {
        background-color: rgba(108, 117, 125, 0.1);
    }

    .stat-card {
        border: none;
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0,0,0,0.1);
    }
    .stat-icon {
        width: 48px;
        height: 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 1.5rem;
    }
    .chart-container {
        position: relative;
        height: 300px;
    }
</style>

<div class="container-fluid py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h3 class="fw-bold text-dark mb-0">Office Dashboard</h3>
        <span class="text-muted small">{{ now()->format('l, M d, Y') }}</span>
    </div>

    {{-- Quick Stats Row --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6">
            <div class="card stat-card bg-white shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small text-uppercase fw-bold mb-1">Total Users</p>
                            <h5 class="fw-bold mb-0">{{ number_format($data['allStats']['userReport']['total_users']) }}</h5>
                        </div>
                        <div class="stat-icon bg-primary-soft text-primary">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card stat-card bg-white shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small text-uppercase fw-bold mb-1">Active Users</p>
                            <h5 class="fw-bold mb-0 text-success">{{ number_format($data['allStats']['userReport']['active_users']) }}</h5>
                        </div>
                        <div class="stat-icon bg-success-soft text-success">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card stat-card bg-white shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small text-uppercase fw-bold mb-1">Pending Leaves</p>
                            <h5 class="fw-bold mb-0 text-warning">{{ number_format($data['allStats']['leaveStats']['pending']) }}</h5>
                        </div>
                        <div class="stat-icon bg-warning-soft text-warning">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card stat-card bg-white shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small text-uppercase fw-bold mb-1">Pending Tasks</p>
                            <h5 class="fw-bold mb-0 text-info">{{ number_format($data['allStats']['taskStats']['pending']) }}</h5>
                        </div>
                        <div class="stat-icon bg-info-soft text-info">
                            <i class="fas fa-tasks"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card stat-card bg-white shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small text-uppercase fw-bold mb-1">Unread Messages</p>
                            <h5 class="fw-bold mb-0 text-danger">{{ number_format($data['allStats']['messageStats']['unread']) }}</h5>
                        </div>
                        <div class="stat-icon bg-danger-soft text-danger">
                            <i class="fas fa-envelope"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card stat-card bg-white shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted small text-uppercase fw-bold mb-1">Upcoming Events</p>
                            <h5 class="fw-bold mb-0 text-secondary">{{ number_format($data['allStats']['calendarStats']['upcoming']) }}</h5>
                        </div>
                        <div class="stat-icon bg-secondary-soft text-secondary">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts Row --}}
    <div class="row g-4">
        <div class="col-lg-6 col-12">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold text-dark">Leave Status Overview</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="chart-container">
                        <canvas id="leaveChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-12">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold text-dark">Task Status Overview</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="chart-container">
                        <canvas id="taskChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-12">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold text-dark">Message Activity</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="chart-container">
                        <canvas id="messageChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6 col-12">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold text-dark">Quick Actions</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <a href="{{ route('leave.index') }}" class="btn btn-outline-primary w-100 py-3">
                                <i class="fas fa-calendar-check me-2"></i> Manage Leaves
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('task.index') }}" class="btn btn-outline-info w-100 py-3">
                                <i class="fas fa-tasks me-2"></i> My Tasks
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('messaging.inbox') }}" class="btn btn-outline-danger w-100 py-3">
                                <i class="fas fa-envelope me-2"></i> Check Messages
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="{{ route('calendar.calendar') }}" class="btn btn-outline-secondary w-100 py-3">
                                <i class="fas fa-calendar-alt me-2"></i> View Calendar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Leave Status Chart
    const leaveCtx = document.getElementById('leaveChart').getContext('2d');
    new Chart(leaveCtx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'Approved', 'Rejected', 'Cancelled'],
            datasets: [{
                data: [
                    {{ $data['allStats']['leaveStats']['pending'] }},
                    {{ $data['allStats']['leaveStats']['approved'] }},
                    {{ $data['allStats']['leaveStats']['rejected'] }},
                    {{ $data['allStats']['leaveStats']['cancelled'] }}
                ],
                backgroundColor: ['#ffc107', '#28a745', '#dc3545', '#6c757d'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' },
                title: { display: false }
            }
        }
    });

    // Task Status Chart
    const taskCtx = document.getElementById('taskChart').getContext('2d');
    new Chart(taskCtx, {
        type: 'doughnut',
        data: {
            labels: ['Pending', 'In Progress', 'Completed', 'Cancelled'],
            datasets: [{
                data: [
                    {{ $data['allStats']['taskStats']['pending'] }},
                    {{ $data['allStats']['taskStats']['in_progress'] }},
                    {{ $data['allStats']['taskStats']['completed'] }},
                    {{ $data['allStats']['taskStats']['cancelled'] }}
                ],
                backgroundColor: ['#ffc107', '#007bff', '#28a745', '#6c757d'],
                borderWidth: 0,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' },
                title: { display: false }
            }
        }
    });

    // Message Activity Chart
    const msgCtx = document.getElementById('messageChart').getContext('2d');
    new Chart(msgCtx, {
        type: 'bar',
        data: {
            labels: ['Sent', 'Received', 'Unread'],
            datasets: [{
                label: 'Messages',
                data: [
                    {{ $data['allStats']['messageStats']['sent'] }},
                    {{ $data['allStats']['messageStats']['received'] }},
                    {{ $data['allStats']['messageStats']['unread'] }}
                ],
                backgroundColor: ['#007bff', '#28a745', '#dc3545'],
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                title: { display: false }
            },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });
</script>

@endsection
