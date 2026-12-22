@extends('admin.main.app')
@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0">All Leave Requests</h5>
            <a href="{{ route('admin.leave-report.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-chart-bar me-1"></i> Monthly Report
            </a>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('admin.leave.index') }}" class="row g-2 mb-4">
                <div class="col-md-2">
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
                <div class="col-md-2">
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
                <div class="col-md-2">
                    <label class="form-label small">Employee</label>
                    <select name="user_id" class="form-select">
                        <option value="">All Employees</option>
                        @foreach ($data['users'] as $user)
                            <option value="{{ $user->id }}" {{ (string) ($data['filters']['user_id'] ?? '') === (string) $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Reason or name"
                        value="{{ $data['filters']['search'] ?? '' }}">
                </div>
                <div class="col-md-1">
                    <label class="form-label small">From</label>
                    <input type="date" name="from_date" class="form-control"
                        value="{{ $data['filters']['from_date'] ?? '' }}">
                </div>
                <div class="col-md-1">
                    <label class="form-label small">To</label>
                    <input type="date" name="to_date" class="form-control"
                        value="{{ $data['filters']['to_date'] ?? '' }}">
                </div>
                <div class="col-md-2 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i></button>
                    <a href="{{ route('admin.leave.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Employee</th>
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
                                <td>
                                    <div>{{ $leave->user_name }}</div>
                                    <small class="text-muted">{{ $leave->user_email }}</small>
                                </td>
                                <td>{{ $leave->leave_type_name }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($leave->start_date)->format('d M, Y') }}
                                    @if ($leave->start_half_day || $leave->end_half_day)
                                        <span class="badge text-bg-light">Half</span>
                                    @endif
                                    -
                                    {{ \Carbon\Carbon::parse($leave->end_date)->format('d M, Y') }}
                                </td>
                                <td class="text-end">{{ number_format((float) $leave->days, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $leave->status_color }}">{{ $leave->status_label }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.leave.show', $leave->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    @if ($leave->status === 'pending')
                                        @canAccess(['AdminLeaveController', 'approve'])
                                            <button type="button" class="btn btn-sm btn-outline-success"
                                                data-bs-toggle="modal" data-bs-target="#leaveActionModal"
                                                data-action="approve"
                                                data-url="{{ route('admin.leave.approve', $leave->id) }}">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        @endcanAccess

                                        @canAccess(['AdminLeaveController', 'reject'])
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                data-bs-toggle="modal" data-bs-target="#leaveActionModal"
                                                data-action="reject"
                                                data-url="{{ route('admin.leave.reject', $leave->id) }}">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        @endcanAccess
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

    <div class="modal fade" id="leaveActionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="leaveActionForm" method="POST" action="">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="leaveActionTitle">Leave Action</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <label class="form-label" for="leaveActionComment">Comment</label>
                        <textarea name="comment" id="leaveActionComment" rows="3"
                            class="form-control"></textarea>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="leaveActionSubmit">Confirm</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modalEl = document.getElementById('leaveActionModal');
                const form = document.getElementById('leaveActionForm');
                const comment = document.getElementById('leaveActionComment');

                modalEl.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    if (!button) return;

                    const action = button.dataset.action;
                    form.action = button.dataset.url;
                    document.getElementById('leaveActionTitle').textContent = action === 'approve'
                        ? 'Approve Leave Request'
                        : 'Reject Leave Request';
                    document.getElementById('leaveActionSubmit').textContent = action === 'approve'
                        ? 'Approve'
                        : 'Reject';
                    comment.required = action === 'reject';
                    comment.value = '';
                });
            });
        </script>
    @endpush
@endsection