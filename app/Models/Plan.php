<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'monthly_price',
        'currency',
        'max_sites',
        'max_mikrotiks',
        'max_aps',
        'supports_continuous_monitoring',
        'supports_alerts',
        'supports_reports',
        'is_active',
    ];

    protected $casts = [
        'supports_continuous_monitoring' => 'boolean',
        'supports_alerts'                => 'boolean',
        'supports_reports'               => 'boolean',
        'is_active'                      => 'boolean',
        'monthly_price'                  => 'integer',
    ];

    // ── RELATIONSHIPS ──────────────────────────────────────────

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    // ── SCOPES ─────────────────────────────────────────────────

    /**
     * Scope: only return active (visible) plans.
     * Usage: Plan::active()->get()
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ── HELPERS ────────────────────────────────────────────────

    /**
     * Format price for display.
     * Returns "UGX 50,000 / month" or "Free"
     */
    public function formattedPrice(): string
    {
        if ($this->monthly_price === 0) {
            return 'Free';
        }
        return $this->currency . ' ' . number_format($this->monthly_price) . ' / month';
    }
}
