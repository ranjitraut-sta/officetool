@extends('admin.main.app')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">{{ isset($data['task']) ? 'Edit Task' : 'Create Task' }}</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ isset($data['task']) ? route('task.update', $data['task']->id) : route('task.store') }}">
            @csrf
            @if (isset($data['task']))
                @method('PUT')
            @endif
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control" required
                        value="{{ old('title', $data['task']->title ?? '') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Assign To <span class="text-danger">*</span></label>
                    <select name="assigned_to" class="form-select" required>
                        <option value="">Select User</option>
                        @foreach ($data['users'] as $user)
                            <option value="{{ $user->id }}"
                                {{ old('assigned_to', $data['task']->assigned_to ?? '') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Priority <span class="text-danger">*</span></label>
                    <select name="priority" class="form-select" required>
                        @foreach (['low', 'medium', 'high'] as $priority)
                            <option value="{{ $priority }}"
                                {{ old('priority', $data['task']->priority ?? 'medium') === $priority ? 'selected' : '' }}>
                                {{ ucfirst($priority) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Due Date</label>
                    <input type="date" name="due_date" class="form-control"
                        value="{{ old('due_date', isset($data['task']->due_date) ? $data['task']->due_date->format('Y-m-d') : '') }}">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="4">{{ old('description', $data['task']->description ?? '') }}</textarea>
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary">
                        {{ isset($data['task']) ? 'Update Task' : 'Create Task' }}
                    </button>
                    <a href="{{ route('task.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
