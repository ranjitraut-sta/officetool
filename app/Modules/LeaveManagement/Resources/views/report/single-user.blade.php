@extends('admin.main.app')
@section('content')
    @php
        $report = $data['report'];
        $user = $data['user'];
        $summary = $report['summary'];
        $monthNames = [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April', 5 => 'May', 6 => 'June',
            7 => 'July', 8 => 'August', 9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
        ];
        $fromDate = \Carbon\Carbon::parse($data['from']);
        $toDate = \Carbon\Carbon::parse($data['to']);
        $selectedMonth = (int) $fromDate->month;
        $selectedYear = (int) $fromDate->year;
    @endphp

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="mb-0">Leave Report – {{ $user->name }}</h5>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.leave-report.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Monthly Report
                </a>
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="window.print()">
                    <i class="fas fa-print me-1"></i> Print
                </button>
            </div>
        </div>

        <div class="card-body">
            <form method="GET"
                action="{{ route('admin.leave-report.singleUser', $user->id) }}"
                class="row g-2 mb-4 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small">Employee</label>
                    <input type="text" class="form-control" value="{{ $user->name }}" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">From Date</label>
                    <input type="date" name="from" class="form-control" value="{{ $data['from'] }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">To Date</label>
                    <input type="date" name="to" class="form-control" value="{{ $data['to'] }}">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search me-1"></i> Generate
                    </button>
                    <a href="{{ route('admin.leave-report.singleUser', $user->id) }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>

            <div class="mb-3 text-muted">
                Period: {{ $fromDate->format('d M, Y') }} - {{ $toDate->format('d M, Y') }}
                {{ $selectedMonth && $selectedYear ? ' · ' . $monthNames[$selectedMonth] . ' ' . $selectedYear : '' }}
            </div>

            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="text-muted small text-uppercase">Total Requests</div>
                        <div class="fs-5 fw-primary">{{ $summary['total_requests'] }}</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="text-muted small text-uppercase">Approved Days</div>
                        <div class="fs-5 fw-success">{{ number_format($summary['approved_days'], 2) }}</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="text-muted small text-uppercase">Pending / Approved / Rejected</div>
                        <div class="fs-5 fw-bold">
                            {{ $summary['pending_count'] }} / {{ $summary['approved_count'] }} / {{ $summary['rejected_count'] }}
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="border rounded-3 p-3 h-100">
                        <div class="text-muted small text-uppercase">Cancelled</div>
                        <div class="fs-5 fw-secondary">{{ $summary['cancelled_count'] }}</div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0">Leave Details</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 40px;">#</th>
                                    <th>Leave Type</th>
                                    <th>Dates</th>
                                    <th class="text-end" style="width: 80px;">Days</th>
                                    <th style="width: 120px;">Status</th>
                                    <th style="width: 140px;">Approved / Rejected By</th>
                                    <th style="width: 140px;">Attachment</th>
                                    <th class="text-end" style="width: 160px;">Comment / Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($report['details'] as $index => $leave)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div>{{ $leave->leaveType?->name }}</div>
                                            @if ($leave->start_half_day || $leave->end_half_day)
                                                <small class="text-muted">Half Day</small>
                                            @endif
                                        </td>
                                        <td>
                                            {{ \Carbon\Carbon::parse($leave->start_date)->format('d M, Y') }}
                                            -
                                            {{ \Carbon\Carbon::parse($leave->end_date)->format('d M, Y') }}
                                        </td>
                                        <td class="text-end">{{ number_format((float) $leave->days, 2) }}</td>
                                        <td>
                                            <span class="badge bg-{{ $leave->status_color }}">{{ $leave->status_label }}</span>
                                        </td>
                                        <td>
                                            @if ($leave->status === 'approved')
                                                <span class="text-success">{{ $leave->approver?->name ?? '–' }}</span>
                                                @if ($leave->approved_at)
                                                    <small class="text-muted d-block">{{ \Carbon\Carbon::parse($leave->approved_at)->format('d M, h:i A') }}</small>
                                                @endif
                                            @elseif ($leave->status === 'rejected')
                                                <span class="text-danger">{{ $leave->rejecter?->name ?? '–' }}</span>
                                                @if ($leave->rejected_at)
                                                    <small class="text-muted d-block">{{ \Carbon\Carbon::parse($leave->rejected_at)->format('d M, h:i A') }}</small>
                                                @endif
                                            @else
                                                <span class="text-muted">–</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($leave->attachments->isNotEmpty())
                                                @foreach ($leave->attachments as $attachment)
                                                    <a href="{{ \Storage::disk('public')->url($attachment->file_path) }}"
                                                       class="btn btn-outline-primary btn-sm" target="_blank">
                                                        <i class="fas fa-paperclip me-1"></i>
                                                        {{ \Illuminate\Support\Str::limit($attachment->original_name, 18) }}
                                                    </a><br>
                                                @endforeach
                                            @else
                                                <span class="text-muted small">–</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            @if ($leave->rejection_comment)
                                                <span class="badge text-bg-danger" title="{{ $leave->rejection_comment }}">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                                    {{ \Illuminate\Support\Str::limit($leave->rejection_comment, 20) }}
                                                </span>
                                            @elseif ($leave->comments->isNotEmpty())
                                                @foreach ($leave->comments as $comment)
                                                    <span class="badge text-bg-light" title="{{ $comment->comment }}">
                                                        {{ \Illuminate\Support\Str::limit($comment->comment, 20) }}
                                                    </span><br>
                                                @endforeach
                                            @else
                                                <span class="text-muted small">–</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted py-4">No leave requests found for this period.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection