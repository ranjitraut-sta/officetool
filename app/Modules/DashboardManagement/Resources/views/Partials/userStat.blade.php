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

    .icon-box {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 1.1rem;
    }

    .lh-1 {
        line-height: 1.2;
    }

    .font-10 {
        font-size: 10px;
    }

    .uppercase {
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    @media (max-width: 768px) {
        .border-end {
            border-right: none !important;
            border-bottom: 1px solid #eee !important;
        }
    }

    .rounded-4 {
        border-radius: 1rem !important;
    }

    .stats-hover {
        transition: all 0.3s ease;
    }

    .stats-hover:hover {
        background-color: #f8f9fa;
        cursor: pointer;
    }

    .border-end {
        border-color: #f1f1f1 !important;
    }

    @media (max-width: 768px) {
        .border-end {
            border-right: none !important;
            border-bottom: 1px solid #f1f1f1 !important;
        }
    }
</style>
<div class="container-fluid py-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h3 class="fw-bold text-dark mb-0">User Analytics</h3>
        <span class="text-muted small">{{ now()->format('M d, Y') }}</span>
    </div>
    <div class="row g-4 mb-5">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-0">
                    <div class="row g-0 text-center">

                        <div class="col-md-3 col-6 border-end px-4 py-2">
                            <div class="d-flex align-items-center">
                                <div class="icon-box bg-primary-soft text-primary me-3">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0 small uppercase fw-bold">Total Users</p>
                                    <h4 class="fw-bold mb-0 lh-1">
                                        {{ number_format($data['userReport']['total_users']) }}</h4>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-6 border-end px-4 py-2">
                            <div class="d-flex align-items-center">
                                <div class="icon-box bg-success-soft text-success me-3">
                                    <i class="fas fa-user-check"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0 small uppercase fw-bold">Active Users</p>
                                    <h4 class="fw-bold mb-0 lh-1 text-success">
                                        {{ number_format($data['userReport']['active_users']) }}</h4>
                                    <small
                                        class="text-muted font-10">{{ round(($data['userReport']['active_users'] / max($data['userReport']['total_users'], 1)) * 100) }}%</small>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-6 border-end px-4 py-2">
                            <div class="d-flex align-items-center">
                                <div class="icon-box bg-danger-soft text-danger me-3">
                                    <i class="fas fa-user-slash"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0 small uppercase fw-bold">Inactive Users</p>
                                    <h4 class="fw-bold mb-0 lh-1 text-danger">
                                        {{ number_format($data['userReport']['inactive_users']) }}</h4>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-6 px-4 py-2">
                            <div class="d-flex align-items-center">
                                <div class="icon-box bg-warning-soft text-warning me-3">
                                    <i class="fas fa-plus-circle"></i>
                                </div>
                                <div>
                                    <p class="text-muted mb-0 small uppercase fw-bold">New Users</p>
                                    <h4 class="fw-bold mb-0 lh-1 text-dark">
                                        {{ number_format($data['userReport']['new_registrations']['this_month']) }}</h4>
                                    <small class="text-success font-10">↑
                                        {{ $data['userReport']['monthly_growth']['current_month'] }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold text-dark">User Acquisition Trend</h5>
                </div>
                <div class="card-body px-4 pb-4">
                    <canvas id="monthlyGrowthChart" style="min-height: 300px;"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <h5 class="fw-bold text-dark">Role Breakdown</h5>
                </div>
                <div class="card-body px-4 pb-4 d-flex align-items-center">
                    <canvas id="roleBreakdownChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">




<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Monthly Growth Chart
    const monthlyGrowthCtx = document.getElementById('monthlyGrowthChart').getContext('2d');
    const monthlyGrowthChart = new Chart(monthlyGrowthCtx, {
        type: 'bar',
        data: {
            labels: ['Previous Month', 'Current Month'],
            datasets: [{
                label: 'New Users',
                data: [
                    {{ $data['userReport']['monthly_growth']['previous_month'] }},
                    {{ $data['userReport']['monthly_growth']['current_month'] }}
                ],
                backgroundColor: ['#6c757d', '#007bff']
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

    // Role Breakdown Chart
    const roleBreakdownCtx = document.getElementById('roleBreakdownChart').getContext('2d');
    const roleBreakdownChart = new Chart(roleBreakdownCtx, {
        type: 'pie',
        data: {
            labels: [
                @foreach ($data['userReport']['role_breakdown'] as $roleId => $count)
                    '{{ $roleId }}',
                @endforeach
            ],
            datasets: [{
                data: [
                    @foreach ($data['userReport']['role_breakdown'] as $count)
                        {{ $count }},
                    @endforeach
                ],
                backgroundColor: ['#007bff', '#28a745', '#dc3545', '#ffc107', '#17a2b8']
            }]
        },
        options: {
            responsive: true
        }
    });
</script>
