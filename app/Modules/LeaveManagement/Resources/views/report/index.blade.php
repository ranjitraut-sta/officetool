@extends('admin.main.app')
@section('content')
    @php
        $summary = $data['report']['summary'];
        $period = $data['report']['period'];
        $monthNames = [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April', 5 => 'May', 6 => 'June',
            7 => 'July', 8 => 'August', 9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
        ];
    @endphp

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0">Monthly Leave Report</h5>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.print()">
                    <i class="fas fa-print me-1"></i> Print
                </button>
                <a href="{{ route('admin.leave.index') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-list me-1"></i> All Leaves
                </a>
            </div>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('admin.leave-report.index') }}" class="row g-2 mb-4">
                <div class="col-md-3">
                    <label class="form-label small">Year</label>
                    <input type="number" name="year" min="2000" max="2100" class="form-control"
                        value="{{ $data['selectedYear'] }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Month</label>
                    <select name="month" class="form-select" required>
                        @foreach ($monthNames as $number => $name)
                            <option value="{{ $number }}" {{ $data['selectedMonth'] === $number ? 'selected' : '' }}>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-1"></i> Generate</button>
                </div>
            </form>

            <p class="text-muted">
                Period: {{ \Carbon\Carbon::parse($period['from'])->format('d M, Y') }}
                - {{ \Carbon\Carbon::parse($period['to'])->format('d M, Y') }}
            </p>

            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-4">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="text-muted small">Total Requests</div>
                        <div class="fs-4 fw-bold">{{ $summary['total'] }}</div>
                    </div>
                </div>
                <div class="col-6 col-lg-4">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="text-muted small">Approved Days</div>
                        <div class="fs-4 fw-bold">{{ number_format($summary['approved_days'], 2) }}</div>
                    </div>
                </div>
                <div class="col-6 col-lg-4">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="text-muted small">Pending / Rejected / Cancelled</div>
                        <div class="fs-4 fw-bold">
                            {{ $summary['pending'] }} / {{ $summary['rejected'] }} / {{ $summary['cancelled'] }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-xl-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white"><h6 class="mb-0">By Leave Type</h6></div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Leave Type</th>
                                            <th class="text-end">Total</th>
                                            <th class="text-end">Approved Days</th>
                                            <th class="text-end">Pending</th>
                                            <th class="text-end">Rejected</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($data['report']['byLeaveType'] as $row)
                                            <tr>
                                                <td>{{ $row->leave_type_name }}</td>
                                                <td class="text-end">{{ $row->total_requests }}</td>
                                                <td class="text-end">{{ number_format((float) $row->approved_days, 2) }}</td>
                                                <td class="text-end">{{ $row->pending_count }}</td>
                                                <td class="text-end">{{ $row->rejected_count }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">No data for this period.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white"><h6 class="mb-0">By Employee</h6></div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-sm align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Employee</th>
                                            <th class="text-end">Total</th>
                                            <th class="text-end">Approved Days</th>
                                            <th class="text-end">Pending</th>
                                            <th class="text-end">Rejected</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($data['report']['byEmployee'] as $row)
                                            <tr>
                                                <td>
                                                    <div>{{ $row->user_name }}</div>
                                                    <small class="text-muted">{{ $row->user_email }}</small>
                                                </td>
                                                <td class="text-end">{{ $row->total_requests }}</td>
                                                <td class="text-end">{{ number_format((float) $row->approved_days, 2) }}</td>
                                                <td class="text-end">{{ $row->pending_count }}</td>
                                                <td class="text-end">{{ $row->rejected_count }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center text-muted py-4">No data for this period.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection