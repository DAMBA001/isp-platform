<?php

namespace App\Http\Controllers;

use App\Models\MikrotikDevice;
use App\Services\RolePermissionService;
use App\Services\ScannerReadinessService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScannerReadinessController extends Controller
{
    public function index(Request $request, RolePermissionService $permissions, ScannerReadinessService $readiness): View
    {
        $permissions->ensureCanManageOperationalData($request->user());

        $account = $request->user()->account;

        return view('scanner-readiness.index', [
            'checks' => $readiness->checks(),
            'gatewayCount' => $account
                ? MikrotikDevice::where('account_id', $account->id)->count()
                : 0,
        ]);
    }
}
