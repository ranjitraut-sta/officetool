@extends('admin.main.app')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0">Inbox @if ($data['unreadCount'] > 0)<span class="badge bg-danger">{{ $data['unreadCount'] }}</span>@endif</h5>
        <a href="{{ route('messaging.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Compose
        </a>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('messaging.inbox') }}" class="row g-2 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Search messages"
                    value="{{ $data['filters']['search'] ?? '' }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <option value="unread" {{ ($data['filters']['status'] ?? '') === 'unread' ? 'selected' : '' }}>Unread</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i></button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>From</th>
                        <th>Subject</th>
                        <th>Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data['records'] as $msg)
                        <tr class="{{ $msg->isRead() ? '' : 'fw-bold' }}">
                            <td>{{ $msg->sender->name ?? 'N/A' }}</td>
                            <td>
                                <a href="{{ route('messaging.show', $msg->id) }}">{{ $msg->subject }}</a>
                                @if (! $msg->isRead())
                                    <span class="badge bg-danger ms-1">New</span>
                                @endif
                            </td>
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
                            <td colspan="4" class="text-center text-muted py-4">No messages found.</td>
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
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const tbody = document.querySelector('table tbody');
    let knownIds = new Set({{ json_encode($data['records'] ? $data['records']->pluck('id')->toArray() : []) }});
    let lastUnreadCount = {{ $data['unreadCount'] ?? 0 }};

    setInterval(function() {
        fetch('{{ route("messaging.poll.inbox") }}')
            .then(res => res.json())
            .then(data => {
                // Update unread badge
                const badge = document.querySelector('.card-header .badge.bg-danger');
                if (data.unread_count > 0) {
                    if (!badge) {
                        const h5 = document.querySelector('.card-header h5');
                        const span = document.createElement('span');
                        span.className = 'badge bg-danger';
                        span.textContent = data.unread_count;
                        h5.appendChild(span);
                    } else {
                        badge.textContent = data.unread_count;
                    }
                } else if (badge) {
                    badge.remove();
                }

                // Prepend new messages dynamically without reload
                if (data.messages && Array.isArray(data.messages)) {
                    data.messages.forEach(function(msg) {
                        if (!knownIds.has(msg.id)) {
                            knownIds.add(msg.id);
                            const tr = document.createElement('tr');
                            tr.className = 'fw-bold animate__animated animate__fadeInDown';
                            tr.innerHTML = '<td>' + msg.sender + '</td>' +
                                '<td><a href="' + msg.url + '">' + msg.subject + '</a> <span class="badge bg-danger ms-1">New</span></td>' +
                                '<td>' + msg.date + '</td>' +
                                '<td class="text-end"><a href="' + msg.url + '" class="btn btn-sm btn-outline-primary" title="View"><i class="fas fa-eye"></i></a></td>';
                            if (tbody) {
                                tbody.prepend(tr);
                            }
                        }
                    });
                }
                lastUnreadCount = data.unread_count;
            })
            .catch(err => console.error('Poll failed:', err));
    }, 3000);
});
</script>
@endpush
