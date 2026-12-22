@props([
    'value' => null,
    'map' => [],
    'default' => 'Unknown',
])

@php
    $label = $map[$value] ?? $default;

    // Auto color mapping (optional but powerful)
    $color = match (strtolower((string) $label)) {
        'system', 'active', 'yes' => 'primary',
        'manual', 'inactive', 'no' => 'secondary',
        'blocked' => 'danger',
        'pending' => 'warning',
        default => 'dark',
    };
@endphp

<span class="amd-badge amd-badge-outline-{{ $color }}">
    {{ $label }}
</span>
