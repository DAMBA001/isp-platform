<?php

namespace App\Http\Controllers;

use App\Models\AccessPoint;
use App\Models\Chain;
use App\Models\Event;
use App\Models\FaultDetection;
use App\Models\MikrotikDevice;
use App\Models\ScanResult;
use App\Models\Site;
use App\Services\AlertService;
use App\Services\DashboardInsightService;
use App\Services\OnboardingService;
use App\Services\PlanLimitService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request, PlanLimitService $planLimits, OnboardingService $onboarding, AlertService $alerts, DashboardInsightService $insights): View
    {
        $account = $request->user()->account;

        $sitesCount = 0;
        $mikrotiksCount = 0;
        $accessPointsCount = 0;
        $chainsCount = 0;
        $openFaultsCount = 0;
        $recentScansCount = 0;
        $latestScan = null;
        $latestScans = collect();
        $recentFaults = collect();
        $recentEvents = collect();
        $planSummary = null;
        $setupProgress = null;
        $unreadAlertCount = 0;
        $recentHighAlerts = collect();
        $monitoringEnabledCount = 0;
        $dueMonitoringScansCount = 0;
        $latestMonitoringScan = null;
        $chainsWithActiveFaultsCount = 0;
        $healthyChainsCount = 0;
        $dashboardInsights = ['scan_trend' => array_fill(0, 7, 0), 'fault_trend' => array_fill(0, 7, 0), 'labels' => [], 'ap_statuses' => [], 'alert_severity' => ['critical' => 0, 'warning' => 0], 'monitoring_coverage' => 0, 'ap_confirmation_rate' => 0, 'health_score' => 0];

        if ($account) {
            $planSummary = $planLimits->limitSummary($account);
            $setupProgress = $onboarding->accountSetupProgress($account);
            $unreadAlertCount = $alerts->unreadCount($account);
            $recentHighAlerts = $alerts->recentHighAlerts($account, 5);

            $sitesCount = Site::where('account_id', $account->id)->count();

            $mikrotiksCount = MikrotikDevice::where('account_id', $account->id)->count();

            $monitoringEnabledCount = MikrotikDevice::where('account_id', $account->id)
                ->where('monitoring_enabled', true)
                ->count();

            $dueMonitoringScansCount = MikrotikDevice::where('account_id', $account->id)
                ->where('monitoring_enabled', true)
                ->where(function ($query) {
                    $query->whereNull('next_scheduled_scan_at')
                        ->orWhere('next_scheduled_scan_at', '<=', now());
                })
                ->count();

            $accessPointsCount = AccessPoint::where('account_id', $account->id)->count();

            $chainsCount = Chain::where('account_id', $account->id)->count();

            $openFaultsCount = FaultDetection::where('account_id', $account->id)
                ->where('status', 'open')
                ->count();

            $chainsWithActiveFaultsCount = FaultDetection::where('account_id', $account->id)
                ->where('status', 'open')
                ->whereNotNull('chain_id')
                ->distinct('chain_id')
                ->count('chain_id');

            $healthyChainsCount = max(0, $chainsCount - $chainsWithActiveFaultsCount);

            $recentScansCount = ScanResult::where('account_id', $account->id)
                ->where('created_at', '>=', now()->subDays(7))
                ->count();

            $latestScan = ScanResult::where('account_id', $account->id)
                ->latest()
                ->first();

            $latestMonitoringScan = ScanResult::where('account_id', $account->id)
                ->where('scan_type', 'scheduled_scan')
                ->latest()
                ->first();

            $recentEvents = Event::where('account_id', $account->id)
                ->with(['site', 'mikrotikDevice'])
                ->latest()
                ->limit(5)
                ->get();

            $recentFaults = FaultDetection::where('account_id', $account->id)
                ->with(['site', 'chain', 'firstMissingAp'])
                ->latest()
                ->limit(5)
                ->get();

            $latestScans = ScanResult::where('account_id', $account->id)
                ->latest()
                ->limit(5)
                ->get();

            $dashboardInsights = $insights->forAccount($account->id);
        }

        return view('dashboard', [
            'account' => $account,
            'sitesCount' => $sitesCount,
            'mikrotiksCount' => $mikrotiksCount,
            'accessPointsCount' => $accessPointsCount,
            'chainsCount' => $chainsCount,
            'openFaultsCount' => $openFaultsCount,
            'recentScansCount' => $recentScansCount,
            'latestScan' => $latestScan,
            'latestScans' => $latestScans,
            'recentFaults' => $recentFaults,
            'recentEvents' => $recentEvents,
            'planSummary' => $planSummary,
            'setupProgress' => $setupProgress,
            'unreadAlertCount' => $unreadAlertCount,
            'recentHighAlerts' => $recentHighAlerts,
            'monitoringEnabledCount' => $monitoringEnabledCount,
            'dueMonitoringScansCount' => $dueMonitoringScansCount,
            'latestMonitoringScan' => $latestMonitoringScan,
            'chainsWithActiveFaultsCount' => $chainsWithActiveFaultsCount,
            'healthyChainsCount' => $healthyChainsCount,
            'dashboardInsights' => $dashboardInsights,
        ]);
    }
}
