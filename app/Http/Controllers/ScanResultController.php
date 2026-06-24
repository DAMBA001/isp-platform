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
                'clients' => $activeDevices->whereIn('device_category', ['client', 'client_unknown']),
                'routers' => $activeDevices->whereIn('device_category', ['router', 'gateway']),
                'unknown' => $activeDevices->where('device_category', 'unknown'),
                'ignored' => $devices->filter(fn ($device) => $device->ignored || $device->device_category === 'ignored'),
            ],
            'faultDetections' => $scanResult->faultDetections,
        ]);
    }
}
