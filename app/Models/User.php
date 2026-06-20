<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The fields that can be mass-assigned.
     * We added: account_id, phone, role, last_login_at
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'account_id',
        'phone',
        'role',
        'last_login_at',
    ];

    /**
     * Fields hidden from JSON output (e.g. API responses).
     * Never expose passwords.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Cast these columns to specific PHP types automatically.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
        'last_login_at'     => 'datetime',
    ];

    // ── RELATIONSHIPS ──────────────────────────────────────────

    /**
     * The account (company) this user belongs to.
     */
    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    // ── HELPER METHODS ─────────────────────────────────────────

    /**
     * Check if this user has a specific role.
     * Usage: $user->hasRole('owner') or $user->hasRole(['owner', 'admin'])
     */
    public function hasRole(string|array $role): bool
    {
        $currentRole = $this->role ?: 'owner';

        if (is_array($role)) {
            return in_array($currentRole, $role);
        }

        return $currentRole === $role;
    }

    /**
     * Update the last_login_at timestamp to right now.
     * Call this in your login controller.
     */
    public function recordLogin(): void
    {
        $this->update(['last_login_at' => now()]);
    }
}
