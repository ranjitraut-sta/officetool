@extends('admin.main.app')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0">Sent Messages</h5>
        <a href="{{ route('messaging.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Compose
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>To</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data['records'] as $msg)
                        <tr>
                            <td>{{ $msg->receiver->name ?? 'N/A' }}</td>
                            <td><a href="{{ route('messaging.show', $msg->id) }}">{{ $msg->subject }}</a></td>
                            <td>{{ $msg->created_at->format('d M, Y H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('messaging.show', $msg->id) }}" class="btn btn-sm btn-outline-primary" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('messaging.destroy', $msg->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this message?');">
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
                            <td colspan="4" class="text-center text-muted py-4">No sent messages found.</td>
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
