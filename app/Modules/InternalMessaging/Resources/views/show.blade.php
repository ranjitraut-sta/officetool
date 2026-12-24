@extends('admin.main.app')

@section('content')
@php
    $message = $data['message'];
    $currentUserId = auth()->id();

    $sender = $message->sender;
    $receiver = $message->receiver;

    $senderName = $sender->name ?? 'N/A';
    $receiverName = $receiver->name ?? 'N/A';

    $senderInitials = collect(explode(' ', trim($senderName)))->map(fn($p) => mb_substr($p, 0, 1))->take(2)->implode('');
    $isRootMine = (int) $message->sender_id === (int) $currentUserId;

    $replies = $message->replies ?? collect();
@endphp

<style>
    .chat-shell {
        border-radius: 14px;
        overflow: hidden;
        background: #f8f9fa;
    }
    .chat-header {
        background: #ffffff;
        border-bottom: 1px solid #e9ecef;
    }
    .chat-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.875rem;
        flex-shrink: 0;
    }
    .chat-thread {
        max-height: 58vh;
        overflow-y: auto;
        padding: 1.25rem;
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
    }
    .chat-row {
        display: flex;
        align-items: flex-end;
        gap: 0.6rem;
        max-width: 82%;
    }
    .chat-row.mine {
        align-self: flex-end;
        flex-direction: row-reverse;
    }
    .chat-row.theirs {
        align-self: flex-start;
    }
    .chat-bubble {
        border-radius: 14px;
        padding: 0.7rem 0.95rem;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        word-break: break-word;
        white-space: pre-line;
    }
    .chat-row.mine .chat-bubble {
        background: #0d6efd;
        color: #ffffff;
        border-bottom-right-radius: 4px;
    }
    .chat-row.theirs .chat-bubble {
        background: #ffffff;
        color: #212529;
        border: 1px solid #e9ecef;
        border-bottom-left-radius: 4px;
    }
    .chat-meta {
        font-size: 0.75rem;
        margin-bottom: 0.2rem;
    }
    .chat-composer {
        background: #ffffff;
        border-top: 1px solid #e9ecef;
        padding: 0.9rem 1.25rem;
    }
</style>

<div class="card border-0 shadow-sm chat-shell">
    {{-- Top Thread Header --}}
    <div class="card-header chat-header d-flex flex-wrap justify-content-between align-items-center gap-2 py-3 px-4">
        <div class="d-flex align-items-center gap-3">
            <div class="chat-avatar bg-primary-subtle text-primary">
                {{ strtoupper($senderInitials ?: 'M') }}
            </div>
            <div>
                <h5 class="mb-0 fw-semibold">{{ $message->subject ?: '(No Subject)' }}</h5>
                <div class="small text-muted">
                    <span>From: <strong>{{ $senderName }}</strong></span>
                    <span class="mx-1">&rarr;</span>
                    <span>To: <strong>{{ $receiverName }}</strong></span>
                    <span class="mx-2">&bull;</span>
                    <span>{{ optional($message->created_at)->format('d M, Y H:i') }}</span>
                </div>
            </div>
        </div>

        <a href="{{ route('messaging.inbox') }}" class="btn btn-outline-secondary btn-sm">
            Back to Inbox
        </a>
    </div>

    {{-- Conversation Stream --}}
    <div class="chat-thread" id="chatThread">
        {{-- Root Message --}}
        @php
            $rootInitials = collect(explode(' ', trim($senderName)))->map(fn($p) => mb_substr($p, 0, 1))->take(2)->implode('');
        @endphp
        <div class="chat-row {{ $isRootMine ? 'mine' : 'theirs' }}">
            <div class="chat-avatar {{ $isRootMine ? 'bg-primary text-white' : 'bg-secondary-subtle text-dark' }}" style="width:32px;height:32px;font-size:0.75rem;">
                {{ strtoupper($rootInitials ?: 'U') }}
            </div>
            <div>
                <div class="chat-meta {{ $isRootMine ? 'text-end text-muted' : 'text-muted' }}">
                    <strong>{{ $isRootMine ? 'You' : $senderName }}</strong>
                    &bull; {{ optional($message->created_at)->format('d M, Y H:i') }}
                </div>
                <div class="chat-bubble">
                    {{ $message->body }}
                </div>
            </div>
        </div>

        {{-- Replies --}}
        @forelse ($replies as $reply)
            @php
                $isMine = (int) $reply->sender_id === (int) $currentUserId;
                $replySenderName = $reply->sender->name ?? 'N/A';
                $replyInitials = collect(explode(' ', trim($replySenderName)))->map(fn($p) => mb_substr($p, 0, 1))->take(2)->implode('');
            @endphp
            <div class="chat-row {{ $isMine ? 'mine' : 'theirs' }}">
                <div class="chat-avatar {{ $isMine ? 'bg-primary text-white' : 'bg-secondary-subtle text-dark' }}" style="width:32px;height:32px;font-size:0.75rem;">
                    {{ strtoupper($replyInitials ?: 'U') }}
                </div>
                <div>
                    <div class="chat-meta {{ $isMine ? 'text-end text-muted' : 'text-muted' }}">
                        <strong>{{ $isMine ? 'You' : $replySenderName }}</strong>
                        &bull; {{ optional($reply->created_at)->format('d M, Y H:i') }}
                    </div>
                    <div class="chat-bubble">
                        {{ $reply->body }}
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center text-muted small py-2">
                No replies yet. Start the conversation below.
            </div>
        @endforelse
    </div>

    {{-- Bottom Reply Composer --}}
    <div class="chat-composer">
        @if ($errors->has('body'))
            <div class="alert alert-danger py-2 small mb-2">
                {{ $errors->first('body') }}
            </div>
        @endif

        <form method="POST" action="{{ route('messaging.reply', $message->id) }}" id="replyForm" onsubmit="return onReplySubmit(this)">
            @csrf
            <div class="d-flex align-items-end gap-2">
                <textarea
                    name="body"
                    id="replyBody"
                    class="form-control"
                    rows="2"
                    required
                    placeholder="Write a reply... (Ctrl/Cmd + Enter to send)"
                >{{ old('body') }}</textarea>
                <button type="submit" class="btn btn-primary px-4 text-nowrap" id="replySendBtn">
                    Send
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const thread = document.getElementById('chatThread');
        if (thread) {
            thread.scrollTop = thread.scrollHeight;
        }

        const textarea = document.getElementById('replyBody');
        const form = document.getElementById('replyForm');
        if (textarea && form) {
            textarea.addEventListener('keydown', function (e) {
                if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
                    e.preventDefault();
                    if (textarea.value.trim() !== '') {
                        form.requestSubmit();
                    }
                }
            });
        }
    });
</script>
@endsection
@push('scripts')
<script>
function onReplySubmit(form) {
    var btn = document.getElementById('replySendBtn');
    if (btn && form.checkValidity()) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Sending...';
        setTimeout(function() {
            btn.disabled = false;
            btn.innerHTML = 'Send';
        }, 5000);
    }
    return true;
}

document.addEventListener('DOMContentLoaded', function() {
    const messageId = {{ $data['message']->id }};
    const chatThread = document.getElementById('chatThread');
    const currentUserId = {{ auth()->id() }};
    let knownReplyIds = new Set({{ json_encode($data['message']->replies ? $data['message']->replies->pluck('id')->toArray() : []) }});

    setInterval(function() {
        fetch('/admin/messaging/api/' + messageId + '/poll')
            .then(res => res.json())
            .then(data => {
                if (data.replies) {
                    data.replies.forEach(function(reply) {
                        if (!knownReplyIds.has(reply.id)) {
                            knownReplyIds.add(reply.id);
                            const isMine = (reply.sender_id == currentUserId);
                            const initials = reply.sender.split(' ').map(w => w.charAt(0)).join('').substring(0, 2).toUpperCase();
                            const row = document.createElement('div');
                            row.className = 'chat-row ' + (isMine ? 'mine' : 'theirs');
                            row.innerHTML = '<div class="chat-avatar ' + (isMine ? 'bg-primary text-white' : 'bg-secondary-subtle text-dark') + '" style="width:32px;height:32px;font-size:0.75rem;">' + initials + '</div>' +
                                '<div><div class="chat-meta ' + (isMine ? 'text-end text-muted' : 'text-muted') + '"><strong>' + (isMine ? 'You' : reply.sender) + '</strong> &bull; ' + reply.date + '</div>' +
                                '<div class="chat-bubble">' + reply.body + '</div></div>';
                            if (chatThread) {
                                chatThread.appendChild(row);
                                chatThread.scrollTop = chatThread.scrollHeight;
                            }
                        }
                    });
                }
            })
            .catch(err => console.error('Poll failed:', err));
    }, 3000);
});
</script>
@endpush
