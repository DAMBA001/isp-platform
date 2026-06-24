<?php

namespace App\Services;

use App\Models\AccessPoint;
use App\Models\Account;
use App\Models\Chain;
use App\Models\FaultDetection;
use App\Models\MikrotikDevice;
use App\Models\ScanResult;
use App\Models\Site;

class OnboardingService
{
    public function accountSetupProgress(Account $account): array
    {
        $firstSite = Site::where('account_id', $account->id)->oldest()->first();
        $firstMikrotik = MikrotikDevice::where('account_id', $account->id)->oldest()->first();
        $firstScan = ScanResult::where('account_id', $account->id)->latest()->first();
        $firstChain = Chain::where('account_id', $account->id)->oldest()->first();

        $progress = $this->buildProgress([
            [
                'key' => 'site_created',
                'label' => 'Create your first site',
                'completed' => (bool) $firstSite,
                'url' => $firstSite ? route('sites.show', $firstSite) : route('sites.create'),
                'action' => $firstSite ? 'Open site' : 'Create site',
            ],
            [
                'key' => 'mikrotik_added',
                'label' => 'Add a MikroTik gateway',
                'completed' => (bool) $firstMikrotik,
                'url' => $firstSite ? route('mikrotik-devices.create', $firstSite) : route('sites.index'),
                'action' => $firstMikrotik ? 'View gateways' : 'Add MikroTik',
            ],
            [
                'key' => 'connection_tested',
                'label' => 'Test MikroTik connection',
                'completed' => $this->hasTestedMikrotik($account->id),
                'url' => $firstSite ? route('sites.show', $firstSite) : route('sites.index'),
                'action' => 'Open site',
            ],
            [
                'key' => 'scan_completed',
                'label' => 'Scan for APs',
                'completed' => ScanResult::where('account_id', $account->id)->where('scan_status', 'success')->exists(),
                'url' => $firstScan ? route('scan-results.show', $firstScan) : ($firstSite ? route('sites.show', $firstSite) : route('sites.index')),
                'action' => $firstScan ? 'View scan' : 'Run scan',
            ],
            [
                'key' => 'ap_confirmed',
                'label' => 'Confirm at least one AP',
                'completed' => AccessPoint::where('account_id', $account->id)->where('confirmed', true)->exists(),
                'url' => $firstScan ? route('scan-results.show', $firstScan) : route('access-points.index'),
                'action' => 'Confirm APs',
            ],
            [
                'key' => 'chain_created',
                'label' => 'Build your first AP chain',
                'completed' => (bool) $firstChain,
                'url' => $firstChain ? route('chains.show', $firstChain) : route('chains.create'),
                'action' => $firstChain ? 'Open chain' : 'Build chain',
            ],
            [
                'key' => 'fault_check_run',
                'label' => 'Run your first fault check',
                'completed' => FaultDetection::where('account_id', $account->id)->exists(),
                'url' => $firstChain ? route('chains.show', $firstChain) : route('chains.index'),
                'action' => 'Run fault check',
            ],
        ]);

        $progress['status'] = [
            'has_site' => (bool) $firstSite,
            'has_mikrotik' => (bool) $firstMikrotik,
            'has_successful_connection' => $this->hasTestedMikrotik($account->id),
            'has_scan_result' => ScanResult::where('account_id', $account->id)->where('scan_status', 'success')->exists(),
            'has_confirmed_ap' => AccessPoint::where('account_id', $account->id)->where('confirmed', true)->exists(),
            'has_chain' => (bool) $firstChain,
            'has_fault_check' => FaultDetection::where('account_id', $account->id)->exists(),
        ];

        return $progress;
    }

    public function siteSetupProgress(Site $site): array
    {
        $site->loadMissing(['mikrotikDevices', 'accessPoints', 'chains']);

        $firstMikrotik = $site->mikrotikDevices->first();
        $firstScan = ScanResult::where('account_id', $site->account_id)
            ->where('site_id', $site->id)
            ->latest()
            ->first();
        $firstChain = $site->chains->first();

        return $this->buildProgress([
            [
                'key' => 'mikrotik_added',
                'label' => 'MikroTik added?',
                'completed' => $site->mikrotikDevices->isNotEmpty(),
                'url' => route('mikrotik-devices.create', $site),
                'action' => 'Add MikroTik',
            ],
            [
                'key' => 'connection_tested',
                'label' => 'Connection tested?',
                'completed' => $this->hasTestedMikrotik($site->account_id, $site->id),
                'url' => route('sites.show', $site),
                'action' => 'Test connection',
            ],
            [
                'key' => 'scan_completed',
                'label' => 'AP scan completed?',
                'completed' => ScanResult::where('account_id', $site->account_id)
                    ->where('site_id', $site->id)
                    ->where('scan_status', 'success')
                    ->exists(),
                'url' => $firstScan ? route('scan-results.show', $firstScan) : route('sites.show', $site),
                'action' => $firstScan ? 'View scan' : 'Run scan',
            ],
            [
                'key' => 'ap_confirmed',
                'label' => 'APs confirmed?',
                'completed' => $site->accessPoints->where('confirmed', true)->isNotEmpty(),
                'url' => route('access-points.index', ['site' => $site->id]),
                'action' => 'Open APs',
            ],
            [
                'key' => 'chain_created',
                'label' => 'Chain created?',
                'completed' => $site->chains->isNotEmpty(),
                'url' => route('chains.create', ['site' => $site->id]),
                'action' => 'Create chain',
            ],
            [
                'key' => 'fault_check_run',
                'label' => 'Fault check run?',
                'completed' => FaultDetection::where('account_id', $site->account_id)
                    ->where('site_id', $site->id)
                    ->exists(),
                'url' => $firstChain ? route('chains.show', $firstChain) : route('chains.index', ['site' => $site->id]),
                'action' => 'Run fault check',
            ],
        ]);
    }

    public function nextRecommendedAction(Account $account): array
    {
        return $this->accountSetupProgress($account)['next_action'];
    }

    private function buildProgress(array $steps): array
    {
        $total = count($steps);
        $completed = collect($steps)->where('completed', true)->count();
        $nextAction = collect($steps)->firstWhere('completed', false) ?? [
            'label' => 'Review dashboard',
            'url' => route('dashboard'),
            'action' => 'Open dashboard',
        ];

        return [
            'steps' => $steps,
            'completed' => $completed,
            'total' => $total,
            'percentage' => $total > 0 ? (int) round(($completed / $total) * 100) : 0,
            'next_action' => $nextAction,
            'is_complete' => $completed === $total,
        ];
    }

    private function hasTestedMikrotik(int $accountId, ?int $siteId = null): bool
    {
        return MikrotikDevice::where('account_id', $accountId)
            ->when($siteId, fn ($query) => $query->where('site_id', $siteId))
            ->whereIn('status', ['online', 'offline'])
            ->exists();
    }
}
