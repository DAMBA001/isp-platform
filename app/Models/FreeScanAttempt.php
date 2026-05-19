<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FreeScanAttempt extends Model
{
    protected $fillable = [
        'account_id',
        'site_id',
        'mikrotik_device_id',
        'mikrotik_fingerprint_id',
        'gateway_mac',
        'fingerprint_hash',
        'allowed',
        'block_reason',
        'ip_address',
        'user_agent',
        'scan_summary_json',
    ];

    protected $casts = [
        'allowed'           => 'boolean',
        'scan_summary_json' => 'array',
    ];

    // ── RELATIONSHIPS ──────────────────────────────────────────

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }

    public function mikrotikDevice(): BelongsTo
    {
        return $this->belongsTo(MikrotikDevice::class);
    }

    public function fingerprint(): BelongsTo
    {
        return $this->belongsTo(MikrotikFingerprint::class, 'mikrotik_fingerprint_id');
    }
}
