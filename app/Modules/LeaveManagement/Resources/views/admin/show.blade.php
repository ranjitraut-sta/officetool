@extends('admin.main.app')
@section('content')
    @php $leave = $data['leave']; @endphp

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Leave Details</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.leave.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
                @if ($leave->status === 'pending')
                    @canAccess(['AdminLeaveController', 'approve'])
                        <form action="{{ route('admin.leave.approve', $leave->id) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="comment" value="">
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="fas fa-check me-1"></i> Approve
                            </button>
                        </form>
                    @endcanAccess

                    @canAccess(['AdminLeaveController', 'reject'])
                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                            data-bs-target="#rejectModal">
                            <i class="fas fa-times me-1"></i> Reject
                        </button>
                    @endcanAccess
                @endif
            </div>
        </div>

        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="border rounded-3 p-3 h-100">
                        <h6 class="text-uppercase text-muted small">Leave Information</h6>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Leave Type</span>
                            <span class="fw-semibold">{{ $leave->leaveType?->name }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Period</span>
                            <span class="fw-semibold">
                                {{ \Carbon\Carbon::parse($leave->start_date)->format('d M, Y') }}
                                @if ($leave->start_half_day || $leave->end_half_day)
                                    <span class="badge text-bg-light ms-1">Half Day</span>
                                @endif
                                -
                                {{ \Carbon\Carbon::parse($leave->end_date)->format('d M, Y') }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Total Days</span>
                            <span class="fw-semibold">{{ number_format((float) $leave->days, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2">
                            <span class="text-muted">Status</span>
                            <span class="badge bg-{{ $leave->status_color }}">{{ $leave->status_label }}</span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded-3 p-3 h-100">
                        <h6 class="text-uppercase text-muted small">Employee Information</h6>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Name</span>
                            <span class="fw-semibold">{{ $leave->user?->name ?? 'Unknown' }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Email</span>
                            <span class="fw-semibold">{{ $leave->user?->email ?? '-' }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Applied At</span>
                            <span class="fw-semibold">{{ $leave->created_at?->format('d M, Y h:i A') }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2">
                            <span class="text-muted">Reason</span>
                            <span class="fw-semibold">{{ $leave->reason ?: '-' }}</span>
                        </div>
                    </div>
                </div>

                @if ($leave->rejection_comment)
                    <div class="col-12">
                        <div class="border border-danger rounded-3 p-3 bg-danger-subtle">
                            <h6 class="text-uppercase text-danger small">Rejection Comment</h6>
                            <p class="mb-0">{{ $leave->rejection_comment }}</p>
                        </div>
                    </div>
                @endif

                <div class="col-12">
                    <div class="border rounded-3 p-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0 text-uppercase text-muted small">Attachments</h6>
                            <span class="badge text-bg-light">{{ $leave->attachments->count() }}</span>
                        </div>
                        @if ($leave->attachments->isEmpty())
                            <p class="text-muted mb-0">No attachments.</p>
                        @else
                            <div class="d-flex flex-wrap gap-2">
                                @foreach ($leave->attachments as $attachment)
                                    <a href="{{ \Storage::disk('public')->url($attachment->file_path) }}"
                                        class="btn btn-outline-secondary btn-sm" target="_blank">
                                        <i class="fas fa-paperclip me-1"></i>
                                        {{ $attachment->original_name }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-12">
                    <div class="border rounded-3 p-3">
                        <h6 class="text-uppercase text-muted small mb-3">History / Comments</h6>
                        <div class="vstack gap-3">
                            @foreach ($leave->comments as $comment)
                                <div class="border-start border-3 border-primary ps-3">
                                    <div class="d-flex justify-content-between flex-wrap gap-2">
                                        <span class="fw-semibold">{{ $comment->user?->name ?? 'System' }}</span>
                                        <small class="text-muted">{{ $comment->created_at?->format('d M, Y h:i A') }}</small>
                                    </div>
                                    <div>{{ $comment->comment }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($leave->status === 'pending')
        <div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('admin.leave.reject', $leave->id) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Reject Leave Request</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label" for="rejectComment">Rejection Reason <span class="text-danger">*</span></label>
                            <textarea name="comment" id="rejectComment" rows="3" class="form-control" required></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-danger">Reject</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection