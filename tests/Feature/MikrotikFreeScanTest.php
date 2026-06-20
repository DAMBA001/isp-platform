<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Account;
use App\Models\Site;
use App\Models\MikrotikDevice;
use App\Models\ScanResult;
use App\Models\GatewayHealth;
use App\Models\DetectedDevice;
use App\Models\MikrotikFingerprint;
use App\Models\FreeScanAttempt;

class MikrotikFreeScanTest extends TestCase
{
    use RefreshDatabase;

    protected function createUserAndAccount()
    {
        $account = Account::create([
            'company_name' => 'TestCo',
            'status' => 'trial',
        ]);

        $user = User::factory()->create([
            'account_id' => $account->id,
            'email_verified_at' => now(),
        ]);

        return [$user, $account];
    }

    public function test_mock_test_connection_marks_online()
    {
        [$user, $account] = $this->createUserAndAccount();

        $site = Site::create([
            'account_id' => $account->id,
            'name' => 'Site A',
        ]);

        $device = MikrotikDevice::create([
            'account_id' => $account->id,
            'site_id' => $site->id,
            'name' => 'Mock MikroTik',
            'host' => '192.168.88.1',
            'ssh_port' => 22,
            'username' => 'admin',
            'encrypted_password' => null,
            'connection_type' => 'ssh',
            'status' => 'pending',
        ]);

        $response = $this->actingAs($user)
            ->post(route('mikrotik-devices.test', [$site, $device]));

        $response->assertRedirect(route('sites.show', $site));
        $response->assertSessionHas('success', 'Mock connection successful. This simulates a reachable MikroTik.');

        $this->assertEquals('online', $device->fresh()->status);
        $this->assertNotNull($device->fresh()->last_seen_at);
    }

    public function test_free_scan_creates_records_and_blocks_subsequent()
    {
        [$user, $account] = $this->createUserAndAccount();

        $site = Site::create([
            'account_id' => $account->id,
            'name' => 'Site B',
        ]);

        $device = MikrotikDevice::create([
            'account_id' => $account->id,
            'site_id' => $site->id,
            'name' => 'Mock MikroTik',
            'host' => '192.168.88.1',
            'ssh_port' => 22,
            'username' => 'admin',
            'encrypted_password' => null,
            'connection_type' => 'ssh',
            'status' => 'pending',
        ]);

        // First scan (should succeed)
        $response1 = $this->actingAs($user)
            ->post(route('mikrotik-devices.free-scan', [$site, $device]));

        $scanResult = ScanResult::firstOrFail();

        $response1->assertRedirect(route('scan-results.show', $scanResult));
        $response1->assertSessionHas('success');

        $this->assertDatabaseCount('scan_results', 1);
        $this->assertDatabaseCount('gateway_health', 1);
        $this->assertDatabaseCount('detected_devices', 8);
        $this->assertDatabaseCount('mikrotik_fingerprints', 1);
        $this->assertDatabaseCount('free_scan_attempts', 1);

        // Second scan (should be blocked)
        $response2 = $this->actingAs($user)
            ->post(route('mikrotik-devices.free-scan', [$site, $device]));

        $response2->assertRedirect(route('sites.show', $site));
        $response2->assertSessionHas('error', 'This MikroTik has already used its free scan. Subscribe to continue monitoring.');

        $this->assertDatabaseCount('scan_results', 1);
        $this->assertDatabaseCount('free_scan_attempts', 2);
    }
}
