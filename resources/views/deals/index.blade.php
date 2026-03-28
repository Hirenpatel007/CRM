@extends('layouts.app')

@section('title', 'Deals')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <span class="current">Deals</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-handshake"></i> Deals</h1>
        <div class="page-header-actions">
            <div class="btn-group">
                <a href="{{ route('deals.index', array_merge(request()->all(), ['view'=>'pipeline'])) }}"
                   class="btn btn-sm {{ $viewMode === 'pipeline' ? 'btn-primary' : 'btn-secondary' }}">
                    <i class="fas fa-columns"></i> Pipeline
                </a>
                <a href="{{ route('deals.index', array_merge(request()->all(), ['view'=>'table'])) }}"
                   class="btn btn-sm {{ $viewMode === 'table' ? 'btn-primary' : 'btn-secondary' }}">
                    <i class="fas fa-list"></i> Table
                </a>
            </div>
            <a href="{{ route('deals.export') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-download"></i> Export
            </a>
            <a href="{{ route('deals.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> New Deal
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid" style="grid-template-columns: repeat(5, 1fr);">
        <div class="stat-card">
            <div class="stat-card-info"><h3>Open Deals</h3><div class="stat-card-value">{{ $stats['total_open'] }}</div></div>
            <div class="stat-card-icon icon-primary"><i class="fas fa-handshake"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Pipeline Value</h3><div class="stat-card-value">{{ format_currency($stats['total_open_value']) }}</div></div>
            <div class="stat-card-icon icon-info"><i class="fas fa-funnel-dollar"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Weighted Pipeline</h3><div class="stat-card-value">{{ format_currency($stats['weighted_pipeline']) }}</div></div>
            <div class="stat-card-icon icon-purple"><i class="fas fa-balance-scale"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Won This Month</h3><div class="stat-card-value">{{ format_currency($stats['won_this_month']) }}</div></div>
            <div class="stat-card-icon icon-success"><i class="fas fa-trophy"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Win Rate</h3><div class="stat-card-value">{{ $stats['win_rate'] }}%</div></div>
            <div class="stat-card-icon icon-warning"><i class="fas fa-percentage"></i></div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('deals.index') }}" class="filter-bar">
                <input type="hidden" name="view" value="{{ $viewMode }}">
                <div class="search-input">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" class="form-control" placeholder="Search deals..." value="{{ request('search') }}">
                </div>
                <select name="stage" class="form-control">
                    <option value="">All Stages</option>
                    @foreach($stageOptions as $s)
                        <option value="{{ $s }}" {{ request('stage') === $s ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>
                    @endforeach
                </select>
                <select name="priority" class="form-control">
                    <option value="">All Priority</option>
                    @foreach($priorityOptions as $p)
                        <option value="{{ $p }}" {{ request('priority') === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                    @endforeach
                </select>
                <select name="assigned_to" class="form-control">
                    <option value="">All Assignees</option>
                    @foreach($users as $id => $name)
                        <option value="{{ $id }}" {{ request('assigned_to') == $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
                @if(request()->hasAny(['search','stage','priority','assigned_to']))
                    <a href="{{ route('deals.index', ['view'=>$viewMode]) }}" class="btn btn-ghost btn-sm"><i class="fas fa-times"></i> Clear</a>
                @endif
            </form>
        </div>
    </div>

    @if($viewMode === 'pipeline')
        {{-- ═══ PIPELINE VIEW ═══ --}}
        <div class="pipeline-board">
            @foreach($stages as $stage)
                @php
                    $stageDeals = $deals[$stage] ?? collect();
                    $stageTotal = $stageDeals->sum('value');
                    $stageColor = get_stage_color($stage);
                @endphp
                <div class="pipeline-column" data-stage="{{ $stage }}">
                    <div class="pipeline-column-header" style="border-top: 3px solid {{ $stageColor }};">
                        <div>
                            <span class="pipeline-column-title">{{ ucwords(str_replace('_',' ',$stage)) }}</span>
                            <span class="pipeline-column-value">{{ format_currency($stageTotal) }}</span>
                        </div>
                        <span class="pipeline-column-count">{{ $stageDeals->count() }}</span>
                    </div>
                    <div class="pipeline-column-body" data-stage="{{ $stage }}">
                        @foreach($stageDeals as $deal)
                            <div class="pipeline-card" data-id="{{ $deal->id }}" draggable="true">
                                <a href="{{ route('deals.show', $deal) }}" class="pipeline-card-title">
                                    {{ Str::limit($deal->title, 32) }}
                                </a>
                                <div class="pipeline-card-value">{{ $deal->formatted_value }}</div>
                                <div class="pipeline-card-meta">
                                    @if($deal->company)
                                        <span><i class="fas fa-building"></i> {{ Str::limit($deal->company->name, 18) }}</span>
                                    @endif
                                    @if($deal->contact)
                                        <span><i class="fas fa-user"></i> {{ Str::limit($deal->contact->full_name, 18) }}</span>
                                    @endif
                                </div>
                                <div class="pipeline-card-footer">
                                    <div class="pipeline-card-prob">
                                        <div class="prob-bar"><div class="prob-fill" style="width:{{ $deal->probability }}%;"></div></div>
                                        <span>{{ $deal->probability }}%</span>
                                    </div>
                                    @if($deal->assignee)
                                        <img src="{{ $deal->assignee->avatar_url }}" class="pipeline-card-avatar" title="{{ $deal->assignee->name }}">
                                    @endif
                                </div>
                                @if($deal->is_overdue)
                                    <div class="pipeline-card-overdue"><i class="fas fa-exclamation-triangle"></i> Overdue</div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @else
        {{-- ═══ TABLE VIEW ═══ --}}
        <div class="card">
            <div class="card-body p-0">
                @if($deals->count() > 0)
                    <div class="table-wrapper">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="selectAll" onchange="toggleSelectAll(this)"></th>
                                    <th class="sortable" onclick="sortTable('title')">Title</th>
                                    <th class="sortable" onclick="sortTable('value')">Value</th>
                                    <th class="sortable" onclick="sortTable('stage')">Stage</th>
                                    <th class="sortable" onclick="sortTable('probability')">Probability</th>
                                    <th>Contact</th>
                                    <th>Company</th>
                                    <th class="sortable" onclick="sortTable('expected_close_date')">Expected Close</th>
                                    <th>Assigned To</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($deals as $deal)
                                    <tr>
                                        <td><input type="checkbox" class="row-checkbox" value="{{ $deal->id }}"></td>
                                        <td>
                                            <a href="{{ route('deals.show', $deal) }}" class="text-bold">{{ Str::limit($deal->title, 35) }}</a>
                                            @if($deal->is_overdue) <span class="badge badge-danger" style="font-size:0.6rem;">Overdue</span> @endif
                                        </td>
                                        <td><strong>{{ $deal->formatted_value }}</strong></td>
                                        <td>
                                            <span class="badge" style="background:{{ get_stage_color($deal->stage) }}20;color:{{ get_stage_color($deal->stage) }};">
                                                {{ $deal->stage_label }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-center gap-1">
                                                <div class="prob-bar" style="width:50px;"><div class="prob-fill" style="width:{{ $deal->probability }}%;"></div></div>
                                                <span class="text-sm">{{ $deal->probability }}%</span>
                                            </div>
                                        </td>
                                        <td>
                                            @if($deal->contact) <a href="{{ route('contacts.show', $deal->contact) }}">{{ $deal->contact->full_name }}</a>
                                            @else <span class="text-muted">—</span> @endif
                                        </td>
                                        <td>
                                            @if($deal->company) <a href="{{ route('companies.show', $deal->company) }}">{{ $deal->company->name }}</a>
                                            @else <span class="text-muted">—</span> @endif
                                        </td>
                                        <td class="text-sm {{ $deal->is_overdue ? 'text-danger text-bold' : 'text-secondary' }}">
                                            {{ $deal->expected_close_date?->format('M d, Y') ?? '—' }}
                                        </td>
                                        <td class="text-sm">{{ $deal->assignee?->name ?? '—' }}</td>
                                        <td>
                                            <div class="table-actions">
                                                <a href="{{ route('deals.show', $deal) }}" class="btn btn-ghost btn-icon btn-sm"><i class="fas fa-eye"></i></a>
                                                <a href="{{ route('deals.edit', $deal) }}" class="btn btn-ghost btn-icon btn-sm"><i class="fas fa-edit"></i></a>
                                                @if(!in_array($deal->stage,['closed_won','closed_lost']))
                                                    <form method="POST" action="{{ route('deals.mark-won', $deal) }}" style="display:inline;">@csrf
                                                        <button type="submit" class="btn btn-ghost btn-icon btn-sm text-success" title="Won"><i class="fas fa-trophy"></i></button>
                                                    </form>
                                                @endif
                                                <button class="btn btn-ghost btn-icon btn-sm text-danger" onclick="confirmDelete('{{ route('deals.destroy', $deal) }}')"><i class="fas fa-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="bulk-actions-bar" id="bulkActionsBar" style="display:none;">
                        <form method="POST" action="{{ route('deals.bulk-action') }}">@csrf
                            <div id="bulkIdsContainer"></div>
                            <div class="bulk-actions-inner">
                                <span class="bulk-count"><span id="selectedCount">0</span> selected</span>
                                <select name="action" class="form-control" style="width:auto;" required onchange="handleBulkChange(this)">
                                    <option value="">Action...</option>
                                    <option value="change_stage">Change Stage</option>
                                    <option value="assign">Reassign</option>
                                    <option value="delete">Delete</option>
                                </select>
                                <select name="stage" id="bulkStage" class="form-control" style="width:auto;display:none;">
                                    @foreach($stageOptions as $s) <option value="{{ $s }}">{{ ucwords(str_replace('_',' ',$s)) }}</option> @endforeach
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
                            <div class="pagination-info">Showing {{ $deals->firstItem()??0 }} to {{ $deals->lastItem()??0 }} of {{ $deals->total() }}</div>
                            {{ $deals->links() }}
                        </div>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-handshake"></i><h3>No deals found</h3>
                        <a href="{{ route('deals.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Deal</a>
                    </div>
                @endif
            </div>
        </div>
    @endif
@endsection

@push('styles')
<style>
    .pipeline-board{display:flex;gap:14px;overflow-x:auto;padding-bottom:20px;min-height:550px}
    .pipeline-column{min-width:270px;max-width:290px;flex:1;background:var(--gray-50);border-radius:var(--radius-lg);display:flex;flex-direction:column}
    .pipeline-column-header{padding:14px 16px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid var(--border-color);background:var(--bg-card);border-radius:var(--radius-lg) var(--radius-lg) 0 0}
    .pipeline-column-title{font-weight:700;font-size:0.85rem;display:block}
    .pipeline-column-value{font-size:0.75rem;color:var(--text-secondary)}
    .pipeline-column-count{background:var(--gray-200);padding:2px 10px;border-radius:var(--radius-full);font-size:0.72rem;font-weight:700}
    .pipeline-column-body{padding:10px;flex:1;overflow-y:auto;min-height:200px}
    .pipeline-column-body.drag-over{background:var(--primary-50);border-radius:0 0 var(--radius-lg) var(--radius-lg)}
    .pipeline-card{background:var(--bg-card);border-radius:var(--radius);border:1px solid var(--border-color);padding:14px;margin-bottom:10px;cursor:grab;transition:var(--transition);box-shadow:var(--shadow-sm);position:relative}
    .pipeline-card:hover{box-shadow:var(--shadow-md);transform:translateY(-1px)}
    .pipeline-card.dragging{opacity:.5}
    .pipeline-card-title{font-weight:600;font-size:0.85rem;color:var(--text-primary);display:block;margin-bottom:6px}
    .pipeline-card-title:hover{color:var(--primary)}
    .pipeline-card-value{font-weight:700;font-size:1.05rem;color:var(--text-primary);margin-bottom:8px}
    .pipeline-card-meta{display:flex;flex-direction:column;gap:3px;margin-bottom:10px;font-size:0.75rem;color:var(--text-secondary)}
    .pipeline-card-meta i{width:14px;margin-right:2px}
    .pipeline-card-footer{display:flex;align-items:center;justify-content:space-between}
    .pipeline-card-avatar{width:24px;height:24px;border-radius:50%;object-fit:cover}
    .pipeline-card-overdue{margin-top:8px;padding:4px 8px;background:var(--danger-light);color:var(--danger);border-radius:var(--radius-sm);font-size:0.7rem;font-weight:600}
    .prob-bar{width:60px;height:5px;background:var(--gray-200);border-radius:3px;overflow:hidden;display:inline-block;vertical-align:middle}
    .prob-fill{height:100%;background:var(--primary);border-radius:3px}
    .pipeline-card-prob{display:flex;align-items:center;gap:6px;font-size:0.72rem;color:var(--text-secondary)}
    .bulk-actions-bar{padding:12px 22px;background:var(--primary-50);border-top:1px solid var(--border-color)}
    .bulk-actions-inner{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
    .bulk-count{font-weight:600;font-size:0.85rem;color:var(--primary)}
</style>
@endpush

@push('scripts')
<script>
// Pipeline Drag & Drop
document.querySelectorAll('.pipeline-card').forEach(card=>{
    card.addEventListener('dragstart',e=>{e.dataTransfer.setData('text/plain',card.dataset.id);card.classList.add('dragging')});
    card.addEventListener('dragend',()=>card.classList.remove('dragging'));
});
document.querySelectorAll('.pipeline-column-body').forEach(col=>{
    col.addEventListener('dragover',e=>{e.preventDefault();col.classList.add('drag-over')});
    col.addEventListener('dragleave',()=>col.classList.remove('drag-over'));
    col.addEventListener('drop',e=>{
        e.preventDefault();col.classList.remove('drag-over');
        const dealId=e.dataTransfer.getData('text/plain');
        const newStage=col.dataset.stage;
        fetch(`/deals/${dealId}/update-stage`,{
            method:'PATCH',
            headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json'},
            body:JSON.stringify({stage:newStage})
        }).then(r=>r.json()).then(d=>{if(d.success)location.reload()}).catch(err=>console.error(err));
    });
});

// Table helpers
function sortTable(f){const u=new URL(window.location);u.searchParams.set('sort_by',f);u.searchParams.set('sort_order',u.searchParams.get('sort_order')==='asc'?'desc':'asc');window.location=u}
function toggleSelectAll(el){document.querySelectorAll('.row-checkbox').forEach(c=>c.checked=el.checked);updateBulkBar()}
document.addEventListener('change',e=>{if(e.target.classList.contains('row-checkbox'))updateBulkBar()});
function updateBulkBar(){
    const ck=document.querySelectorAll('.row-checkbox:checked');
    document.getElementById('selectedCount').textContent=ck.length;
    const c=document.getElementById('bulkIdsContainer');c.innerHTML='';
    ck.forEach(cb=>{const i=document.createElement('input');i.type='hidden';i.name='deal_ids[]';i.value=cb.value;c.appendChild(i)});
    document.getElementById('bulkActionsBar').style.display=ck.length>0?'block':'none';
}
function handleBulkChange(el){
    document.getElementById('bulkStage').style.display=el.value==='change_stage'?'inline-block':'none';
    document.getElementById('bulkAssign').style.display=el.value==='assign'?'inline-block':'none';
}
</script>
@endpush