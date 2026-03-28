<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'type',
        'due_date',
        'due_time',
        'completed_at',
        'reminder_minutes',
        'reminder_at',
        'is_recurring',
        'recurrence_pattern',
        'taskable_type',
        'taskable_id',
        'assigned_to',
        'created_by',
    ];

    protected $casts = [
        'due_date' => 'date',
        'completed_at' => 'datetime',
        'reminder_at' => 'datetime',
        'is_recurring' => 'boolean',
    ];

    protected $appends = ['is_overdue', 'status_label', 'priority_label', 'type_icon'];

    // ─── Relationships ─────────────────────────────────────

    public function taskable()
    {
        return $this->morphTo();
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function taskNotes()
    {
        return $this->morphMany(Note::class, 'noteable');
    }

    public function taskActivities()
    {
        return $this->morphMany(Activity::class, 'activitable');
    }

    // ─── Accessors ──────────────────────────────────────────

    public function getIsOverdueAttribute(): bool
    {
        if (!$this->due_date) return false;
        return $this->due_date->isPast() && !in_array($this->status, ['completed', 'cancelled']);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Pending',
            'in_progress' => 'In Progress',
            'completed' => 'Completed',
            'cancelled' => 'Cancelled',
            default => ucfirst($this->status),
        };
    }

    public function getPriorityLabelAttribute(): string
    {
        return ucfirst($this->priority);
    }

    public function getTypeIconAttribute(): string
    {
        return match ($this->type) {
            'call' => 'fas fa-phone',
            'email' => 'fas fa-envelope',
            'meeting' => 'fas fa-users',
            'follow_up' => 'fas fa-redo',
            'task' => 'fas fa-tasks',
            'deadline' => 'fas fa-clock',
            default => 'fas fa-check-circle',
        };
    }

    // ─── Scopes ─────────────────────────────────────────────

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%");
        });
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByAssignee($query, $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeOpen($query)
    {
        return $query->whereIn('status', ['pending', 'in_progress']);
    }

    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now()->toDateString())
            ->whereIn('status', ['pending', 'in_progress']);
    }

    public function scopeDueToday($query)
    {
        return $query->whereDate('due_date', today())
            ->whereIn('status', ['pending', 'in_progress']);
    }

    public function scopeDueThisWeek($query)
    {
        return $query->whereBetween('due_date', [
            now()->startOfWeek(),
            now()->endOfWeek(),
        ])->whereIn('status', ['pending', 'in_progress']);
    }

    public function scopeUpcoming($query, $days = 7)
    {
        return $query->whereBetween('due_date', [today(), today()->addDays($days)])
            ->whereIn('status', ['pending', 'in_progress']);
    }

    // ─── Helper Methods ─────────────────────────────────────

    public function markAsCompleted(): void
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        log_activity('task_completed', "Task '{$this->title}' completed", $this);
    }

    public function markAsCancelled(): void
    {
        $this->update(['status' => 'cancelled']);
        log_activity('task_cancelled', "Task '{$this->title}' cancelled", $this);
    }

    public function reopen(): void
    {
        $this->update([
            'status' => 'pending',
            'completed_at' => null,
        ]);
        log_activity('task_reopened', "Task '{$this->title}' reopened", $this);
    }
}