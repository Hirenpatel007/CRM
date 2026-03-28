@extends('layouts.app')

@section('title', 'My Profile')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('settings.index') }}">Settings</a>
    <span class="separator">/</span>
    <span class="current">My Profile</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-user-circle"></i> My Profile</h1>
        <a href="{{ route('settings.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <div class="profile-layout">
        <!-- Profile Card -->
        <div class="profile-card">
            <div class="profile-card-header">
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="profile-avatar-large">
                <h2>{{ $user->name }}</h2>
                <p class="text-secondary">{{ $user->full_role_name }}</p>
                <span class="badge badge-{{ $user->is_active ? 'success' : 'danger' }}">
                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                </span>
            </div>
            <div class="profile-card-body">
                <div class="profile-stat-row">
                    <div class="profile-stat">
                        <span class="profile-stat-value">{{ $user->contacts()->count() }}</span>
                        <span class="profile-stat-label">Contacts</span>
                    </div>
                    <div class="profile-stat">
                        <span class="profile-stat-value">{{ $user->assignedDeals()->count() }}</span>
                        <span class="profile-stat-label">Deals</span>
                    </div>
                    <div class="profile-stat">
                        <span class="profile-stat-value">{{ $user->getOpenTasksCount() }}</span>
                        <span class="profile-stat-label">Open Tasks</span>
                    </div>
                </div>
                <div class="profile-info-list">
                    <div class="profile-info-item">
                        <i class="fas fa-envelope"></i>
                        <span>{{ $user->email }}</span>
                    </div>
                    @if($user->phone)
                        <div class="profile-info-item">
                            <i class="fas fa-phone"></i>
                            <span>{{ $user->phone }}</span>
                        </div>
                    @endif
                    @if($user->department)
                        <div class="profile-info-item">
                            <i class="fas fa-briefcase"></i>
                            <span>{{ $user->department }}</span>
                        </div>
                    @endif
                    <div class="profile-info-item">
                        <i class="fas fa-clock"></i>
                        <span>Last login: {{ $user->last_login_at?->diffForHumans() ?? 'Never' }}</span>
                    </div>
                    <div class="profile-info-item">
                        <i class="fas fa-calendar"></i>
                        <span>Member since {{ $user->created_at->format('M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Forms -->
        <div class="profile-forms">
            <!-- Update Profile -->
            <div class="card mb-3">
                <div class="card-header"><h3><i class="fas fa-user-edit"></i> Update Profile</h3></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('settings.profile.update') }}" enctype="multipart/form-data">
                        @csrf @method('PUT')
                        <div class="form-row">
                            <div class="form-group">
                                <label>Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}" required>
                                @error('name')<span class="form-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}" required>
                                @error('email')<span class="form-error">{{ $message }}</span>@enderror
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                            </div>
                            <div class="form-group">
                                <label>Department</label>
                                <input type="text" name="department" class="form-control" value="{{ old('department', $user->department) }}">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Bio</label>
                            <textarea name="bio" class="form-control" rows="3" placeholder="Tell us about yourself...">{{ old('bio', $user->bio) }}</textarea>
                        </div>
                        <div class="form-group">
                            <label>Profile Photo</label>
                            <input type="file" name="avatar" class="form-control" accept="image/*">
                            <span class="form-text">Max 2MB. JPG, PNG, GIF</span>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Profile</button>
                    </form>
                </div>
            </div>

            <!-- Change Password -->
            <div class="card">
                <div class="card-header"><h3><i class="fas fa-lock"></i> Change Password</h3></div>
                <div class="card-body">
                    <form method="POST" action="{{ route('settings.change-password') }}">
                        @csrf @method('PUT')
                        <div class="form-group">
                            <label>Current Password <span class="text-danger">*</span></label>
                            <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                            @error('current_password')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>New Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required minlength="8">
                                @error('password')<span class="form-error">{{ $message }}</span>@enderror
                            </div>
                            <div class="form-group">
                                <label>Confirm New Password <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-warning"><i class="fas fa-key"></i> Change Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .profile-layout{display:grid;grid-template-columns:320px 1fr;gap:24px;align-items:start}
    .profile-card{background:var(--bg-card);border:1px solid var(--border-color);border-radius:var(--radius-lg);overflow:hidden;box-shadow:var(--shadow-sm)}
    .profile-card-header{text-align:center;padding:30px 20px 20px;background:linear-gradient(135deg,#667eea 0%,#764ba2 100%);color:#fff}
    .profile-avatar-large{width:90px;height:90px;border-radius:50%;object-fit:cover;border:4px solid rgba(255,255,255,0.3);margin-bottom:12px}
    .profile-card-header h2{font-size:1.2rem;margin-bottom:4px}
    .profile-card-body{padding:20px}
    .profile-stat-row{display:flex;justify-content:space-around;padding-bottom:16px;border-bottom:1px solid var(--border-light);margin-bottom:16px}
    .profile-stat{text-align:center}
    .profile-stat-value{display:block;font-size:1.3rem;font-weight:700;color:var(--text-primary)}
    .profile-stat-label{font-size:.75rem;color:var(--text-secondary);text-transform:uppercase}
    .profile-info-list{display:flex;flex-direction:column;gap:12px}
    .profile-info-item{display:flex;align-items:center;gap:10px;font-size:.88rem;color:var(--text-secondary)}
    .profile-info-item i{width:18px;text-align:center;color:var(--primary)}
    @media(max-width:1024px){.profile-layout{grid-template-columns:1fr}}
</style>
@endpush
