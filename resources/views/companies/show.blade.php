@extends('layouts.app')

@section('title', $company->name)

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('companies.index') }}">Companies</a>
    <span class="separator">/</span>
    <span class="current">{{ $company->name }}</span>
@endsection

@section('content')
    <div class="page-header">
        <div class="d-flex align-center gap-2">
            <img src="{{ $company->logo_url }}" alt="" style="width:52px;height:52px;border-radius:var(--radius);object-fit:cover;">
            <div>
                <h1 style="margin-bottom:2px;">{{ $company->name }}</h1>
                <p class="text-secondary mb-0">
                    {{ $company->industry ?? '' }}
                    @if($company->website)
                        · <a href="{{ $company->website }}" target="_blank">{{ parse_url($company->website, PHP_URL_HOST) }} <i class="fas fa-external-link-alt" style="font-size:0.7rem;"></i></a>
                    @endif
                </p>
            </div>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('contacts.create', ['company_id' => $company->id]) }}" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-user-plus"></i> Add Contact
            </a>
            <a href="{{ route('deals.create', ['company_id' => $company->id]) }}" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-handshake"></i> New Deal
            </a>
            <a href="{{ route('companies.edit', $company) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit
            </a>
            <button class="btn btn-outline-danger btn-sm" onclick="confirmDelete('{{ route('companies.destroy', $company) }}')">
                <i class="fas fa-trash"></i>
            </button>
        </div>
    </div>

    <!-- Stats -->
    <div class="stats-grid" style="grid-template-columns: repeat(5, 1fr);">
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Contacts</h3>
                <div class="stat-card-value">{{ $companyStats['total_contacts'] }}</div>
            </div>
            <div class="stat-card-icon icon-primary"><i class="fas fa-users"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Total Deals</h3>
                <div class="stat-card-value">{{ $companyStats['total_deals'] }}</div>
            </div>
            <div class="stat-card-icon icon-info"><i class="fas fa-handshake"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Open Deals</h3>
                <div class="stat-card-value">{{ $companyStats['open_deals'] }}</div>
            </div>
            <div class="stat-card-icon icon-warning"><i class="fas fa-clock"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Total Value</h3>
                <div class="stat-card-value">{{ format_currency($companyStats['total_deal_value']) }}</div>
            </div>
            <div class="stat-card-icon icon-success"><i class="fas fa-dollar-sign"></i></div>
        </div>
        <div class="stat-card">
            <div class="stat-card-info">
                <h3>Won Value</h3>
                <div class="stat-card-value">{{ format_currency($companyStats['won_deal_value']) }}</div>
            </div>
            <div class="stat-card-icon icon-purple"><i class="fas fa-trophy"></i></div>
        </div>
    </div>

    <div class="detail-grid">
        <div class="detail-main">
            <div class="card">
                <div class="tabs" id="companyTabs">
                    <button class="tab active" onclick="switchTab('overview')">Overview</button>
                    <button class="tab" onclick="switchTab('contacts')">Contacts ({{ $company->contacts->count() }})</button>
                    <button class="tab" onclick="switchTab('deals')">Deals ({{ $company->deals->count() }})</button>
                    <button class="tab" onclick="switchTab('leads')">Leads ({{ $company->leads->count() }})</button>
                    <button class="tab" onclick="switchTab('notes')">Notes ({{ $company->notes->count() }})</button>
                    <button class="tab" onclick="switchTab('activity')">Activity</button>
                </div>

                <!-- Overview -->
                <div class="tab-content active" id="tab-overview">
                    <div class="card-body">
                        <div class="detail-info-grid">
                            <div class="detail-info-item">
                                <span class="detail-label"><i class="fas fa-envelope"></i> Email</span>
                                <span class="detail-value">
                                    @if($company->email) <a href="mailto:{{ $company->email }}">{{ $company->email }}</a> @else — @endif
                                </span>
                            </div>
                            <div class="detail-info-item">
                                <span class="detail-label"><i class="fas fa-phone"></i> Phone</span>
                                <span class="detail-value">{{ $company->phone ?? '—' }}</span>
                            </div>
                            <div class="detail-info-item">
                                <span class="detail-label"><i class="fas fa-globe"></i> Website</span>
                                <span class="detail-value">
                                    @if($company->website) <a href="{{ $company->website }}" target="_blank">{{ $company->website }}</a> @else — @endif
                                </span>
                            </div>
                            <div class="detail-info-item">
                                <span class="detail-label"><i class="fas fa-industry"></i> Industry</span>
                                <span class="detail-value">{{ $company->industry ?? '—' }}</span>
                            </div>
                            <div class="detail-info-item">
                                <span class="detail-label"><i class="fas fa-users"></i> Company Size</span>
                                <span class="detail-value">{{ $company->company_size ? $company->company_size.' employees' : '—' }}</span>
                            </div>
                            <div class="detail-info-item">
                                <span class="detail-label"><i class="fas fa-dollar-sign"></i> Annual Revenue</span>
                                <span class="detail-value">{{ $company->annual_revenue ? format_currency($company->annual_revenue) : '—' }}</span>
                            </div>
                            <div class="detail-info-item">
                                <span class="detail-label"><i class="fas fa-map-marker-alt"></i> Address</span>
                                <span class="detail-value">{{ $company->full_address ?: '—' }}</span>
                            </div>
                            <div class="detail-info-item">
                                <span class="detail-label"><i class="fas fa-user"></i> Owner</span>
                                <span class="detail-value">{{ $company->owner?->name ?? '—' }}</span>
                            </div>
                        </div>

                        @if($company->description)
                            <div class="mt-3">
                                <h4 class="text-sm text-bold mb-1">Description</h4>
                                <p class="text-secondary">{{ $company->description }}</p>
                            </div>
                        @endif

                        @if($company->tags->count() > 0)
                            <div class="mt-2">
                                <div class="tags-list">
                                    @foreach($company->tags as $tag)
                                        <span class="tag" style="border-color:{{ $tag->color }};color:{{ $tag->color }};">
                                            <span class="badge-dot" style="background:{{ $tag->color }};"></span> {{ $tag->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($dealsByStage->count() > 0)
                            <div class="mt-3">
                                <h4 class="text-sm text-bold mb-1">Deals by Stage</h4>
                                <div class="pipeline-mini">
                                    @foreach($dealsByStage as $stage)
                                        <div class="pipeline-mini-item">
                                            <span class="badge" style="background:{{ get_stage_color($stage->stage) }}20;color:{{ get_stage_color($stage->stage) }};">
                                                {{ ucwords(str_replace('_',' ',$stage->stage)) }}
                                            </span>
                                            <span class="text-sm text-bold">{{ $stage->count }} deals · {{ format_currency($stage->total_value) }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Contacts Tab -->
                <div class="tab-content" id="tab-contacts">
                    <div class="card-body p-0">
                        @forelse($company->contacts as $contact)
                            <div class="deal-item">
                                <div class="d-flex align-center gap-1">
                                    <img src="{{ $contact->avatar_url }}" alt="" style="width:36px;height:36px;border-radius:50%;">
                                    <div>
                                        <a href="{{ route('contacts.show', $contact) }}" class="deal-title">{{ $contact->full_name }}</a>
                                        <div class="deal-meta">
                                            @if($contact->job_title) <span>{{ $contact->job_title }}</span> @endif
                                            @if($contact->email) <span><i class="fas fa-envelope"></i> {{ $contact->email }}</span> @endif
                                        </div>
                                    </div>
                                </div>
                                <span class="badge" style="background:{{ get_status_color($contact->status) }}20;color:{{ get_status_color($contact->status) }};">
                                    {{ ucfirst($contact->status) }}
                                </span>
                            </div>
                        @empty
                            <div class="empty-state" style="padding:40px;">
                                <p>No contacts</p>
                                <a href="{{ route('contacts.create', ['company_id'=>$company->id]) }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Contact</a>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Deals Tab -->
                <div class="tab-content" id="tab-deals">
                    <div class="card-body p-0">
                        @forelse($company->deals as $deal)
                            <div class="deal-item">
                                <div class="deal-info">
                                    <a href="{{ route('deals.show', $deal) }}" class="deal-title">{{ $deal->title }}</a>
                                    <div class="deal-meta">
                                        <span class="badge" style="background:{{ get_stage_color($deal->stage) }}20;color:{{ get_stage_color($deal->stage) }};">{{ $deal->stage_label }}</span>
                                        @if($deal->assignee) <span><i class="fas fa-user"></i> {{ $deal->assignee->name }}</span> @endif
                                    </div>
                                </div>
                                <span class="deal-value">{{ $deal->formatted_value }}</span>
                            </div>
                        @empty
                            <div class="empty-state" style="padding:40px;"><p>No deals</p></div>
                        @endforelse
                    </div>
                </div>

                <!-- Leads Tab -->
                <div class="tab-content" id="tab-leads">
                    <div class="card-body p-0">
                        @forelse($company->leads as $lead)
                            <div class="deal-item">
                                <div class="deal-info">
                                    <a href="{{ route('leads.show', $lead) }}" class="deal-title">{{ $lead->title }}</a>
                                    <div class="deal-meta">
                                        <span class="badge" style="background:{{ get_status_color($lead->status) }}20;color:{{ get_status_color($lead->status) }};">{{ $lead->status_label }}</span>
                                    </div>
                                </div>
                                @if($lead->estimated_value) <span class="deal-value">{{ format_currency($lead->estimated_value) }}</span> @endif
                            </div>
                        @empty
                            <div class="empty-state" style="padding:40px;"><p>No leads</p></div>
                        @endforelse
                    </div>
                </div>

                <!-- Notes Tab -->
                <div class="tab-content" id="tab-notes">
                    <div class="card-body">
                        <form method="POST" action="{{ route('notes.store') }}" class="mb-3">
                            @csrf
                            <input type="hidden" name="noteable_type" value="company">
                            <input type="hidden" name="noteable_id" value="{{ $company->id }}">
                            <div class="form-group">
                                <textarea name="body" class="form-control" rows="3" placeholder="Add a note..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add Note</button>
                        </form>
                        @forelse($company->notes as $note)
                            <div class="note-item">
                                <div class="note-header">
                                    <span class="badge badge-secondary"><i class="{{ $note->type_icon }}"></i> {{ $note->type_label }}</span>
                                    <span class="text-sm text-secondary">{{ $note->creator?->name }} · {{ $note->created_at?->diffForHumans() }}</span>
                                </div>
                                @if($note->title) <h4 class="note-title">{{ $note->title }}</h4> @endif
                                <p class="note-body">{{ $note->body }}</p>
                            </div>
                        @empty
                            <div class="empty-state" style="padding:20px;"><p>No notes</p></div>
                        @endforelse
                    </div>
                </div>

                <!-- Activity Tab -->
                <div class="tab-content" id="tab-activity">
                    <div class="card-body p-0">
                        <div class="activity-feed">
                            @forelse($company->activities as $activity)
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

        <!-- Sidebar -->
        <div class="detail-sidebar">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="detail-sidebar-item">
                        <span class="detail-label">Created</span>
                        <span class="text-sm">{{ $company->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="detail-sidebar-item">
                        <span class="detail-label">Updated</span>
                        <span class="text-sm">{{ $company->updated_at?->diffForHumans() }}</span>
                    </div>
                    <div class="detail-sidebar-item">
                        <span class="detail-label">Open Tasks</span>
                        <span class="text-sm">{{ $companyStats['open_tasks'] }}</span>
                    </div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><h3>Quick Actions</h3></div>
                <div class="card-body">
                    <a href="{{ route('contacts.create', ['company_id'=>$company->id]) }}" class="btn btn-outline-secondary btn-block btn-sm mb-1">
                        <i class="fas fa-user-plus"></i> Add Contact
                    </a>
                    <a href="{{ route('leads.create', ['company_id'=>$company->id]) }}" class="btn btn-outline-secondary btn-block btn-sm mb-1">
                        <i class="fas fa-fire"></i> New Lead
                    </a>
                    <a href="{{ route('deals.create', ['company_id'=>$company->id]) }}" class="btn btn-outline-secondary btn-block btn-sm">
                        <i class="fas fa-handshake"></i> New Deal
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .detail-grid { display:grid; grid-template-columns:1fr 300px; gap:20px; align-items:start; }
    .detail-info-grid { display:grid; grid-template-columns:1fr 1fr; gap:18px; }
    .detail-info-item { display:flex; flex-direction:column; gap:4px; }
    .detail-label { font-size:0.78rem; font-weight:500; color:var(--text-secondary); text-transform:uppercase; letter-spacing:0.3px; }
    .detail-label i { margin-right:4px; width:14px; }
    .detail-value { font-size:0.9rem; color:var(--text-primary); }
    .detail-sidebar-item { display:flex; justify-content:space-between; align-items:center; padding:8px 0; border-bottom:1px solid var(--border-light); }
    .detail-sidebar-item:last-child { border-bottom:none; }
    .note-item { padding:14px; background:var(--gray-50); border-radius:var(--radius); margin-bottom:12px; }
    .note-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:8px; }
    .note-title { font-size:0.92rem; font-weight:600; margin-bottom:4px; }
    .note-body { font-size:0.88rem; color:var(--text-secondary); line-height:1.6; }
    .deal-item { display:flex; align-items:center; justify-content:space-between; padding:14px 22px; border-bottom:1px solid var(--border-light); }
    .deal-item:last-child { border-bottom:none; }
    .deal-title { font-weight:500; font-size:0.9rem; color:var(--text-primary); display:block; margin-bottom:4px; }
    .deal-title:hover { color:var(--primary); }
    .deal-meta { display:flex; gap:12px; font-size:0.78rem; color:var(--text-secondary); }
    .deal-value { font-weight:700; font-size:1rem; color:var(--text-primary); }
    .pipeline-mini { display:flex; flex-direction:column; gap:8px; }
    .pipeline-mini-item { display:flex; align-items:center; justify-content:space-between; padding:8px 12px; background:var(--gray-50); border-radius:var(--radius); }
    @media (max-width:1024px) { .detail-grid { grid-template-columns:1fr; } .detail-info-grid { grid-template-columns:1fr; } }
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
</script>
@endpush
