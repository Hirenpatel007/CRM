@extends('layouts.app')

@section('title', $deal->title)

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('deals.index') }}">Deals</a>
    <span class="separator">/</span>
    <span class="current">{{ Str::limit($deal->title, 30) }}</span>
@endsection

@section('content')
    <div class="page-header">
        <div>
            <h1 style="margin-bottom:4px;">{{ $deal->title }}</h1>
            <div class="d-flex align-center gap-1 flex-wrap">
                <span class="badge" style="background:{{ get_stage_color($deal->stage) }}20;color:{{ get_stage_color($deal->stage) }};font-size:0.8rem;">{{ $deal->stage_label }}</span>
                <span class="badge" style="background:{{ get_priority_color($deal->priority) }}20;color:{{ get_priority_color($deal->priority) }};">{{ ucfirst($deal->priority) }}</span>
                @if($deal->is_overdue) <span class="badge badge-danger">Overdue</span> @endif
            </div>
        </div>
        <div class="page-header-actions">
            @if(!in_array($deal->stage,['closed_won','closed_lost']))
                <form method="POST" action="{{ route('deals.mark-won', $deal) }}" style="display:inline;">@csrf
                    <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-trophy"></i> Mark Won</button>
                </form>
                <button class="btn btn-outline-danger btn-sm" onclick="document.getElementById('lostModal').classList.add('show')">
                    <i class="fas fa-times-circle"></i> Mark Lost
                </button>
            @else
                <form method="POST" action="{{ route('deals.reopen', $deal) }}" style="display:inline;">@csrf
                    <button type="submit" class="btn btn-outline-primary btn-sm"><i class="fas fa-redo"></i> Reopen Deal</button>
                </form>
            @endif
            <a href="{{ route('deals.edit', $deal) }}" class="btn btn-primary"><i class="fas fa-edit"></i> Edit</a>
            <button class="btn btn-outline-danger btn-sm" onclick="confirmDelete('{{ route('deals.destroy', $deal) }}')"><i class="fas fa-trash"></i></button>
        </div>
    </div>

    <!-- Stage Progress -->
    <div class="card mb-3">
        <div class="card-body">
            <div class="stage-progress">
                @foreach(['prospecting','qualification','proposal','negotiation','closed_won'] as $s)
                    @php
                        $stageOrder = ['prospecting'=>1,'qualification'=>2,'proposal'=>3,'negotiation'=>4,'closed_won'=>5,'closed_lost'=>5];
                        $current = $stageOrder[$deal->stage] ?? 0;
                        $this_stage = $stageOrder[$s];
                        $isActive = $this_stage <= $current && $deal->stage !== 'closed_lost';
                        $isCurrent = $deal->stage === $s;
                    @endphp
                    <div class="stage-step {{ $isActive ? 'active' : '' }} {{ $isCurrent ? 'current' : '' }}">
                        <div class="stage-step-dot" style="{{ $isActive ? 'background:'.get_stage_color($s) : '' }}"></div>
                        <span class="stage-step-label">{{ ucwords(str_replace('_',' ',$s)) }}</span>
                    </div>
                    @if(!$loop->last)
                        <div class="stage-step-line {{ $isActive && !$isCurrent ? 'active' : '' }}"></div>
                    @endif
                @endforeach
            </div>
        </div>
    </div>

    <!-- Deal Value Card -->
    <div class="stats-grid" style="grid-template-columns: repeat(5, 1fr);">
        <div class="stat-card">
            <div class="stat-card-info"><h3>Deal Value</h3><div class="stat-card-value">{{ $deal->formatted_value }}</div></div>
            <div class="stat-card-icon icon-success"><i class="fas fa-dollar-sign"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Weighted Value</h3><div class="stat-card-value">{{ format_currency($deal->weighted_value) }}</div></div>
            <div class="stat-card-icon icon-purple"><i class="fas fa-balance-scale"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Probability</h3><div class="stat-card-value">{{ $deal->probability }}%</div></div>
            <div class="stat-card-icon icon-info"><i class="fas fa-percentage"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Days Open</h3><div class="stat-card-value">{{ $dealStats['days_open'] }}</div></div>
            <div class="stat-card-icon icon-warning"><i class="fas fa-clock"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Open Tasks</h3><div class="stat-card-value">{{ $dealStats['open_tasks'] }}</div></div>
            <div class="stat-card-icon icon-primary"><i class="fas fa-tasks"></i></div>
        </div>
    </div>

    <div class="detail-grid">
        <div class="detail-main">
            <div class="card">
                <div class="tabs">
                    <button class="tab active" onclick="switchTab('overview')">Overview</button>
                    <button class="tab" onclick="switchTab('tasks')">Tasks ({{ $deal->tasks->count() }})</button>
                    <button class="tab" onclick="switchTab('notes')">Notes ({{ $deal->dealNotes->count() }})</button>
                    <button class="tab" onclick="switchTab('activity')">Activity</button>
                </div>

                <div class="tab-content active" id="tab-overview">
                    <div class="card-body">
                        <div class="detail-info-grid">
                            <div class="detail-info-item"><span class="detail-label">Contact</span><span class="detail-value">@if($deal->contact)<a href="{{ route('contacts.show',$deal->contact) }}">{{ $deal->contact->full_name }}</a>@else — @endif</span></div>
                            <div class="detail-info-item"><span class="detail-label">Company</span><span class="detail-value">@if($deal->company)<a href="{{ route('companies.show',$deal->company) }}">{{ $deal->company->name }}</a>@else — @endif</span></div>
                            <div class="detail-info-item"><span class="detail-label">Expected Close</span><span class="detail-value {{ $deal->is_overdue?'text-danger':'' }}">{{ $deal->expected_close_date?->format('M d, Y') ?? '—' }}</span></div>
                            <div class="detail-info-item"><span class="detail-label">Actual Close</span><span class="detail-value">{{ $deal->actual_close_date?->format('M d, Y') ?? '—' }}</span></div>
                            <div class="detail-info-item"><span class="detail-label">Assigned To</span><span class="detail-value">{{ $deal->assignee?->name ?? '—' }}</span></div>
                            <div class="detail-info-item"><span class="detail-label">Created By</span><span class="detail-value">{{ $deal->creator?->name ?? '—' }}</span></div>
                            <div class="detail-info-item"><span class="detail-label">Lead</span><span class="detail-value">@if($deal->lead)<a href="{{ route('leads.show',$deal->lead) }}">{{ $deal->lead->title }}</a>@else — @endif</span></div>
                            <div class="detail-info-item"><span class="detail-label">Days in Stage</span><span class="detail-value">{{ $dealStats['days_in_stage'] }} days</span></div>
                        </div>
                        @if($deal->description)<div class="mt-3"><h4 class="text-sm text-bold mb-1">Description</h4><p class="text-secondary">{{ $deal->description }}</p></div>@endif
                        @if($deal->tags->count()>0)<div class="mt-2"><div class="tags-list">@foreach($deal->tags as $tag)<span class="tag" style="border-color:{{$tag->color}};color:{{$tag->color}};"><span class="badge-dot" style="background:{{$tag->color}};"></span> {{$tag->name}}</span>@endforeach</div></div>@endif

                        @if($stageHistory->count()>0)
                            <div class="mt-3"><h4 class="text-sm text-bold mb-1">Stage History</h4>
                                @foreach($stageHistory as $history)
                                    <div class="d-flex align-center gap-1 mb-1" style="font-size:0.82rem;">
                                        <i class="fas fa-arrow-right text-primary"></i>
                                        <span>{{ $history->description }}</span>
                                        <span class="text-secondary">· {{ $history->created_at?->diffForHumans() }}</span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <div class="tab-content" id="tab-tasks">
                    <div class="card-body p-0">
                        @forelse($deal->tasks as $task)
                            <div class="task-item">
                                <div class="task-check"><button class="task-check-btn {{ $task->status==='completed'?'completed':'' }}" onclick="toggleTask({{$task->id}})"><i class="fas {{ $task->status==='completed'?'fa-check-circle':'fa-circle' }}"></i></button></div>
                                <div class="task-info">
                                    <a href="{{ route('tasks.show',$task) }}" class="task-title">{{ $task->title }}</a>
                                    <div class="task-meta">
                                        <span class="badge badge-{{ $task->priority==='urgent'?'danger':($task->priority==='high'?'warning':'secondary') }}">{{ ucfirst($task->priority) }}</span>
                                        @if($task->due_date)<span class="{{ $task->is_overdue?'text-danger':'text-secondary' }}">Due: {{ $task->due_date->format('M d') }}</span>@endif
                                    </div>
                                </div>
                            </div>
                        @empty <div class="empty-state" style="padding:40px;"><p>No tasks</p></div> @endforelse
                    </div>
                </div>

                <div class="tab-content" id="tab-notes">
                    <div class="card-body">
                        <form method="POST" action="{{ route('notes.store') }}" class="mb-3">@csrf
                            <input type="hidden" name="noteable_type" value="deal"><input type="hidden" name="noteable_id" value="{{ $deal->id }}">
                            <textarea name="body" class="form-control mb-1" rows="3" placeholder="Add a note..." required></textarea>
                            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Note</button>
                        </form>
                        @forelse($deal->dealNotes as $note)
                            <div class="note-item">
                                <div class="note-header"><span class="badge badge-secondary"><i class="{{ $note->type_icon }}"></i> {{ $note->type_label }}</span><span class="text-sm text-secondary">{{ $note->creator?->name }} · {{ $note->created_at?->diffForHumans() }}</span></div>
                                <p class="note-body">{{ $note->body }}</p>
                            </div>
                        @empty <div class="empty-state" style="padding:20px;"><p>No notes</p></div> @endforelse
                    </div>
                </div>

                <div class="tab-content" id="tab-activity">
                    <div class="card-body p-0">
                        <div class="activity-feed">
                            @forelse($deal->dealActivities as $a)
                                <div class="activity-item"><div class="activity-icon" style="color:{{$a->type_color}}"><i class="{{$a->type_icon}}"></i></div><div class="activity-content"><p class="activity-text">{{$a->description}}</p><span class="activity-time">{{$a->time_ago}} @if($a->user)· {{$a->user->name}}@endif</span></div></div>
                            @empty <div class="empty-state" style="padding:40px;"><p>No activities</p></div> @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="detail-sidebar">
            <div class="card mb-3"><div class="card-body">
                <div class="detail-sidebar-item"><span class="detail-label">Stage</span><span class="badge" style="background:{{ get_stage_color($deal->stage) }}20;color:{{ get_stage_color($deal->stage) }};">{{ $deal->stage_label }}</span></div>
                <div class="detail-sidebar-item"><span class="detail-label">Created</span><span class="text-sm">{{ $deal->created_at->format('M d, Y') }}</span></div>
                <div class="detail-sidebar-item"><span class="detail-label">Updated</span><span class="text-sm">{{ $deal->updated_at?->diffForHumans() }}</span></div>
            </div></div>
            <div class="card mb-3"><div class="card-header"><h3>Quick Actions</h3></div><div class="card-body">
                <a href="{{ route('tasks.create',['taskable_type'=>'deal','taskable_id'=>$deal->id]) }}" class="btn btn-outline-secondary btn-block btn-sm mb-1"><i class="fas fa-tasks"></i> Add Task</a>
                @if($deal->contact && $deal->contact->email)<a href="mailto:{{ $deal->contact->email }}" class="btn btn-outline-secondary btn-block btn-sm"><i class="fas fa-envelope"></i> Email Contact</a>@endif
            </div></div>
        </div>
    </div>

    {{-- Lost Modal --}}
    @if(!in_array($deal->stage,['closed_won','closed_lost']))
    <div class="modal-overlay" id="lostModal">
        <div class="modal"><div class="modal-header"><h3><i class="fas fa-times-circle text-danger"></i> Mark as Lost</h3><button class="modal-close" onclick="document.getElementById('lostModal').classList.remove('show')"><i class="fas fa-times"></i></button></div>
            <form method="POST" action="{{ route('deals.mark-lost',$deal) }}">@csrf
                <div class="modal-body"><div class="form-group"><label>Reason (optional)</label><textarea name="reason" class="form-control" rows="3" placeholder="Why was this deal lost?"></textarea></div></div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" onclick="document.getElementById('lostModal').classList.remove('show')">Cancel</button><button type="submit" class="btn btn-danger"><i class="fas fa-times-circle"></i> Mark Lost</button></div>
            </form>
        </div>
    </div>
    @endif
@endsection

@push('styles')
<style>
    .detail-grid{display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start}
    .detail-info-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
    .detail-info-item{display:flex;flex-direction:column;gap:4px}
    .detail-label{font-size:.78rem;font-weight:500;color:var(--text-secondary);text-transform:uppercase}
    .detail-value{font-size:.9rem;color:var(--text-primary)}
    .detail-sidebar-item{display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid var(--border-light)}
    .detail-sidebar-item:last-child{border-bottom:none}
    .note-item{padding:14px;background:var(--gray-50);border-radius:var(--radius);margin-bottom:12px}
    .note-header{display:flex;justify-content:space-between;margin-bottom:8px}
    .note-body{font-size:.88rem;color:var(--text-secondary)}
    .task-item{display:flex;align-items:flex-start;gap:12px;padding:14px 22px;border-bottom:1px solid var(--border-light)}
    .task-item:last-child{border-bottom:none}
    .task-check-btn{background:none;border:none;cursor:pointer;font-size:1.2rem;color:var(--gray-400)}
    .task-check-btn:hover,.task-check-btn.completed{color:var(--success)}
    .task-title{font-weight:500;font-size:.9rem;color:var(--text-primary);display:block;margin-bottom:4px}
    .task-title:hover{color:var(--primary)}
    .task-meta{display:flex;align-items:center;gap:10px;font-size:.78rem}
    .activity-item{display:flex;align-items:flex-start;gap:12px;padding:12px 22px;border-bottom:1px solid var(--border-light)}
    .activity-item:last-child{border-bottom:none}
    .activity-icon{width:32px;height:32px;display:flex;align-items:center;justify-content:center;background:var(--gray-100);border-radius:50%;font-size:.85rem;flex-shrink:0}
    .activity-text{font-size:.85rem;font-weight:450;margin-bottom:2px}
    .activity-time{font-size:.75rem;color:var(--text-secondary)}
    .stage-progress{display:flex;align-items:center;justify-content:center;gap:0;padding:10px 0}
    .stage-step{display:flex;flex-direction:column;align-items:center;gap:6px;position:relative;z-index:1}
    .stage-step-dot{width:20px;height:20px;border-radius:50%;background:var(--gray-300);transition:var(--transition)}
    .stage-step.active .stage-step-dot{background:var(--primary)}
    .stage-step.current .stage-step-dot{background:var(--primary);box-shadow:0 0 0 4px var(--primary-50);transform:scale(1.2)}
    .stage-step-label{font-size:.72rem;font-weight:500;color:var(--text-secondary);white-space:nowrap}
    .stage-step.active .stage-step-label{color:var(--primary);font-weight:600}
    .stage-step-line{flex:1;height:3px;background:var(--gray-200);min-width:40px}
    .stage-step-line.active{background:var(--primary)}
    @media(max-width:1024px){.detail-grid{grid-template-columns:1fr}.detail-info-grid{grid-template-columns:1fr}.stage-progress{flex-wrap:wrap}}
</style>
@endpush

@push('scripts')
<script>
function switchTab(n){document.querySelectorAll('.tab').forEach(t=>t.classList.remove('active'));document.querySelectorAll('.tab-content').forEach(c=>c.classList.remove('active'));event.target.classList.add('active');document.getElementById('tab-'+n).classList.add('active')}
function toggleTask(id){fetch(`/tasks/${id}/toggle-complete`,{method:'PATCH',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json'}}).then(r=>r.json()).then(d=>{if(d.success)location.reload()})}
</script>
@endpush
