<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Services\PlanLimitService;
use App\Services\RolePermissionService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function index(Request $request, PlanLimitService $planLimits, RolePermissionService $permissions): View
    {
        $permissions->ensureCanManageBilling($request->user());

        $account = $request->user()->account;
        $summary = $account ? $planLimits->limitSummary($account) : null;

        $plans = Plan::active()
            ->whereIn('slug', ['starter', 'growth', 'pro_isp'])
            ->orderBy('monthly_price')
            ->get();

        return view('billing.index', [
            'account' => $account,
            'summary' => $summary,
            'plans' => $plans,
        ]);
    }
}
