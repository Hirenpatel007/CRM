@props([
    'action',
    'searchPlaceholder' => 'Search...',
    'searchName' => 'search',
])

<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ $action }}" class="filter-bar">
            <div class="search-input">
                <i class="fas fa-search"></i>
                <input type="text"
                       name="{{ $searchName }}"
                       class="form-control"
                       placeholder="{{ $searchPlaceholder }}"
                       value="{{ request($searchName) }}">
            </div>

            {{ $slot }}

            <button type="submit" class="btn btn-primary btn-sm">
                <i class="fas fa-filter"></i> Filter
            </button>

            @if(request()->hasAny(array_keys(request()->except(['page']))))
                <a href="{{ $action }}" class="btn btn-ghost btn-sm">
                    <i class="fas fa-times"></i> Clear
                </a>
            @endif
        </form>
    </div>
</div>