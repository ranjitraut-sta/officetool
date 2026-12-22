@props([
    'id' => null,
    'name',
    'label' => '',
    'required' => false,
    'value' => '',
    'placeholder' => 'Select Nepali Date',
])

<div class="form-group">
    <x-form.label :for="$id" :required="$required">{{ $label }}</x-form.label>
    
    <input 
        type="text" 
        name="{{ $name }}" 
        id="{{ $id }}" 
        value="{{ $value }}" 
        placeholder="{{ $placeholder }}" 
        class="form-control nepali-datepicker"
        readonly
    >

    @error($name)
        <div class="text-danger">{{ $message }}</div>
    @enderror
</div>
