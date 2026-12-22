@extends('admin.main.app')
@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Select Employee – Leave Report</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.leave-report.users') }}" class="mb-4">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label small">Search (Name or Email)</label>
                        <input type="text" name="search" class="form-control"
                            placeholder="Search employees..." value="{{ $data['search'] ?? '' }}">
                    </div>
                    <div class="col-md-2 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-1"></i>
                        </button>
                        <a href="{{ route('admin.leave-report.users') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-sync-alt me-1"></i>
                        </a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Employee</th>
                            <th>Email</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data['users'] as $index => $user)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.leave-report.singleUser', $user->id) }}"
                                       class="btn btn-primary btn-sm">
                                        <i class="fas fa-calendar-check me-1"></i> View Report
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No employees found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
