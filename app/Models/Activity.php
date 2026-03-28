<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'description',
        'details',
        'properties',
        'activitable_type',
        'activitable_id',
        'user_id',
        'ip_address',
    ];

    protected $casts = [
        'properties' => 'array',
    ];

    protected $appends = ['type_icon', 'type_color', 'time_ago'];

    // ─── Relationships ─────────────────────────────────────

    public function activitable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ─── Accessors ──────────────────────────────────────────

    public function getTypeIconAttribute(): string
    {
        return match (true) {
            str_contains($this->type, 'create') => 'fas fa-plus-circle',
            str_contains($this->type, 'update') || str_contains($this->type, 'edit') => 'fas fa-edit',
            str_contains($this->type, 'delete') => 'fas fa-trash',
            str_contains($this->type, 'login') => 'fas fa-sign-in-alt',
            str_contains($this->type, 'logout') => 'fas fa-sign-out-alt',
            str_contains($this->type, 'convert') => 'fas fa-exchange-alt',
            str_contains($this->type, 'stage') => 'fas fa-columns',
            str_contains($this->type, 'complete') => 'fas fa-check-circle',
            str_contains($this->type, 'assign') => 'fas fa-user-plus',
            str_contains($this->type, 'email') => 'fas fa-envelope',
            str_contains($this->type, 'call') => 'fas fa-phone',
            str_contains($this->type, 'note') => 'fas fa-sticky-note',
            default => 'fas fa-info-circle',
        };
    }

    public function getTypeColorAttribute(): string
    {
        return match (true) {
            str_contains($this->type, 'create') => '#10B981',
            str_contains($this->type, 'update') => '#3B82F6',
            str_contains($this->type, 'delete') => '#EF4444',
            str_contains($this->type, 'convert') => '#8B5CF6',
            str_contains($this->type, 'won') => '#10B981',
            str_contains($this->type, 'lost') => '#EF4444',
            str_contains($this->type, 'complete') => '#10B981',
            default => '#6B7280',
        };
    }

    public function getTimeAgoAttribute(): string
    {
        return $this->created_at ? $this->created_at->diffForHumans() : 'Just now';
    }

    // ─── Scopes ─────────────────────────────────────────────

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeRecent($query, $limit = 20)
    {
        return $query->latest()->limit($limit);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('created_at', [
            now()->startOfWeek(),
            now()->endOfWeek(),
        ]);
    }

    public function scopeForModel($query, $model)
    {
        return $query->where('activitable_type', get_class($model))
                     ->where('activitable_id', $model->id);
    }
}