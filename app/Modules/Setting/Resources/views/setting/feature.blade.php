@extends('admin.main.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-12">

                <form action="{{ route('features.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="setting_id" value="{{ $data['setting']->id }}">

                    {{-- Main System Settings Card --}}
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="mb-1 fw-bold text-dark">System Settings</h5>
                            <small class="text-muted">Configure your core application configurations and
                                preferences.</small>
                        </div>

                        <div class="card-body p-4">

                            <hr class="text-muted opacity-25 my-4">

                            {{-- Section 2: Localization & Dates --}}
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <h6 class="fw-bold text-secondary">Localization & Dates</h6>
                                    <small class="text-muted d-block mb-3">Manage how dates and regional formats appear
                                        across the system.</small>
                                </div>

                                <div class="col-md-8">
                                    {{-- Radio Options (Inline & Clean) --}}
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">Choose Date Format System</label>
                                        <div class="row g-3">
                                            <div class="col-6">
                                                <label
                                                    class="d-flex align-items-center gap-3 p-3 border rounded-3 text-secondary @if (($data['setting']->features['ui']['date_format'] ?? '') == 'nepali') border-primary bg-light-subtle @endif"
                                                    style="cursor: pointer;">
                                                    <input type="radio" name="features[ui][date_format]" value="nepali"
                                                        class="form-check-input"
                                                        {{ ($data['setting']->features['ui']['date_format'] ?? '') == 'nepali' ? 'checked' : '' }}>
                                                    <div>
                                                        <span class="d-block fw-medium text-dark">Nepali Date (BS)</span>
                                                        <small class="text-muted">Bikram Sambat format</small>
                                                    </div>
                                                </label>
                                            </div>
                                            <div class="col-6">
                                                <label
                                                    class="d-flex align-items-center gap-3 p-3 border rounded-3 text-secondary @if (($data['setting']->features['ui']['date_format'] ?? 'english') == 'english') border-primary bg-light-subtle @endif"
                                                    style="cursor: pointer;">
                                                    <input type="radio" name="features[ui][date_format]" value="english"
                                                        class="form-check-input"
                                                        {{ ($data['setting']->features['ui']['date_format'] ?? 'english') == 'english' ? 'checked' : '' }}>
                                                    <div>
                                                        <span class="d-block fw-medium text-dark">English Date (AD)</span>
                                                        <small class="text-muted">Anno Domini format</small>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Date Picker --}}
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Select System Date</label>
                                        @if (($data['setting']->features['ui']['date_format'] ?? 'english') == 'nepali')
                                            <x-form.nepali-date id="systemDate" :label="'Nepali Date'" name="system_date"
                                                :value="$setting->system_date ?? ''" />
                                        @else
                                            <x-form.date-input id="systemDate" :label="'Englis Date'" name="system_date"
                                                :value="$setting->system_date ?? ''" />
                                        @endif
                                    </div>
                                </div>
                            </div>

                        </div>

                        {{-- Footer Buttons --}}
                        <div class="card-footer bg-light border-top p-3 d-flex justify-content-end gap-2">
                            <a href="{{ route('features.index') }}"
                                class="btn btn-outline-secondary px-4 rounded-3">Reset</a>
                            <button type="submit" class="amd-btn amd-btn-primary amd-btn-sm">Save Settings</button>
                        </div>

                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection
