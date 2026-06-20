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

        return view('scan-results.show', [
            'scanResult' => $scanResult,
            'site' => $scanResult->site,
            'device' => $scanResult->mikrotikDevice,
            'gatewayHealth' => $scanResult->gatewayHealth,
            'detectedDevices' => $scanResult->detectedDevices,
            'likelyAps' => $scanResult->detectedDevices->where('device_category', 'likely_ap'),
            'clients' => $scanResult->detectedDevices->where('device_category', 'client_unknown'),
            'faultDetections' => $scanResult->faultDetections,
        ]);
    }
}
