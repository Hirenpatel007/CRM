@extends('layouts.app')

@section('title', 'Notes')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <span class="current">Notes</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-sticky-note"></i> Notes</h1>
    </div>

    <!-- Filters -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('notes.index') }}" class="filter-bar">
                <div class="search-input">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" class="form-control" placeholder="Search notes..." value="{{ request('search') }}">
                </div>
                <select name="type" class="form-control">
                    <option value="">All Types</option>
                    @foreach($typeOptions as $t)
                        <option value="{{ $t }}" {{ request('type') === $t ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$t)) }}</option>
                    @endforeach
                </select>
                <label class="checkbox-label" style="margin:0;">
                    <input type="checkbox" name="pinned" value="1" {{ request('pinned') ? 'checked' : '' }}>
                    Pinned Only
                </label>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
                @if(request()->hasAny(['search','type','pinned']))
                    <a href="{{ route('notes.index') }}" class="btn btn-ghost btn-sm"><i class="fas fa-times"></i> Clear</a>
                @endif
            </form>
        </div>
    </div>

    <!-- Notes Grid -->
    <div class="notes-grid">
        @forelse($notes as $note)
            <div class="note-card {{ $note->is_pinned ? 'note-pinned' : '' }}">
                <div class="note-card-header">
                    <div class="d-flex align-center gap-1">
                        <span class="badge badge-secondary">
                            <i class="{{ $note->type_icon }}"></i> {{ $note->type_label }}
                        </span>
                        @if($note->is_pinned)
                            <i class="fas fa-thumbtack text-warning" title="Pinned"></i>
                        @endif
                    </div>
                    <div class="note-card-actions">
                        <button class="btn btn-ghost btn-icon btn-sm" onclick="togglePin({{ $note->id }})"
                                title="{{ $note->is_pinned ? 'Unpin' : 'Pin' }}">
                            <i class="fas fa-thumbtack {{ $note->is_pinned ? 'text-warning' : '' }}"></i>
                        </button>
                        <button class="btn btn-ghost btn-icon btn-sm text-danger" onclick="confirmDelete('{{ route('notes.destroy', $note) }}')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>

                @if($note->title)
                    <h3 class="note-card-title">{{ $note->title }}</h3>
                @endif

                <div class="note-card-body">
                    <p>{{ Str::limit($note->body, 250) }}</p>
                </div>

                <div class="note-card-footer">
                    <div class="note-card-meta">
                        @if($note->noteable)
                            <span class="badge badge-info" style="font-size:0.65rem;">
                                {{ class_basename($note->noteable_type) }}
                            </span>
                            @if($note->noteable_type === 'App\\Models\\Contact')
                                <a href="{{ route('contacts.show', $note->noteable_id) }}" class="text-sm">
                                    {{ $note->noteable->full_name ?? '#'.$note->noteable_id }}
                                </a>
                            @elseif($note->noteable_type === 'App\\Models\\Company')
                                <a href="{{ route('companies.show', $note->noteable_id) }}" class="text-sm">
                                    {{ $note->noteable->name ?? '#'.$note->noteable_id }}
                                </a>
                            @elseif($note->noteable_type === 'App\\Models\\Deal')
                                <a href="{{ route('deals.show', $note->noteable_id) }}" class="text-sm">
                                    {{ $note->noteable->title ?? '#'.$note->noteable_id }}
                                </a>
                            @elseif($note->noteable_type === 'App\\Models\\Lead')
                                <a href="{{ route('leads.show', $note->noteable_id) }}" class="text-sm">
                                    {{ $note->noteable->title ?? '#'.$note->noteable_id }}
                                </a>
                            @endif
                        @endif
                    </div>
                    <div class="note-card-author">
                        @if($note->creator)
                            <img src="{{ $note->creator->avatar_url }}" alt="" class="note-author-avatar">
                            <span class="text-sm text-secondary">{{ $note->creator->name }}</span>
                        @endif
                        <span class="text-sm text-muted">· {{ $note->created_at?->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="empty-state" style="grid-column:1/-1;">
                <i class="fas fa-sticky-note"></i>
                <h3>No notes found</h3>
                <p>Notes will appear here when added to contacts, deals, leads or companies.</p>
            </div>
        @endforelse
    </div>

    @if($notes->hasPages())
        <div class="pagination-wrapper mt-3">
            {{ $notes->links() }}
        </div>
    @endif
@endsection

@push('styles')
<style>
    .notes-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(340px,1fr));gap:16px}
    .note-card{background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);padding:18px;box-shadow:var(--shadow-sm);transition:var(--transition);display:flex;flex-direction:column}
    .note-card:hover{box-shadow:var(--shadow-md);transform:translateY(-2px)}
    .note-card.note-pinned{border-left:3px solid var(--warning);background:linear-gradient(135deg,#FFFBEB 0%,#FFFFFF 20%)}
    .note-card-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px}
    .note-card-actions{display:flex;gap:2px;opacity:0;transition:var(--transition)}
    .note-card:hover .note-card-actions{opacity:1}
    .note-card-title{font-size:1rem;font-weight:600;margin-bottom:8px;color:var(--text-primary)}
    .note-card-body{flex:1;margin-bottom:12px}
    .note-card-body p{font-size:0.88rem;color:var(--text-secondary);line-height:1.7}
    .note-card-footer{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;padding-top:12px;border-top:1px solid var(--border-light)}
    .note-card-meta{display:flex;align-items:center;gap:6px}
    .note-card-author{display:flex;align-items:center;gap:6px}
    .note-author-avatar{width:20px;height:20px;border-radius:50%;object-fit:cover}
    @media(max-width:768px){.notes-grid{grid-template-columns:1fr}}
</style>
@endpush

@push('scripts')
<script>
function togglePin(noteId){
    fetch(`/notes/${noteId}/toggle-pin`,{
        method:'PATCH',
        headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json'}
    }).then(r=>r.json()).then(d=>{if(d.success)location.reload()});
}
</script>
@endpush
