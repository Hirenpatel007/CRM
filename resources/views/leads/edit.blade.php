@extends('layouts.app')

@section('title', 'Edit Lead')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('leads.index') }}">Leads</a>
    <span class="separator">/</span>
    <a href="{{ route('leads.show', $lead) }}">{{ Str::limit($lead->title, 20) }}</a>
    <span class="separator">/</span>
    <span class="current">Edit</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-edit"></i> Edit Lead</h1>
        <a href="{{ route('leads.show', $lead) }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <form method="POST" action="{{ route('leads.update', $lead) }}">
        @csrf
        @method('PUT')

        <div class="form-grid-layout">
            <div class="form-main-column">
                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-info-circle"></i> Lead Information</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Lead Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title', $lead->title) }}" required>
                            @error('title') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>First Name <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $lead->first_name) }}" required>
                            </div>
                            <div class="form-group">
                                <label>Last Name <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $lead->last_name) }}" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group"><label>Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $lead->email) }}"></div>
                            <div class="form-group"><label>Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $lead->phone) }}"></div>
                        </div>
                        <div class="form-row">
                            <div class="form-group"><label>Company</label><input type="text" name="company_name" class="form-control" value="{{ old('company_name', $lead->company_name) }}"></div>
                            <div class="form-group"><label>Job Title</label><input type="text" name="job_title" class="form-control" value="{{ old('job_title', $lead->job_title) }}"></div>
                        </div>
                        <div class="form-group"><label>Website</label><input type="url" name="website" class="form-control" value="{{ old('website', $lead->website) }}"></div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-map-marker-alt"></i> Address</h3></div>
                    <div class="card-body">
                        <div class="form-group"><label>Street</label><input type="text" name="address" class="form-control" value="{{ old('address', $lead->address) }}"></div>
                        <div class="form-row">
                            <div class="form-group"><label>City</label><input type="text" name="city" class="form-control" value="{{ old('city', $lead->city) }}"></div>
                            <div class="form-group"><label>State</label><input type="text" name="state" class="form-control" value="{{ old('state', $lead->state) }}"></div>
                        </div>
                        <div class="form-row">
                            <div class="form-group"><label>Country</label><input type="text" name="country" class="form-control" value="{{ old('country', $lead->country) }}"></div>
                            <div class="form-group"><label>Zip</label><input type="text" name="zip_code" class="form-control" value="{{ old('zip_code', $lead->zip_code) }}"></div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-sticky-note"></i> Additional</h3></div>
                    <div class="card-body">
                        <div class="form-group"><label>Description</label><textarea name="description" class="form-control" rows="3">{{ old('description', $lead->description) }}</textarea></div>
                        <div class="form-group"><label>Notes</label><textarea name="notes" class="form-control" rows="3">{{ old('notes', $lead->notes) }}</textarea></div>
                    </div>
                </div>
            </div>

            <div class="form-side-column">
                <div class="card mb-3">
                    <div class="card-header"><h3>Details</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                @foreach(['new','contacted','qualified','unqualified','converted','lost'] as $s)
                                    <option value="{{ $s }}" {{ old('status', $lead->status) === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Priority</label>
                            <select name="priority" class="form-control">
                                @foreach(['low','medium','high','urgent'] as $p)
                                    <option value="{{ $p }}" {{ old('priority', $lead->priority) === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Source</label>
                            <select name="source" class="form-control">
                                <option value="">Select</option>
                                @foreach(['website','referral','social_media','email','phone','advertisement','trade_show','cold_call','other'] as $s)
                                    <option value="{{ $s }}" {{ old('source', $lead->source) === $s ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group"><label>Estimated Value</label><input type="number" name="estimated_value" class="form-control" value="{{ old('estimated_value', $lead->estimated_value) }}" step="0.01" min="0"></div>
                        <div class="form-group"><label>Expected Close</label><input type="date" name="expected_close_date" class="form-control" value="{{ old('expected_close_date', $lead->expected_close_date?->format('Y-m-d')) }}"></div>
                        <div class="form-group">
                            <label>Assigned To</label>
                            <select name="assigned_to" class="form-control">
                                <option value="">Select</option>
                                @foreach($users as $id => $name)
                                    <option value="{{ $id }}" {{ old('assigned_to', $lead->assigned_to) == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><h3>Link To</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Contact</label>
                            <select name="contact_id" class="form-control">
                                <option value="">None</option>
                                @foreach($contacts as $id => $name)
                                    <option value="{{ $id }}" {{ old('contact_id', $lead->contact_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Company</label>
                            <select name="company_id" class="form-control">
                                <option value="">None</option>
                                @foreach($companies as $id => $name)
                                    <option value="{{ $id }}" {{ old('company_id', $lead->company_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><h3>Tags</h3></div>
                    <div class="card-body">
                        <div class="tags-checkbox-list">
                            @foreach($tags as $tag)
                                <label class="checkbox-label">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                           {{ in_array($tag->id, old('tags', $selectedTags)) ? 'checked' : '' }}>
                                    <span class="tag" style="border-color:{{ $tag->color }};color:{{ $tag->color }};"><span class="badge-dot" style="background:{{ $tag->color }};"></span> {{ $tag->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary btn-block mb-1"><i class="fas fa-save"></i> Update Lead</button>
                        <a href="{{ route('leads.show', $lead) }}" class="btn btn-secondary btn-block">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('styles')
<style>
    .form-grid-layout { display:grid; grid-template-columns:1fr 320px; gap:20px; align-items:start; }
    .tags-checkbox-list { display:flex; flex-direction:column; gap:8px; }
    @media (max-width:1024px) { .form-grid-layout { grid-template-columns:1fr; } }
</style>
@endpush