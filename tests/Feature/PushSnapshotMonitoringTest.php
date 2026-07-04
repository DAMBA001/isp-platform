<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\DeviceObservation;
use App\Models\MikrotikDevice;
use App\Models\MikrotikPushSnapshot;
use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PushSnapshotMonitoringTest extends TestCase
{
    use RefreshDatabase;

    public function test_token_generation_stores_hash_and_shows_raw_token_once(): void
    {
        [$user, $site, $device] = $this->network();

        $this->actingAs($user)
            ->patch(route('mikrotik-devices.push-monitoring.update', [$site, $device]), [
                'push_action' => 'enable',
            ])
            ->assertRedirect()
            ->assertSessionHas('push_token_device_id', $device->id)
            ->assertSessionHas('push_token_once');

        $token = session('push_token_once');
        $device->refresh();

        $this->assertTrue($device->push_enabled);
        $this->assertNotSame($token, $device->push_token_hash);
        $this->assertTrue(Hash::check($token, $device->push_token_hash));
        $this->assertNotNull($device->push_token_last_rotated_at);
    }

    public function test_rotating_token_invalidates_old_token(): void
    {
        [$user, $site, $device] = $this->network();

        $this->actingAs($user)->patch(route('mikrotik-devices.push-monitoring.update', [$site, $device]), [
            'push_action' => 'enable',
        ]);
        $oldToken = session('push_token_once');

        $this->actingAs($user)->patch(route('mikrotik-devices.push-monitoring.update', [$site, $device]), [
            'push_action' => 'rotate',
        ]);
        $newToken = session('push_token_once');

        $this->postJson(route('api.mikrotik.snapshots.store', $device), $this->payload(), [
            'Authorization' => 'Bearer ' . $oldToken,
        ])->assertUnauthorized();

        $this->postJson(route('api.mikrotik.snapshots.store', $device), $this->payload(), [
            'Authorization' => 'Bearer ' . $newToken,
        ])->assertOk();
    }

    public function test_disabled_push_rejects_snapshot_even_with_valid_token(): void
    {
        [$user, $site, $device] = $this->network();

        $this->actingAs($user)->patch(route('mikrotik-devices.push-monitoring.update', [$site, $device]), [
            'push_action' => 'enable',
        ]);
        $token = session('push_token_once');

        $this->actingAs($user)->patch(route('mikrotik-devices.push-monitoring.update', [$site, $device]), [
            'push_action' => 'disable',
        ]);

        $this->postJson(route('api.mikrotik.snapshots.store', $device), $this->payload(), [
            'Authorization' => 'Bearer ' . $token,
        ])->assertForbidden();

        $this->assertFalse($device->fresh()->push_enabled);
        $this->assertNull($device->fresh()->push_token_hash);
    }

    public function test_invalid_token_is_rejected_and_valid_token_does_not_require_web_auth(): void
    {
        [$user, $site, $device] = $this->network();

        $this->actingAs($user)->patch(route('mikrotik-devices.push-monitoring.update', [$site, $device]), [
            'push_action' => 'enable',
        ]);
        $token = session('push_token_once');
        auth()->logout();

        $this->postJson(route('api.mikrotik.snapshots.store', $device), $this->payload(), [
            'Authorization' => 'Bearer wrong-token',
        ])->assertUnauthorized();

        $response = $this->postJson(route('api.mikrotik.snapshots.store', $device), $this->payload(), [
            'X-Macho-Push-Token' => $token,
        ])->assertOk()
            ->assertJson([
                'ok' => true,
                'observations_touched' => 1,
            ]);

        $response->assertDontSee($token);
    }

    public function test_valid_snapshot_creates_snapshot_record_updates_device_and_observations(): void
    {
        [$user, $site, $device] = $this->network();

        $this->actingAs($user)->patch(route('mikrotik-devices.push-monitoring.update', [$site, $device]), [
            'push_action' => 'enable',
        ]);
        $token = session('push_token_once');

        $this->postJson(route('api.mikrotik.snapshots.store', $device), $this->payload(), [
            'Authorization' => 'Bearer ' . $token,
        ])->assertOk()
            ->assertJsonStructure([
                'ok',
                'snapshot_id',
                'observations_touched',
                'received_at',
            ]);

        $this->assertDatabaseCount('mikrotik_push_snapshots', 1);
        $this->assertDatabaseHas('mikrotik_push_snapshots', [
            'account_id' => $device->account_id,
            'site_id' => $site->id,
            'mikrotik_device_id' => $device->id,
            'identity' => 'MAKARIOS-MUKONO',
            'status' => 'processed',
            'observations_touched' => 1,
        ]);

        $device->refresh();
        $this->assertSame('MAKARIOS-MUKONO', $device->router_identity);
        $this->assertSame('7.23.1', $device->routeros_version);
        $this->assertSame('RB951Ui-2HnD', $device->board_name);
        $this->assertNotNull($device->last_push_seen_at);
        $this->assertNotNull($device->last_push_ip);

        $observation = DeviceObservation::firstOrFail();
        $this->assertSame('58:B4:BB:F1:70:9C', $observation->mac_address);
        $this->assertSame('10.10.255.254', $observation->ip_address);
        $this->assertSame('EW1200-F1709C', $observation->hostname);
        $this->assertSame('ether3', $observation->bridge_interface);
        $this->assertSame('possible_ap', $observation->device_category);
        $this->assertSame('Medium', $observation->confidence_band);
        $this->assertSame(1, $observation->seen_count);
        $this->assertSame('push_snapshot', $observation->source);
        $this->assertTrue($observation->evidence_json['source_bridge']);
        $this->assertTrue($observation->evidence_json['source_arp']);
        $this->assertTrue($observation->evidence_json['source_dhcp']);
    }

    public function test_same_mac_updates_existing_observation_without_duplicates(): void
    {
        [$user, $site, $device] = $this->network();

        $this->actingAs($user)->patch(route('mikrotik-devices.push-monitoring.update', [$site, $device]), [
            'push_action' => 'enable',
        ]);
        $token = session('push_token_once');

        $this->postJson(route('api.mikrotik.snapshots.store', $device), $this->payload(), [
            'Authorization' => 'Bearer ' . $token,
        ])->assertOk();

        $updated = $this->payload([
            'dhcp_leases' => [[
                'mac_address' => '58-b4-bb-f1-70-9c',
                'ip_address' => '10.10.255.10',
                'hostname' => 'AP-New-Name',
                'status' => 'bound',
            ]],
        ]);

        $this->postJson(route('api.mikrotik.snapshots.store', $device), $updated, [
            'Authorization' => 'Bearer ' . $token,
        ])->assertOk();

        $this->assertDatabaseCount('device_observations', 1);

        $observation = DeviceObservation::firstOrFail();
        $this->assertSame(2, $observation->seen_count);
        $this->assertSame('10.10.255.10', $observation->ip_address);
        $this->assertSame('AP-New-Name', $observation->hostname);
    }

    public function test_malformed_json_returns_422(): void
    {
        [$user, $site, $device] = $this->network();

        $this->actingAs($user)->patch(route('mikrotik-devices.push-monitoring.update', [$site, $device]), [
            'push_action' => 'enable',
        ]);
        $token = session('push_token_once');

        $this->call('POST', route('api.mikrotik.snapshots.store', $device), [], [], [], [
            'HTTP_AUTHORIZATION' => 'Bearer ' . $token,
            'CONTENT_TYPE' => 'application/json',
        ], '{"identity":')
            ->assertStatus(422);
    }

    public function test_other_account_cannot_manage_push_token(): void
    {
        [$user, $site, $device] = $this->network();
        [$otherUser] = $this->network('OtherCo');

        $this->actingAs($otherUser)
            ->patch(route('mikrotik-devices.push-monitoring.update', [$site, $device]), [
                'push_action' => 'enable',
            ])
            ->assertForbidden();

        $this->assertFalse($device->fresh()->push_enabled);
        $this->assertNull($device->fresh()->push_token_hash);
    }

    private function network(string $company = 'TestCo'): array
    {
        $account = Account::create([
            'company_name' => $company,
            'status' => 'trial',
        ]);

        $user = User::factory()->create([
            'account_id' => $account->id,
            'role' => 'owner',
            'email_verified_at' => now(),
        ]);

        $site = Site::create([
            'account_id' => $account->id,
            'name' => $company . ' Site',
        ]);

        $device = MikrotikDevice::create([
            'account_id' => $account->id,
            'site_id' => $site->id,
            'name' => $company . ' Gateway',
            'host' => '10.10.0.1',
            'ssh_port' => 22,
            'username' => 'macho_read',
            'connection_type' => 'ssh',
            'status' => 'online',
        ]);

        return [$user, $site, $device];
    }

    private function payload(array $overrides = []): array
    {
        return array_replace_recursive([
            'identity' => 'MAKARIOS-MUKONO',
            'routeros_version' => '7.23.1',
            'model' => 'RB951Ui-2HnD',
            'uptime' => '7h4m57s',
            'cpu_load' => 23,
            'free_memory' => 12345678,
            'total_memory' => 67108864,
            'interfaces' => [[
                'name' => 'ether3',
                'running' => true,
                'disabled' => false,
                'type' => 'ether',
            ]],
            'bridge_hosts' => [[
                'mac_address' => '58:B4:BB:F1:70:9C',
                'interface' => 'ether3',
                'bridge' => 'hotspot-bridge',
            ]],
            'arp_entries' => [[
                'mac_address' => '58:B4:BB:F1:70:9C',
                'ip_address' => '10.10.255.254',
                'interface' => 'hotspot-bridge',
            ]],
            'dhcp_leases' => [[
                'mac_address' => '58:B4:BB:F1:70:9C',
                'ip_address' => '10.10.255.254',
                'hostname' => 'EW1200-F1709C',
                'status' => 'bound',
            ]],
            'captured_at' => '2026-07-04T12:00:00Z',
        ], $overrides);
    }
}
