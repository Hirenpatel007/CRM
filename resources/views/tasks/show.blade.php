@extends('layouts.app')

@section('title', $task->title)

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a><span class="separator">/</span>
    <a href="{{ route('tasks.index') }}">Tasks</a><span class="separator">/</span>
    <span class="current">{{ Str::limit($task->title,30) }}</span>
@endsection

@section('content')
    <div class="page-header">
        <div>
            <h1 style="margin-bottom:4px;" class="{{ $task->status==='completed'?'text-line-through':'' }}">
                <i class="{{ $task->type_icon }}" style="color:{{ get_priority_color($task->priority) }};"></i>
                {{ $task->title }}
            </h1>
            <div class="d-flex align-center gap-1">
                <span class="badge" style="background:{{ get_status_color($task->status) }}20;color:{{ get_status_color($task->status) }};">{{ $task->status_label }}</span>
                <span class="badge" style="background:{{ get_priority_color($task->priority) }}20;color:{{ get_priority_color($task->priority) }};">{{ ucfirst($task->priority) }}</span>
                <span class="badge badge-secondary"><i class="{{ $task->type_icon }}"></i> {{ ucwords(str_replace('_',' ',$task->type)) }}</span>
                @if($task->is_overdue) <span class="badge badge-danger"><i class="fas fa-exclamation-triangle"></i> Overdue</span> @endif
            </div>
        </div>
        <div class="page-header-actions">
            @if($task->status !== 'completed')
                <button class="btn btn-success" onclick="toggleTask({{ $task->id }})"><i class="fas fa-check"></i> Complete</button>
            @else
                <button class="btn btn-outline-primary" onclick="toggleTask({{ $task->id }})"><i class="fas fa-redo"></i> Reopen</button>
            @endif
            <a href="{{ route('tasks.edit',$task) }}" class="btn btn-primary"><i class="fas fa-edit"></i> Edit</a>
            <button class="btn btn-outline-danger btn-sm" onclick="confirmDelete('{{ route('tasks.destroy',$task) }}')"><i class="fas fa-trash"></i></button>
        </div>
    </div>

    <div class="detail-grid">
        <div class="detail-main">
            <div class="card mb-3">
                <div class="card-header"><h3>Task Details</h3></div>
                <div class="card-body">
                    <div class="detail-info-grid">
                        <div class="detail-info-item"><span class="detail-label">Due Date</span>
                            <span class="detail-value {{ $task->is_overdue?'text-danger text-bold':'' }}">
                                {{ $task->due_date?->format('M d, Y') ?? 'No due date' }}
                                @if($task->due_time) at {{ $task->due_time }} @endif
                            </span>
                        </div>
                        <div class="detail-info-item"><span class="detail-label">Assigned To</span><span class="detail-value">{{ $task->assignee?->name ?? '—' }}</span></div>
                        <div class="detail-info-item"><span class="detail-label">Created By</span><span class="detail-value">{{ $task->creator?->name ?? '—' }}</span></div>
                        <div class="detail-info-item"><span class="detail-label">Created</span><span class="detail-value">{{ $task->created_at->format('M d, Y H:i') }}</span></div>
                        @if($task->completed_at)
                            <div class="detail-info-item"><span class="detail-label">Completed At</span><span class="detail-value text-success">{{ $task->completed_at->format('M d, Y H:i') }}</span></div>
                        @endif
                        @if($task->taskable)
                            <div class="detail-info-item"><span class="detail-label">Related To</span>
                                <span class="detail-value">
                                    <span class="badge badge-secondary" style="font-size:0.7rem;">{{ class_basename($task->taskable_type) }}</span>
                                    @if($task->taskable_type === 'App\\Models\\Contact')
                                        <a href="{{ route('contacts.show',$task->taskable_id) }}">{{ $task->taskable->full_name ?? '#'.$task->taskable_id }}</a>
                                    @elseif($task->taskable_type === 'App\\Models\\Deal')
                                        <a href="{{ route('deals.show',$task->taskable_id) }}">{{ $task->taskable->title ?? '#'.$task->taskable_id }}</a>
                                    @elseif($task->taskable_type === 'App\\Models\\Lead')
                                        <a href="{{ route('leads.show',$task->taskable_id) }}">{{ $task->taskable->title ?? '#'.$task->taskable_id }}</a>
                                    @endif
                                </span>
                            </div>
                        @endif
                    </div>

                    @if($task->description)
                        <div class="mt-3"><h4 class="text-sm text-bold mb-1">Description</h4><p class="text-secondary">{{ $task->description }}</p></div>
                    @endif
                </div>
            </div>

            <!-- Notes -->
            <div class="card">
                <div class="card-header"><h3>Notes</h3></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('notes.store') }}" class="mb-3">@csrf
                        <input type="hidden" name="noteable_type" value="task">
                        <input type="hidden" name="noteable_id" value="{{ $task->id }}">
                        <textarea name="body" class="form-control mb-1" rows="3" placeholder="Add a note..." required></textarea>
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Note</button>
                    </form>
                    @forelse($task->taskNotes as $note)
                        <div class="note-item">
                            <div class="note-header"><span class="text-sm text-bold">{{ $note->creator?->name }}</span><span class="text-sm text-secondary">{{ $note->created_at?->diffForHumans() }}</span></div>
                            <p class="note-body">{{ $note->body }}</p>
                        </div>
                    @empty
                        <div class="empty-state" style="padding:20px;"><p>No notes yet</p></div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="detail-sidebar">
            <div class="card mb-3"><div class="card-body">
                <div class="detail-sidebar-item"><span class="detail-label">Status</span><span class="badge" style="background:{{ get_status_color($task->status) }}20;color:{{ get_status_color($task->status) }};">{{ $task->status_label }}</span></div>
                <div class="detail-sidebar-item"><span class="detail-label">Priority</span><span class="badge" style="background:{{ get_priority_color($task->priority) }}20;color:{{ get_priority_color($task->priority) }};">{{ ucfirst($task->priority) }}</span></div>
                <div class="detail-sidebar-item"><span class="detail-label">Type</span><span class="text-sm"><i class="{{ $task->type_icon }}"></i> {{ ucwords(str_replace('_',' ',$task->type)) }}</span></div>
                @if($task->reminder_minutes)
                    <div class="detail-sidebar-item"><span class="detail-label">Reminder</span><span class="text-sm">{{ $task->reminder_minutes }} min before</span></div>
                @endif
            </div></div>

            <div class="card mb-3"><div class="card-header"><h3>Change Status</h3></div><div class="card-body">
                @foreach(['pending','in_progress','completed','cancelled'] as $s)
                    @if($s !== $task->status)
                        <form method="POST" action="{{ route('tasks.update-status',$task) }}" style="display:inline;" class="mb-1">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="{{ $s }}">
                            <button type="submit" class="btn btn-outline-secondary btn-block btn-sm" style="justify-content:flex-start;">
                                <span class="badge-dot" style="background:{{ get_status_color($s) }};"></span>
                                {{ ucwords(str_replace('_',' ',$s)) }}
                            </button>
                        </form>
                    @endif
                @endforeach
            </div></div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .text-line-through{text-decoration:line-through}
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
    @media(max-width:1024px){.detail-grid{grid-template-columns:1fr}.detail-info-grid{grid-template-columns:1fr}}
</style>
@endpush

@push('scripts')
<script>
function toggleTask(id){fetch(`/tasks/${id}/toggle-complete`,{method:'PATCH',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json'}}).then(r=>r.json()).then(d=>{if(d.success)location.reload()})}
</script>
@endpush
