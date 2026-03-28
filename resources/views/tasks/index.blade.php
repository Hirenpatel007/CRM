@extends('layouts.app')

@section('title', 'Tasks')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span><span class="current">Tasks</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-tasks"></i> Tasks</h1>
        <div class="page-header-actions">
            <div class="btn-group">
                <a href="{{ route('tasks.index', array_merge(request()->all(),['view'=>'list'])) }}" class="btn btn-sm {{ $viewMode==='list'?'btn-primary':'btn-secondary' }}"><i class="fas fa-list"></i></a>
                <a href="{{ route('tasks.index', array_merge(request()->all(),['view'=>'board'])) }}" class="btn btn-sm {{ $viewMode==='board'?'btn-primary':'btn-secondary' }}"><i class="fas fa-columns"></i></a>
                <a href="{{ route('tasks.index', array_merge(request()->all(),['view'=>'calendar'])) }}" class="btn btn-sm {{ $viewMode==='calendar'?'btn-primary':'btn-secondary' }}"><i class="fas fa-calendar"></i></a>
            </div>
            <a href="{{ route('tasks.index',['my_tasks'=>1]) }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-user"></i> My Tasks</a>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> New Task</a>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid" style="grid-template-columns: repeat(5, 1fr);">
        <div class="stat-card">
            <div class="stat-card-info"><h3>My Open</h3><div class="stat-card-value">{{ $stats['my_open'] }}</div></div>
            <div class="stat-card-icon icon-primary"><i class="fas fa-user-clock"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Due Today</h3><div class="stat-card-value">{{ $stats['due_today'] }}</div></div>
            <div class="stat-card-icon icon-warning"><i class="fas fa-calendar-day"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Overdue</h3><div class="stat-card-value">{{ $stats['overdue'] }}</div></div>
            <div class="stat-card-icon icon-danger"><i class="fas fa-exclamation-triangle"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>In Progress</h3><div class="stat-card-value">{{ $stats['in_progress'] }}</div></div>
            <div class="stat-card-icon icon-info"><i class="fas fa-spinner"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info"><h3>Completed Today</h3><div class="stat-card-value">{{ $stats['completed_today'] }}</div></div>
            <div class="stat-card-icon icon-success"><i class="fas fa-check-circle"></i></div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('tasks.index') }}" class="filter-bar">
                <input type="hidden" name="view" value="{{ $viewMode }}">
                <div class="search-input"><i class="fas fa-search"></i><input type="text" name="search" class="form-control" placeholder="Search tasks..." value="{{ request('search') }}"></div>
                <select name="status" class="form-control"><option value="">All Status</option>@foreach($statusOptions as $s)<option value="{{$s}}" {{ request('status')===$s?'selected':'' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>@endforeach</select>
                <select name="priority" class="form-control"><option value="">All Priority</option>@foreach($priorityOptions as $p)<option value="{{$p}}" {{ request('priority')===$p?'selected':'' }}>{{ ucfirst($p) }}</option>@endforeach</select>
                <select name="type" class="form-control"><option value="">All Types</option>@foreach($typeOptions as $t)<option value="{{$t}}" {{ request('type')===$t?'selected':'' }}>{{ ucwords(str_replace('_',' ',$t)) }}</option>@endforeach</select>
                <select name="assigned_to" class="form-control"><option value="">All Assignees</option>@foreach($users as $id=>$name)<option value="{{$id}}" {{ request('assigned_to')==$id?'selected':'' }}>{{$name}}</option>@endforeach</select>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
                @if(request()->hasAny(['search','status','priority','type','assigned_to','overdue','due_today','my_tasks']))
                    <a href="{{ route('tasks.index',['view'=>$viewMode]) }}" class="btn btn-ghost btn-sm"><i class="fas fa-times"></i> Clear</a>
                @endif
            </form>
        </div>
    </div>

    @if($viewMode === 'board')
        {{-- ═══ BOARD VIEW ═══ --}}
        <div class="kanban-board">
            @foreach(['pending','in_progress','completed','cancelled'] as $status)
                @php $statusTasks = $tasks[$status] ?? collect(); @endphp
                <div class="kanban-column">
                    <div class="kanban-column-header">
                        <span class="kanban-column-title"><span class="badge-dot" style="background:{{ get_status_color($status) }};"></span> {{ ucwords(str_replace('_',' ',$status)) }}</span>
                        <span class="kanban-column-count">{{ $statusTasks->count() }}</span>
                    </div>
                    <div class="kanban-column-body" data-status="{{ $status }}">
                        @foreach($statusTasks as $task)
                            <div class="kanban-card" data-id="{{ $task->id }}" draggable="true">
                                <div class="kanban-card-header">
                                    <a href="{{ route('tasks.show',$task) }}" class="kanban-card-title">{{ Str::limit($task->title,30) }}</a>
                                    <span class="badge badge-{{ $task->priority==='urgent'?'danger':($task->priority==='high'?'warning':'secondary') }}" style="font-size:0.6rem;">{{ ucfirst($task->priority) }}</span>
                                </div>
                                <div class="kanban-card-body">
                                    <span class="text-sm text-secondary"><i class="{{ $task->type_icon }}"></i> {{ ucwords(str_replace('_',' ',$task->type)) }}</span>
                                    @if($task->due_date)
                                        <span class="text-sm {{ $task->is_overdue?'text-danger':'text-secondary' }}"><i class="fas fa-clock"></i> {{ $task->due_date->format('M d') }} @if($task->is_overdue)(Overdue)@endif</span>
                                    @endif
                                </div>
                                @if($task->assignee)
                                    <div class="kanban-card-footer">
                                        <div class="d-flex align-center gap-1"><img src="{{ $task->assignee->avatar_url }}" style="width:20px;height:20px;border-radius:50%;"><span class="text-sm">{{ $task->assignee->name }}</span></div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    @elseif($viewMode === 'calendar')
        {{-- ═══ CALENDAR VIEW ═══ --}}
        <div class="card">
            <div class="card-body">
                <div id="calendarView" style="min-height:500px;">
                    <div class="calendar-header">
                        <button class="btn btn-ghost btn-sm" id="calPrev"><i class="fas fa-chevron-left"></i></button>
                        <h3 id="calTitle">Loading...</h3>
                        <button class="btn btn-ghost btn-sm" id="calNext"><i class="fas fa-chevron-right"></i></button>
                    </div>
                    <div class="calendar-grid" id="calGrid"></div>
                </div>
            </div>
        </div>
    @else
        {{-- ═══ LIST VIEW ═══ --}}
        <div class="card">
            <div class="card-body p-0">
                @if($tasks->count() > 0)
                    <div class="table-wrapper">
                        <table class="table">
                            <thead><tr>
                                <th style="width:40px;"></th>
                                <th class="sortable" onclick="sortTable('title')">Task</th>
                                <th class="sortable" onclick="sortTable('status')">Status</th>
                                <th class="sortable" onclick="sortTable('priority')">Priority</th>
                                <th>Type</th>
                                <th class="sortable" onclick="sortTable('due_date')">Due Date</th>
                                <th>Assigned To</th>
                                <th>Related To</th>
                                <th>Actions</th>
                            </tr></thead>
                            <tbody>
                                @foreach($tasks as $task)
                                    <tr class="{{ $task->status==='completed'?'task-completed-row':'' }}">
                                        <td>
                                            <button class="task-check-btn {{ $task->status==='completed'?'completed':'' }}" onclick="toggleTask({{$task->id}})">
                                                <i class="fas {{ $task->status==='completed'?'fa-check-circle':'fa-circle' }}"></i>
                                            </button>
                                        </td>
                                        <td>
                                            <a href="{{ route('tasks.show',$task) }}" class="text-bold {{ $task->status==='completed'?'text-line-through':'' }}">{{ Str::limit($task->title,40) }}</a>
                                            @if($task->is_overdue) <span class="badge badge-danger" style="font-size:0.6rem;">Overdue</span> @endif
                                        </td>
                                        <td><span class="badge" style="background:{{ get_status_color($task->status) }}20;color:{{ get_status_color($task->status) }};">{{ $task->status_label }}</span></td>
                                        <td><span class="badge" style="background:{{ get_priority_color($task->priority) }}20;color:{{ get_priority_color($task->priority) }};">{{ ucfirst($task->priority) }}</span></td>
                                        <td><span class="text-sm"><i class="{{ $task->type_icon }}"></i> {{ ucwords(str_replace('_',' ',$task->type)) }}</span></td>
                                        <td class="text-sm {{ $task->is_overdue?'text-danger text-bold':'text-secondary' }}">
                                            {{ $task->due_date?->format('M d, Y') ?? '—' }}
                                            @if($task->due_time) <br><span class="text-muted">{{ $task->due_time }}</span> @endif
                                        </td>
                                        <td class="text-sm">{{ $task->assignee?->name ?? '—' }}</td>
                                        <td class="text-sm">
                                            @if($task->taskable)
                                                <span class="badge badge-secondary" style="font-size:0.65rem;">{{ class_basename($task->taskable_type) }}</span>
                                            @else — @endif
                                        </td>
                                        <td>
                                            <div class="table-actions">
                                                <a href="{{ route('tasks.show',$task) }}" class="btn btn-ghost btn-icon btn-sm"><i class="fas fa-eye"></i></a>
                                                <a href="{{ route('tasks.edit',$task) }}" class="btn btn-ghost btn-icon btn-sm"><i class="fas fa-edit"></i></a>
                                                <button class="btn btn-ghost btn-icon btn-sm text-danger" onclick="confirmDelete('{{ route('tasks.destroy',$task) }}')"><i class="fas fa-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">
                        <div class="pagination-wrapper">
                            <div class="pagination-info">Showing {{ $tasks->firstItem()??0 }} to {{ $tasks->lastItem()??0 }} of {{ $tasks->total() }}</div>
                            {{ $tasks->links() }}
                        </div>
                    </div>
                @else
                    <div class="empty-state"><i class="fas fa-tasks"></i><h3>No tasks found</h3><a href="{{ route('tasks.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Add Task</a></div>
                @endif
            </div>
        </div>
    @endif
@endsection

@push('styles')
<style>
    .kanban-board{display:flex;gap:16px;overflow-x:auto;padding-bottom:20px;min-height:500px}
    .kanban-column{min-width:270px;max-width:300px;flex:1;background:var(--gray-100);border-radius:var(--radius-lg);display:flex;flex-direction:column}
    .kanban-column-header{padding:14px 16px;display:flex;align-items:center;justify-content:space-between;border-bottom:2px solid var(--border-color)}
    .kanban-column-title{font-weight:600;font-size:.88rem;display:flex;align-items:center;gap:8px}
    .kanban-column-count{background:var(--gray-300);padding:2px 8px;border-radius:var(--radius-full);font-size:.72rem;font-weight:600}
    .kanban-column-body{padding:12px;flex:1;overflow-y:auto;min-height:200px}
    .kanban-column-body.drag-over{background:var(--primary-50)}
    .kanban-card{background:var(--bg-card);border-radius:var(--radius);border:1px solid var(--border-color);padding:14px;margin-bottom:10px;cursor:grab;box-shadow:var(--shadow-sm)}
    .kanban-card:hover{box-shadow:var(--shadow-md)}
    .kanban-card.dragging{opacity:.5}
    .kanban-card-header{display:flex;align-items:flex-start;justify-content:space-between;gap:8px;margin-bottom:8px}
    .kanban-card-title{font-weight:600;font-size:.85rem;color:var(--text-primary)}
    .kanban-card-title:hover{color:var(--primary)}
    .kanban-card-body{display:flex;flex-direction:column;gap:4px;margin-bottom:8px}
    .kanban-card-footer{display:flex;align-items:center;justify-content:space-between}
    .task-check-btn{background:none;border:none;cursor:pointer;font-size:1.2rem;color:var(--gray-400);padding:0}
    .task-check-btn:hover,.task-check-btn.completed{color:var(--success)}
    .task-completed-row{opacity:.6}
    .text-line-through{text-decoration:line-through}
    .calendar-header{display:flex;align-items:center;justify-content:center;gap:20px;margin-bottom:20px}
    .calendar-header h3{min-width:200px;text-align:center}
    .calendar-grid{display:grid;grid-template-columns:repeat(7,1fr);gap:4px}
    .calendar-day-header{padding:8px;text-align:center;font-weight:600;font-size:.78rem;color:var(--text-secondary)}
    .calendar-day{min-height:80px;padding:6px;border:1px solid var(--border-light);border-radius:var(--radius-sm);font-size:.78rem}
    .calendar-day.today{background:var(--primary-50);border-color:var(--primary)}
    .calendar-day.other-month{opacity:.4}
    .calendar-day-num{font-weight:600;margin-bottom:4px}
    .calendar-event{padding:2px 6px;border-radius:3px;font-size:.68rem;margin-bottom:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;cursor:pointer;color:#fff}
    .calendar-event:hover{opacity:.85}
</style>
@endpush

@push('scripts')
<script>
function sortTable(f){const u=new URL(window.location);u.searchParams.set('sort_by',f);u.searchParams.set('sort_order',u.searchParams.get('sort_order')==='asc'?'desc':'asc');window.location=u}
function toggleTask(id){fetch(`/tasks/${id}/toggle-complete`,{method:'PATCH',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json'}}).then(r=>r.json()).then(d=>{if(d.success)location.reload()})}

// Board Drag & Drop
document.querySelectorAll('.kanban-card').forEach(card=>{
    card.addEventListener('dragstart',e=>{e.dataTransfer.setData('text/plain',card.dataset.id);card.classList.add('dragging')});
    card.addEventListener('dragend',()=>card.classList.remove('dragging'));
});
document.querySelectorAll('.kanban-column-body').forEach(col=>{
    col.addEventListener('dragover',e=>{e.preventDefault();col.classList.add('drag-over')});
    col.addEventListener('dragleave',()=>col.classList.remove('drag-over'));
    col.addEventListener('drop',e=>{
        e.preventDefault();col.classList.remove('drag-over');
        const taskId=e.dataTransfer.getData('text/plain');
        fetch(`/tasks/${taskId}/update-status`,{method:'PATCH',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json'},body:JSON.stringify({status:col.dataset.status})}).then(r=>r.json()).then(d=>{if(d.success)location.reload()});
    });
});

// Simple Calendar
@if($viewMode === 'calendar')
document.addEventListener('DOMContentLoaded',function(){
    let currentDate = new Date();
    const grid = document.getElementById('calGrid');
    const title = document.getElementById('calTitle');
@php
    $mappedTasks = is_iterable($tasks) ? collect($tasks->items() ?? $tasks)->map(fn($t) => ['id' => $t->id, 'title' => $t->title, 'due_date' => $t->due_date?->format('Y-m-d'), 'priority' => $t->priority, 'status' => $t->status])->values() : [];
@endphp
    let tasksData = @json($mappedTasks);

    function renderCalendar(date){
        const year=date.getFullYear(), month=date.getMonth();
        const firstDay=new Date(year,month,1).getDay();
        const daysInMonth=new Date(year,month+1,0).getDate();
        const today=new Date();
        title.textContent=date.toLocaleDateString('en-US',{month:'long',year:'numeric'});
        grid.innerHTML='';
        ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'].forEach(d=>{
            grid.innerHTML+=`<div class="calendar-day-header">${d}</div>`;
        });
        for(let i=0;i<firstDay;i++){
            grid.innerHTML+=`<div class="calendar-day other-month"></div>`;
        }
        for(let d=1;d<=daysInMonth;d++){
            const dateStr=`${year}-${String(month+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
            const isToday=today.getFullYear()===year&&today.getMonth()===month&&today.getDate()===d;
            const dayTasks=tasksData.filter(t=>t.due_date===dateStr);
            let eventsHtml='';
            dayTasks.forEach(t=>{
                const colors={low:'#10B981',medium:'#F59E0B',high:'#F97316',urgent:'#EF4444'};
                eventsHtml+=`<a href="/tasks/${t.id}" class="calendar-event" style="background:${colors[t.priority]||'#6B7280'}" title="${t.title}">${t.title}</a>`;
            });
            grid.innerHTML+=`<div class="calendar-day ${isToday?'today':''}"><div class="calendar-day-num">${d}</div>${eventsHtml}</div>`;
        }
    }
    renderCalendar(currentDate);
    document.getElementById('calPrev').onclick=()=>{currentDate.setMonth(currentDate.getMonth()-1);renderCalendar(currentDate)};
    document.getElementById('calNext').onclick=()=>{currentDate.setMonth(currentDate.getMonth()+1);renderCalendar(currentDate)};
});
@endif
</script>
@endpush
