<?php

namespace App\Http\Controllers;

use App\Models\AccessPoint;
use App\Models\DetectedDevice;
use App\Models\Event;
use App\Services\AlertService;
use App\Services\PlanLimitService;
use App\Services\RolePermissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DetectedDeviceController extends Controller
{
    public function confirmAsAp(Request $request, DetectedDevice $detectedDevice, PlanLimitService $planLimits, AlertService $alerts, RolePermissionService $permissions): RedirectResponse
    {
        $permissions->ensureCanRunOperationalActions($request->user());
        $this->authorizeDetectedDevice($request, $detectedDevice);

        $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        $existingAccessPoint = AccessPoint::where('account_id', $detectedDevice->account_id)
            ->where('site_id', $detectedDevice->site_id)
            ->where('mac_address', $detectedDevice->mac_address)
            ->first();

        if (! $existingAccessPoint && ! $planLimits->canConfirmAp($request->user()->account)) {
            $alerts->createAlert(
                $detectedDevice->account_id,
                $detectedDevice->site_id,
                'plan_limit_blocked',
                'warning',
                'AP plan limit reached',
                'A detected AP could not be confirmed because this account reached its plan limit.',
                $detectedDevice->mikrotik_device_id,
                'DetectedDevice',
                $detectedDevice->id
            );

            return back()
                ->withInput()
                ->with('error', 'You have reached your plan AP limit. Upgrade from Billing to confirm more APs.');
        }

        $accessPoint = AccessPoint::updateOrCreate(
            [
                'site_id' => $detectedDevice->site_id,
                'mac_address' => $detectedDevice->mac_address,
            ],
            [
                'account_id' => $detectedDevice->account_id,
                'mikrotik_device_id' => $detectedDevice->mikrotik_device_id,
                'name' => $request->name ?: 'AP ' . $detectedDevice->mac_address,
                'vendor' => $detectedDevice->vendor,
                'location' => $request->location,
                'status' => 'online',
                'confirmed' => true,
                'manually_added' => false,
                'first_seen_at' => $detectedDevice->first_seen_at ?: now(),
                'last_seen_at' => now(),
            ]
        );

        $detectedDevice->update([
            'device_category' => 'likely_ap',
            'ignored' => false,
        ]);

        Event::log(
            $detectedDevice->account_id,
            $detectedDevice->site_id,
            'ap_confirmed',
            'info',
            'AP confirmed',
            $accessPoint->name . ' was confirmed from scan results.',
            $detectedDevice->mikrotik_device_id,
            'AccessPoint',
            $accessPoint->id
        );

        return back()->with('success', 'Device confirmed as AP successfully.');
    }

    public function ignore(Request $request, DetectedDevice $detectedDevice, RolePermissionService $permissions): RedirectResponse
    {
        $permissions->ensureCanRunOperationalActions($request->user());
        $this->authorizeDetectedDevice($request, $detectedDevice);

        $detectedDevice->update([
            'device_category' => 'ignored',
            'ignored' => true,
        ]);

        Event::log(
            $detectedDevice->account_id,
            $detectedDevice->site_id,
            'detected_device_ignored',
            'info',
            'Detected device ignored',
            $detectedDevice->mac_address . ' was ignored from scan results.',
            $detectedDevice->mikrotik_device_id,
            'DetectedDevice',
            $detectedDevice->id
        );

        return back()->with('success', 'Device ignored successfully.');
    }

    private function authorizeDetectedDevice(Request $request, DetectedDevice $detectedDevice): void
    {
        abort_unless(
            $detectedDevice->account_id === $request->user()->account_id,
            403
        );

        $detectedDevice->loadMissing('scanResult');

        abort_unless(
            $detectedDevice->scanResult
            && $detectedDevice->scanResult->account_id === $detectedDevice->account_id
            && $detectedDevice->scanResult->site_id === $detectedDevice->site_id
            && $detectedDevice->scanResult->mikrotik_device_id === $detectedDevice->mikrotik_device_id,
            403
        );
    }
}
