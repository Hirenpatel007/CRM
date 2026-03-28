@extends('layouts.app')

@section('title', 'Contacts')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <span class="current">Contacts</span>
@endsection

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <h1><i class="fas fa-address-book"></i> Contacts</h1>
        <div class="page-header-actions">
            <a href="{{ route('contacts.export') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-download"></i> Export
            </a>
            <a href="{{ route('contacts.import.form') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-upload"></i> Import
            </a>
            <a href="{{ route('contacts.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> New Contact
            </a>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="stats-grid" style="grid-template-columns: repeat(4, 1fr);">
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Total</h3>
                <div class="stat-card-value">{{ $stats['total'] }}</div>
            </div>
            <div class="stat-card-icon icon-primary"><i class="fas fa-users"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Active</h3>
                <div class="stat-card-value">{{ $stats['active'] }}</div>
            </div>
            <div class="stat-card-icon icon-success"><i class="fas fa-user-check"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Inactive</h3>
                <div class="stat-card-value">{{ $stats['inactive'] }}</div>
            </div>
            <div class="stat-card-icon icon-danger"><i class="fas fa-user-times"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>New (30 days)</h3>
                <div class="stat-card-value">{{ $stats['new_this_month'] }}</div>
            </div>
            <div class="stat-card-icon icon-info"><i class="fas fa-user-plus"></i></div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('contacts.index') }}" class="filter-bar">
                <div class="search-input">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" class="form-control"
                           placeholder="Search contacts..." value="{{ request('search') }}">
                </div>

                <select name="status" class="form-control">
                    <option value="">All Status</option>
                    @foreach($statusOptions as $status)
                        <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>

                <select name="source" class="form-control">
                    <option value="">All Sources</option>
                    @foreach($sourceOptions as $source)
                        <option value="{{ $source }}" {{ request('source') === $source ? 'selected' : '' }}>
                            {{ ucwords(str_replace('_', ' ', $source)) }}
                        </option>
                    @endforeach
                </select>

                <select name="company_id" class="form-control">
                    <option value="">All Companies</option>
                    @foreach($companies as $id => $name)
                        <option value="{{ $id }}" {{ request('company_id') == $id ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>

                <select name="owner_id" class="form-control">
                    <option value="">All Owners</option>
                    @foreach($owners as $id => $name)
                        <option value="{{ $id }}" {{ request('owner_id') == $id ? 'selected' : '' }}>
                            {{ $name }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-filter"></i> Filter
                </button>

                @if(request()->hasAny(['search', 'status', 'source', 'company_id', 'owner_id']))
                    <a href="{{ route('contacts.index') }}" class="btn btn-ghost btn-sm">
                        <i class="fas fa-times"></i> Clear
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Contacts Table -->
    <div class="card">
        <div class="card-body p-0">
            @if($contacts->count() > 0)
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>
                                    <input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)">
                                </th>
                                <th class="sortable" onclick="sortTable('first_name')">
                                    Name
                                    @if(request('sort_by') === 'first_name')
                                        <i class="fas fa-sort-{{ request('sort_order') === 'asc' ? 'up' : 'down' }}"></i>
                                    @else
                                        <i class="fas fa-sort"></i>
                                    @endif
                                </th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Company</th>
                                <th class="sortable" onclick="sortTable('status')">Status</th>
                                <th>Source</th>
                                <th>Owner</th>
                                <th class="sortable" onclick="sortTable('created_at')">Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($contacts as $contact)
                                <tr>
                                    <td>
                                        <input type="checkbox" class="row-checkbox" value="{{ $contact->id }}">
                                    </td>
                                    <td>
                                        <div class="table-avatar">
                                            <img src="{{ $contact->avatar_url }}" alt="{{ $contact->full_name }}">
                                            <div class="table-avatar-info">
                                                <a href="{{ route('contacts.show', $contact) }}" class="table-avatar-name">
                                                    {{ $contact->full_name }}
                                                </a>
                                                @if($contact->job_title)
                                                    <span class="table-avatar-sub">{{ $contact->job_title }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($contact->email)
                                            <a href="mailto:{{ $contact->email }}" class="text-secondary">{{ $contact->email }}</a>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>{{ $contact->phone ?? '—' }}</td>
                                    <td>
                                        @if($contact->company)
                                            <a href="{{ route('companies.show', $contact->company) }}">{{ $contact->company->name }}</a>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge" style="background: {{ get_status_color($contact->status) }}20; color: {{ get_status_color($contact->status) }};">
                                            {{ ucfirst($contact->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($contact->source)
                                            <span class="text-secondary text-sm">{{ ucwords(str_replace('_', ' ', $contact->source)) }}</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($contact->owner)
                                            <span class="text-sm">{{ $contact->owner->name }}</span>
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                    <td class="text-sm text-secondary">
                                        {{ $contact->created_at->format('M d, Y') }}
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <a href="{{ route('contacts.show', $contact) }}" class="btn btn-ghost btn-icon btn-sm" title="View">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-ghost btn-icon btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="btn btn-ghost btn-icon btn-sm text-danger"
                                                    onclick="confirmDelete('{{ route('contacts.destroy', $contact) }}')" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Bulk Actions Bar -->
                <div class="bulk-actions-bar" id="bulkActionsBar" style="display:none;">
                    <form method="POST" action="{{ route('contacts.bulk-action') }}" id="bulkForm">
                        @csrf
                        <div id="bulkIdsContainer"></div>
                        <div class="bulk-actions-inner">
                            <span class="bulk-count"><span id="selectedCount">0</span> selected</span>
                            <select name="action" class="form-control" style="width:auto;" required onchange="handleBulkActionChange(this)">
                                <option value="">Choose action...</option>
                                <option value="change_status">Change Status</option>
                                <option value="change_owner">Change Owner</option>
                                <option value="delete">Delete</option>
                            </select>
                            <select name="status" id="bulkStatus" class="form-control" style="width:auto;display:none;">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                                <option value="archived">Archived</option>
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

                <!-- Pagination -->
                <div class="card-footer">
                    <div class="pagination-wrapper">
                        <div class="pagination-info">
                            Showing {{ $contacts->firstItem() ?? 0 }} to {{ $contacts->lastItem() ?? 0 }}
                            of {{ $contacts->total() }} contacts
                        </div>
                        {{ $contacts->links() }}
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-address-book"></i>
                    <h3>No contacts found</h3>
                    <p>Get started by adding your first contact.</p>
                    <a href="{{ route('contacts.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add Contact
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
<style>
    .bulk-actions-bar {
        padding: 12px 22px;
        background: var(--primary-50);
        border-top: 1px solid var(--border-color);
    }
    .bulk-actions-inner {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }
    .bulk-count {
        font-weight: 600;
        font-size: 0.85rem;
        color: var(--primary);
    }
</style>
@endpush

@push('scripts')
<script>
function sortTable(field) {
    const url = new URL(window.location);
    url.searchParams.set('sort_by', field);
    const current = url.searchParams.get('sort_order');
    url.searchParams.set('sort_order', current === 'asc' ? 'desc' : 'asc');
    window.location = url;
}

function toggleSelectAll(el) {
    document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = el.checked);
    updateBulkBar();
}

document.addEventListener('change', function(e) {
    if (e.target.classList.contains('row-checkbox')) updateBulkBar();
});

function updateBulkBar() {
    const checked = document.querySelectorAll('.row-checkbox:checked');
    const bar = document.getElementById('bulkActionsBar');
    const count = document.getElementById('selectedCount');
    const container = document.getElementById('bulkIdsContainer');

    if (checked.length > 0) {
        bar.style.display = 'block';
        count.textContent = checked.length;
        container.innerHTML = '';
        checked.forEach(cb => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'contact_ids[]';
            input.value = cb.value;
            container.appendChild(input);
        });
    } else {
        bar.style.display = 'none';
    }
}

function handleBulkActionChange(el) {
    document.getElementById('bulkStatus').style.display = el.value === 'change_status' ? 'inline-block' : 'none';
    document.getElementById('bulkOwner').style.display = el.value === 'change_owner' ? 'inline-block' : 'none';
}
</script>
@endpush