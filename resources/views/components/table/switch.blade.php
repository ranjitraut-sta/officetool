{{-- <x-table.switch :status="$item['status']" :id="$item['id']" :url="route('course.status')" /> --}}

@props([
    'checked' => false,
    'id' => null,
    'url' => null,
    'status' => null,
    'activeValue' => 'active',
    'inactiveValue' => 'inactive',
    'disabled' => false,
])

@php
    // normalize input
    $raw = $status ?? $checked;
    $value = strtolower(trim((string) $raw));

    // universal truth mapping
    $isChecked = in_array($value, ['1', 'true', 'active', 'yes', 'on'], true);
@endphp

<label class="amd-switch">

    <input type="checkbox" class="amd-switch-input" {{ $isChecked ? 'checked' : '' }} {{ $disabled ? 'disabled' : '' }}
        @if ($id) data-id="{{ $id }}" @endif
        @if ($url) data-url="{{ $url }}" @endif data-active="{{ $activeValue }}"
        data-inactive="{{ $inactiveValue }}">

    <span class="amd-switch-slider"></span>

</label>
