<?php

namespace App\Http\Controllers;

use App\Services\FreeScanService;
use App\Services\MikrotikScannerService;
use App\Models\MikrotikDevice;
use App\Models\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;

class MikrotikDeviceController extends Controller
{
    public function create(Request $request, Site $site): View
    {
        $this->authorizeSite($request, $site);

        return view('mikrotik-devices.create', [
            'site' => $site,
        ]);
    }

    public function store(Request $request, Site $site): RedirectResponse
    {
        $this->authorizeSite($request, $site);

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'host' => ['required', 'string', 'max:255'],
            'ssh_port' => ['required', 'integer', 'min:1', 'max:65535'],
            'username' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'max:255'],
            'connection_type' => ['required', 'string', 'in:ssh,routeros_api,mini_agent,full_agent'],
        ]);

        MikrotikDevice::create([
            'account_id' => $request->user()->account_id,
            'site_id' => $site->id,
            'name' => $request->name,
            'host' => $request->host,
            'ssh_port' => $request->ssh_port,
            'username' => $request->username,
            'encrypted_password' => $request->filled('password')
                ? $request->password
                : null,
            'connection_type' => $request->connection_type,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('sites.show', $site)
            ->with('success', 'MikroTik device added successfully.');
    }

    public function test(Request $request, Site $site, MikrotikDevice $mikrotikDevice, MikrotikScannerService $scanner): RedirectResponse
    {
        $this->authorizeSite($request, $site);
        $this->authorizeDevice($site, $mikrotikDevice);

        if (env('MIKROTIK_SCANNER_MODE', 'mock') === 'mock') {
            $mikrotikDevice->update([
                'status' => 'online',
                'last_seen_at' => now(),
            ]);

            return redirect()
                ->route('sites.show', $site)
                ->with('success', 'Mock connection successful. This simulates a reachable MikroTik.');
        }

        $result = $scanner->testConnection($mikrotikDevice);

        if ($result['success'] ?? false) {
            $mikrotikDevice->update([
                'status' => 'online',
                'last_seen_at' => now(),
            ]);

            return redirect()
                ->route('sites.show', $site)
                ->with('success', 'MikroTik connection successful. Router responded to read-only scan.');
        }

        $mikrotikDevice->update([
            'status' => 'offline',
        ]);

        return redirect()
            ->route('sites.show', $site)
            ->with('error', $result['error'] ?? 'MikroTik connection failed.');
    }

    public function freeScan(Request $request, Site $site, MikrotikDevice $mikrotikDevice, FreeScanService $freeScanService): RedirectResponse
    {
        $this->authorizeSite($request, $site);
        $this->authorizeDevice($site, $mikrotikDevice);

        $result = $freeScanService->run($request, $mikrotikDevice);

        if ($result['success'] ?? false) {
            return redirect()
                ->route('sites.show', $site)
                ->with('success', $result['message']);
        }

        return redirect()
            ->route('sites.show', $site)
            ->with('error', $result['message'] ?? 'Free scan failed.');
    }

    private function authorizeSite(Request $request, Site $site): void
    {
        abort_unless(
            $site->account_id === $request->user()->account_id,
            403
        );
    }

    private function authorizeDevice(Site $site, MikrotikDevice $device): void
    {
        abort_unless(
            $device->site_id === $site->id,
            403
        );
    }
}
