@extends('layouts.app')

@section('title', $lead->title)

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('leads.index') }}">Leads</a>
    <span class="separator">/</span>
    <span class="current">{{ Str::limit($lead->title, 30) }}</span>
@endsection

@section('content')
    <div class="page-header">
        <div>
            <h1 style="margin-bottom:4px;">{{ $lead->title }}</h1>
            <div class="d-flex align-center gap-1">
                <span class="badge" style="background:{{ get_status_color($lead->status) }}20;color:{{ get_status_color($lead->status) }};">{{ $lead->status_label }}</span>
                <span class="badge" style="background:{{ get_priority_color($lead->priority) }}20;color:{{ get_priority_color($lead->priority) }};">{{ ucfirst($lead->priority) }}</span>
                @if($lead->is_overdue) <span class="badge badge-danger">Overdue</span> @endif
                @if($lead->score >= 70) <span class="badge badge-orange"><i class="fas fa-fire-alt"></i> Hot Lead</span> @endif
            </div>
        </div>
        <div class="page-header-actions">
            @if(!in_array($lead->status, ['converted','lost']))
                <button class="btn btn-success" onclick="document.getElementById('convertModal').classList.add('show')">
                    <i class="fas fa-exchange-alt"></i> Convert to Deal
                </button>
            @endif
            <a href="{{ route('leads.edit', $lead) }}" class="btn btn-primary"><i class="fas fa-edit"></i> Edit</a>
            <button class="btn btn-outline-danger btn-sm" onclick="confirmDelete('{{ route('leads.destroy', $lead) }}')"><i class="fas fa-trash"></i></button>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid" style="grid-template-columns: repeat(5, 1fr);">
        <div class="stat-card">
            <div class="stat-card-info"><h3>Score</h3>
                <div class="stat-card-value" style="color:{{ $lead->score >= 70 ? 'var(--success)' : ($lead->score >= 40 ? 'var(--warning)' : 'var(--text-secondary)') }};">{{ $lead->score }}/100</div>
            </div>
            <div class="stat-card-icon icon-primary"><i class="fas fa-chart-line"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Est. Value</h3><div class="stat-card-value">{{ $lead->estimated_value ? format_currency($lead->estimated_value) : '—' }}</div></div>
            <div class="stat-card-icon icon-success"><i class="fas fa-dollar-sign"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Days Open</h3><div class="stat-card-value">{{ $leadStats['days_since_created'] }}</div></div>
            <div class="stat-card-icon icon-info"><i class="fas fa-clock"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Open Tasks</h3><div class="stat-card-value">{{ $leadStats['open_tasks'] }}</div></div>
            <div class="stat-card-icon icon-warning"><i class="fas fa-tasks"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Notes</h3><div class="stat-card-value">{{ $leadStats['total_notes'] }}</div></div>
            <div class="stat-card-icon icon-purple"><i class="fas fa-sticky-note"></i></div>
        </div>
    </div>

    <div class="detail-grid">
        <div class="detail-main">
            <div class="card">
                <div class="tabs">
                    <button class="tab active" onclick="switchTab('overview')">Overview</button>
                    <button class="tab" onclick="switchTab('tasks')">Tasks ({{ $lead->tasks->count() }})</button>
                    <button class="tab" onclick="switchTab('notes')">Notes ({{ $lead->leadNotes->count() }})</button>
                    <button class="tab" onclick="switchTab('activity')">Activity</button>
                </div>

                <div class="tab-content active" id="tab-overview">
                    <div class="card-body">
                        <div class="detail-info-grid">
                            <div class="detail-info-item"><span class="detail-label">Full Name</span><span class="detail-value">{{ $lead->full_name }}</span></div>
                            <div class="detail-info-item"><span class="detail-label">Email</span><span class="detail-value">@if($lead->email) <a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a> @else — @endif</span></div>
                            <div class="detail-info-item"><span class="detail-label">Phone</span><span class="detail-value">{{ $lead->phone ?? '—' }}</span></div>
                            <div class="detail-info-item"><span class="detail-label">Company</span><span class="detail-value">{{ $lead->company_name ?? '—' }}</span></div>
                            <div class="detail-info-item"><span class="detail-label">Job Title</span><span class="detail-value">{{ $lead->job_title ?? '—' }}</span></div>
                            <div class="detail-info-item"><span class="detail-label">Website</span><span class="detail-value">@if($lead->website) <a href="{{ $lead->website }}" target="_blank">{{ $lead->website }}</a> @else — @endif</span></div>
                            <div class="detail-info-item"><span class="detail-label">Source</span><span class="detail-value">{{ $lead->source ? ucwords(str_replace('_',' ',$lead->source)) : '—' }}</span></div>
                            <div class="detail-info-item"><span class="detail-label">Expected Close</span><span class="detail-value">{{ $lead->expected_close_date?->format('M d, Y') ?? '—' }}</span></div>
                            <div class="detail-info-item"><span class="detail-label">Assigned To</span><span class="detail-value">{{ $lead->assignee?->name ?? '—' }}</span></div>
                            <div class="detail-info-item"><span class="detail-label">Created By</span><span class="detail-value">{{ $lead->creator?->name ?? '—' }}</span></div>
                        </div>
                        @if($lead->description)
                            <div class="mt-3"><h4 class="text-sm text-bold mb-1">Description</h4><p class="text-secondary">{{ $lead->description }}</p></div>
                        @endif
                        @if($lead->tags->count()>0)
                            <div class="mt-2"><div class="tags-list">@foreach($lead->tags as $tag)<span class="tag" style="border-color:{{ $tag->color }};color:{{ $tag->color }};"><span class="badge-dot" style="background:{{ $tag->color }};"></span> {{ $tag->name }}</span>@endforeach</div></div>
                        @endif
                    </div>
                </div>

                <div class="tab-content" id="tab-tasks">
                    <div class="card-body p-0">
                        @forelse($lead->tasks as $task)
                            <div class="task-item">
                                <div class="task-check"><button class="task-check-btn {{ $task->status==='completed'?'completed':'' }}" onclick="toggleTask({{ $task->id }})"><i class="fas {{ $task->status==='completed'?'fa-check-circle':'fa-circle' }}"></i></button></div>
                                <div class="task-info">
                                    <a href="{{ route('tasks.show', $task) }}" class="task-title">{{ $task->title }}</a>
                                    <div class="task-meta">
                                        <span class="badge badge-{{ $task->priority==='urgent'?'danger':($task->priority==='high'?'warning':'secondary') }}">{{ ucfirst($task->priority) }}</span>
                                        @if($task->due_date) <span class="{{ $task->is_overdue?'text-danger':'text-secondary' }}">Due: {{ $task->due_date->format('M d') }}</span> @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state" style="padding:40px;"><p>No tasks</p></div>
                        @endforelse
                    </div>
                </div>

                <div class="tab-content" id="tab-notes">
                    <div class="card-body">
                        <form method="POST" action="{{ route('notes.store') }}" class="mb-3">
                            @csrf
                            <input type="hidden" name="noteable_type" value="lead">
                            <input type="hidden" name="noteable_id" value="{{ $lead->id }}">
                            <textarea name="body" class="form-control mb-1" rows="3" placeholder="Add a note..." required></textarea>
                            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Note</button>
                        </form>
                        @forelse($lead->leadNotes as $note)
                            <div class="note-item">
                                <div class="note-header">
                                    <span class="badge badge-secondary"><i class="{{ $note->type_icon }}"></i> {{ $note->type_label }}</span>
                                    <span class="text-sm text-secondary">{{ $note->creator?->name }} · {{ $note->created_at?->diffForHumans() }}</span>
                                </div>
                                <p class="note-body">{{ $note->body }}</p>
                            </div>
                        @empty
                            <div class="empty-state" style="padding:20px;"><p>No notes</p></div>
                        @endforelse
                    </div>
                </div>

                <div class="tab-content" id="tab-activity">
                    <div class="card-body p-0">
                        <div class="activity-feed">
                            @forelse($lead->leadActivities as $activity)
                                <div class="activity-item">
                                    <div class="activity-icon" style="color:{{ $activity->type_color }}"><i class="{{ $activity->type_icon }}"></i></div>
                                    <div class="activity-content">
                                        <p class="activity-text">{{ $activity->description }}</p>
                                        <span class="activity-time">{{ $activity->time_ago }} @if($activity->user) · {{ $activity->user->name }} @endif</span>
                                    </div>
                                </div>
                            @empty
                                <div class="empty-state" style="padding:40px;"><p>No activities</p></div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="detail-sidebar">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="detail-sidebar-item"><span class="detail-label">Status</span><span class="badge" style="background:{{ get_status_color($lead->status) }}20;color:{{ get_status_color($lead->status) }};">{{ $lead->status_label }}</span></div>
                    <div class="detail-sidebar-item"><span class="detail-label">Priority</span><span class="badge" style="background:{{ get_priority_color($lead->priority) }}20;color:{{ get_priority_color($lead->priority) }};">{{ ucfirst($lead->priority) }}</span></div>
                    <div class="detail-sidebar-item"><span class="detail-label">Score</span><span class="text-bold">{{ $lead->score }}/100</span></div>
                    <div class="detail-sidebar-item"><span class="detail-label">Created</span><span class="text-sm">{{ $lead->created_at->format('M d, Y') }}</span></div>
                    <div class="detail-sidebar-item"><span class="detail-label">Updated</span><span class="text-sm">{{ $lead->updated_at?->diffForHumans() }}</span></div>
                    @if($lead->converted_at)
                        <div class="detail-sidebar-item"><span class="detail-label">Converted</span><span class="text-sm text-success">{{ $lead->converted_at->format('M d, Y') }}</span></div>
                    @endif
                </div>
            </div>

            @if($lead->contact)
                <div class="card mb-3">
                    <div class="card-header"><h3>Linked Contact</h3></div>
                    <div class="card-body">
                        <a href="{{ route('contacts.show', $lead->contact) }}" class="d-flex align-center gap-1">
                            <img src="{{ $lead->contact->avatar_url }}" style="width:32px;height:32px;border-radius:50%;">
                            <span class="text-bold">{{ $lead->contact->full_name }}</span>
                        </a>
                    </div>
                </div>
            @endif

            <div class="card mb-3">
                <div class="card-header"><h3>Quick Actions</h3></div>
                <div class="card-body">
                    <a href="{{ route('tasks.create', ['taskable_type'=>'lead','taskable_id'=>$lead->id]) }}" class="btn btn-outline-secondary btn-block btn-sm mb-1"><i class="fas fa-tasks"></i> Add Task</a>
                    @if(!in_array($lead->status, ['converted','lost']))
                        <form method="POST" action="{{ route('leads.update-status', $lead) }}" class="mb-1">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="lost">
                            <button type="submit" class="btn btn-outline-danger btn-block btn-sm" onclick="return confirm('Mark as lost?')"><i class="fas fa-times"></i> Mark as Lost</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Convert Modal -->
    @if(!in_array($lead->status, ['converted','lost']))
    <div class="modal-overlay" id="convertModal">
        <div class="modal">
            <div class="modal-header">
                <h3><i class="fas fa-exchange-alt text-success"></i> Convert Lead to Deal</h3>
                <button class="modal-close" onclick="document.getElementById('convertModal').classList.remove('show')"><i class="fas fa-times"></i></button>
            </div>
            <form method="POST" action="{{ route('leads.convert', $lead) }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label>Deal Title</label>
                        <input type="text" name="deal_title" class="form-control" value="{{ $lead->title }}">
                    </div>
                    <div class="form-group">
                        <label>Deal Value ($)</label>
                        <input type="number" name="deal_value" class="form-control" value="{{ $lead->estimated_value }}" step="0.01" min="0">
                    </div>
                    <div class="form-group">
                        <label>Stage</label>
                        <select name="deal_stage" class="form-control">
                            <option value="prospecting">Prospecting</option>
                            <option value="qualification" selected>Qualification</option>
                            <option value="proposal">Proposal</option>
                            <option value="negotiation">Negotiation</option>
                        </select>
                    </div>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <span>A contact and company will be created automatically if not linked.</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('convertModal').classList.remove('show')">Cancel</button>
                    <button type="submit" class="btn btn-success"><i class="fas fa-exchange-alt"></i> Convert</button>
                </div>
            </form>
        </div>
    </div>
    @endif
@endsection

@push('styles')
<style>
    .detail-grid { display:grid; grid-template-columns:1fr 300px; gap:20px; align-items:start; }
    .detail-info-grid { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
    .detail-info-item { display:flex; flex-direction:column; gap:4px; }
    .detail-label { font-size:0.78rem; font-weight:500; color:var(--text-secondary); text-transform:uppercase; }
    .detail-value { font-size:0.9rem; color:var(--text-primary); }
    .detail-sidebar-item { display:flex; justify-content:space-between; align-items:center; padding:8px 0; border-bottom:1px solid var(--border-light); }
    .detail-sidebar-item:last-child { border-bottom:none; }
    .note-item { padding:14px; background:var(--gray-50); border-radius:var(--radius); margin-bottom:12px; }
    .note-header { display:flex; justify-content:space-between; margin-bottom:8px; }
    .note-body { font-size:0.88rem; color:var(--text-secondary); }
    .task-item { display:flex; align-items:flex-start; gap:12px; padding:14px 22px; border-bottom:1px solid var(--border-light); }
    .task-item:last-child { border-bottom:none; }
    .task-check-btn { background:none; border:none; cursor:pointer; font-size:1.2rem; color:var(--gray-400); }
    .task-check-btn:hover,.task-check-btn.completed { color:var(--success); }
    .task-title { font-weight:500; font-size:0.9rem; color:var(--text-primary); display:block; margin-bottom:4px; }
    .task-title:hover { color:var(--primary); }
    .task-meta { display:flex; align-items:center; gap:10px; font-size:0.78rem; }
    .activity-item { display:flex; align-items:flex-start; gap:12px; padding:12px 22px; border-bottom:1px solid var(--border-light); }
    .activity-item:last-child { border-bottom:none; }
    .activity-icon { width:32px; height:32px; display:flex; align-items:center; justify-content:center; background:var(--gray-100); border-radius:50%; font-size:0.85rem; flex-shrink:0; }
    .activity-text { font-size:0.85rem; font-weight:450; margin-bottom:2px; }
    .activity-time { font-size:0.75rem; color:var(--text-secondary); }
    @media (max-width:1024px) { .detail-grid { grid-template-columns:1fr; } .detail-info-grid { grid-template-columns:1fr; } }
</style>
@endpush

@push('scripts')
<script>
function switchTab(name) {
    document.querySelectorAll('.tab').forEach(t=>t.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(c=>c.classList.remove('active'));
    event.target.classList.add('active');
    document.getElementById('tab-'+name).classList.add('active');
}
function toggleTask(id) {
    fetch(`/tasks/${id}/toggle-complete`,{method:'PATCH',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json'}}).then(r=>r.json()).then(d=>{if(d.success)location.reload();});
}
</script>
@endpush
