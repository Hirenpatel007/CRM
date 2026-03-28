@props([
    'icon' => 'fas fa-inbox',
    'title' => 'No data found',
    'message' => '',
    'actionUrl' => null,
    'actionLabel' => 'Add New',
    'actionIcon' => 'fas fa-plus',
])

<div class="empty-state">
    <i class="{{ $icon }}"></i>
    <h3>{{ $title }}</h3>
    @if($message)
        <p>{{ $message }}</p>
    @endif
    @if($actionUrl)
        <a href="{{ $actionUrl }}" class="btn btn-primary">
            <i class="{{ $actionIcon }}"></i> {{ $actionLabel }}
        </a>
    @endif
    {{ $slot }}
</div>