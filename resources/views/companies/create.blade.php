@extends('layouts.app')

@section('title', 'Create Company')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('companies.index') }}">Companies</a>
    <span class="separator">/</span>
    <span class="current">Create</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-building"></i> Create New Company</h1>
        <a href="{{ route('companies.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <form method="POST" action="{{ route('companies.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-grid-layout">
            <div class="form-main-column">
                <!-- Basic Info -->
                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-info-circle"></i> Basic Information</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="name">Company Name <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="Company name" required>
                            @error('name') <span class="form-error">{{ $message }}</span> @enderror
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label><i class="fas fa-envelope"></i> Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="company@example.com">
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-phone"></i> Phone</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" placeholder="+1-555-0100">
                            </div>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-globe"></i> Website</label>
                            <input type="url" name="website" class="form-control" value="{{ old('website') }}" placeholder="https://www.example.com">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Industry</label>
                                <input type="text" name="industry" class="form-control" value="{{ old('industry') }}"
                                       placeholder="e.g. Technology, Healthcare" list="industryList">
                                <datalist id="industryList">
                                    <option value="Technology"><option value="Healthcare"><option value="Finance">
                                    <option value="Education"><option value="Retail"><option value="Manufacturing">
                                    <option value="Real Estate"><option value="Consulting"><option value="Media">
                                    <option value="E-commerce"><option value="SaaS"><option value="Legal">
                                </datalist>
                            </div>
                            <div class="form-group">
                                <label>Company Size</label>
                                <select name="company_size" class="form-control">
                                    <option value="">Select Size</option>
                                    @foreach(['1-10','11-50','51-200','201-500','501-1000','1000+'] as $size)
                                        <option value="{{ $size }}" {{ old('company_size') === $size ? 'selected' : '' }}>{{ $size }} employees</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label><i class="fas fa-dollar-sign"></i> Annual Revenue</label>
                            <input type="number" name="annual_revenue" class="form-control" value="{{ old('annual_revenue') }}"
                                   placeholder="0.00" step="0.01" min="0">
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control" rows="4"
                                      placeholder="Brief description of the company...">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Address -->
                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-map-marker-alt"></i> Address</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Street Address</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address') }}" placeholder="123 Business Ave">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>City</label>
                                <input type="text" name="city" class="form-control" value="{{ old('city') }}">
                            </div>
                            <div class="form-group">
                                <label>State</label>
                                <input type="text" name="state" class="form-control" value="{{ old('state') }}">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Country</label>
                                <input type="text" name="country" class="form-control" value="{{ old('country') }}">
                            </div>
                            <div class="form-group">
                                <label>Zip Code</label>
                                <input type="text" name="zip_code" class="form-control" value="{{ old('zip_code') }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="form-side-column">
                <div class="card mb-3">
                    <div class="card-header"><h3>Details</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Owner</label>
                            <select name="owner_id" class="form-control">
                                <option value="">Select Owner</option>
                                @foreach($owners as $id => $name)
                                    <option value="{{ $id }}" {{ old('owner_id', auth()->id()) == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><h3>Logo</h3></div>
                    <div class="card-body">
                        <div class="avatar-upload-preview" id="logoPreview">
                            <i class="fas fa-building" style="font-size:2.5rem;color:var(--gray-300);"></i>
                            <span style="color:var(--gray-400);font-size:0.82rem;">No logo selected</span>
                        </div>
                        <input type="file" name="logo" class="form-control mt-1" accept="image/*" onchange="previewLogo(this)">
                        <span class="form-text">Max 2MB. JPG, PNG, GIF</span>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><h3>Tags</h3></div>
                    <div class="card-body">
                        <div class="tags-checkbox-list">
                            @foreach($tags as $tag)
                                <label class="checkbox-label">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                           {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>
                                    <span class="tag" style="border-color:{{ $tag->color }};color:{{ $tag->color }};">
                                        <span class="badge-dot" style="background:{{ $tag->color }};"></span> {{ $tag->name }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary btn-block mb-1"><i class="fas fa-save"></i> Create Company</button>
                        <a href="{{ route('companies.index') }}" class="btn btn-secondary btn-block">Cancel</a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('styles')
<style>
    .form-grid-layout { display: grid; grid-template-columns: 1fr 320px; gap: 20px; align-items: start; }
    .avatar-upload-preview { width:100%; height:120px; background:var(--gray-50); border:2px dashed var(--border-color); border-radius:var(--radius); display:flex; flex-direction:column; align-items:center; justify-content:center; overflow:hidden; }
    .avatar-upload-preview img { width:100%; height:100%; object-fit:cover; }
    .tags-checkbox-list { display:flex; flex-direction:column; gap:8px; }
    @media (max-width:1024px) { .form-grid-layout { grid-template-columns:1fr; } }
</style>
@endpush

@push('scripts')
<script>
function previewLogo(input) {
    const preview = document.getElementById('logoPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { preview.innerHTML = '<img src="'+e.target.result+'" alt="Preview">'; };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush