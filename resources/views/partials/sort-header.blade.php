@props(['field', 'label'])

@php
    $currentSort = request('sort_by');
    $currentOrder = request('sort_order', 'asc');
    $newOrder = ($currentSort === $field && $currentOrder === 'asc') ? 'desc' : 'asc';
    $url = request()->fullUrlWithQuery(['sort_by' => $field, 'sort_order' => $newOrder]);
@endphp

<th class="sortable">
    <a href="{{ $url }}" style="color:inherit;text-decoration:none;display:flex;align-items:center;gap:4px;">
        {{ $label }}
        @if($currentSort === $field)
            <i class="fas fa-sort-{{ $currentOrder === 'asc' ? 'up' : 'down' }}" style="font-size:0.7rem;"></i>
        @else
            <i class="fas fa-sort" style="font-size:0.65rem;opacity:0.4;"></i>
        @endif
    </a>
</th>