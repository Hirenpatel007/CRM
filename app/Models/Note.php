<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Note extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'body',
        'type',
        'is_pinned',
        'noteable_type',
        'noteable_id',
        'created_by',
    ];

    protected $casts = [
        'is_pinned' => 'boolean',
    ];

    protected $appends = ['type_label', 'type_icon', 'excerpt'];

    // ─── Relationships ─────────────────────────────────────

    public function noteable()
    {
        return $this->morphTo();
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ─── Accessors ──────────────────────────────────────────

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'general' => 'General',
            'call_log' => 'Call Log',
            'meeting_note' => 'Meeting Note',
            'email_log' => 'Email Log',
            'internal' => 'Internal',
            default => ucfirst($this->type),
        };
    }

    public function getTypeIconAttribute(): string
    {
        return match ($this->type) {
            'call_log' => 'fas fa-phone',
            'meeting_note' => 'fas fa-handshake',
            'email_log' => 'fas fa-envelope',
            'internal' => 'fas fa-lock',
            default => 'fas fa-sticky-note',
        };
    }

    public function getExcerptAttribute(): string
    {
        return \Str::limit(strip_tags($this->body), 150);
    }

    // ─── Scopes ─────────────────────────────────────────────

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('body', 'like', "%{$search}%");
        });
    }

    public function scopePinned($query)
    {
        return $query->where('is_pinned', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeForModel($query, $model)
    {
        return $query->where('noteable_type', get_class($model))
                     ->where('noteable_id', $model->id);
    }

    public function scopeByCreator($query, $userId)
    {
        return $query->where('created_by', $userId);
    }

    // ─── Helper Methods ─────────────────────────────────────

    public function togglePin(): void
    {
        $this->update(['is_pinned' => !$this->is_pinned]);
    }
}