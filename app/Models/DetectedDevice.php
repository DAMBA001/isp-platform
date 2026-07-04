<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DetectedDevice extends Model
{
    protected $fillable = [
        'account_id',
        'site_id',
        'mikrotik_device_id',
        'scan_result_id',
        'mac_address',
        'vendor',
        'source_bridge',
        'source_dhcp',
        'source_arp',
        'dhcp_ip',
        'dhcp_hostname',
        'arp_ip',
        'confidence_score',
        'device_category',
        'detection_reasons',
        'detection_warnings',
        'first_seen_at',
        'last_seen_at',
        'ignored',
    ];

    protected $casts = [
        'source_bridge'  => 'boolean',
        'source_dhcp'    => 'boolean',
        'source_arp'     => 'boolean',
        'ignored'        => 'boolean',
        'detection_reasons' => 'array',
        'detection_warnings' => 'array',
        'first_seen_at'  => 'datetime',
        'last_seen_at'   => 'datetime',
    ];

    // ── RELATIONSHIPS ──────────────────────────────────────────

    public function scanResult(): BelongsTo
    {
        return $this->belongsTo(ScanResult::class);
    }

    public function observation(): HasOne
    {
        return $this->hasOne(DeviceObservation::class, 'mac_address', 'mac_address')
            ->whereColumn('device_observations.account_id', 'detected_devices.account_id')
            ->whereColumn('device_observations.site_id', 'detected_devices.site_id')
            ->whereColumn('device_observations.mikrotik_device_id', 'detected_devices.mikrotik_device_id');
    }

    // ── SCOPES ─────────────────────────────────────────────────

    public function scopeLikelyAps($query)
    {
        return $query->where('device_category', 'likely_ap');
    }

    public function scopePossibleAps($query)
    {
        return $query->where('device_category', 'possible_ap');
    }

    public function scopeNotIgnored($query)
    {
        return $query->where('ignored', false);
    }

    // ── HELPERS ────────────────────────────────────────────────

    /**
     * Is this device likely an AP?
     */
    public function isLikelyAp(): bool
    {
        return $this->device_category === 'likely_ap';
    }

    /**
     * Does this device have an IP address (from DHCP or ARP)?
     */
    public function hasIpAddress(): bool
    {
        return !empty($this->dhcp_ip) || !empty($this->arp_ip);
    }
}
