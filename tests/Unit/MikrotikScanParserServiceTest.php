<?php

namespace Tests\Unit;

use App\Services\MikrotikScanParserService;
use PHPUnit\Framework\TestCase;

class MikrotikScanParserServiceTest extends TestCase
{
    public function test_parser_converts_real_read_only_output_to_free_scan_shape(): void
    {
        $parsed = (new MikrotikScanParserService())->parse($this->scannerFixture());

        $this->assertTrue($parsed['success']);
        $this->assertSame('real', $parsed['mode']);
        $this->assertSame('MACHO-Gateway-01', $parsed['gateway']['router_identity']);
        $this->assertSame('RB4011iGS+', $parsed['gateway']['board_name']);
        $this->assertSame('7.14.3', $parsed['gateway']['routeros_version']);
        $this->assertSame('AA:BB:CC:DD:EE:01', $parsed['gateway']['gateway_mac']);
        $this->assertSame(134217728, $parsed['gateway']['memory_total']);
        $this->assertSame(67108864, $parsed['gateway']['memory_free']);
        $this->assertSame(50, $parsed['gateway']['memory_used_percent']);
        $this->assertSame(2, $parsed['counts']['bridge_hosts']);
        $this->assertSame(1, $parsed['counts']['dhcp_leases']);
        $this->assertSame(1, $parsed['counts']['arp_entries']);
        $this->assertArrayHasKey('fingerprint_hash', $parsed['fingerprint']);
    }

    public function test_parser_classifies_bridge_only_devices_as_likely_aps_and_clients_as_clients(): void
    {
        $parsed = (new MikrotikScanParserService())->parse($this->scannerFixture());

        $this->assertCount(2, $parsed['detected_devices']);

        $likelyAp = collect($parsed['detected_devices'])->firstWhere('mac_address', 'C0:25:E9:10:11:01');
        $client = collect($parsed['detected_devices'])->firstWhere('mac_address', '3C:2E:FF:91:10:01');

        $this->assertSame('likely_ap', $likelyAp['device_category']);
        $this->assertSame(88, $likelyAp['confidence_score']);
        $this->assertTrue($likelyAp['source_bridge']);
        $this->assertFalse($likelyAp['source_dhcp']);
        $this->assertFalse($likelyAp['source_arp']);

        $this->assertSame('client_unknown', $client['device_category']);
        $this->assertSame('192.168.88.20', $client['dhcp_ip']);
        $this->assertSame('192.168.88.20', $client['arp_ip']);
        $this->assertTrue($client['source_bridge']);
        $this->assertTrue($client['source_dhcp']);
        $this->assertTrue($client['source_arp']);
    }

    public function test_parser_returns_clear_failure_without_throwing(): void
    {
        $parsed = (new MikrotikScanParserService())->parse([
            'success' => false,
            'error' => 'Authentication failed. Check MikroTik username/password.',
            'stage' => 'ssh_connect',
        ]);

        $this->assertFalse($parsed['success']);
        $this->assertSame('Authentication failed. Check MikroTik username/password.', $parsed['message']);
        $this->assertSame('ssh_connect', $parsed['stage']);
    }

    public function test_parser_returns_no_bridge_hosts_diagnostic(): void
    {
        $fixture = $this->scannerFixture();
        $fixture['raw']['bridge_hosts']['output'] = '';

        $parsed = (new MikrotikScanParserService())->parse($fixture);

        $this->assertFalse($parsed['success']);
        $this->assertSame('no_bridge_hosts', $parsed['error_code']);
        $this->assertSame('MikroTik returned no bridge hosts.', $parsed['message']);
    }

    public function test_parser_returns_no_ap_like_devices_diagnostic(): void
    {
        $fixture = $this->scannerFixture();
        $fixture['raw']['bridge_hosts']['output'] = '0 mac-address=3C:2E:FF:91:10:01 bridge=bridge1 interface=wlan1';

        $parsed = (new MikrotikScanParserService())->parse($fixture);

        $this->assertFalse($parsed['success']);
        $this->assertSame('no_ap_like_devices', $parsed['error_code']);
        $this->assertSame('No AP-like devices found.', $parsed['message']);
    }

    private function scannerFixture(): array
    {
        return [
            'success' => true,
            'duration_ms' => 1500,
            'raw' => [
                'identity' => [
                    'command' => '/system identity print',
                    'output' => 'name: MACHO-Gateway-01',
                    'error' => '',
                ],
                'resource' => [
                    'command' => '/system resource print',
                    'output' => implode("\n", [
                        'uptime: 2d4h10m',
                        'version: 7.14.3',
                        'free-memory: 64MiB',
                        'total-memory: 128MiB',
                        'cpu-load: 17%',
                        'board-name: RB4011iGS+',
                    ]),
                    'error' => '',
                ],
                'interfaces' => [
                    'command' => '/interface print terse',
                    'output' => implode("\n", [
                        '0 R name=ether1 type=ether mtu=1500 mac-address=AA:BB:CC:DD:EE:01',
                        '1 R name=bridge1 type=bridge mtu=1500 mac-address=AA:BB:CC:DD:EE:02',
                    ]),
                    'error' => '',
                ],
                'ethernet' => [
                    'command' => '/interface ethernet print terse',
                    'output' => '0 R name=ether1 default-name=ether1 mac-address=AA:BB:CC:DD:EE:01',
                    'error' => '',
                ],
                'bridge_hosts' => [
                    'command' => '/interface bridge host print terse',
                    'output' => implode("\n", [
                        '0 mac-address=C0:25:E9:10:11:01 bridge=bridge1 interface=ether2',
                        '1 mac-address=3C:2E:FF:91:10:01 bridge=bridge1 interface=wlan1',
                    ]),
                    'error' => '',
                ],
                'dhcp_leases' => [
                    'command' => '/ip dhcp-server lease print terse',
                    'output' => '0 address=192.168.88.20 mac-address=3C:2E:FF:91:10:01 host-name=samsung-phone status=bound',
                    'error' => '',
                ],
                'arp' => [
                    'command' => '/ip arp print terse',
                    'output' => '0 address=192.168.88.20 mac-address=3C:2E:FF:91:10:01 interface=bridge1 complete=yes',
                    'error' => '',
                ],
            ],
        ];
    }
}
