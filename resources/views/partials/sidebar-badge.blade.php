@props(['count' => 0, 'type' => 'default'])

@if($count > 0)
    <span class="sidebar-badge {{ $type === 'warning' ? 'badge-warning' : ($type === 'danger' ? 'badge-danger' : ($type === 'success' ? 'badge-success' : '')) }}">
        {{ $count > 99 ? '99+' : $count }}
    </span>
@endif