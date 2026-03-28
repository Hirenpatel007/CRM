@extends('layouts.app')

@section('title', $note->title ?? 'Note')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('notes.index') }}">Notes</a>
    <span class="separator">/</span>
    <span class="current">{{ $note->title ?? 'Note #'.$note->id }}</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="{{ $note->type_icon }}"></i> {{ $note->title ?? 'Note' }}</h1>
        <div class="page-header-actions">
            <button class="btn btn-outline-secondary btn-sm" onclick="togglePin({{ $note->id }})">
                <i class="fas fa-thumbtack {{ $note->is_pinned?'text-warning':'' }}"></i>
                {{ $note->is_pinned ? 'Unpin' : 'Pin' }}
            </button>
            <button class="btn btn-outline-danger btn-sm" onclick="confirmDelete('{{ route('notes.destroy', $note) }}')">
                <i class="fas fa-trash"></i> Delete
            </button>
        </div>
    </div>

    <div class="detail-grid">
        <div class="detail-main">
            <div class="card">
                <div class="card-body">
                    <div class="note-full-body">
                        {!! nl2br(e($note->body)) !!}
                    </div>
                </div>
            </div>
        </div>

        <div class="detail-sidebar">
            <div class="card">
                <div class="card-body">
                    <div class="detail-sidebar-item">
                        <span class="detail-label">Type</span>
                        <span class="badge badge-secondary"><i class="{{ $note->type_icon }}"></i> {{ $note->type_label }}</span>
                    </div>
                    <div class="detail-sidebar-item">
                        <span class="detail-label">Pinned</span>
                        <span>{{ $note->is_pinned ? 'Yes' : 'No' }}</span>
                    </div>
                    <div class="detail-sidebar-item">
                        <span class="detail-label">Created By</span>
                        <span class="text-sm">{{ $note->creator?->name ?? '—' }}</span>
                    </div>
                    <div class="detail-sidebar-item">
                        <span class="detail-label">Created</span>
                        <span class="text-sm">{{ $note->created_at->format('M d, Y H:i') }}</span>
                    </div>
                    @if($note->noteable)
                        <div class="detail-sidebar-item">
                            <span class="detail-label">Related To</span>
                            <span class="text-sm">
                                <span class="badge badge-info" style="font-size:0.65rem;">{{ class_basename($note->noteable_type) }}</span>
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .detail-grid{display:grid;grid-template-columns:1fr 300px;gap:20px;align-items:start}
    .detail-sidebar-item{display:flex;justify-content:space-between;align-items:center;padding:8px 0;border-bottom:1px solid var(--border-light)}
    .detail-sidebar-item:last-child{border-bottom:none}
    .detail-label{font-size:.78rem;font-weight:500;color:var(--text-secondary);text-transform:uppercase}
    .note-full-body{font-size:.95rem;line-height:1.8;color:var(--text-primary)}
    @media(max-width:1024px){.detail-grid{grid-template-columns:1fr}}
</style>
@endpush

@push('scripts')
<script>
function togglePin(id){fetch(`/notes/${id}/toggle-pin`,{method:'PATCH',headers:{'X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content,'Accept':'application/json'}}).then(r=>r.json()).then(d=>{if(d.success)location.reload()})}
</script>
@endpush