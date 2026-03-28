<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'first_name',
        'last_name',
        'email',
        'phone',
        'company_name',
        'job_title',
        'website',
        'address',
        'city',
        'state',
        'country',
        'zip_code',
        'status',
        'source',
        'priority',
        'estimated_value',
        'score',
        'description',
        'notes',
        'expected_close_date',
        'contact_id',
        'company_id',
        'assigned_to',
        'created_by',
        'converted_at',
    ];

    protected $casts = [
        'estimated_value' => 'decimal:2',
        'expected_close_date' => 'date',
        'converted_at' => 'datetime',
        'score' => 'integer',
    ];

    protected $appends = ['full_name', 'status_label', 'priority_label', 'is_overdue'];

    // ─── Relationships ─────────────────────────────────────

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function deals()
    {
        return $this->hasMany(Deal::class);
    }

    public function leadNotes()
    {
        return $this->morphMany(Note::class, 'noteable');
    }

    public function leadActivities()
    {
        return $this->morphMany(Activity::class, 'activitable');
    }

    public function tasks()
    {
        return $this->morphMany(Task::class, 'taskable');
    }

    public function tags()
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }

    // ─── Accessors ──────────────────────────────────────────

    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'new' => 'New',
            'contacted' => 'Contacted',
            'qualified' => 'Qualified',
            'unqualified' => 'Unqualified',
            'converted' => 'Converted',
            'lost' => 'Lost',
            default => ucfirst($this->status),
        };
    }

    public function getPriorityLabelAttribute(): string
    {
        return ucfirst($this->priority);
    }

    public function getIsOverdueAttribute(): bool
    {
        if (!$this->expected_close_date) {
            return false;
        }

        return $this->expected_close_date->isPast()
            && !in_array($this->status, ['converted', 'lost', 'unqualified']);
    }

    // ─── Scopes ─────────────────────────────────────────────

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%")
              ->orWhere('company_name', 'like', "%{$search}%")
              ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"]);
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

    public function scopeBySource($query, $source)
    {
        return $query->where('source', $source);
    }

    public function scopeByAssignee($query, $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    public function scopeNew($query)
    {
        return $query->where('status', 'new');
    }

    public function scopeQualified($query)
    {
        return $query->where('status', 'qualified');
    }

    public function scopeConverted($query)
    {
        return $query->where('status', 'converted');
    }

    public function scopeOpen($query)
    {
        return $query->whereNotIn('status', ['converted', 'lost', 'unqualified']);
    }

    public function scopeOverdue($query)
    {
        return $query->where('expected_close_date', '<', now())
            ->whereNotIn('status', ['converted', 'lost', 'unqualified']);
    }

    public function scopeHighValue($query, $min = 10000)
    {
        return $query->where('estimated_value', '>=', $min);
    }

    public function scopeHotLeads($query)
    {
        return $query->where('score', '>=', 80)
            ->whereIn('status', ['new', 'contacted', 'qualified']);
    }

    public function scopeCreatedBetween($query, $start, $end)
    {
        return $query->whereBetween('created_at', [$start, $end]);
    }

    // ─── Helper Methods ─────────────────────────────────────

    public function convertToDeal($dealData = [])
    {
        $deal = Deal::create(array_merge([
            'title' => $this->title,
            'value' => $this->estimated_value ?? 0,
            'stage' => 'prospecting',
            'priority' => $this->priority,
            'expected_close_date' => $this->expected_close_date,
            'contact_id' => $this->contact_id,
            'company_id' => $this->company_id,
            'lead_id' => $this->id,
            'assigned_to' => $this->assigned_to,
            'created_by' => auth()->id(),
            'description' => $this->description,
        ], $dealData));

        $this->update([
            'status' => 'converted',
            'converted_at' => now(),
        ]);

        log_activity('lead_converted', "Lead '{$this->title}' converted to deal", $this);

        return $deal;
    }

    public function markAsLost($reason = null)
    {
        $this->update([
            'status' => 'lost',
            'notes' => $reason ? $this->notes . "\n\nLost Reason: " . $reason : $this->notes,
        ]);

        log_activity('lead_lost', "Lead '{$this->title}' marked as lost", $this);
    }

    public function updateScore(): void
    {
        $score = 0;

        if ($this->email) $score += 10;
        if ($this->phone) $score += 10;
        if ($this->company_name) $score += 10;
        if ($this->estimated_value > 0) $score += 15;
        if ($this->estimated_value > 10000) $score += 10;
        if ($this->source === 'referral') $score += 15;
        if ($this->website) $score += 5;
        if ($this->status === 'qualified') $score += 20;
        if ($this->status === 'contacted') $score += 10;

        $taskCount = $this->tasks()->count();
        $score += min($taskCount * 5, 15);

        $this->update(['score' => min($score, 100)]);
    }
}