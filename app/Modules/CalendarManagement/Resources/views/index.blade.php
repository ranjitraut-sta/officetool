@extends('admin.main.app')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0">Office Calendar Events</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('calendar.calendar') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-calendar me-1"></i> Calendar View
            </a>
            <a href="{{ route('calendar.create') }}" class="btn btn-success btn-sm">
                <i class="fas fa-plus me-1"></i> Add Event
            </a>
        </div>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('calendar.index') }}" class="row g-2 mb-4">
            <div class="col-md-3">
                <label class="form-label small">Event Type</label>
                <select name="event_type" class="form-select">
                    <option value="">All Types</option>
                    @foreach ($data['eventTypes'] as $key => $label)
                        <option value="{{ $key }}" {{ ($data['filters']['event_type'] ?? '') === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Search events"
                    value="{{ $data['filters']['search'] ?? '' }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i></button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Created By</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data['records'] as $event)
                        <tr>
                            <td>
                                <a href="{{ route('calendar.show', $event->id) }}">{{ $event->title }}</a>
                                @if ($event->description)
                                    <div class="small text-muted">{{ substr($event->description, 0, 60) }}...</div>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-{{ $event->event_type_color }}">
                                    {{ $event->event_type_label }}
                                </span>
                            </td>
                            <td>{{ $event->start_date->format('d M, Y') }}</td>
                            <td>{{ $event->end_date ? $event->end_date->format('d M, Y') : '—' }}</td>
                            <td>{{ $event->creator->name ?? 'N/A' }}</td>
                            <td class="text-end">
                                <a href="{{ route('calendar.edit', $event->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('calendar.destroy', $event->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this event?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No events found.</td>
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
