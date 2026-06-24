<?php

namespace App\Http\Controllers;

use App\Services\OnboardingService;
use App\Services\RolePermissionService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SetupController extends Controller
{
    public function index(Request $request, RolePermissionService $permissions, OnboardingService $onboarding): View
    {
        $permissions->ensureCanManageOperationalData($request->user());

        return view('setup.index', [
            'setupProgress' => $onboarding->accountSetupProgress($request->user()->account),
            'scannerMode' => config('services.mikrotik.scanner_mode', 'mock'),
        ]);
    }
}
