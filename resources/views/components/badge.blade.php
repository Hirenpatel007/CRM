@props([
    'type' => 'secondary',
    'color' => null,
    'dot' => false,
])

@if($color)
    <span {{ $attributes->merge(['class' => 'badge']) }} style="background: {{ $color }}20; color: {{ $color }};">
        @if($dot) <span class="badge-dot" style="background: {{ $color }};"></span> @endif
        {{ $slot }}
    </span>
@else
    <span {{ $attributes->merge(['class' => 'badge badge-' . $type]) }}>
        @if($dot) <span class="badge-dot"></span> @endif
        {{ $slot }}
    </span>
@endif