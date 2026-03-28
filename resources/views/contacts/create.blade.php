@extends('layouts.app')

@section('title', 'Create Contact')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('contacts.index') }}">Contacts</a>
    <span class="separator">/</span>
    <span class="current">Create</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-user-plus"></i> Create New Contact</h1>
        <a href="{{ route('contacts.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <form method="POST" action="{{ route('contacts.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="form-grid-layout">
            <!-- Left Column -->
            <div class="form-main-column">
                <!-- Basic Info -->
                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-user"></i> Basic Information</h3></div>
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name">First Name <span class="text-danger">*</span></label>
                                <input type="text" id="first_name" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                                       value="{{ old('first_name') }}" placeholder="First name" required>
                                @error('first_name') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="last_name">Last Name <span class="text-danger">*</span></label>
                                <input type="text" id="last_name" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
                                       value="{{ old('last_name') }}" placeholder="Last name" required>
                                @error('last_name') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="email"><i class="fas fa-envelope"></i> Email</label>
                                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}" placeholder="email@example.com">
                                @error('email') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="phone"><i class="fas fa-phone"></i> Phone</label>
                                <input type="text" id="phone" name="phone" class="form-control"
                                       value="{{ old('phone') }}" placeholder="+1-555-0100">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="mobile"><i class="fas fa-mobile-alt"></i> Mobile</label>
                                <input type="text" id="mobile" name="mobile" class="form-control"
                                       value="{{ old('mobile') }}" placeholder="Mobile number">
                            </div>
                            <div class="form-group">
                                <label for="gender">Gender</label>
                                <select id="gender" name="gender" class="form-control">
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender') === 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender') === 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender') === 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="date_of_birth">Date of Birth</label>
                            <input type="date" id="date_of_birth" name="date_of_birth" class="form-control"
                                   value="{{ old('date_of_birth') }}">
                        </div>
                    </div>
                </div>

                <!-- Professional Info -->
                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-briefcase"></i> Professional Information</h3></div>
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="job_title">Job Title</label>
                                <input type="text" id="job_title" name="job_title" class="form-control"
                                       value="{{ old('job_title') }}" placeholder="e.g. CEO, Developer">
                            </div>
                            <div class="form-group">
                                <label for="department">Department</label>
                                <input type="text" id="department" name="department" class="form-control"
                                       value="{{ old('department') }}" placeholder="e.g. Sales, Engineering">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="company_id"><i class="fas fa-building"></i> Company</label>
                            <select id="company_id" name="company_id" class="form-control">
                                <option value="">Select Company</option>
                                @foreach($companies as $id => $name)
                                    <option value="{{ $id }}" {{ (old('company_id') ?? $preselectedCompany) == $id ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Address -->
                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-map-marker-alt"></i> Address</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="address">Street Address</label>
                            <input type="text" id="address" name="address" class="form-control"
                                   value="{{ old('address') }}" placeholder="123 Main Street">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" id="city" name="city" class="form-control"
                                       value="{{ old('city') }}" placeholder="City">
                            </div>
                            <div class="form-group">
                                <label for="state">State</label>
                                <input type="text" id="state" name="state" class="form-control"
                                       value="{{ old('state') }}" placeholder="State">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="country">Country</label>
                                <input type="text" id="country" name="country" class="form-control"
                                       value="{{ old('country') }}" placeholder="Country">
                            </div>
                            <div class="form-group">
                                <label for="zip_code">Zip Code</label>
                                <input type="text" id="zip_code" name="zip_code" class="form-control"
                                       value="{{ old('zip_code') }}" placeholder="Zip/Postal code">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Social Links -->
                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-share-alt"></i> Social Links</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="linkedin"><i class="fab fa-linkedin"></i> LinkedIn</label>
                            <input type="url" id="linkedin" name="linkedin" class="form-control"
                                   value="{{ old('linkedin') }}" placeholder="https://linkedin.com/in/username">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="twitter"><i class="fab fa-twitter"></i> Twitter</label>
                                <input type="text" id="twitter" name="twitter" class="form-control"
                                       value="{{ old('twitter') }}" placeholder="@username">
                            </div>
                            <div class="form-group">
                                <label for="facebook"><i class="fab fa-facebook"></i> Facebook</label>
                                <input type="url" id="facebook" name="facebook" class="form-control"
                                       value="{{ old('facebook') }}" placeholder="https://facebook.com/username">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-sticky-note"></i> Notes</h3></div>
                    <div class="card-body">
                        <div class="form-group mb-0">
                            <textarea id="notes" name="notes" class="form-control" rows="4"
                                      placeholder="Additional notes about this contact...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="form-side-column">
                <!-- Status & Source -->
                <div class="card mb-3">
                    <div class="card-header"><h3>Details</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select id="status" name="status" class="form-control">
                                <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="archived" {{ old('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="source">Source</label>
                            <select id="source" name="source" class="form-control">
                                <option value="">Select Source</option>
                                <option value="website" {{ old('source') === 'website' ? 'selected' : '' }}>Website</option>
                                <option value="referral" {{ old('source') === 'referral' ? 'selected' : '' }}>Referral</option>
                                <option value="social_media" {{ old('source') === 'social_media' ? 'selected' : '' }}>Social Media</option>
                                <option value="email" {{ old('source') === 'email' ? 'selected' : '' }}>Email</option>
                                <option value="phone" {{ old('source') === 'phone' ? 'selected' : '' }}>Phone</option>
                                <option value="advertisement" {{ old('source') === 'advertisement' ? 'selected' : '' }}>Advertisement</option>
                                <option value="trade_show" {{ old('source') === 'trade_show' ? 'selected' : '' }}>Trade Show</option>
                                <option value="other" {{ old('source') === 'other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="owner_id">Owner</label>
                            <select id="owner_id" name="owner_id" class="form-control">
                                <option value="">Select Owner</option>
                                @foreach($owners as $id => $name)
                                    <option value="{{ $id }}" {{ old('owner_id', auth()->id()) == $id ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Avatar -->
                <div class="card mb-3">
                    <div class="card-header"><h3>Photo</h3></div>
                    <div class="card-body">
                        <div class="form-group mb-0">
                            <div class="avatar-upload-preview" id="avatarPreview">
                                <i class="fas fa-user-circle"></i>
                                <span>No photo selected</span>
                            </div>
                            <input type="file" id="avatar" name="avatar" class="form-control mt-1"
                                   accept="image/*" onchange="previewAvatar(this)">
                            <span class="form-text">Max 2MB. JPG, PNG, GIF</span>
                        </div>
                    </div>
                </div>

                <!-- Tags -->
                <div class="card mb-3">
                    <div class="card-header"><h3>Tags</h3></div>
                    <div class="card-body">
                        <div class="tags-checkbox-list">
                            @foreach($tags as $tag)
                                <label class="checkbox-label">
                                    <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                           {{ in_array($tag->id, old('tags', [])) ? 'checked' : '' }}>
                                    <span class="tag" style="border-color: {{ $tag->color }}; color: {{ $tag->color }};">
                                        <span class="badge-dot" style="background: {{ $tag->color }};"></span>
                                        {{ $tag->name }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary btn-block mb-1">
                            <i class="fas fa-save"></i> Create Contact
                        </button>
                        <a href="{{ route('contacts.index') }}" class="btn btn-secondary btn-block">
                            Cancel
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('styles')
<style>
    .form-grid-layout {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 20px;
        align-items: start;
    }
    .avatar-upload-preview {
        width: 100%;
        height: 120px;
        background: var(--gray-50);
        border: 2px dashed var(--border-color);
        border-radius: var(--radius);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: var(--gray-400);
        overflow: hidden;
    }
    .avatar-upload-preview i {
        font-size: 2.5rem;
        margin-bottom: 6px;
    }
    .avatar-upload-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .tags-checkbox-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    @media (max-width: 1024px) {
        .form-grid-layout {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@push('scripts')
<script>
function previewAvatar(input) {
    const preview = document.getElementById('avatarPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush