@props([
    'id',
    'name',
    'label' => '',
    'required' => false,
    'value' => '',
    'placeholder' => 'Select Date',
    'format' => 'english', // nepali | english
])


<div class="form-group">
    <x-form.label :for="$id" :required="$required">{{ $label }}</x-form.label>

    @if ($format === 'nepali')
        <input type="text" name="{{ $name }}" id="{{ $id }}" value="{{ $value }}"
            placeholder="{{ $placeholder }}" class="form-control nepali-datepicker" readonly
            @if ($required) required @endif>
    @else
        <input type="date" name="{{ $name }}" id="{{ $id }}" value="{{ $value }}"
            class="form-control" @if ($required) required @endif>
    @endif

    @error($name)
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>
