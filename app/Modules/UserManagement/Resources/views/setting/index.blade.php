@extends('admin.main.app')

@section('content')
    <form action="{{ route('handle.user.setting.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="setting_id" value="{{ $data['record']->id ?? '' }}">

        {{-- Main System Settings Card --}}
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-bottom py-3">
                <h5 class="mb-1 fw-bold text-dark">Handle User Management Settings</h5>
                <small class="text-muted">Manage user registration and access settings</small>
            </div>

            <div class="card-body p-4">

                <div class="card">
                    <div class="card-body row p-4">
                        <div class="col-md-4">
                            <h6 class="fw-bold text-secondary">User Management</h6>
                            <small class="text-muted d-block mb-3">Manage user registration and access
                                settings.</small>
                        </div>

                        <div class="col-md-8">
                            {{-- Public Registration Toggle --}}
                            <div class="mb-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="publicRegistrationEnabled"
                                        name="features[public_registration_enabled]" value="1"
                                        {{ $data['record']->features['public_registration_enabled'] ?? false ? 'checked' : '' }}>

                                    <label class="form-check-label fw-semibold" for="publicRegistrationEnabled">
                                        Enable Public Registration
                                    </label>
                                </div>

                                <small class="text-muted">
                                    Allow users to register accounts from the public website.
                                </small>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark mb-2">User Approval Workflow</label>
                                <small class="text-muted d-block mb-3">Choose how new user registrations are
                                    processed and activated.</small>

                                <div class="d-flex flex-column gap-2">
                                    {{-- 1. Immediately Active --}}
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="features[approval_workflow]"
                                            id="workflowImmediate" value="immediate"
                                            {{ ($data['record']->features['approval_workflow'] ?? 'immediate') == 'immediate' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold text-dark" for="workflowImmediate">
                                            Immediately Active
                                        </label>
                                        <small class="text-muted d-block ps-1">Users can log in instantly after
                                            completing registration.</small>
                                    </div>

                                    {{-- 2. Needs Admin Approval --}}
                                    <div class="form-check mt-1">
                                        <input class="form-check-input" type="radio" name="features[approval_workflow]"
                                            id="workflowAdmin" value="admin_approval"
                                            {{ ($data['record']->features['approval_workflow'] ?? '') == 'admin_approval' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold text-dark" for="workflowAdmin">
                                            Needs Admin Approval
                                        </label>
                                        <small class="text-muted d-block ps-1">Accounts remain pending until an
                                            administrator manually approves them.</small>
                                    </div>

                                    {{-- 3. Needs Email Verification --}}
                                    <div class="form-check mt-1">
                                        <input class="form-check-input" type="radio" name="features[approval_workflow]"
                                            id="workflowEmail" value="email_verification"
                                            {{ ($data['record']->features['approval_workflow'] ?? '') == 'email_verification' ? 'checked' : '' }}>
                                        <label class="form-check-label fw-semibold text-dark" for="workflowEmail">
                                            Needs Email Verification
                                        </label>
                                        <small class="text-muted d-block ps-1">Users must click a verification link
                                            sent to their email before logging in.</small>
                                    </div>

                                </div>
                            </div>


                            <div class="mb-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="canUserLoginFromMultipleDevice"
                                        name="features[multi_device_login]" value="1"
                                        {{ $data['record']->features['multi_device_login'] ?? false ? 'checked' : '' }}>

                                    <label class="form-check-label fw-semibold" for="canUserLoginFromMultipleDevice">
                                        Allow Multiple Device Login
                                    </label>
                                </div>

                                <small class="text-muted">
                                    Allow users to login from multiple devices.
                                </small>
                            </div>

                            <div class="mb-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="canUserForgetPassword"
                                        name="features[forget_password]" value="1"
                                        {{ $data['record']->features['forget_password'] ?? false ? 'checked' : '' }}>

                                    <label class="form-check-label fw-semibold" for="canUserForgetPassword">
                                        Allow Forget Password
                                    </label>
                                </div>

                                <small class="text-muted">
                                    Allow users to forget their password.
                                </small>
                            </div>

                            {{-- Registration Limit --}}
                            <div class="mb-4">
                                <label class="form-label fw-semibold">
                                    Registration Limit
                                </label>

                                <input type="number" class="form-control" name="features[registration_limit]"
                                    value="{{ $data['record']->features['registration_limit'] ?? '' }}"
                                    placeholder="Enter maximum user limit">

                                <small class="text-muted">
                                    Maximum number of users allowed to register in the system.
                                </small>
                            </div>

                            {{-- Current User Count --}}
                            <div class="d-flex align-items-center justify-content-between p-3 border rounded-3 bg-light">
                                <div>
                                    <span class="fw-semibold text-dark">
                                        Current Registered Users
                                    </span>

                                    <small class="d-block text-muted">
                                        Total active registered users in the system
                                    </small>
                                </div>

                                <div class="fw-bold text-primary">
                                    {{ $data['record']['currentSysytemUsers'] ?? 0 }} /
                                    {{ $data['record']->features['registration_limit'] ?? '∞' }}
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- Role Management --}}
                    <div class="card">
                        <div class="card-body row p-4">
                            <div class="col-md-4 mb-3 mt-4">
                                <h6 class="fw-bold text-secondary">Role Management</h6>
                                <small class="text-muted d-block mb-3">Manage user roles</small>
                            </div>

                            <div class="col-md-8 mt-4">
                                {{-- Enable Multiple Super Admins --}}
                                <div class="mb-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="enableMultipleSuperAdmins"
                                            name="features[enable_multiple_super_admins]" value="1"
                                            {{ $data['record']->features['enable_multiple_super_admins'] ?? false ? 'checked' : '' }}>

                                        <label class="form-check-label fw-semibold" for="enableMultipleSuperAdmins">
                                            Enable Multiple Super Admins
                                        </label>
                                    </div>

                                    <small class="text-muted">
                                        Allow multiple users to have super admin privileges.
                                    </small>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                {{-- Footer Buttons --}}
                <div class="card-footer bg-light border-top p-3 d-flex justify-content-end gap-2">
                    <a href="{{ route('handle.user.setting.index') }}"
                        class="btn btn-outline-secondary px-4 rounded-3">Reset</a>
                    <button type="submit" class="amd-btn amd-btn-primary amd-btn-sm">Save Settings</button>
                </div>

            </div>
    </form>
@endsection
