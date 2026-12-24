@extends('admin.main.app')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Task Details</h5>
        <a href="{{ route('task.index') }}" class="btn btn-secondary btn-sm">Back</a>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small text-muted">Title</label>
                <p class="fw-bold">{{ $data['task']->title }}</p>
            </div>
            <div class="col-md-6">
                <label class="form-label small text-muted">Status</label>
                <p><span class="badge bg-{{ $data['task']->status_color }}">{{ ucfirst(str_replace('_', ' ', $data['task']->status)) }}</span></p>
            </div>
            <div class="col-md-6">
                <label class="form-label small text-muted">Assigned To</label>
                <p>{{ $data['task']->assignee->name ?? 'N/A' }}</p>
            </div>
            <div class="col-md-6">
                <label class="form-label small text-muted">Assigned By</label>
                <p>{{ $data['task']->assigner->name ?? 'N/A' }}</p>
            </div>
            <div class="col-md-6">
                <label class="form-label small text-muted">Priority</label>
                <p><span class="badge bg-{{ $data['task']->priority_color }}">{{ ucfirst($data['task']->priority) }}</span></p>
            </div>
            <div class="col-md-6">
                <label class="form-label small text-muted">Due Date</label>
                <p>{{ $data['task']->due_date ? $data['task']->due_date->format('d M, Y') : 'No due date' }}</p>
            </div>
            <div class="col-md-12">
                <label class="form-label small text-muted">Description</label>
                <p>{{ $data['task']->description ?? 'No description' }}</p>
            </div>
            <div class="col-md-12">
                @if ($data['task']->status === 'pending')
                    <form action="{{ route('task.start', $data['task']->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-info">Start Task</button>
                    </form>
                @endif
                @if ($data['task']->status === 'in_progress')
                    <form action="{{ route('task.complete', $data['task']->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success">Complete Task</button>
                    </form>
                @endif
                @if (in_array($data['task']->status, ['pending', 'in_progress']))
                    <form action="{{ route('task.cancel', $data['task']->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Cancel this task?');">
                        @csrf
                        <button type="submit" class="btn btn-danger">Cancel Task</button>
                    </form>
                @endif
                <a href="{{ route('task.edit', $data['task']->id) }}" class="btn btn-primary">Edit</a>
            </div>
        </div>
    </div>
</div>
@endsection
