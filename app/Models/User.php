<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'avatar',
        'role',
        'is_active',
        'bio',
        'department',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'is_active' => 'boolean',
        'password' => 'hashed',
    ];

    protected $appends = ['initials', 'avatar_url', 'full_role_name'];

    // ─── Relationships ─────────────────────────────────────

    public function contacts()
    {
        return $this->hasMany(Contact::class, 'owner_id');
    }

    public function companies()
    {
        return $this->hasMany(Company::class, 'owner_id');
    }

    public function assignedLeads()
    {
        return $this->hasMany(Lead::class, 'assigned_to');
    }

    public function createdLeads()
    {
        return $this->hasMany(Lead::class, 'created_by');
    }

    public function assignedDeals()
    {
        return $this->hasMany(Deal::class, 'assigned_to');
    }

    public function createdDeals()
    {
        return $this->hasMany(Deal::class, 'created_by');
    }

    public function assignedTasks()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    public function createdTasks()
    {
        return $this->hasMany(Task::class, 'created_by');
    }

    public function notes()
    {
        return $this->hasMany(Note::class, 'created_by');
    }

    public function activities()
    {
        return $this->hasMany(Activity::class);
    }

    public function emailTemplates()
    {
        return $this->hasMany(EmailTemplate::class, 'created_by');
    }

    // ─── Accessors ──────────────────────────────────────────

    public function getInitialsAttribute(): string
    {
        $words = explode(' ', trim($this->name));
        $initials = '';
        foreach ($words as $word) {
            if (!empty($word)) {
                $initials .= strtoupper($word[0]);
            }
        }
        return substr($initials, 0, 2);
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=4F46E5&color=fff&size=128';
    }

    public function getFullRoleNameAttribute(): string
    {
        return match ($this->role) {
            'admin' => 'Administrator',
            'manager' => 'Sales Manager',
            'sales_rep' => 'Sales Representative',
            'viewer' => 'Viewer',
            default => ucfirst($this->role),
        };
    }

    // ─── Scopes ─────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeManagers($query)
    {
        return $query->where('role', 'manager');
    }

    public function scopeSalesReps($query)
    {
        return $query->where('role', 'sales_rep');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%")
              ->orWhere('department', 'like', "%{$search}%");
        });
    }

    // ─── Helper Methods ─────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isManager(): bool
    {
        return $this->role === 'manager';
    }

    public function isSalesRep(): bool
    {
        return $this->role === 'sales_rep';
    }

    public function isViewer(): bool
    {
        return $this->role === 'viewer';
    }

    public function canManage(): bool
    {
        return in_array($this->role, ['admin', 'manager']);
    }

    public function getTotalDealValue(): float
    {
        return $this->assignedDeals()
            ->where('stage', 'closed_won')
            ->sum('value');
    }

    public function getOpenTasksCount(): int
    {
        return $this->assignedTasks()
            ->whereIn('status', ['pending', 'in_progress'])
            ->count();
    }

    public function updateLastLogin(): void
    {
        $this->update(['last_login_at' => now()]);
    }
}