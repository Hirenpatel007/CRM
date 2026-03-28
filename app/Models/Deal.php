<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Deal extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'value',
        'currency',
        'stage',
        'priority',
        'probability',
        'expected_close_date',
        'actual_close_date',
        'description',
        'notes',
        'contact_id',
        'company_id',
        'lead_id',
        'assigned_to',
        'created_by',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'expected_close_date' => 'date',
        'actual_close_date' => 'date',
        'probability' => 'integer',
    ];

    protected $appends = ['formatted_value', 'stage_label', 'weighted_value', 'is_overdue', 'days_in_stage'];

    public const STAGE_ORDER = [
        'prospecting' => 1,
        'qualification' => 2,
        'proposal' => 3,
        'negotiation' => 4,
        'closed_won' => 5,
        'closed_lost' => 6,
    ];

    public const STAGE_PROBABILITY = [
        'prospecting' => 10,
        'qualification' => 25,
        'proposal' => 50,
        'negotiation' => 75,
        'closed_won' => 100,
        'closed_lost' => 0,
    ];

    // ─── Relationships ─────────────────────────────────────

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function dealNotes()
    {
        return $this->morphMany(Note::class, 'noteable');
    }

    public function dealActivities()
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

    public function getFormattedValueAttribute(): string
    {
        return format_currency($this->value, $this->currency);
    }

    public function getStageLabelAttribute(): string
    {
        return match ($this->stage) {
            'prospecting' => 'Prospecting',
            'qualification' => 'Qualification',
            'proposal' => 'Proposal',
            'negotiation' => 'Negotiation',
            'closed_won' => 'Closed Won',
            'closed_lost' => 'Closed Lost',
            default => ucfirst($this->stage),
        };
    }

    public function getWeightedValueAttribute(): float
    {
        return round($this->value * ($this->probability / 100), 2);
    }

    public function getIsOverdueAttribute(): bool
    {
        if (!$this->expected_close_date) return false;
        return $this->expected_close_date->isPast()
            && !in_array($this->stage, ['closed_won', 'closed_lost']);
    }

    public function getDaysInStageAttribute(): int
    {
        return $this->updated_at ? $this->updated_at->diffInDays(now()) : 0;
    }

    // ─── Scopes ─────────────────────────────────────────────

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhereHas('contact', fn($cq) =>
                  $cq->whereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ["%{$search}%"])
              )
              ->orWhereHas('company', fn($cq) =>
                  $cq->where('name', 'like', "%{$search}%")
              );
        });
    }

    public function scopeByStage($query, $stage)
    {
        return $query->where('stage', $stage);
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeByAssignee($query, $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    public function scopeOpen($query)
    {
        return $query->whereNotIn('stage', ['closed_won', 'closed_lost']);
    }

    public function scopeWon($query)
    {
        return $query->where('stage', 'closed_won');
    }

    public function scopeLost($query)
    {
        return $query->where('stage', 'closed_lost');
    }

    public function scopeClosed($query)
    {
        return $query->whereIn('stage', ['closed_won', 'closed_lost']);
    }

    public function scopeOverdue($query)
    {
        return $query->where('expected_close_date', '<', now())
            ->whereNotIn('stage', ['closed_won', 'closed_lost']);
    }

    public function scopeClosingThisMonth($query)
    {
        return $query->whereBetween('expected_close_date', [
            now()->startOfMonth(),
            now()->endOfMonth(),
        ])->open();
    }

    public function scopeValueAbove($query, $amount)
    {
        return $query->where('value', '>=', $amount);
    }

    public function scopeCreatedBetween($query, $start, $end)
    {
        return $query->whereBetween('created_at', [$start, $end]);
    }

    public function scopeClosedBetween($query, $start, $end)
    {
        return $query->whereBetween('actual_close_date', [$start, $end]);
    }

    // ─── Helper Methods ─────────────────────────────────────

    public function moveToStage($stage): void
    {
        $oldStage = $this->stage;
        $updateData = ['stage' => $stage];

        if (isset(self::STAGE_PROBABILITY[$stage])) {
            $updateData['probability'] = self::STAGE_PROBABILITY[$stage];
        }

        if ($stage === 'closed_won') {
            $updateData['actual_close_date'] = now();
        }

        if ($stage === 'closed_lost') {
            $updateData['actual_close_date'] = now();
        }

        $this->update($updateData);

        log_activity(
            'deal_stage_changed',
            "Deal '{$this->title}' moved from {$oldStage} to {$stage}",
            $this,
            ['old_stage' => $oldStage, 'new_stage' => $stage]
        );
    }

    public function markAsWon(): void
    {
        $this->moveToStage('closed_won');
    }

    public function markAsLost(): void
    {
        $this->moveToStage('closed_lost');
    }

    public function reopenDeal(): void
    {
        $this->update([
            'stage' => 'negotiation',
            'probability' => 75,
            'actual_close_date' => null,
        ]);

        log_activity('deal_reopened', "Deal '{$this->title}' was reopened", $this);
    }
}