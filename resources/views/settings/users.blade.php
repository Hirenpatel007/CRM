@extends('layouts.app')

@section('title', 'User Management')

@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <span class="separator">/</span>
    <a href="{{ route('settings.index') }}">Settings</a>
    <span class="separator">/</span>
    <span class="current">Users</span>
@endsection

@section('content')
    <div class="page-header">
        <h1><i class="fas fa-users-cog"></i> User Management</h1>
        <a href="{{ route('settings.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-wrapper">
                <table class="table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Department</th>
                            <th>Status</th>
                            <th>Contacts</th>
                            <th>Leads</th>
                            <th>Deals</th>
                            <th>Tasks</th>
                            <th>Last Login</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>
                                    <div class="table-avatar">
                                        <img src="{{ $user->avatar_url }}" alt="">
                                        <span class="table-avatar-name">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="text-sm">{{ $user->email }}</td>
                                <td>
                                    <span class="badge badge-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'manager' ? 'warning' : ($user->role === 'viewer' ? 'secondary' : 'primary')) }}">
                                        {{ $user->full_role_name }}
                                    </span>
                                </td>
                                <td class="text-sm">{{ $user->department ?? '—' }}</td>
                                <td>
                                    <span class="badge badge-{{ $user->is_active ? 'success' : 'danger' }}">
                                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>{{ $user->contacts_count }}</td>
                                <td>{{ $user->assigned_leads_count }}</td>
                                <td>{{ $user->assigned_deals_count }}</td>
                                <td>{{ $user->assigned_tasks_count }}</td>
                                <td class="text-sm text-secondary">{{ $user->last_login_at?->diffForHumans() ?? 'Never' }}</td>
                                <td>
                                    @if($user->id !== auth()->id())
                                        <button class="btn btn-ghost btn-icon btn-sm"
                                                onclick="editUser({{ $user->id }}, '{{ $user->role }}', {{ $user->is_active ? 'true' : 'false' }})"
                                                title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                    @else
                                        <span class="text-muted text-sm">You</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="card-footer">
                    <div class="pagination-wrapper">{{ $users->links() }}</div>
                </div>
            @endif
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal-overlay" id="editUserModal">
        <div class="modal">
            <div class="modal-header">
                <h3><i class="fas fa-user-edit text-primary"></i> Edit User</h3>
                <button class="modal-close" onclick="document.getElementById('editUserModal').classList.remove('show')"><i class="fas fa-times"></i></button>
            </div>
            <form method="POST" id="editUserForm">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" id="editUserRole" class="form-control">
                            <option value="admin">Administrator</option>
                            <option value="manager">Sales Manager</option>
                            <option value="sales_rep">Sales Representative</option>
                            <option value="viewer">Viewer</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="is_active" id="editUserActive" class="form-control">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>Deactivating a user will prevent them from logging in.</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="document.getElementById('editUserModal').classList.remove('show')">Cancel</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
function editUser(id, role, isActive){
    document.getElementById('editUserForm').action='/settings/users/'+id;
    document.getElementById('editUserRole').value=role;
    document.getElementById('editUserActive').value=isActive?'1':'0';
    document.getElementById('editUserModal').classList.add('show');
}
</script>
@endpush
