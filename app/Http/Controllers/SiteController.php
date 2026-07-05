<?php

namespace App\Http\Controllers;

use App\Models\Site;
use App\Models\ScanResult;
use App\Models\FaultAlertDelivery;
use App\Models\FaultNotificationRule;
use App\Models\NetworkFaultEvent;
use App\Services\FaultAlertService;
use App\Services\OnboardingService;
use App\Services\PlanLimitService;
use App\Services\PushMonitoringReadinessService;
use App\Services\RolePermissionService;
use App\Services\RouterOsPushScriptGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function index(Request $request): View
    {
        $account = $request->user()->account;

        $sites = Site::where('account_id', $account->id)
            ->latest()
            ->get();

        return view('sites.index', [
            'sites' => $sites,
        ]);
    }

    public function create(Request $request, RolePermissionService $permissions): View
    {
        $permissions->ensureCanManageOperationalData($request->user());

        return view('sites.create');
    }

    public function store(Request $request, PlanLimitService $planLimits, RolePermissionService $permissions): RedirectResponse
    {
        $permissions->ensureCanManageOperationalData($request->user());

        $account = $request->user()->account;

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        if (! $planLimits->canCreateSite($account)) {
            return back()
                ->withInput()
                ->with('error', 'You have reached your plan site limit. Upgrade from Billing to add more sites.');
        }

        Site::create([
            'account_id' => $account->id,
            'name' => $request->name,
            'location' => $request->location,
            'description' => $request->description,
            'status' => 'active',
        ]);

        return redirect()
            ->route('sites.index')
            ->with('success', 'Site created successfully.');
    }

    public function show(
        Request $request,
        Site $site,
        OnboardingService $onboarding,
        PlanLimitService $planLimits,
        RouterOsPushScriptGenerator $pushScripts,
        PushMonitoringReadinessService $pushReadiness
    ): View
    {
        $this->authorizeSite($request, $site);

        $site->load([
            'mikrotikDevices',
            'chains.mikrotikDevice',
            'chains.nodes.accessPoint',
            'chains.latestFaultDetection.firstMissingAp',
            'accessPoints',
        ]);
        $siteSetupProgress = $onboarding->siteSetupProgress($site);

        $recentScans = ScanResult::where('account_id', $request->user()->account_id)
            ->where('site_id', $site->id)
            ->with('mikrotikDevice')
            ->withCount([
                'detectedDevices',
                'faultDetections',
            ])
            ->latest()
            ->limit(5)
            ->get();

        $networkFaultEvents = NetworkFaultEvent::where('account_id', $request->user()->account_id)
            ->where('site_id', $site->id)
            ->with(['mikrotikDevice', 'scanResult'])
            ->where('status', 'open')
            ->latest('last_detected_at')
            ->limit(8)
            ->get();
        $faultAlertDeliveries = FaultAlertDelivery::where('account_id', $request->user()->account_id)
            ->where('site_id', $site->id)
            ->with(['networkFaultEvent.scanResult', 'faultNotificationRule'])
            ->latest()
            ->limit(10)
            ->get();
        $faultNotificationRule = FaultNotificationRule::where('account_id', $request->user()->account_id)
            ->where('site_id', $site->id)
            ->whereNull('mikrotik_device_id')
            ->latest()
            ->first();
        $routerOsPushScripts = $site->mikrotikDevices
            ->mapWithKeys(function ($device) use ($pushScripts) {
                $token = session('push_token_device_id') === $device->id ? session('push_token_once') : null;

                return [$device->id => $pushScripts->bundle($device, $token)];
            });
        $pushReadinessResults = $site->mikrotikDevices
            ->mapWithKeys(fn ($device) => [$device->id => $pushReadiness->evaluate($device)]);

        return view('sites.show', [
            'site' => $site,
            'siteSetupProgress' => $siteSetupProgress,
            'recentScans' => $recentScans,
            'networkFaultEvents' => $networkFaultEvents,
            'faultAlertDeliveries' => $faultAlertDeliveries,
            'faultNotificationRule' => $faultNotificationRule,
            'routerOsPushScripts' => $routerOsPushScripts,
            'pushReadinessResults' => $pushReadinessResults,
            'continuousMonitoringAllowed' => $planLimits->canUseContinuousMonitoring($request->user()->account),
        ]);
    }

    public function updateFaultNotificationRule(Request $request, Site $site, RolePermissionService $permissions): RedirectResponse
    {
        $this->authorizeSite($request, $site);
        $permissions->ensureCanManageOperationalData($request->user());

        $validated = $request->validate([
            'enabled' => ['nullable', 'boolean'],
            'min_severity' => ['required', 'in:' . implode(',', FaultAlertService::SEVERITIES)],
            'cooldown_minutes' => ['required', 'integer', 'min:0', 'max:1440'],
            'notify_resolved' => ['nullable', 'boolean'],
            'channels' => ['nullable', 'array'],
            'channels.*' => ['in:' . implode(',', FaultAlertService::CHANNELS)],
            'scopes' => ['nullable', 'array'],
            'scopes.*' => ['in:' . implode(',', FaultAlertService::SCOPES)],
        ]);

        FaultNotificationRule::updateOrCreate(
            [
                'account_id' => $request->user()->account_id,
                'site_id' => $site->id,
                'mikrotik_device_id' => null,
            ],
            [
                'name' => 'Site fault alert rule',
                'enabled' => (bool) ($validated['enabled'] ?? false),
                'min_severity' => $validated['min_severity'],
                'cooldown_minutes' => (int) $validated['cooldown_minutes'],
                'notify_resolved' => (bool) ($validated['notify_resolved'] ?? false),
                'channels_json' => array_values($validated['channels'] ?? ['in_app']),
                'scopes_json' => array_values($validated['scopes'] ?? []),
            ]
        );

        return redirect()
            ->route('sites.show', $site)
            ->with('success', 'Fault alert rule updated.');
    }

    private function authorizeSite(Request $request, Site $site): void
    {
        abort_unless(
            $site->account_id === $request->user()->account_id,
            403
        );
    }
}
