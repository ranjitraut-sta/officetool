@extends('admin.main.app')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0">All Tasks</h5>
        <a href="{{ route('task.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Create Task
        </a>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('task.all') }}" class="row g-2 mb-4">
            <div class="col-md-2">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach (['pending', 'in_progress', 'completed', 'cancelled'] as $status)
                        <option value="{{ $status }}" {{ ($data['filters']['status'] ?? '') === $status ? 'selected' : '' }}>
                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Priority</label>
                <select name="priority" class="form-select">
                    <option value="">All Priorities</option>
                    @foreach (['low', 'medium', 'high'] as $priority)
                        <option value="{{ $priority }}" {{ ($data['filters']['priority'] ?? '') === $priority ? 'selected' : '' }}>
                            {{ ucfirst($priority) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Assigned To</label>
                <select name="assigned_to" class="form-select">
                    <option value="">All Users</option>
                    @foreach ($data['users'] as $user)
                        <option value="{{ $user->id }}" {{ (string) ($data['filters']['assigned_to'] ?? '') === (string) $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Task title"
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
                         <th>Assigned By</th>
                        <th>Assigned To</th>
                        <th>Priority</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data['records'] as $task)
                        <tr>
                            <td>
                                <a href="{{ route('task.show', $task->id) }}">{{ $task->title }}</a>
                                @if ($task->isOverdue())
                                    <span class="badge bg-danger ms-1">Overdue</span>
                                @endif
                            </td>
                            <td>{{ $task->assigner->name ?? 'N/A' }}</td>
                            <td>{{ $task->assignee->name ?? 'N/A' }}</td>
                            <td><span class="badge bg-{{ $task->priority_color }}">{{ ucfirst($task->priority) }}</span></td>
                            <td>{{ $task->due_date ? $task->due_date->format('d M, Y') : '—' }}</td>
                            <td><span class="badge bg-{{ $task->status_color }}">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span></td>
                            <td class="text-end">
                                @if ($task->status === 'pending')
                                    <form action="{{ route('task.start', $task->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-info" title="Start">
                                            <i class="fas fa-play"></i>
                                        </button>
                                    </form>
                                @endif
                                @if ($task->status === 'in_progress')
                                    <form action="{{ route('task.complete', $task->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Complete">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                @endif
                                @if (in_array($task->status, ['pending', 'in_progress']))
                                    <form action="{{ route('task.cancel', $task->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Cancel this task?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Cancel">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('task.edit', $task->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No tasks found.</td>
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
