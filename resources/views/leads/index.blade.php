@extends('layouts.app')

@section('title', 'Leads')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <span class="current">Leads</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-fire"></i> Leads</h1>
        <div class="page-header-actions">
            <div class="btn-group">
                <a href="{{ route('leads.index', array_merge(request()->all(), ['view'=>'table'])) }}"
                   class="btn btn-sm {{ $viewMode === 'table' ? 'btn-primary' : 'btn-secondary' }}">
                    <i class="fas fa-list"></i>
                </a>
                <a href="{{ route('leads.index', array_merge(request()->all(), ['view'=>'kanban'])) }}"
                   class="btn btn-sm {{ $viewMode === 'kanban' ? 'btn-primary' : 'btn-secondary' }}">
                    <i class="fas fa-columns"></i>
                </a>
            </div>
            <a href="{{ route('leads.export') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-download"></i> Export</a>
            <a href="{{ route('leads.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> New Lead</a>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid" style="grid-template-columns: repeat(5, 1fr);">
        <div class="stat-card">
            <div class="stat-card-info"><h3>Total Open</h3><div class="stat-card-value">{{ $stats['open'] }}</div></div>
            <div class="stat-card-icon icon-primary"><i class="fas fa-fire"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>New</h3><div class="stat-card-value">{{ $stats['new'] }}</div></div>
            <div class="stat-card-icon icon-info"><i class="fas fa-star"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Qualified</h3><div class="stat-card-value">{{ $stats['qualified'] }}</div></div>
            <div class="stat-card-icon icon-success"><i class="fas fa-check"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Hot Leads</h3><div class="stat-card-value">{{ $stats['hot'] }}</div></div>
            <div class="stat-card-icon icon-danger"><i class="fas fa-fire-alt"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Pipeline Value</h3><div class="stat-card-value">{{ format_currency($stats['total_value']) }}</div></div>
            <div class="stat-card-icon icon-warning"><i class="fas fa-dollar-sign"></i></div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('leads.index') }}" class="filter-bar">
                <input type="hidden" name="view" value="{{ $viewMode }}">
                <div class="search-input">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" class="form-control" placeholder="Search leads..." value="{{ request('search') }}">
                </div>
                <select name="status" class="form-control">
                    <option value="">All Status</option>
                    @foreach($statusOptions as $s)
                        <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <select name="priority" class="form-control">
                    <option value="">All Priority</option>
                    @foreach($priorityOptions as $p)
                        <option value="{{ $p }}" {{ request('priority') === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                    @endforeach
                </select>
                <select name="source" class="form-control">
                    <option value="">All Sources</option>
                    @foreach($sourceOptions as $s)
                        <option value="{{ $s }}" {{ request('source') === $s ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                </select>
                <select name="assigned_to" class="form-control">
                    <option value="">All Assignees</option>
                    @foreach($users as $id => $name)
                        <option value="{{ $id }}" {{ request('assigned_to') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
                @if(request()->hasAny(['search','status','priority','source','assigned_to']))
                    <a href="{{ route('leads.index', ['view'=>$viewMode]) }}" class="btn btn-ghost btn-sm"><i class="fas fa-times"></i> Clear</a>
                @endif
            </form>
        </div>
    </div>

    @if($viewMode === 'kanban')
        <!-- KANBAN VIEW -->
        <div class="kanban-board">
            @foreach($statuses as $status)
                <div class="kanban-column" data-status="{{ $status }}">
                    <div class="kanban-column-header">
                        <span class="kanban-column-title">
                            <span class="badge-dot" style="background: {{ get_status_color($status) }};"></span>
                            {{ ucfirst($status) }}
                        </span>
                        <span class="kanban-column-count">{{ isset($leads[$status]) ? $leads[$status]->count() : 0 }}</span>
                    </div>
                    <div class="kanban-column-body" data-status="{{ $status }}">
                        @if(isset($leads[$status]))
                            @foreach($leads[$status] as $lead)
                                <div class="kanban-card" data-id="{{ $lead->id }}" draggable="true">
                                    <div class="kanban-card-header">
                                        <a href="{{ route('leads.show', $lead) }}" class="kanban-card-title">{{ Str::limit($lead->title, 35) }}</a>
                                        <span class="badge badge-{{ $lead->priority === 'urgent' ? 'danger' : ($lead->priority === 'high' ? 'warning' : 'secondary') }}" style="font-size:0.65rem;">
                                            {{ ucfirst($lead->priority) }}
                                        </span>
                                    </div>
                                    <div class="kanban-card-body">
                                        <p class="text-sm text-secondary">{{ $lead->full_name }}</p>
                                        @if($lead->company_name)
                                            <p class="text-sm text-secondary"><i class="fas fa-building"></i> {{ $lead->company_name }}</p>
                                        @endif
                                        @if($lead->estimated_value)
                                            <p class="text-sm text-bold">{{ format_currency($lead->estimated_value) }}</p>
                                        @endif
                                    </div>
                                    <div class="kanban-card-footer">
                                        @if($lead->assignee)
                                            <div class="d-flex align-center gap-1">
                                                <img src="{{ $lead->assignee->avatar_url }}" style="width:20px;height:20px;border-radius:50%;">
                                                <span class="text-sm">{{ $lead->assignee->name }}</span>
                                            </div>
                                        @endif
                                        @if($lead->score > 0)
                                            <span class="kanban-score" style="color:{{ $lead->score >= 70 ? 'var(--success)' : ($lead->score >= 40 ? 'var(--warning)' : 'var(--text-secondary)') }};">
                                                <i class="fas fa-chart-line"></i> {{ $lead->score }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <!-- TABLE VIEW -->
        <div class="card">
            <div class="card-body p-0">
                @if($leads->count() > 0)
                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)"></th>
                                    <th class="sortable" onclick="sortTable('title')">Title</th>
                                    <th>Name</th>
                                    <th>Company</th>
                                    <th class="sortable" onclick="sortTable('status')">Status</th>
                                    <th class="sortable" onclick="sortTable('priority')">Priority</th>
                                    <th>Source</th>
                                    <th class="sortable" onclick="sortTable('score')">Score</th>
                                    <th class="sortable" onclick="sortTable('estimated_value')">Value</th>
                                    <th>Assigned To</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($leads as $lead)
                                    <tr>
                                        <td><input type="checkbox" class="row-checkbox" value="{{ $lead->id }}"></td>
                                        <td>
                                            <a href="{{ route('leads.show', $lead) }}" class="text-bold">{{ Str::limit($lead->title, 35) }}</a>
                                            @if($lead->is_overdue)
                                                <span class="badge badge-danger" style="font-size:0.6rem;">Overdue</span>
                                            @endif
                                        </td>
                                        <td>{{ $lead->full_name }}</td>
                                        <td>{{ $lead->company_name ?? '—' }}</td>
                                        <td>
                                            <span class="badge" style="background:{{ get_status_color($lead->status) }}20;color:{{ get_status_color($lead->status) }};">
                                                {{ $lead->status_label }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge" style="background:{{ get_priority_color($lead->priority) }}20;color:{{ get_priority_color($lead->priority) }};">
                                                {{ ucfirst($lead->priority) }}
                                            </span>
                                        </td>
                                        <td class="text-sm">{{ $lead->source ? ucwords(str_replace('_',' ',$lead->source)) : '—' }}</td>
                                        <td>
                                            <div class="score-bar">
                                                <div class="score-fill" style="width:{{ $lead->score }}%;background:{{ $lead->score >= 70 ? 'var(--success)' : ($lead->score >= 40 ? 'var(--warning)' : 'var(--gray-400)') }};"></div>
                                            </div>
                                            <span class="text-sm">{{ $lead->score }}/100</span>
                                        </td>
                                        <td class="text-bold">{{ $lead->estimated_value ? format_currency($lead->estimated_value) : '—' }}</td>
                                        <td class="text-sm">{{ $lead->assignee?->name ?? '—' }}</td>
                                        <td>
                                            <div class="table-actions">
                                                <a href="{{ route('leads.show', $lead) }}" class="btn btn-ghost btn-icon btn-sm" title="View"><i class="fas fa-eye"></i></a>
                                                <a href="{{ route('leads.edit', $lead) }}" class="btn btn-ghost btn-icon btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                                @if(!in_array($lead->status, ['converted','lost']))
                                                    <a href="{{ route('leads.show', $lead) }}#convert" class="btn btn-ghost btn-icon btn-sm text-success" title="Convert"><i class="fas fa-exchange-alt"></i></a>
                                                @endif
                                                <button class="btn btn-ghost btn-icon btn-sm text-danger" onclick="confirmDelete('{{ route('leads.destroy', $lead) }}')" title="Delete"><i class="fas fa-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Bulk Actions -->
                    <div class="bulk-actions-bar" id="bulkActionsBar" style="display:none;">
                        <form method="POST" action="{{ route('leads.bulk-action') }}">
                            @csrf
                            <div id="bulkIdsContainer"></div>
                            <div class="bulk-actions-inner">
                                <span class="bulk-count"><span id="selectedCount">0</span> selected</span>
                                <select name="action" class="form-control" style="width:auto;" required onchange="handleBulkChange(this)">
                                    <option value="">Action...</option>
                                    <option value="change_status">Change Status</option>
                                    <option value="change_priority">Change Priority</option>
                                    <option value="assign">Reassign</option>
                                    <option value="delete">Delete</option>
                                </select>
                                <select name="status" id="bulkStatus" class="form-control" style="width:auto;display:none;">
                                    @foreach($statusOptions as $s) <option value="{{ $s }}">{{ ucfirst($s) }}</option> @endforeach
                                </select>
                                <select name="priority" id="bulkPriority" class="form-control" style="width:auto;display:none;">
                                    @foreach($priorityOptions as $p) <option value="{{ $p }}">{{ ucfirst($p) }}</option> @endforeach
                                </select>
                                <select name="assigned_to" id="bulkAssign" class="form-control" style="width:auto;display:none;">
                                    @foreach($users as $id => $name) <option value="{{ $id }}">{{ $name }}</option> @endforeach
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Apply</button>
                            </div>
                        </form>
                    </div>

                    <div class="card-footer">
                        <div class="pagination-wrapper">
                            <div class="pagination-info">Showing {{ $leads->firstItem() ?? 0 }} to {{ $leads->lastItem() ?? 0 }} of {{ $leads->total() }}</div>
                            {{ $leads->links() }}
                        </div>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-fire"></i>
                        <h3>No leads found</h3>
                        <p>Start capturing leads.</p>
                        <a href="{{ route('leads.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Lead</a>
                    </div>
                @endif
            </div>
        </div>
    @endif
@endsection

@push('styles')
<style>
    /* Kanban Board */
    .kanban-board { display:flex; gap:16px; overflow-x:auto; padding-bottom:20px; min-height:500px; }
    .kanban-column { min-width:280px; max-width:300px; flex:1; background:var(--gray-100); border-radius:var(--radius-lg); display:flex; flex-direction:column; }
    .kanban-column-header { padding:14px 16px; display:flex; align-items:center; justify-content:space-between; border-bottom:2px solid var(--border-color); }
    .kanban-column-title { font-weight:600; font-size:0.88rem; display:flex; align-items:center; gap:8px; }
    .kanban-column-count { background:var(--gray-300); color:var(--text-primary); padding:2px 8px; border-radius:var(--radius-full); font-size:0.72rem; font-weight:600; }
    .kanban-column-body { padding:12px; flex:1; overflow-y:auto; min-height:200px; }
    .kanban-column-body.drag-over { background:var(--primary-50); }
    .kanban-card { background:var(--bg-card); border-radius:var(--radius); border:1px solid var(--border-color); padding:14px; margin-bottom:10px; cursor:grab; transition:var(--transition); box-shadow:var(--shadow-sm); }
    .kanban-card:hover { box-shadow:var(--shadow-md); transform:translateY(-1px); }
    .kanban-card.dragging { opacity:0.5; }
    .kanban-card-header { display:flex; align-items:flex-start; justify-content:space-between; gap:8px; margin-bottom:8px; }
    .kanban-card-title { font-weight:600; font-size:0.85rem; color:var(--text-primary); }
    .kanban-card-title:hover { color:var(--primary); }
    .kanban-card-body { margin-bottom:8px; }
    .kanban-card-footer { display:flex; align-items:center; justify-content:space-between; }
    .kanban-score { font-size:0.75rem; font-weight:600; }

    /* Score Bar */
    .score-bar { width:60px; height:6px; background:var(--gray-200); border-radius:3px; overflow:hidden; display:inline-block; vertical-align:middle; margin-right:6px; }
    .score-fill { height:100%; border-radius:3px; transition: width 0.3s; }

    .bulk-actions-bar { padding:12px 22px; background:var(--primary-50); border-top:1px solid var(--border-color); }
    .bulk-actions-inner { display:flex; align-items:center; gap:10px; flex-wrap:wrap; }
    .bulk-count { font-weight:600; font-size:0.85rem; color:var(--primary); }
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
    document.getElementById('selectedCount').textContent = checked.length;
    const container = document.getElementById('bulkIdsContainer');
    container.innerHTML = '';
    checked.forEach(cb => { const i = document.createElement('input'); i.type='hidden'; i.name='lead_ids[]'; i.value=cb.value; container.appendChild(i); });
    document.getElementById('bulkActionsBar').style.display = checked.length > 0 ? 'block' : 'none';
}
function handleBulkChange(el) {
    document.getElementById('bulkStatus').style.display = el.value === 'change_status' ? 'inline-block' : 'none';
    document.getElementById('bulkPriority').style.display = el.value === 'change_priority' ? 'inline-block' : 'none';
    document.getElementById('bulkAssign').style.display = el.value === 'assign' ? 'inline-block' : 'none';
}

// Kanban Drag & Drop
document.querySelectorAll('.kanban-card').forEach(card => {
    card.addEventListener('dragstart', e => {
        e.dataTransfer.setData('text/plain', card.dataset.id);
        card.classList.add('dragging');
    });
    card.addEventListener('dragend', () => card.classList.remove('dragging'));
});

document.querySelectorAll('.kanban-column-body').forEach(col => {
    col.addEventListener('dragover', e => { e.preventDefault(); col.classList.add('drag-over'); });
    col.addEventListener('dragleave', () => col.classList.remove('drag-over'));
    col.addEventListener('drop', e => {
        e.preventDefault();
        col.classList.remove('drag-over');
        const leadId = e.dataTransfer.getData('text/plain');
        const newStatus = col.dataset.status;

        fetch(`/leads/${leadId}/update-status`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
            body: JSON.stringify({ status: newStatus })
        })
        .then(r => r.json())
        .then(data => { if (data.success) location.reload(); })
        .catch(err => console.error(err));
    });
});
</script>
@endpush