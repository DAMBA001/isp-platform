<?php

namespace App\Http\Controllers;

use App\Models\ScanResult;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScanResultController extends Controller
{
    public function show(Request $request, ScanResult $scanResult): View
    {
        abort_unless(
            $scanResult->account_id === $request->user()->account_id,
            403
        );

        $scanResult->load([
            'site',
            'mikrotikDevice',
            'gatewayHealth',
            'detectedDevices' => function ($query) {
                $query->orderByDesc('confidence_score');
            },
            'faultDetections.chain',
            'faultDetections.firstMissingAp',
            'faultDetections.lastWorkingAp',
        ]);

        $devices = $scanResult->detectedDevices;
        $activeDevices = $devices->where('ignored', false);
        $rawDeviceEvidence = collect($scanResult->raw_summary_json['detected_devices'] ?? [])
            ->keyBy(fn (array $device) => strtoupper((string) ($device['mac_address'] ?? '')));

        return view('scan-results.show', [
            'scanResult' => $scanResult,
            'site' => $scanResult->site,
            'device' => $scanResult->mikrotikDevice,
            'gatewayHealth' => $scanResult->gatewayHealth,
            'detectedDevices' => $devices,
            'likelyAps' => $activeDevices->where('device_category', 'likely_ap'),
            'clients' => $activeDevices->whereIn('device_category', ['client', 'client_unknown']),
            'deviceGroups' => [
                'high_confidence_aps' => $activeDevices->filter(fn ($device) => $device->device_category === 'likely_ap' && $device->confidence_score >= 70),
                'medium_confidence_aps' => $activeDevices->where('device_category', 'possible_ap'),
                'low_confidence_review' => $activeDevices->filter(fn ($device) => ! in_array($device->device_category, ['likely_ap', 'possible_ap', 'client', 'client_unknown', 'router', 'gateway', 'ignored'], true)
                    && $device->source_bridge
                    && $device->confidence_score >= 30),
                'clients' => $activeDevices->whereIn('device_category', ['client', 'client_unknown']),
                'routers' => $activeDevices->whereIn('device_category', ['router', 'gateway']),
                'unknown' => $activeDevices->filter(fn ($device) => $device->device_category === 'unknown'
                    && (! $device->source_bridge || $device->confidence_score < 30)),
                'ignored' => $devices->filter(fn ($device) => $device->ignored || $device->device_category === 'ignored'),
            ],
            'rawDeviceEvidence' => $rawDeviceEvidence,
            'faultDetections' => $scanResult->faultDetections,
        ]);
    }
}
