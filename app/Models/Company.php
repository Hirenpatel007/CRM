<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'website',
        'address',
        'city',
        'state',
        'country',
        'zip_code',
        'industry',
        'company_size',
        'annual_revenue',
        'logo',
        'description',
        'owner_id',
    ];

    protected $casts = [
        'annual_revenue' => 'decimal:2',
    ];

    protected $appends = ['full_address', 'logo_url', 'contacts_count_label'];

    // ─── Relationships ─────────────────────────────────────

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    public function deals()
    {
        return $this->hasMany(Deal::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function notes()
    {
        return $this->morphMany(Note::class, 'noteable');
    }

    public function activities()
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

    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->address,
            $this->city,
            $this->state,
            $this->zip_code,
            $this->country,
        ]);

        return implode(', ', $parts);
    }

    public function getLogoUrlAttribute(): string
    {
        if ($this->logo) {
            return asset('storage/' . $this->logo);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=6366F1&color=fff&size=128';
    }

    public function getContactsCountLabelAttribute(): string
    {
        $count = $this->contacts()->count();
        return $count . ' ' . ($count === 1 ? 'contact' : 'contacts');
    }

    // ─── Scopes ─────────────────────────────────────────────

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%")
              ->orWhere('industry', 'like', "%{$search}%")
              ->orWhere('city', 'like', "%{$search}%")
              ->orWhere('country', 'like', "%{$search}%");
        });
    }

    public function scopeByIndustry($query, $industry)
    {
        return $query->where('industry', $industry);
    }

    public function scopeByOwner($query, $ownerId)
    {
        return $query->where('owner_id', $ownerId);
    }

    public function scopeBySize($query, $size)
    {
        return $query->where('company_size', $size);
    }

    public function scopeByCountry($query, $country)
    {
        return $query->where('country', $country);
    }

    public function scopeWithRevenueAbove($query, $amount)
    {
        return $query->where('annual_revenue', '>=', $amount);
    }

    // ─── Helper Methods ─────────────────────────────────────

    public function getTotalDealValue(): float
    {
        return $this->deals()->sum('value');
    }

    public function getWonDealValue(): float
    {
        return $this->deals()->where('stage', 'closed_won')->sum('value');
    }

    public function getOpenDealsCount(): int
    {
        return $this->deals()
            ->whereNotIn('stage', ['closed_won', 'closed_lost'])
            ->count();
    }
}