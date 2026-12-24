@extends('admin.main.app')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Event Details</h5>
        <a href="{{ route('calendar.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small text-muted">Title</label>
                <p class="fw-bold">{{ $data['event']->title }}</p>
            </div>
            <div class="col-md-6">
                <label class="form-label small text-muted">Event Type</label>
                <p><span class="badge bg-{{ $data['event']->event_type_color }}">{{ $data['event']->event_type_label }}</span></p>
            </div>
            <div class="col-md-6">
                <label class="form-label small text-muted">Start Date</label>
                <p>{{ $data['event']->start_date->format('d M, Y') }}</p>
            </div>
            <div class="col-md-6">
                <label class="form-label small text-muted">End Date</label>
                <p>{{ $data['event']->end_date ? $data['event']->end_date->format('d M, Y') : 'N/A' }}</p>
            </div>
            <div class="col-md-6">
                <label class="form-label small text-muted">Start Time</label>
                <p>{{ $data['event']->start_time ? $data['event']->start_time->format('h:i A') : 'N/A' }}</p>
            </div>
            <div class="col-md-6">
                <label class="form-label small text-muted">End Time</label>
                <p>{{ $data['event']->end_time ? $data['event']->end_time->format('h:i A') : 'N/A' }}</p>
            </div>
            <div class="col-md-6">
                <label class="form-label small text-muted">All Day</label>
                <p>{{ $data['event']->is_all_day ? 'Yes' : 'No' }}</p>
            </div>
            <div class="col-md-6">
                <label class="form-label small text-muted">Created By</label>
                <p>{{ $data['event']->creator->name ?? 'N/A' }}</p>
            </div>
            <div class="col-md-12">
                <label class="form-label small text-muted">Description</label>
                <p>{{ $data['event']->description ?? 'No description' }}</p>
            </div>
            <div class="col-md-12">
                <a href="{{ route('calendar.edit', $data['event']->id) }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-edit me-1"></i> Edit
                </a>
                <form action="{{ route('calendar.destroy', $data['event']->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this event?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash me-1"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
