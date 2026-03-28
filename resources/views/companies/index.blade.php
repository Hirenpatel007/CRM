@extends('layouts.app')

@section('title', 'Companies')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <span class="current">Companies</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-building"></i> Companies</h1>
        <div class="page-header-actions">
            <a href="{{ route('companies.export') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-download"></i> Export
            </a>
            <a href="{{ route('companies.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> New Company
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid" style="grid-template-columns: repeat(4, 1fr);">
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Total Companies</h3>
                <div class="stat-card-value">{{ number_format($stats['total']) }}</div>
            </div>
            <div class="stat-card-icon icon-primary"><i class="fas fa-building"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Total Revenue</h3>
                <div class="stat-card-value">{{ format_currency($stats['total_revenue']) }}</div>
            </div>
            <div class="stat-card-icon icon-success"><i class="fas fa-dollar-sign"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Avg Revenue</h3>
                <div class="stat-card-value">{{ format_currency($stats['avg_revenue'] ?? 0) }}</div>
            </div>
            <div class="stat-card-icon icon-info"><i class="fas fa-chart-line"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>New This Month</h3>
                <div class="stat-card-value">{{ $stats['new_this_month'] }}</div>
            </div>
            <div class="stat-card-icon icon-warning"><i class="fas fa-plus-circle"></i></div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('companies.index') }}" class="filter-bar">
                <div class="search-input">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" class="form-control"
                           placeholder="Search companies..." value="{{ request('search') }}">
                </div>

                <select name="industry" class="form-control">
                    <option value="">All Industries</option>
                    @foreach($industries as $industry)
                        <option value="{{ $industry }}" {{ request('industry') === $industry ? 'selected' : '' }}>
                            {{ $industry }}
                        </option>
                    @endforeach
                </select>

                <select name="company_size" class="form-control">
                    <option value="">All Sizes</option>
                    @foreach($sizeOptions as $size)
                        <option value="{{ $size }}" {{ request('company_size') === $size ? 'selected' : '' }}>
                            {{ $size }} employees
                        </option>
                    @endforeach
                </select>

                <select name="country" class="form-control">
                    <option value="">All Countries</option>
                    @foreach($countries as $country)
                        <option value="{{ $country }}" {{ request('country') === $country ? 'selected' : '' }}>
                            {{ $country }}
                        </option>
                    @endforeach
                </select>

                <select name="owner_id" class="form-control">
                    <option value="">All Owners</option>
                    @foreach($owners as $id => $name)
                        <option value="{{ $id }}" {{ request('owner_id') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>

                @if(request()->hasAny(['search','industry','company_size','country','owner_id']))
                    <a href="{{ route('companies.index') }}" class="btn btn-ghost btn-sm"><i class="fas fa-times"></i> Clear</a>
                @endif
            </form>
        </div>
    </div>

    <!-- Companies Table -->
    <div class="card">
        <div class="card-body p-0">
            @if($companies->count() > 0)
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)"></th>
                                <th class="sortable" onclick="sortTable('name')">
                                    Company
                                    @if(request('sort_by') === 'name')
                                        <i class="fas fa-sort-{{ request('sort_order') === 'asc' ? 'up' : 'down' }}"></i>
                                    @else <i class="fas fa-sort"></i> @endif
                                </th>
                                <th>Industry</th>
                                <th>Size</th>
                                <th class="sortable" onclick="sortTable('annual_revenue')">Revenue</th>
                                <th>Contacts</th>
                                <th>Deals</th>
                                <th>Owner</th>
                                <th class="sortable" onclick="sortTable('created_at')">Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($companies as $company)
                                <tr>
                                    <td><input type="checkbox" class="row-checkbox" value="{{ $company->id }}"></td>
                                    <td>
                                        <div class="table-avatar">
                                            <img src="{{ $company->logo_url }}" alt="{{ $company->name }}">
                                            <div class="table-avatar-info">
                                                <a href="{{ route('companies.show', $company) }}" class="table-avatar-name">
                                                    {{ $company->name }}
                                                </a>
                                                @if($company->website)
                                                    <a href="{{ $company->website }}" target="_blank" class="table-avatar-sub">
                                                        {{ parse_url($company->website, PHP_URL_HOST) }}
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($company->industry)
                                            <span class="badge badge-secondary">{{ $company->industry }}</span>
                                        @else <span class="text-muted">—</span> @endif
                                    </td>
                                    <td>{{ $company->company_size ?? '—' }}</td>
                                    <td>
                                        @if($company->annual_revenue)
                                            <strong>{{ format_currency($company->annual_revenue) }}</strong>
                                        @else <span class="text-muted">—</span> @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('contacts.index', ['company_id' => $company->id]) }}" class="text-primary">
                                            {{ $company->contacts_count }}
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('deals.index', ['company_id' => $company->id]) }}" class="text-primary">
                                            {{ $company->deals_count }}
                                        </a>
                                    </td>
                                    <td>{{ $company->owner?->name ?? '—' }}</td>
                                    <td class="text-sm text-secondary">{{ $company->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="{{ route('companies.show', $company) }}" class="btn btn-ghost btn-icon btn-sm" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('companies.edit', $company) }}" class="btn btn-ghost btn-icon btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-ghost btn-icon btn-sm text-danger"
                                                    onclick="confirmDelete('{{ route('companies.destroy', $company) }}')" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Bulk Actions -->
                <div class="bulk-actions-bar" id="bulkActionsBar" style="display:none;">
                    <form method="POST" action="{{ route('companies.bulk-action') }}" id="bulkForm">
                        @csrf
                        <div id="bulkIdsContainer"></div>
                        <div class="bulk-actions-inner">
                            <span class="bulk-count"><span id="selectedCount">0</span> selected</span>
                            <select name="action" class="form-control" style="width:auto;" required onchange="handleBulkChange(this)">
                                <option value="">Choose action...</option>
                                <option value="change_owner">Change Owner</option>
                                <option value="delete">Delete</option>
                            </select>
                            <select name="owner_id" id="bulkOwner" class="form-control" style="width:auto;display:none;">
                                @foreach($owners as $id => $name)
                                    <option value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm">Apply</button>
                        </div>
                    </form>
                </div>

                <div class="card-footer">
                    <div class="pagination-wrapper">
                        <div class="pagination-info">
                            Showing {{ $companies->firstItem() ?? 0 }} to {{ $companies->lastItem() ?? 0 }}
                            of {{ $companies->total() }} companies
                        </div>
                        {{ $companies->links() }}
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-building"></i>
                    <h3>No companies found</h3>
                    <p>Get started by adding your first company.</p>
                    <a href="{{ route('companies.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Company</a>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
<style>
    .bulk-actions-bar { padding: 12px 22px; background: var(--primary-50); border-top: 1px solid var(--border-color); }
    .bulk-actions-inner { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .bulk-count { font-weight: 600; font-size: 0.85rem; color: var(--primary); }
</style>
@endpush

@push('scripts')
<script>
function sortTable(field) {
    const url = new URL(window.location);
    url.searchParams.set('sort_by', field);
    url.searchParams.set('sort_order', url.searchParams.get('sort_order') === 'asc' ? 'desc' : 'asc');
    window.location = url;
}
function toggleSelectAll(el) {
    document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = el.checked);
    updateBulkBar();
}
document.addEventListener('change', e => { if (e.target.classList.contains('row-checkbox')) updateBulkBar(); });
function updateBulkBar() {
    const checked = document.querySelectorAll('.row-checkbox:checked');
    const bar = document.getElementById('bulkActionsBar');
    document.getElementById('selectedCount').textContent = checked.length;
    const container = document.getElementById('bulkIdsContainer');
    container.innerHTML = '';
    checked.forEach(cb => { const i = document.createElement('input'); i.type='hidden'; i.name='company_ids[]'; i.value=cb.value; container.appendChild(i); });
    bar.style.display = checked.length > 0 ? 'block' : 'none';
}
function handleBulkChange(el) {
    document.getElementById('bulkOwner').style.display = el.value === 'change_owner' ? 'inline-block' : 'none';
}
</script>
@endpush