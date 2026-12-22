@extends('admin.main.app')
@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">{{ $data['header_title'] }}</h5>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php $record = $data['record'] ?? null; @endphp

            <form method="POST"
                action="{{ $record ? route('leave.update', $record->id) : route('leave.store') }}"
                enctype="multipart/form-data">
                @csrf
                @if ($record)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="leave_type_id">Leave Type <span class="text-danger">*</span></label>
                        <select name="leave_type_id" id="leave_type_id" class="form-select @error('leave_type_id') is-invalid @enderror"
                            required>
                            <option value="">Select Leave Type</option>
                            @foreach ($data['leaveTypes'] as $id => $name)
                                <option value="{{ $id }}"
                                    {{ (string) old('leave_type_id', $record?->leave_type_id ?? '') === (string) $id ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                        @error('leave_type_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="reason">Reason</label>
                        <textarea name="reason" id="reason" rows="3" class="form-control @error('reason') is-invalid @enderror"
                            placeholder="Enter the reason for leave">{{ old('reason', $record?->reason ?? '') }}</textarea>
                        @error('reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="start_date">Start Date <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" id="start_date"
                            class="form-control @error('start_date') is-invalid @enderror"
                            value="{{ old('start_date', $record?->start_date?->format('Y-m-d') ?? '') }}" required>
                        @error('start_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="end_date">End Date <span class="text-danger">*</span></label>
                        <input type="date" name="end_date" id="end_date"
                            class="form-control @error('end_date') is-invalid @enderror"
                            value="{{ old('end_date', $record?->end_date?->format('Y-m-d') ?? '') }}" required>
                        @error('end_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" name="start_half_day" id="start_half_day"
                                value="1" {{ old('start_half_day', $record?->start_half_day ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="start_half_day">Start Half Day</label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-check mt-4">
                            <input class="form-check-input" type="checkbox" name="end_half_day" id="end_half_day"
                                value="1" {{ old('end_half_day', $record?->end_half_day ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="end_half_day">End Half Day</label>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="attachment">Attachment (optional, max 2 MB)</label>
                        <input type="file" name="attachment" id="attachment"
                            class="form-control @error('attachment') is-invalid @enderror"
                            accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                        @error('attachment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="{{ route('leave.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        {{ $record ? 'Update Request' : 'Submit Request' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection