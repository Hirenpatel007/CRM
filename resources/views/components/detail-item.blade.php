@props([
    'label',
    'icon' => null,
    'value' => null,
])

<div class="detail-info-item">
    <span class="detail-label">
        @if($icon) <i class="{{ $icon }}"></i> @endif
        {{ $label }}
    </span>
    <span class="detail-value">
        @if($value)
            {{ $value }}
        @else
            {{ $slot->isEmpty() ? '—' : $slot }}
        @endif
    </span>
</div>