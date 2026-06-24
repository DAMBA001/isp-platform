<?php

namespace App\Services;

use App\Models\AccessPoint;
use App\Models\Event;
use App\Models\FaultDetection;
use App\Models\MikrotikDevice;
use App\Models\ScanResult;
use Illuminate\Support\Carbon;

class DashboardInsightService
{
    public function forAccount(int $accountId): array
    {
        $days = collect(range(6, 0))->map(fn (int $offset) => Carbon::today()->subDays($offset));
        $scans = ScanResult::where('account_id', $accountId)->where('created_at', '>=', $days->first())->get();
        $faults = FaultDetection::where('account_id', $accountId)->where('created_at', '>=', $days->first())->get();
        $aps = AccessPoint::where('account_id', $accountId)->get();
        $alerts = Event::where('account_id', $accountId)->where('is_alert', true)->get();
        $gateways = MikrotikDevice::where('account_id', $accountId)->get();

        $trend = fn ($items) => $days->map(fn (Carbon $day) => $items->filter(fn ($item) => $item->created_at?->isSameDay($day))->count())->values()->all();
        $totalAps = max(1, $aps->count());
        $monitoringCoverage = $gateways->isEmpty() ? 0 : (int) round($gateways->where('monitoring_enabled', true)->count() / $gateways->count() * 100);
        $openFaults = FaultDetection::where('account_id', $accountId)->where('status', 'open')->count();
        $healthScore = max(0, min(100, 100 - min(55, $openFaults * 15) - max(0, 45 - $monitoringCoverage)));

        return [
            'scan_trend' => $trend($scans),
            'fault_trend' => $trend($faults),
            'labels' => $days->map(fn (Carbon $day) => $day->format('D'))->all(),
            'ap_statuses' => ['online' => $aps->where('status', 'online')->count(), 'offline' => $aps->whereIn('status', ['offline', 'missing'])->count(), 'other' => $aps->whereNotIn('status', ['online', 'offline', 'missing'])->count()],
            'ap_confirmation_rate' => (int) round($aps->where('confirmed', true)->count() / $totalAps * 100),
            'alert_severity' => ['critical' => $alerts->where('severity', 'critical')->count(), 'warning' => $alerts->where('severity', 'warning')->count(), 'info' => $alerts->whereNotIn('severity', ['critical', 'warning'])->count()],
            'monitoring_coverage' => $monitoringCoverage,
            'health_score' => $healthScore,
        ];
    }
}
