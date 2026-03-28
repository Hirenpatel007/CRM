@extends('layouts.app')

@section('title', 'Create Lead')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('leads.index') }}">Leads</a>
    <span class="separator">/</span>
    <span class="current">Create</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-fire"></i> Create New Lead</h1>
        <a href="{{ route('leads.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <form method="POST" action="{{ route('leads.store') }}">
        @csrf
        <div class="form-grid-layout">
            <div class="form-main-column">
                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-info-circle"></i> Lead Information</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Lead Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title') }}" placeholder="e.g. Interest in Enterprise Plan" required>
                            @error('title') <span class="form-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>First Name <span class="text-danger">*</span></label>
                                <input type="text" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                                       value="{{ old('first_name') }}" required>
                            </div>
                            <div class="form-group">
                                <label>Last Name <span class="text-danger">*</span></label>
                                <input type="text" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
                                       value="{{ old('last_name') }}" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label><i class="fas fa-envelope"></i> Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-phone"></i> Phone</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Company Name</label>
                                <input type="text" name="company_name" class="form-control" value="{{ old('company_name') }}">
                            </div>
                            <div class="form-group">
                                <label>Job Title</label>
                                <input type="text" name="job_title" class="form-control" value="{{ old('job_title') }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-globe"></i> Website</label>
                            <input type="url" name="website" class="form-control" value="{{ old('website') }}" placeholder="https://">
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-map-marker-alt"></i> Address</h3></div>
                    <div class="card-body">
                        <div class="form-group"><label>Street</label><input type="text" name="address" class="form-control" value="{{ old('address') }}"></div>
                        <div class="form-row">
                            <div class="form-group"><label>City</label><input type="text" name="city" class="form-control" value="{{ old('city') }}"></div>
                            <div class="form-group"><label>State</label><input type="text" name="state" class="form-control" value="{{ old('state') }}"></div>
                        </div>
                        <div class="form-row">
                            <div class="form-group"><label>Country</label><input type="text" name="country" class="form-control" value="{{ old('country') }}"></div>
                            <div class="form-group"><label>Zip</label><input type="text" name="zip_code" class="form-control" value="{{ old('zip_code') }}"></div>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-sticky-note"></i> Additional</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Notes</label>
                            <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-side-column">
                <div class="card mb-3">
                    <div class="card-header"><h3>Lead Details</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                @foreach(['new','contacted','qualified','unqualified'] as $s)
                                    <option value="{{ $s }}" {{ old('status','new') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Priority</label>
                            <select name="priority" class="form-control">
                                @foreach(['low','medium','high','urgent'] as $p)
                                    <option value="{{ $p }}" {{ old('priority','medium') === $p ? 'selected' : '' }}>{{ ucfirst($p) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Source</label>
                            <select name="source" class="form-control">
                                <option value="">Select</option>
                                @foreach(['website','referral','social_media','email','phone','advertisement','trade_show','cold_call','other'] as $s)
                                    <option value="{{ $s }}" {{ old('source') === $s ? 'selected' : '' }}>{{ ucwords(str_replace('_',' ',$s)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label><i class="fas fa-dollar-sign"></i> Estimated Value</label>
                            <input type="number" name="estimated_value" class="form-control" value="{{ old('estimated_value') }}" step="0.01" min="0">
                        </div>
                        <div class="form-group">
                            <label>Expected Close Date</label>
                            <input type="date" name="expected_close_date" class="form-control" value="{{ old('expected_close_date') }}">
                        </div>
                        <div class="form-group">
                            <label>Assigned To</label>
                            <select name="assigned_to" class="form-control">
                                <option value="">Select</option>
                                @foreach($users as $id => $name)
                                    <option value="{{ $id }}" {{ old('assigned_to', auth()->id()) == $id ? 'selected' : '' }}>{{ $name }}</option>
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
                                    <option value="{{ $id }}" {{ old('contact_id', $preselectedContact) == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Company</label>
                            <select name="company_id" class="form-control">
                                <option value="">None</option>
                                @foreach($companies as $id => $name)
                                    <option value="{{ $id }}" {{ old('company_id', $preselectedCompany) == $id ? 'selected' : '' }}>{{ $name }}</option>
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
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}" {{ in_array($tag->id, old('tags',[])) ? 'checked' : '' }}>
                                    <span class="tag" style="border-color:{{ $tag->color }};color:{{ $tag->color }};"><span class="badge-dot" style="background:{{ $tag->color }};"></span> {{ $tag->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary btn-block mb-1"><i class="fas fa-save"></i> Create Lead</button>
                        <a href="{{ route('leads.index') }}" class="btn btn-secondary btn-block">Cancel</a>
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