<?php

namespace App\Http\Controllers;

use App\Models\Site;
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

    public function create(): View
    {
        return view('sites.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $account = $request->user()->account;

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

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

    public function show(Request $request, Site $site): View
    {
        $this->authorizeSite($request, $site);

        $site->load(['mikrotikDevices', 'chains', 'accessPoints']);

        return view('sites.show', [
            'site' => $site,
        ]);
    }

    private function authorizeSite(Request $request, Site $site): void
    {
        abort_unless(
            $site->account_id === $request->user()->account_id,
            403
        );
    }
}
