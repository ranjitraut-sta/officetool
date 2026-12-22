@extends('admin.main.app')
@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0">My Leave Requests</h5>
            <a href="{{ route('leave.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Apply Leave
            </a>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('leave.index') }}" class="row g-2 mb-4">
                <div class="col-md-3">
                    <label class="form-label small">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        @foreach (['pending', 'approved', 'rejected', 'cancelled'] as $status)
                            <option value="{{ $status }}" {{ ($data['filters']['status'] ?? '') === $status ? 'selected' : '' }}>
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Leave Type</label>
                    <select name="leave_type_id" class="form-select">
                        <option value="">All Types</option>
                        @foreach ($data['leaveTypes'] as $id => $name)
                            <option value="{{ $id }}" {{ (string) ($data['filters']['leave_type_id'] ?? '') === (string) $id ? 'selected' : '' }}>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Reason or employee"
                        value="{{ $data['filters']['search'] ?? '' }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">From Date</label>
                    <input type="date" name="from_date" class="form-control"
                        value="{{ $data['filters']['from_date'] ?? '' }}">
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i></button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">S.N.</th>
                            <th>Leave Type</th>
                            <th>Dates</th>
                            <th class="text-end">Days</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data['records'] as $leave)
                            <tr>
                                <td>{{ ($data['records']->currentPage() - 1) * $data['records']->perPage() + $loop->iteration }}</td>
                                <td>{{ $leave->leave_type_name }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($leave->start_date)->format('d M, Y') }}
                                    @if ($leave->start_half_day || $leave->end_half_day)
                                        <span class="badge text-bg-light ms-1">Half</span>
                                    @endif
                                    -
                                    {{ \Carbon\Carbon::parse($leave->end_date)->format('d M, Y') }}
                                </td>
                                <td class="text-end">{{ number_format((float) $leave->days, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $leave->status_color }}">{{ $leave->status_label }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('leave.show', $leave->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if ($leave->status === 'pending')
                                        <form action="{{ route('leave.cancel', $leave->id) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Cancel this leave request?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">No leave requests found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $data['records']->links() }}
            </div>
        </div>
    </div>
@endsection