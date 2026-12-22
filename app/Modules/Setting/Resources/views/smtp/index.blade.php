@extends('admin.main.app')

@section('content')
    <div class="container-fluid">

        <div class="row justify-content-center">
            <div class="col-lg-12 col-12">

                <div class="card shadow-sm border-0">

                    <div class="card-header bg-white py-3">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                                <i class="fas fa-envelope text-primary fs-4"></i>
                            </div>

                            <div>
                                <h4 class="mb-0">SMTP Configuration</h4>
                                <small class="text-muted">
                                    Configure your email server settings.
                                </small>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('smtp.store') }}" method="POST">
                        @csrf

                        <input type="hidden" name="setting_id" value="{{ $data['record']->id ?? '' }}">

                        <div class="card-body">

                            <div class="row">

                                {{-- Mail Driver --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">Mail Driver</label>
                                    <input type="text" name="features[smtp][MAIL_MAILER]"
                                        class="form-control @error('features.smtp.MAIL_MAILER') is-invalid @enderror"
                                        value="{{ old('features.smtp.MAIL_MAILER', $data['record']->features['smtp']['MAIL_MAILER'] ?? env('MAIL_MAILER')) }}"
                                        placeholder="smtp">

                                    @error('features.smtp.MAIL_MAILER')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Host --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">SMTP Host</label>

                                    <input type="text" name="features[smtp][MAIL_HOST]"
                                        class="form-control @error('features.smtp.MAIL_HOST') is-invalid @enderror"
                                        value="{{ old('features.smtp.MAIL_HOST', $data['record']->features['smtp']['MAIL_HOST'] ?? env('MAIL_HOST')) }}"
                                        placeholder="mail.example.com">

                                    @error('features.smtp.MAIL_HOST')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Port --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">SMTP Port</label>

                                    <input type="number" name="features[smtp][MAIL_PORT]"
                                        class="form-control @error('features.smtp.MAIL_PORT') is-invalid @enderror"
                                        value="{{ old('features.smtp.MAIL_PORT', $data['record']->features['smtp']['MAIL_PORT'] ?? env('MAIL_PORT')) }}"
                                        placeholder="587">

                                    @error('features.smtp.MAIL_PORT')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Encryption --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">Encryption</label>

                                    <select name="features[smtp][MAIL_ENCRYPTION]"
                                        class="form-select @error('features.smtp.MAIL_ENCRYPTION') is-invalid @enderror">

                                        @php
                                            $encryption = old(
                                                'features.smtp.MAIL_ENCRYPTION',
                                                $data['record']->features['smtp']['MAIL_ENCRYPTION'] ??
                                                    env('MAIL_ENCRYPTION'),
                                            );
                                        @endphp

                                        <option value="">None</option>
                                        <option value="tls" {{ $encryption == 'tls' ? 'selected' : '' }}>TLS</option>
                                        <option value="ssl" {{ $encryption == 'ssl' ? 'selected' : '' }}>SSL</option>
                                    </select>

                                    @error('features.smtp.MAIL_ENCRYPTION')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Username --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">Username / Email</label>

                                    <input type="text" name="features[smtp][MAIL_USERNAME]"
                                        class="form-control @error('features.smtp.MAIL_USERNAME') is-invalid @enderror"
                                        value="{{ old('features.smtp.MAIL_USERNAME', $data['record']->features['smtp']['MAIL_USERNAME'] ?? env('MAIL_USERNAME')) }}"
                                        placeholder="example@domain.com">

                                    @error('features.smtp.MAIL_USERNAME')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Password --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">Password</label>

                                    <div class="input-group" id="show_hide_password">
                                        <input type="password" name="features[smtp][MAIL_PASSWORD]"
                                            class="form-control @error('features.smtp.MAIL_PASSWORD') is-invalid @enderror"
                                            value="{{ old('features.smtp.MAIL_PASSWORD', $data['record']->features['smtp']['MAIL_PASSWORD'] ?? env('MAIL_PASSWORD')) }}">

                                        <a href="javascript:void(0)" class="input-group-text bg-white">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>

                                    @error('features.smtp.MAIL_PASSWORD')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- From Address --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">From Address</label>

                                    <input type="email" name="features[smtp][MAIL_FROM_ADDRESS]"
                                        class="form-control @error('features.smtp.MAIL_FROM_ADDRESS') is-invalid @enderror"
                                        value="{{ old('features.smtp.MAIL_FROM_ADDRESS', $data['record']->features['smtp']['MAIL_FROM_ADDRESS'] ?? env('MAIL_FROM_ADDRESS')) }}">

                                    @error('features.smtp.MAIL_FROM_ADDRESS')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- From Name --}}
                                <div class="col-md-6 mb-4">
                                    <label class="form-label fw-semibold">From Name</label>

                                    <input type="text" name="features[smtp][MAIL_FROM_NAME]"
                                        class="form-control @error('features.smtp.MAIL_FROM_NAME') is-invalid @enderror"
                                        value="{{ old('features.smtp.MAIL_FROM_NAME', $data['record']->features['smtp']['MAIL_FROM_NAME'] ?? env('MAIL_FROM_NAME')) }}">

                                    @error('features.smtp.MAIL_FROM_NAME')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                            </div>

                        </div>

                        <div class="card-footer bg-light text-end">
                            <button type="submit" class="amd-btn amd-btn-primary amd-btn-sm px-4">
                                Submit
                            </button>
                        </div>

                    </form>

                </div>

            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const wrapper = document.getElementById('show_hide_password');
            const input = wrapper.querySelector('input');
            const toggle = wrapper.querySelector('a');
            const icon = toggle.querySelector('i');

            toggle.addEventListener('click', function(e) {
                e.preventDefault();

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.replace('fas fa-eye', 'fas fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.replace('fas fa-eye-slash', 'fas fa-eye');
                }
            });
        });
    </script>
@endsection
