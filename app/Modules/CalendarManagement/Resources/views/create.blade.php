@extends('admin.main.app')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Create Office Event</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('calendar.store') }}" id="createEventForm" onsubmit="return onEventSubmit(this)">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Event Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" required
                        placeholder="e.g., Team Meeting">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Event Type <span class="text-danger">*</span></label>
                    <select name="event_type" class="form-select" required>
                        @foreach ($data['eventTypes'] as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Start Date <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control" required
                        value="{{ old('start_date', request('start_date')) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Start Time</label>
                    <input type="time" name="start_time" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">End Time</label>
                    <input type="time" name="end_time" class="form-control">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Color</label>
                    <input type="color" name="color" class="form-control form-control-color" value="#0d6efd">
                    <div class="form-text">Choose event color</div>
                </div>
                <div class="col-md-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_all_day" value="1" id="isAllDay">
                        <label class="form-check-label" for="isAllDay">All day event</label>
                    </div>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4"
                        placeholder="Event details..."></textarea>
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-success" id="eventSaveBtn">
                        <i class="fas fa-save me-1"></i> Save Event
                    </button>
                    <a href="{{ route('calendar.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
<script>
function onEventSubmit(form) {
    var btn = document.getElementById('eventSaveBtn');
    if (btn && form.checkValidity()) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';
        setTimeout(function() {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-save me-1"></i> Save Event';
        }, 5000);
    }
    return true;
}
</script>