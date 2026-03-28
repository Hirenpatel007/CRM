@extends('layouts.app')

@section('title', $contact->full_name)

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('contacts.index') }}">Contacts</a>
    <span class="separator">/</span>
    <span class="current">{{ $contact->full_name }}</span>
@endsection

@section('content')
    <!-- Header -->
    <div class="page-header">
        <div class="d-flex align-center gap-2">
            <img src="{{ $contact->avatar_url }}" alt="" style="width:52px;height:52px;border-radius:50%;object-fit:cover;">
            <div>
                <h1 style="margin-bottom:2px;">{{ $contact->full_name }}</h1>
                <p class="text-secondary mb-0">
                    @if($contact->job_title) {{ $contact->job_title }} @endif
                    @if($contact->company) @ <a href="{{ route('companies.show', $contact->company) }}">{{ $contact->company->name }}</a> @endif
                </p>
            </div>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('leads.create', ['contact_id' => $contact->id]) }}" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-fire"></i> Create Lead
            </a>
            <a href="{{ route('deals.create', ['contact_id' => $contact->id]) }}" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-handshake"></i> Create Deal
            </a>
            <a href="{{ route('contacts.edit', $contact) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit
            </a>
            <button class="btn btn-outline-danger btn-sm"
                    onclick="confirmDelete('{{ route('contacts.destroy', $contact) }}')">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid" style="grid-template-columns: repeat(4, 1fr);">
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Total Deals</h3>
                <div class="stat-card-value">{{ $contactStats['total_deals'] }}</div>
            </div>
            <div class="stat-card-icon icon-primary"><i class="fas fa-handshake"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Deal Value</h3>
                <div class="stat-card-value">{{ format_currency($contactStats['total_deal_value']) }}</div>
            </div>
            <div class="stat-card-icon icon-success"><i class="fas fa-dollar-sign"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Won Value</h3>
                <div class="stat-card-value">{{ format_currency($contactStats['won_deal_value']) }}</div>
            </div>
            <div class="stat-card-icon icon-info"><i class="fas fa-trophy"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Open Tasks</h3>
                <div class="stat-card-value">{{ $contactStats['open_tasks'] }}</div>
            </div>
            <div class="stat-card-icon icon-warning"><i class="fas fa-tasks"></i></div>
        </div>
    </div>

    <div class="detail-grid">
        <!-- Left Column -->
        <div class="detail-main">
            <!-- Tabs -->
            <div class="card">
                <div class="tabs" id="contactTabs">
                    <button class="tab active" onclick="switchTab('overview')">Overview</button>
                    <button class="tab" onclick="switchTab('deals')">Deals ({{ $contact->deals->count() }})</button>
                    <button class="tab" onclick="switchTab('leads')">Leads ({{ $contact->leads->count() }})</button>
                    <button class="tab" onclick="switchTab('tasks')">Tasks ({{ $contact->tasks->count() }})</button>
                    <button class="tab" onclick="switchTab('notes')">Notes ({{ $contact->contactNotes->count() }})</button>
                    <button class="tab" onclick="switchTab('activity')">Activity</button>
                </div>

                <!-- Overview Tab -->
                <div class="tab-content active" id="tab-overview">
                    <div class="card-body">
                        <div class="detail-info-grid">
                            <div class="detail-info-item">
                                <span class="detail-label"><i class="fas fa-envelope"></i> Email</span>
                                <span class="detail-value">
                                    @if($contact->email)
                                        <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                                    @else — @endif
                                </span>
                            </div>
                            <div class="detail-info-item">
                                <span class="detail-label"><i class="fas fa-phone"></i> Phone</span>
                                <span class="detail-value">{{ $contact->phone ?? '—' }}</span>
                            </div>
                            <div class="detail-info-item">
                                <span class="detail-label"><i class="fas fa-mobile-alt"></i> Mobile</span>
                                <span class="detail-value">{{ $contact->mobile ?? '—' }}</span>
                            </div>
                            <div class="detail-info-item">
                                <span class="detail-label"><i class="fas fa-briefcase"></i> Job Title</span>
                                <span class="detail-value">{{ $contact->job_title ?? '—' }}</span>
                            </div>
                            <div class="detail-info-item">
                                <span class="detail-label"><i class="fas fa-building"></i> Company</span>
                                <span class="detail-value">
                                    @if($contact->company)
                                        <a href="{{ route('companies.show', $contact->company) }}">{{ $contact->company->name }}</a>
                                    @else — @endif
                                </span>
                            </div>
                            <div class="detail-info-item">
                                <span class="detail-label"><i class="fas fa-map-marker-alt"></i> Address</span>
                                <span class="detail-value">{{ $contact->full_address ?: '—' }}</span>
                            </div>
                            <div class="detail-info-item">
                                <span class="detail-label"><i class="fas fa-venus-mars"></i> Gender</span>
                                <span class="detail-value">{{ $contact->gender ? ucfirst($contact->gender) : '—' }}</span>
                            </div>
                            <div class="detail-info-item">
                                <span class="detail-label"><i class="fas fa-birthday-cake"></i> Birthday</span>
                                <span class="detail-value">
                                    {{ $contact->date_of_birth ? $contact->date_of_birth->format('M d, Y') : '—' }}
                                    @if($contact->age) ({{ $contact->age }} years) @endif
                                </span>
                            </div>
                            <div class="detail-info-item">
                                <span class="detail-label"><i class="fas fa-link"></i> Source</span>
                                <span class="detail-value">{{ $contact->source ? ucwords(str_replace('_', ' ', $contact->source)) : '—' }}</span>
                            </div>
                            <div class="detail-info-item">
                                <span class="detail-label"><i class="fas fa-user"></i> Owner</span>
                                <span class="detail-value">{{ $contact->owner?->name ?? '—' }}</span>
                            </div>
                        </div>

                        @if($contact->notes)
                            <div class="mt-3">
                                <h4 class="text-sm text-bold mb-1">Notes</h4>
                                <p class="text-secondary">{{ $contact->notes }}</p>
                            </div>
                        @endif

                        @if($contact->tags->count() > 0)
                            <div class="mt-2">
                                <h4 class="text-sm text-bold mb-1">Tags</h4>
                                <div class="tags-list">
                                    @foreach($contact->tags as $tag)
                                        <span class="tag" style="border-color:{{ $tag->color }};color:{{ $tag->color }};">
                                            <span class="badge-dot" style="background:{{ $tag->color }};"></span>
                                            {{ $tag->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($contact->linkedin || $contact->twitter || $contact->facebook)
                            <div class="mt-2">
                                <h4 class="text-sm text-bold mb-1">Social</h4>
                                <div class="d-flex gap-1">
                                    @if($contact->linkedin)
                                        <a href="{{ $contact->linkedin }}" target="_blank" class="btn btn-ghost btn-sm">
                                            <i class="fab fa-linkedin"></i> LinkedIn
                                        </a>
                                    @endif
                                    @if($contact->twitter)
                                        <a href="https://twitter.com/{{ $contact->twitter }}" target="_blank" class="btn btn-ghost btn-sm">
                                            <i class="fab fa-twitter"></i> Twitter
                                        </a>
                                    @endif
                                    @if($contact->facebook)
                                        <a href="{{ $contact->facebook }}" target="_blank" class="btn btn-ghost btn-sm">
                                            <i class="fab fa-facebook"></i> Facebook
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Deals Tab -->
                <div class="tab-content" id="tab-deals">
                    <div class="card-body p-0">
                        @forelse($contact->deals as $deal)
                            <div class="deal-item">
                                <div class="deal-info">
                                    <a href="{{ route('deals.show', $deal) }}" class="deal-title">{{ $deal->title }}</a>
                                    <div class="deal-meta">
                                        <span class="badge" style="background:{{ get_stage_color($deal->stage) }}20;color:{{ get_stage_color($deal->stage) }};">{{ $deal->stage_label }}</span>
                                        @if($deal->assignee)
                                            <span><i class="fas fa-user"></i> {{ $deal->assignee->name }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="deal-right">
                                    <span class="deal-value">{{ $deal->formatted_value }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state" style="padding:40px;"><p>No deals yet</p></div>
                        @endforelse
                    </div>
                </div>

                <!-- Leads Tab -->
                <div class="tab-content" id="tab-leads">
                    <div class="card-body p-0">
                        @forelse($contact->leads as $lead)
                            <div class="deal-item">
                                <div class="deal-info">
                                    <a href="{{ route('leads.show', $lead) }}" class="deal-title">{{ $lead->title }}</a>
                                    <div class="deal-meta">
                                        <span class="badge" style="background:{{ get_status_color($lead->status) }}20;color:{{ get_status_color($lead->status) }};">{{ $lead->status_label }}</span>
                                        <span class="badge badge-{{ $lead->priority === 'urgent' ? 'danger' : ($lead->priority === 'high' ? 'warning' : 'secondary') }}">{{ ucfirst($lead->priority) }}</span>
                                    </div>
                                </div>
                                <div class="deal-right">
                                    @if($lead->estimated_value)
                                        <span class="deal-value">{{ format_currency($lead->estimated_value) }}</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="empty-state" style="padding:40px;"><p>No leads yet</p></div>
                        @endforelse
                    </div>
                </div>

                <!-- Tasks Tab -->
                <div class="tab-content" id="tab-tasks">
                    <div class="card-body p-0">
                        @forelse($contact->tasks as $task)
                            <div class="task-item">
                                <div class="task-check">
                                    <button class="task-check-btn {{ $task->status === 'completed' ? 'completed' : '' }}"
                                            onclick="toggleTask({{ $task->id }})">
                                        <i class="fas {{ $task->status === 'completed' ? 'fa-check-circle' : 'fa-circle' }}"></i>
                                    </button>
                                </div>
                                <div class="task-info">
                                    <a href="{{ route('tasks.show', $task) }}" class="task-title">{{ $task->title }}</a>
                                    <div class="task-meta">
                                        <span class="badge badge-{{ $task->priority === 'urgent' ? 'danger' : ($task->priority === 'high' ? 'warning' : 'secondary') }}">{{ ucfirst($task->priority) }}</span>
                                        @if($task->due_date)
                                            <span class="{{ $task->is_overdue ? 'text-danger' : 'text-secondary' }}">
                                                Due: {{ $task->due_date->format('M d') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state" style="padding:40px;"><p>No tasks yet</p></div>
                        @endforelse
                    </div>
                </div>

                <!-- Notes Tab -->
                <div class="tab-content" id="tab-notes">
                    <div class="card-body">
                        <!-- Add Note Form -->
                        <form method="POST" action="{{ route('notes.store') }}" class="mb-3">
                            @csrf
                            <input type="hidden" name="noteable_type" value="contact">
                            <input type="hidden" name="noteable_id" value="{{ $contact->id }}">
                            <div class="form-group">
                                <textarea name="body" class="form-control" rows="3" placeholder="Add a note..." required></textarea>
                            </div>
                            <div class="d-flex align-center gap-1">
                                <select name="type" class="form-control" style="width:auto;">
                                    <option value="general">General</option>
                                    <option value="call_log">Call Log</option>
                                    <option value="meeting_note">Meeting Note</option>
                                    <option value="email_log">Email Log</option>
                                    <option value="internal">Internal</option>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus"></i> Add Note
                                </button>
                            </div>
                        </form>

                        @forelse($contact->contactNotes as $note)
                            <div class="note-item">
                                <div class="note-header">
                                    <span class="badge badge-secondary">
                                        <i class="{{ $note->type_icon }}"></i> {{ $note->type_label }}
                                    </span>
                                    <span class="text-sm text-secondary">
                                        {{ $note->creator?->name }} · {{ $note->created_at?->diffForHumans() }}
                                    </span>
                                </div>
                                @if($note->title)
                                    <h4 class="note-title">{{ $note->title }}</h4>
                                @endif
                                <p class="note-body">{{ $note->body }}</p>
                            </div>
                        @empty
                            <div class="empty-state" style="padding:20px;"><p>No notes yet</p></div>
                        @endforelse
                    </div>
                </div>

                <!-- Activity Tab -->
                <div class="tab-content" id="tab-activity">
                    <div class="card-body p-0">
                        <div class="activity-feed">
                            @forelse($contact->contactActivities as $activity)
                                <div class="activity-item">
                                    <div class="activity-icon" style="color:{{ $activity->type_color }}">
                                        <i class="{{ $activity->type_icon }}"></i>
                                    </div>
                                    <div class="activity-content">
                                        <p class="activity-text">{{ $activity->description }}</p>
                                        <span class="activity-time">
                                            {{ $activity->time_ago }}
                                            @if($activity->user) · {{ $activity->user->name }} @endif
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <div class="empty-state" style="padding:40px;"><p>No activities yet</p></div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Sidebar -->
        <div class="detail-sidebar">
            <!-- Status Card -->
            <div class="card mb-3">
                <div class="card-body">
                    <div class="detail-sidebar-item">
                        <span class="detail-label">Status</span>
                        <span class="badge" style="background:{{ get_status_color($contact->status) }}20;color:{{ get_status_color($contact->status) }};">
                            {{ ucfirst($contact->status) }}
                        </span>
                    </div>
                    <div class="detail-sidebar-item">
                        <span class="detail-label">Created</span>
                        <span class="text-sm">{{ $contact->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="detail-sidebar-item">
                        <span class="detail-label">Last Updated</span>
                        <span class="text-sm">{{ $contact->updated_at?->diffForHumans() }}</span>
                    </div>
                    <div class="detail-sidebar-item">
                        <span class="detail-label">Last Activity</span>
                        <span class="text-sm">{{ $contactStats['last_activity']?->diffForHumans() ?? '—' }}</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card mb-3">
                <div class="card-header"><h3>Quick Actions</h3></div>
                <div class="card-body">
                    <a href="{{ route('tasks.create', ['taskable_type' => 'contact', 'taskable_id' => $contact->id]) }}"
                       class="btn btn-outline-secondary btn-block btn-sm mb-1">
                        <i class="fas fa-tasks"></i> Add Task
                    </a>
                    @if($contact->email)
                        <a href="mailto:{{ $contact->email }}" class="btn btn-outline-secondary btn-block btn-sm mb-1">
                            <i class="fas fa-envelope"></i> Send Email
                        </a>
                    @endif
                    @if($contact->phone)
                        <a href="tel:{{ $contact->phone }}" class="btn btn-outline-secondary btn-block btn-sm">
                            <i class="fas fa-phone"></i> Call
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 20px;
        align-items: start;
    }
    .detail-info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px;
    }
    .detail-info-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .detail-label {
        font-size: 0.78rem;
        font-weight: 500;
        color: var(--text-secondary);
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }
    .detail-label i {
        margin-right: 4px;
        width: 14px;
    }
    .detail-value {
        font-size: 0.9rem;
        color: var(--text-primary);
    }
    .detail-sidebar-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid var(--border-light);
    }
    .detail-sidebar-item:last-child { border-bottom: none; }
    .note-item {
        padding: 14px;
        background: var(--gray-50);
        border-radius: var(--radius);
        margin-bottom: 12px;
    }
    .note-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 8px;
    }
    .note-title {
        font-size: 0.92rem;
        font-weight: 600;
        margin-bottom: 4px;
    }
    .note-body {
        font-size: 0.88rem;
        color: var(--text-secondary);
        line-height: 1.6;
    }
    @media (max-width: 1024px) {
        .detail-grid { grid-template-columns: 1fr; }
        .detail-info-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@push('scripts')
<script>
function switchTab(tabName) {
    document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));

    event.target.classList.add('active');
    document.getElementById('tab-' + tabName).classList.add('active');
}

function toggleTask(taskId) {
    fetch(`/tasks/${taskId}/toggle-complete`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        }
    }).then(r => r.json()).then(data => { if (data.success) location.reload(); });
}
</script>
@endpush
