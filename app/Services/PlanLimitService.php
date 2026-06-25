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
            'subscription_status' => $subscription?->status ?? 'none',
            'plan' => $plan,
            'plan_name' => $plan?->name ?? 'No Plan',
            'sites' => [
                'used' => $sitesUsed,
                'max' => $plan?->max_sites,
                'remaining' => $this->remaining($sitesUsed, $plan?->max_sites),
                'percentage' => $this->percentage($sitesUsed, $plan?->max_sites),
                'warning' => $this->usageWarning('sites', $sitesUsed, $plan?->max_sites),
            ],
            'mikrotiks' => [
                'used' => $mikrotiksUsed,
                'max' => $plan?->max_mikrotiks,
                'remaining' => $this->remaining($mikrotiksUsed, $plan?->max_mikrotiks),
                'percentage' => $this->percentage($mikrotiksUsed, $plan?->max_mikrotiks),
                'warning' => $this->usageWarning('MikroTik gateways', $mikrotiksUsed, $plan?->max_mikrotiks),
            ],
            'aps' => [
                'used' => $apsUsed,
                'max' => $plan?->max_aps,
                'remaining' => $this->remaining($apsUsed, $plan?->max_aps),
                'percentage' => $this->percentage($apsUsed, $plan?->max_aps),
                'warning' => $this->usageWarning('confirmed APs', $apsUsed, $plan?->max_aps),
            ],
            'features' => [
                'continuous_monitoring' => (bool) ($plan?->supports_continuous_monitoring ?? false),
                'alerts' => (bool) ($plan?->supports_alerts ?? false),
                'reports' => (bool) ($plan?->supports_reports ?? false),
            ],
            'upgrade_recommendation' => $this->upgradeRecommendation($plan?->slug, [
                'sites' => $this->usageWarning('sites', $sitesUsed, $plan?->max_sites),
                'mikrotiks' => $this->usageWarning('MikroTik gateways', $mikrotiksUsed, $plan?->max_mikrotiks),
                'aps' => $this->usageWarning('confirmed APs', $apsUsed, $plan?->max_aps),
            ], (bool) ($plan?->supports_continuous_monitoring ?? false), (bool) ($plan?->supports_reports ?? false)),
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

    private function percentage(int $used, ?int $max): int
    {
        if ($max === null || $max <= 0) {
            return 0;
        }

        return min(100, (int) round(($used / $max) * 100));
    }

    private function usageWarning(string $label, int $used, ?int $max): ?string
    {
        if ($max === null || $max <= 0) {
            return null;
        }

        if ($used >= $max) {
            return "You have reached the {$label} limit for this plan.";
        }

        if (($used / $max) >= 0.8) {
            return "You are close to the {$label} limit for this plan.";
        }

        return null;
    }

    private function upgradeRecommendation(?string $slug, array $warnings, bool $hasMonitoring, bool $hasReports): string
    {
        $activeWarnings = array_filter($warnings);

        if (! empty($activeWarnings)) {
            return match ($slug) {
                'starter' => 'Growth ISP is the next step when one site, one gateway, or Starter AP capacity is no longer enough.',
                'growth' => 'Pro ISP is the next step for more sites, more gateways, larger AP inventory, and full reporting.',
                default => 'Contact sales if this account is approaching plan capacity.',
            };
        }

        if (! $hasMonitoring) {
            return 'Upgrade to Growth ISP when you need continuous monitoring and alerts after the first safe scan.';
        }

        if (! $hasReports) {
            return 'Upgrade to Pro ISP when management reports become part of your operations workflow.';
        }

        return 'Your current plan has room for the visible account usage.';
    }
}
