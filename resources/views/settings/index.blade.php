@extends('layouts.app')

@section('title', 'Settings')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <span class="current">Settings</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-cog"></i> Settings</h1>
    </div>

    <div class="settings-layout">
        <!-- Settings Sidebar Nav -->
        <div class="settings-nav">
            <a href="#general" class="settings-nav-item active" onclick="switchSettingsTab('general', this)">
                <i class="fas fa-sliders-h"></i> General
            </a>
            <a href="#tags" class="settings-nav-item" onclick="switchSettingsTab('tags', this)">
                <i class="fas fa-tags"></i> Tags
            </a>
            <a href="#templates" class="settings-nav-item" onclick="switchSettingsTab('templates', this)">
                <i class="fas fa-envelope-open-text"></i> Email Templates
            </a>
            <a href="{{ route('settings.profile') }}" class="settings-nav-item">
                <i class="fas fa-user-circle"></i> My Profile
            </a>
            @if(auth()->user()->isAdmin())
                <a href="{{ route('settings.users') }}" class="settings-nav-item">
                    <i class="fas fa-users-cog"></i> User Management
                </a>
            @endif
        </div>

        <!-- Settings Content -->
        <div class="settings-content">
            <!-- ═══ GENERAL SETTINGS ═══ -->
            <div class="settings-tab active" id="settings-general">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-sliders-h"></i> General Settings</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('settings.update') }}">
                            @csrf

                            @php
                                $generalSettings = $settings['general'] ?? collect();
                                $emailSettings = $settings['email'] ?? collect();
                                $dealSettings = $settings['deals'] ?? collect();
                                $displaySettings = $settings['display'] ?? collect();
                            @endphp

                            <h4 class="settings-section-title">Company</h4>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Company Name</label>
                                    <input type="text" name="settings[company_name]" class="form-control"
                                           value="{{ $generalSettings->firstWhere('key','company_name')?->value ?? '' }}"
                                           placeholder="Your Company Name">
                                </div>
                                <div class="form-group">
                                    <label>Default Timezone</label>
                                    <select name="settings[timezone]" class="form-control">
                                        @foreach(['America/New_York','America/Chicago','America/Denver','America/Los_Angeles','Europe/London','Europe/Paris','Asia/Tokyo','Asia/Kolkata','Australia/Sydney'] as $tz)
                                            <option value="{{ $tz }}" {{ ($generalSettings->firstWhere('key','timezone')?->value ?? '') === $tz ? 'selected' : '' }}>{{ $tz }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Date Format</label>
                                    <select name="settings[date_format]" class="form-control">
                                        @foreach(['M d, Y'=>'Jan 01, 2024','d/m/Y'=>'01/01/2024','Y-m-d'=>'2024-01-01','m/d/Y'=>'01/01/2024'] as $val=>$label)
                                            <option value="{{ $val }}" {{ ($generalSettings->firstWhere('key','date_format')?->value ?? '') === $val ? 'selected' : '' }}>{{ $label }} ({{ $val }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Default Currency</label>
                                    <select name="settings[currency]" class="form-control">
                                        @foreach(['USD'=>'USD ($)','EUR'=>'EUR (€)','GBP'=>'GBP (£)','INR'=>'INR (₹)','JPY'=>'JPY (¥)'] as $val=>$label)
                                            <option value="{{ $val }}" {{ ($generalSettings->firstWhere('key','currency')?->value ?? '') === $val ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <h4 class="settings-section-title mt-3">Email Settings</h4>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>From Name</label>
                                    <input type="text" name="settings[email_from_name]" class="form-control"
                                           value="{{ $emailSettings->firstWhere('key','email_from_name')?->value ?? '' }}">
                                </div>
                                <div class="form-group">
                                    <label>From Email</label>
                                    <input type="email" name="settings[email_from_address]" class="form-control"
                                           value="{{ $emailSettings->firstWhere('key','email_from_address')?->value ?? '' }}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="settings[email_notifications]" value="1"
                                           {{ ($emailSettings->firstWhere('key','email_notifications')?->value ?? '0') === '1' ? 'checked' : '' }}>
                                    Enable Email Notifications
                                </label>
                            </div>

                            <h4 class="settings-section-title mt-3">Deals</h4>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Stale Deal Days</label>
                                    <input type="number" name="settings[deal_rot_days]" class="form-control" min="1"
                                           value="{{ $dealSettings->firstWhere('key','deal_rot_days')?->value ?? '30' }}">
                                    <span class="form-text">Days before a deal is considered stale</span>
                                </div>
                                <div class="form-group">
                                    <label>Default Deal Currency</label>
                                    <select name="settings[default_currency]" class="form-control">
                                        @foreach(['USD','EUR','GBP','INR','JPY'] as $c)
                                            <option value="{{ $c }}" {{ ($dealSettings->firstWhere('key','default_currency')?->value ?? '') === $c ? 'selected' : '' }}>{{ $c }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <h4 class="settings-section-title mt-3">Leads</h4>
                            <div class="form-row">
                                <div class="form-group">
                                    <label>Hot Lead Score Threshold</label>
                                    <input type="number" name="settings[lead_score_threshold]" class="form-control" min="0" max="100"
                                           value="{{ ($settings['leads'] ?? collect())->firstWhere('key','lead_score_threshold')?->value ?? '70' }}">
                                </div>
                                <div class="form-group">
                                    <label class="checkbox-label" style="margin-top:28px;">
                                        <input type="checkbox" name="settings[auto_assign_leads]" value="1"
                                               {{ (($settings['leads'] ?? collect())->firstWhere('key','auto_assign_leads')?->value ?? '0') === '1' ? 'checked' : '' }}>
                                        Auto-assign new leads
                                    </label>
                                </div>
                            </div>

                            <h4 class="settings-section-title mt-3">Display</h4>
                            <div class="form-row-3">
                                <div class="form-group">
                                    <label>Items Per Page</label>
                                    <select name="settings[items_per_page]" class="form-control">
                                        @foreach([10,15,20,25,50] as $n)
                                            <option value="{{ $n }}" {{ ($displaySettings->firstWhere('key','items_per_page')?->value ?? '15') == $n ? 'selected' : '' }}>{{ $n }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Default Deal View</label>
                                    <select name="settings[default_deal_view]" class="form-control">
                                        <option value="pipeline" {{ ($displaySettings->firstWhere('key','default_deal_view')?->value ?? '') === 'pipeline' ? 'selected' : '' }}>Pipeline</option>
                                        <option value="table" {{ ($displaySettings->firstWhere('key','default_deal_view')?->value ?? '') === 'table' ? 'selected' : '' }}>Table</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label>Default Lead View</label>
                                    <select name="settings[default_lead_view]" class="form-control">
                                        <option value="table" {{ ($displaySettings->firstWhere('key','default_lead_view')?->value ?? '') === 'table' ? 'selected' : '' }}>Table</option>
                                        <option value="kanban" {{ ($displaySettings->firstWhere('key','default_lead_view')?->value ?? '') === 'kanban' ? 'selected' : '' }}>Kanban</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Save Settings
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- ═══ TAGS MANAGEMENT ═══ -->
            <div class="settings-tab" id="settings-tags">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-tags"></i> Tag Management</h3>
                        <button class="btn btn-primary btn-sm" onclick="document.getElementById('addTagModal').classList.add('show')">
                            <i class="fas fa-plus"></i> New Tag
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-wrapper">
                            <table class="table">
                                <thead>
                                    <tr><th>Color</th><th>Name</th><th>Contacts</th><th>Companies</th><th>Leads</th><th>Deals</th><th>Actions</th></tr>
                                </thead>
                                <tbody>
                                    @foreach($tags as $tag)
                                        <tr>
                                            <td>
                                                <div style="width:24px;height:24px;border-radius:50%;background:{{ $tag->color }};"></div>
                                            </td>
                                            <td>
                                                <span class="tag" style="border-color:{{ $tag->color }};color:{{ $tag->color }};">
                                                    <span class="badge-dot" style="background:{{ $tag->color }};"></span>
                                                    {{ $tag->name }}
                                                </span>
                                            </td>
                                            <td>{{ $tag->contacts_count }}</td>
                                            <td>{{ $tag->companies_count }}</td>
                                            <td>{{ $tag->leads_count }}</td>
                                            <td>{{ $tag->deals_count }}</td>
                                            <td>
                                                <div class="table-actions">
                                                    <button class="btn btn-ghost btn-icon btn-sm"
                                                            onclick="editTag({{ $tag->id }}, '{{ $tag->name }}', '{{ $tag->color }}')" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </button>
                                                    <form method="POST" action="{{ route('settings.tags.destroy', $tag) }}" style="display:inline;"
                                                          onsubmit="return confirm('Delete this tag? It will be removed from all items.')">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="btn btn-ghost btn-icon btn-sm text-danger" title="Delete">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if($tags->isEmpty())
                            <div class="empty-state" style="padding:40px;">
                                <i class="fas fa-tags"></i><h3>No tags yet</h3>
                                <p>Create tags to organize your CRM data.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- ═══ EMAIL TEMPLATES ═══ -->
            <div class="settings-tab" id="settings-templates">
                <div class="card">
                    <div class="card-header">
                        <h3><i class="fas fa-envelope-open-text"></i> Email Templates</h3>
                        <button class="btn btn-primary btn-sm" onclick="document.getElementById('addTemplateModal').classList.add('show')">
                            <i class="fas fa-plus"></i> New Template
                        </button>
                    </div>
                    <div class="card-body p-0">
                        @forelse($emailTemplates as $template)
                            <div class="template-item">
                                <div class="template-info">
                                    <div class="d-flex align-center gap-1 mb-1">
                                        <h4 class="template-name">{{ $template->name }}</h4>
                                        <span class="badge badge-{{ $template->is_active ? 'success' : 'secondary' }}">
                                            {{ $template->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                        <span class="badge badge-info">{{ ucfirst($template->category) }}</span>
                                    </div>
                                    <p class="template-subject"><strong>Subject:</strong> {{ $template->subject }}</p>
                                    <p class="template-preview">{{ Str::limit(strip_tags($template->body), 120) }}</p>
                                    <span class="text-sm text-secondary">
                                        By {{ $template->creator?->name ?? 'System' }} · {{ $template->created_at?->diffForHumans() }}
                                    </span>
                                </div>
                                <div class="template-actions">
                                    <button class="btn btn-ghost btn-icon btn-sm" onclick="viewTemplate({{ $template->id }})" title="View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <form method="POST" action="{{ route('settings.email-templates.destroy', $template) }}" style="display:inline;"
                                          onsubmit="return confirm('Delete this template?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-ghost btn-icon btn-sm text-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state" style="padding:40px;">
                                <i class="fas fa-envelope-open-text"></i><h3>No templates</h3>
                                <p>Create email templates for common communications.</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ ADD TAG MODAL ═══ -->
    <div class="modal-overlay" id="addTagModal">
        <div class="modal">
            <div class="modal-header">
                <h3><i class="fas fa-tag text-primary"></i> <span id="tagModalTitle">Add New Tag</span></h3>
                <button class="modal-close" onclick="closeTagModal()"><i class="fas fa-times"></i></button>
            </div>
            <form method="POST" action="{{ route('settings.tags.store') }}" id="tagForm">
                @csrf
                <div id="tagMethodField"></div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Tag Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="tagName" class="form-control" placeholder="e.g. VIP, Hot Lead" required>
                    </div>
                    <div class="form-group">
                        <label>Color</label>
                        <div class="color-picker-row">
                            @foreach(['#EF4444','#F97316','#F59E0B','#10B981','#06B6D4','#3B82F6','#6366F1','#8B5CF6','#EC4899','#6B7280'] as $color)
                                <label class="color-option">
                                    <input type="radio" name="color" value="{{ $color }}" {{ $loop->first ? 'checked' : '' }}>
                                    <span class="color-swatch" style="background:{{ $color }};"></span>
                                </label>
                            @endforeach
                            <input type="color" name="color" id="customColor" class="color-custom-input" value="#3B82F6" title="Custom color">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeTagModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> <span id="tagSubmitText">Create Tag</span></button>
                </div>
            </form>
        </div>
    </div>

    <!-- ═══ ADD TEMPLATE MODAL ═══ -->
    <div class="modal-overlay" id="addTemplateModal">
        <div class="modal" style="max-width:650px;">
            <div class="modal-header">
                <h3><i class="fas fa-envelope text-primary"></i> New Email Template</h3>
                <button class="modal-close" onclick="document.getElementById('addTemplateModal').classList.remove('show')"><i class="fas fa-times"></i></button>
            </div>
            <form method="POST" action="{{ route('settings.email-templates.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Template Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="e.g. Welcome Email" required>
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category" class="form-control">
                                <option value="sales">Sales</option>
                                <option value="follow_up">Follow Up</option>
                                <option value="welcome">Welcome</option>
                                <option value="notification">Notification</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Subject <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control" placeholder="Email subject line..." required>
                    </div>
                    <div class="form-group">
                        <label>Body <span class="text-danger">*</span></label>
                        <textarea name="body" class="form-control" rows="8" placeholder="Email body content... Use @{{first_name}}, @{{company_name}} etc." required></textarea>
                        <span class="form-text">Available variables: @{{first_name}}, @{{last_name}}, @{{company_name}}, @{{sender_name}}, @{{deal_title}}, @{{deal_value}}</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('addTemplateModal').classList.remove('show')">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Create Template</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ═══ VIEW TEMPLATE MODAL ═══ -->
    <div class="modal-overlay" id="viewTemplateModal">
        <div class="modal" style="max-width:650px;">
            <div class="modal-header">
                <h3><i class="fas fa-eye text-info"></i> <span id="viewTemplateName">Template</span></h3>
                <button class="modal-close" onclick="document.getElementById('viewTemplateModal').classList.remove('show')"><i class="fas fa-times"></i></button>
            </div>
            <div class="modal-body">
                <div class="mb-2"><strong>Subject:</strong> <span id="viewTemplateSubject"></span></div>
                <div class="template-body-preview" id="viewTemplateBody"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="document.getElementById('viewTemplateModal').classList.remove('show')">Close</button>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .settings-layout{display:grid;grid-template-columns:220px 1fr;gap:24px;align-items:start}
    .settings-nav{background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);overflow:hidden;position:sticky;top:80px}
    .settings-nav-item{display:flex;align-items:center;gap:10px;padding:14px 18px;color:var(--text-secondary);font-size:.88rem;font-weight:500;border-bottom:1px solid var(--border-light);transition:var(--transition)}
    .settings-nav-item:hover{background:var(--gray-50);color:var(--primary)}
    .settings-nav-item.active{background:var(--primary-50);color:var(--primary);border-left:3px solid var(--primary)}
    .settings-nav-item:last-child{border-bottom:none}
    .settings-nav-item i{width:18px;text-align:center}
    .settings-tab{display:none}
    .settings-tab.active{display:block}
    .settings-section-title{font-size:.92rem;font-weight:600;color:var(--text-primary);padding-bottom:8px;border-bottom:1px solid var(--border-light);margin-bottom:16px}
    .color-picker-row{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
    .color-option{cursor:pointer}
    .color-option input{display:none}
    .color-swatch{display:block;width:28px;height:28px;border-radius:50%;border:3px solid transparent;transition:var(--transition)}
    .color-option input:checked+.color-swatch{border-color:var(--text-primary);transform:scale(1.15)}
    .color-custom-input{width:28px;height:28px;border:none;border-radius:50%;cursor:pointer;padding:0}
    .template-item{display:flex;align-items:flex-start;justify-content:space-between;padding:18px 22px;border-bottom:1px solid var(--border-light)}
    .template-item:last-child{border-bottom:none}
    .template-name{font-size:.95rem;font-weight:600;color:var(--text-primary)}
    .template-subject{font-size:.85rem;color:var(--text-secondary);margin-bottom:4px}
    .template-preview{font-size:.82rem;color:var(--text-light);margin-bottom:6px}
    .template-actions{display:flex;gap:4px;flex-shrink:0}
    .template-body-preview{padding:16px;background:var(--gray-50);border-radius:var(--radius);border:1px solid var(--border-color);font-size:.88rem;line-height:1.8;max-height:400px;overflow-y:auto}
    @media(max-width:1024px){.settings-layout{grid-template-columns:1fr}.settings-nav{position:static;display:flex;overflow-x:auto}.settings-nav-item{white-space:nowrap;border-bottom:none;border-right:1px solid var(--border-light)}}
</style>
@endpush

@push('scripts')
<script>
function switchSettingsTab(tab, el){
    document.querySelectorAll('.settings-tab').forEach(t=>t.classList.remove('active'));
    document.querySelectorAll('.settings-nav-item').forEach(n=>n.classList.remove('active'));
    document.getElementById('settings-'+tab).classList.add('active');
    if(el) el.classList.add('active');
}

function closeTagModal(){
    document.getElementById('addTagModal').classList.remove('show');
    document.getElementById('tagForm').action='{{ route("settings.tags.store") }}';
    document.getElementById('tagMethodField').innerHTML='';
    document.getElementById('tagModalTitle').textContent='Add New Tag';
    document.getElementById('tagSubmitText').textContent='Create Tag';
    document.getElementById('tagName').value='';
}

function editTag(id, name, color){
    document.getElementById('tagForm').action='/settings/tags/'+id;
    document.getElementById('tagMethodField').innerHTML='@method("PUT")';
    document.getElementById('tagModalTitle').textContent='Edit Tag';
    document.getElementById('tagSubmitText').textContent='Update Tag';
    document.getElementById('tagName').value=name;
    const radios=document.querySelectorAll('.color-option input');
    let found=false;
    radios.forEach(r=>{if(r.value===color){r.checked=true;found=true}else{r.checked=false}});
    if(!found){document.getElementById('customColor').value=color}
    document.getElementById('addTagModal').classList.add('show');
}

// Store template data for viewing
const templates = @json($emailTemplates);
function viewTemplate(id){
    const t=templates.find(t=>t.id===id);
    if(t){
        document.getElementById('viewTemplateName').textContent=t.name;
        document.getElementById('viewTemplateSubject').textContent=t.subject;
        document.getElementById('viewTemplateBody').innerHTML=t.body;
        document.getElementById('viewTemplateModal').classList.add('show');
    }
}

// Handle URL hash for tab
if(window.location.hash){
    const tab=window.location.hash.replace('#','');
    const navItem=document.querySelector('.settings-nav-item[href="#'+tab+'"]');
    if(navItem) switchSettingsTab(tab, navItem);
}
</script>
@endpush
