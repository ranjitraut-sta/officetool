@extends('admin.main.app')
@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Compose Message</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('messaging.store') }}" id="composeForm" onsubmit="return onComposeSubmit(this)">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">To <span class="text-danger">*</span></label>
                    <select name="receiver_id" class="form-select" required>
                        <option value="">Select Recipient</option>
                        @foreach ($data['users'] as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Subject <span class="text-danger">*</span></label>
                    <input type="text" name="subject" class="form-control" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Message <span class="text-danger">*</span></label>
                    <textarea name="body" class="form-control" rows="6" required></textarea>
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary" id="composeSendBtn">Send Message</button>
                    <a href="{{ route('messaging.inbox') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
<script>
function onComposeSubmit(form) {
    var btn = document.getElementById('composeSendBtn');
    if (btn && form.checkValidity()) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Sending...';
        setTimeout(function() {
            btn.disabled = false;
            btn.innerHTML = 'Send Message';
        }, 5000);
    }
    return true;
}
</script>
