@extends('admin.main.app')

@section('content')
    <div class="container-fluid py-4">
        <div class="row justify-content-center">
            <div class="col-xl-12 col-lg-12">

                <form action="{{ route('library.settings.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="setting_id" value="{{ $data['record']->id ?? '' }}">

                    {{-- Main System Settings Card --}}
                    <div class="card shadow-sm border-0 rounded-4">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="mb-1 fw-bold text-dark">Media Library Settings</h5>
                            <small class="text-muted">Configure file upload limits and storage restrictions for
                                users.</small>
                        </div>

                        <div class="card-body p-4">

                            {{-- Section 3: Media Library Management --}}
                            <div class="row mb-3">

                                <div class="col-md-12 col-12">

                                    {{-- Maximum Number of Files --}}
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">
                                            Maximum Number of Files
                                        </label>

                                        <input type="number" class="form-control" name="features[max_file_upload_count]"
                                            value="{{ $data['record']->features['max_file_upload_count'] ?? '' }}"
                                            placeholder="e.g. 20">

                                        <small class="text-muted">
                                            Maximum number of files a user can upload.
                                        </small>
                                    </div>

                                    {{-- Maximum File Size --}}
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">
                                            Maximum File Size Per Upload (MB)
                                        </label>

                                        <input type="number" class="form-control" name="features[max_single_file_size]"
                                            value="{{ $data['record']->features['max_single_file_size'] ?? '' }}"
                                            placeholder="e.g. 100">

                                        <small class="text-muted">
                                            Maximum allowed size for a single uploaded file.
                                        </small>
                                    </div>

                                    {{-- Compress Images --}}
                                    <hr>

                                    <h6 class="fw-bold mb-3">Image Compression Settings</h6>
                                    {{-- Enable Image Compression --}}
                                    <div class="mb-4">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox"
                                                name="features[enable_image_compression]" value="1"
                                                id="enableImageCompression"
                                                {{ !empty($data['record']->features['enable_image_compression']) ? 'checked' : '' }}>
                                            <label class="form-check-label fw-semibold" for="enableImageCompression">
                                                Enable Image Compression
                                            </label>
                                        </div>

                                        <small class="text-muted">
                                            Automatically compress uploaded images to reduce storage usage.
                                        </small>
                                    </div>

                                    {{-- Compression Quality --}}
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">
                                            Compression Quality (%)
                                        </label>

                                        <input type="number" class="form-control"
                                            name="features[image_compression_quality]" min="10" max="100"
                                            value="{{ $data['record']->features['image_compression_quality'] ?? 70 }}"
                                            placeholder="e.g. 70">

                                        <small class="text-muted">
                                            Recommended: 60-80. Lower value = smaller file size.
                                        </small>
                                    </div>

                                    {{-- Total Storage Limit --}}
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold">
                                            Total Storage Limit (MB)
                                        </label>

                                        <input type="number" class="form-control" name="features[total_storage_limit]"
                                            value="{{ $data['record']->features['total_storage_limit'] ?? '' }}"
                                            placeholder="e.g. 5000">

                                        <small class="text-muted">
                                            Total storage space allowed for all uploaded files combined.
                                        </small>
                                    </div>

                                    {{-- Current User Count --}}
                                    <div
                                        class="d-flex align-items-center justify-content-between p-3 border rounded-3 bg-light">
                                        <div>
                                            <span class="fw-semibold text-dark">
                                                Current Uploaded Files Count
                                            </span>

                                            <small class="d-block text-muted">
                                                Total Uploaded files in the system
                                            </small>
                                        </div>

                                        <div class="fw-bold text-primary">
                                            {{ $data['record']['total_files'] ?? 0 }} /
                                            {{ $data['record']->features['max_file_upload_count'] ?? '∞' }}
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>

                        {{-- Footer Buttons --}}
                        <div class="card-footer bg-light border-top p-3 d-flex justify-content-end gap-2">
                            <a href="{{ route('library.settings.index') }}"
                                class="btn btn-outline-secondary px-4 rounded-3">Reset</a>
                            <button type="submit" class="amd-btn amd-btn-primary amd-btn-sm">Save Settings</button>
                        </div>

                    </div>
                </form>

            </div>
        </div>
    </div>
@endsection
