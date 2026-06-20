<?php

namespace App\Services;

use App\Models\AccessPoint;
use App\Models\Account;
use App\Models\MikrotikDevice;
use App\Models\Site;

class PlanLimitService
{
    public function limitSummary(Account $account): array
    {
        $subscription = $account->activeSubscription()->with('plan')->first();
        $plan = $subscription?->plan;

        $sitesUsed = Site::where('account_id', $account->id)->count();
        $mikrotiksUsed = MikrotikDevice::where('account_id', $account->id)->count();
        $apsUsed = AccessPoint::where('account_id', $account->id)
            ->where('confirmed', true)
            ->count();

        return [
            'subscription' => $subscription,
            'plan' => $plan,
            'plan_name' => $plan?->name ?? 'No Plan',
            'sites' => [
                'used' => $sitesUsed,
                'max' => $plan?->max_sites,
                'remaining' => $this->remaining($sitesUsed, $plan?->max_sites),
            ],
            'mikrotiks' => [
                'used' => $mikrotiksUsed,
                'max' => $plan?->max_mikrotiks,
                'remaining' => $this->remaining($mikrotiksUsed, $plan?->max_mikrotiks),
            ],
            'aps' => [
                'used' => $apsUsed,
                'max' => $plan?->max_aps,
                'remaining' => $this->remaining($apsUsed, $plan?->max_aps),
            ],
            'features' => [
                'continuous_monitoring' => (bool) ($plan?->supports_continuous_monitoring ?? false),
                'alerts' => (bool) ($plan?->supports_alerts ?? false),
                'reports' => (bool) ($plan?->supports_reports ?? false),
            ],
        ];
    }

    public function canCreateSite(Account $account): bool
    {
        $summary = $this->limitSummary($account);

        return $this->isBelowLimit($summary['sites']['used'], $summary['sites']['max']);
    }

    public function canCreateMikrotik(Account $account): bool
    {
        $summary = $this->limitSummary($account);

        return $this->isBelowLimit($summary['mikrotiks']['used'], $summary['mikrotiks']['max']);
    }

    public function canConfirmAp(Account $account): bool
    {
        $summary = $this->limitSummary($account);

        return $this->isBelowLimit($summary['aps']['used'], $summary['aps']['max']);
    }

    public function canUseContinuousMonitoring(Account $account): bool
    {
        $summary = $this->limitSummary($account);

        return $summary['features']['continuous_monitoring'];
    }

    private function isBelowLimit(int $used, ?int $max): bool
    {
        if ($max === null) {
            return true;
        }

        return $used < $max;
    }

    private function remaining(int $used, ?int $max): ?int
    {
        if ($max === null) {
            return null;
        }

        return max(0, $max - $used);
    }
}
