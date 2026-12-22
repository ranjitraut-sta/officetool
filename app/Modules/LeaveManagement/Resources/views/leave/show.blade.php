@extends('admin.main.app')
@section('content')
    @php $leave = $data['leave']; @endphp

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Leave Details</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('leave.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
                @if ($leave->status === 'pending')
                    <a href="{{ route('leave.edit', $leave->id) }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-edit me-1"></i> Edit
                    </a>
                    <form action="{{ route('leave.cancel', $leave->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Cancel this leave request?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-times me-1"></i> Cancel
                        </button>
                    </form>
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
                        <h6 class="text-uppercase text-muted small">Request Information</h6>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Applied By</span>
                            <span class="fw-semibold">{{ $leave->user?->name ?? 'Unknown' }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Applied At</span>
                            <span class="fw-semibold">{{ $leave->created_at?->format('d M, Y h:i A') }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Approved By</span>
                            <span class="fw-semibold">
                                {{ $leave->approver?->name ?? '-' }}
                                @if ($leave->approved_at)
                                    <small class="text-muted d-block">{{ $leave->approved_at->format('d M, Y h:i A') }}</small>
                                @endif
                            </span>
                        </div>
                        <div class="d-flex justify-content-between py-2">
                            <span class="text-muted">Rejected By</span>
                            <span class="fw-semibold">
                                {{ $leave->rejecter?->name ?? '-' }}
                                @if ($leave->rejected_at)
                                    <small class="text-muted d-block">{{ $leave->rejected_at->format('d M, Y h:i A') }}</small>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="border rounded-3 p-3">
                        <h6 class="text-uppercase text-muted small">Reason</h6>
                        <p class="mb-0">{{ $leave->reason ?: 'No reason provided.' }}</p>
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
@endsection