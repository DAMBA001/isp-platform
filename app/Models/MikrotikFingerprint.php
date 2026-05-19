<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MikrotikFingerprint extends Model
{
    protected $fillable = [
        'gateway_mac',
        'fingerprint_hash',
        'router_identity',
        'board_name',
        'routeros_version',
        'interface_macs_json',
        'ap_mac_snapshot_json',
        'first_account_id',
        'first_site_id',
        'first_mikrotik_device_id',
        'free_scan_used',
        'free_scan_used_at',
        'last_seen_at',
        'status',
    ];

    protected $casts = [
        // JSON columns are automatically decoded to PHP arrays
        'interface_macs_json'   => 'array',
        'ap_mac_snapshot_json'  => 'array',
        'free_scan_used'        => 'boolean',
        'free_scan_used_at'     => 'datetime',
        'last_seen_at'          => 'datetime',
    ];

    // ── RELATIONSHIPS ──────────────────────────────────────────

    public function firstAccount(): BelongsTo
    {
        return $this->belongsTo(Account::class, 'first_account_id');
    }

    public function firstSite(): BelongsTo
    {
        return $this->belongsTo(Site::class, 'first_site_id');
    }

    public function firstMikrotikDevice(): BelongsTo
    {
        return $this->belongsTo(MikrotikDevice::class, 'first_mikrotik_device_id');
    }

    public function freeScanAttempts(): HasMany
    {
        return $this->hasMany(FreeScanAttempt::class);
    }

    // ── HELPERS ────────────────────────────────────────────────

    /**
     * THE CORE ANTI-ABUSE CHECK.
     * Returns true if this MikroTik has already used its free scan.
     * If true: block the scan and show subscription prompt.
     */
    public function hasUsedFreeScan(): bool
    {
        return $this->free_scan_used === true;
    }

    /**
     * Mark the free scan as used right now.
     * Call this immediately after a successful free scan completes.
     */
    public function markFreeScanUsed(): void
    {
        $this->update([
            'free_scan_used'    => true,
            'free_scan_used_at' => now(),
        ]);
    }

    /**
     * Find a fingerprint by gateway MAC, or return null if not found.
     * This is how we check before every scan.
     */
    public static function findByMac(string $mac): ?self
    {
        return static::where('gateway_mac', strtoupper($mac))->first();
    }
}
