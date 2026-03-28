@extends('layouts.app')

@section('title', 'Edit ' . $contact->full_name)

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('contacts.index') }}">Contacts</a>
    <span class="separator">/</span>
    <a href="{{ route('contacts.show', $contact) }}">{{ $contact->full_name }}</a>
    <span class="separator">/</span>
    <span class="current">Edit</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-edit"></i> Edit Contact: {{ $contact->full_name }}</h1>
        <a href="{{ route('contacts.show', $contact) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>

    <form method="POST" action="{{ route('contacts.update', $contact) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-grid-layout">
            <div class="form-main-column">
                <!-- Basic Info -->
                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-user"></i> Basic Information</h3></div>
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name">First Name <span class="text-danger">*</span></label>
                                <input type="text" id="first_name" name="first_name"
                                       class="form-control @error('first_name') is-invalid @enderror"
                                       value="{{ old('first_name', $contact->first_name) }}" required>
                                @error('first_name') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="last_name">Last Name <span class="text-danger">*</span></label>
                                <input type="text" id="last_name" name="last_name"
                                       class="form-control @error('last_name') is-invalid @enderror"
                                       value="{{ old('last_name', $contact->last_name) }}" required>
                                @error('last_name') <span class="form-error">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="email"><i class="fas fa-envelope"></i> Email</label>
                                <input type="email" id="email" name="email" class="form-control"
                                       value="{{ old('email', $contact->email) }}">
                            </div>
                            <div class="form-group">
                                <label for="phone"><i class="fas fa-phone"></i> Phone</label>
                                <input type="text" id="phone" name="phone" class="form-control"
                                       value="{{ old('phone', $contact->phone) }}">
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="mobile"><i class="fas fa-mobile-alt"></i> Mobile</label>
                                <input type="text" id="mobile" name="mobile" class="form-control"
                                       value="{{ old('mobile', $contact->mobile) }}">
                            </div>
                            <div class="form-group">
                                <label for="gender">Gender</label>
                                <select id="gender" name="gender" class="form-control">
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender', $contact->gender) === 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender', $contact->gender) === 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender', $contact->gender) === 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="date_of_birth">Date of Birth</label>
                            <input type="date" id="date_of_birth" name="date_of_birth" class="form-control"
                                   value="{{ old('date_of_birth', $contact->date_of_birth?->format('Y-m-d')) }}">
                        </div>
                    </div>
                </div>

                <!-- Professional Info -->
                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-briefcase"></i> Professional</h3></div>
                    <div class="card-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="job_title">Job Title</label>
                                <input type="text" id="job_title" name="job_title" class="form-control"
                                       value="{{ old('job_title', $contact->job_title) }}">
                            </div>
                            <div class="form-group">
                                <label for="department">Department</label>
                                <input type="text" id="department" name="department" class="form-control"
                                       value="{{ old('department', $contact->department) }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="company_id"><i class="fas fa-building"></i> Company</label>
                            <select id="company_id" name="company_id" class="form-control">
                                <option value="">No Company</option>
                                @foreach($companies as $id => $name)
                                    <option value="{{ $id }}" {{ old('company_id', $contact->company_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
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
                                   value="{{ old('address', $contact->address) }}">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" id="city" name="city" class="form-control"
                                       value="{{ old('city', $contact->city) }}">
                            </div>
                            <div class="form-group">
                                <label for="state">State</label>
                                <input type="text" id="state" name="state" class="form-control"
                                       value="{{ old('state', $contact->state) }}">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="country">Country</label>
                                <input type="text" id="country" name="country" class="form-control"
                                       value="{{ old('country', $contact->country) }}">
                            </div>
                            <div class="form-group">
                                <label for="zip_code">Zip Code</label>
                                <input type="text" id="zip_code" name="zip_code" class="form-control"
                                       value="{{ old('zip_code', $contact->zip_code) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Social -->
                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-share-alt"></i> Social Links</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label><i class="fab fa-linkedin"></i> LinkedIn</label>
                            <input type="url" name="linkedin" class="form-control" value="{{ old('linkedin', $contact->linkedin) }}">
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label><i class="fab fa-twitter"></i> Twitter</label>
                                <input type="text" name="twitter" class="form-control" value="{{ old('twitter', $contact->twitter) }}">
                            </div>
                            <div class="form-group">
                                <label><i class="fab fa-facebook"></i> Facebook</label>
                                <input type="url" name="facebook" class="form-control" value="{{ old('facebook', $contact->facebook) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Notes -->
                <div class="card mb-3">
                    <div class="card-header"><h3><i class="fas fa-sticky-note"></i> Notes</h3></div>
                    <div class="card-body">
                        <textarea name="notes" class="form-control" rows="4">{{ old('notes', $contact->notes) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar -->
            <div class="form-side-column">
                <div class="card mb-3">
                    <div class="card-header"><h3>Details</h3></div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="active" {{ old('status', $contact->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $contact->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="archived" {{ old('status', $contact->status) === 'archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Source</label>
                            <select name="source" class="form-control">
                                <option value="">Select</option>
                                @foreach(['website','referral','social_media','email','phone','advertisement','trade_show','other'] as $s)
                                    <option value="{{ $s }}" {{ old('source', $contact->source) === $s ? 'selected' : '' }}>{{ ucwords(str_replace('_', ' ', $s)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Owner</label>
                            <select name="owner_id" class="form-control">
                                <option value="">Select</option>
                                @foreach($owners as $id => $name)
                                    <option value="{{ $id }}" {{ old('owner_id', $contact->owner_id) == $id ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card mb-3">
                    <div class="card-header"><h3>Photo</h3></div>
                    <div class="card-body">
                        <div class="avatar-upload-preview" id="avatarPreview">
                            <img src="{{ $contact->avatar_url }}" alt="{{ $contact->full_name }}">
                        </div>
                        <input type="file" name="avatar" class="form-control mt-1" accept="image/*"
                               onchange="previewAvatar(this)">
                        <span class="form-text">Leave empty to keep current photo</span>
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
                                    <span class="tag" style="border-color:{{ $tag->color }};color:{{ $tag->color }};">
                                        <span class="badge-dot" style="background:{{ $tag->color }};"></span>
                                        {{ $tag->name }}
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary btn-block mb-1">
                            <i class="fas fa-save"></i> Update Contact
                        </button>
                        <a href="{{ route('contacts.show', $contact) }}" class="btn btn-secondary btn-block">Cancel</a>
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
        align-items: center;
        justify-content: center;
        overflow: hidden;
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
        .form-grid-layout { grid-template-columns: 1fr; }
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