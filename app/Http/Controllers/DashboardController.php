<?php

namespace App\Http\Controllers;

use App\Models\AccessPoint;
use App\Models\MikrotikDevice;
use App\Models\ScanResult;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $account = $request->user()->account;

        $sitesCount = 0;
        $mikrotiksCount = 0;
        $accessPointsCount = 0;
        $latestScans = collect();

        if ($account) {
            $sitesCount = Site::where('account_id', $account->id)->count();

            $mikrotiksCount = MikrotikDevice::where('account_id', $account->id)->count();

            $accessPointsCount = AccessPoint::where('account_id', $account->id)->count();

            $latestScans = ScanResult::where('account_id', $account->id)
                ->latest()
                ->limit(5)
                ->get();
        }

        return view('dashboard', [
            'account' => $account,
            'sitesCount' => $sitesCount,
            'mikrotiksCount' => $mikrotiksCount,
            'accessPointsCount' => $accessPointsCount,
            'latestScans' => $latestScans,
        ]);
    }
}
