<?php

namespace App\Services;

class MikrotikScanParserService
{
    public function parse(array $scannerResult): array
    {
        if (! ($scannerResult['success'] ?? false)) {
            return [
                'success' => false,
                'message' => $scannerResult['safe_message']
                    ?? $scannerResult['error']
                    ?? 'Real MikroTik scanner failed.',
                'error_code' => $scannerResult['error_code'] ?? 'scanner_failed',
                'technical_hint' => $scannerResult['technical_hint'] ?? null,
                'stage' => $scannerResult['stage'] ?? 'scanner',
            ];
        }

        $raw = $scannerResult['raw'] ?? [];
        $identity = $this->parseIdentity($raw['identity']['output'] ?? '');
        $resource = $this->parseResource($raw['resource']['output'] ?? '');
        $interfaces = $this->parseTerseRows($raw['interfaces']['output'] ?? '');
        $ethernetInterfaces = $this->parseTerseRows($raw['ethernet']['output'] ?? '');
        $bridgeHosts = $this->parseTerseRows($raw['bridge_hosts']['output'] ?? '');
        $dhcpLeases = $this->parseTerseRows($raw['dhcp_leases']['output'] ?? '');
        $arpEntries = $this->parseTerseRows($raw['arp']['output'] ?? '');

        $interfaceMacs = $this->interfaceMacs($interfaces, $ethernetInterfaces);
        $gatewayMac = $interfaceMacs[0] ?? '00:00:00:00:00:00';
        $detectedDevices = $this->detectedDevices($bridgeHosts, $dhcpLeases, $arpEntries, $interfaceMacs);
        $apMacSnapshot = collect($detectedDevices)
            ->where('device_category', 'likely_ap')
            ->pluck('mac_address')
            ->values()
            ->all();

        if ($bridgeHosts === []) {
            return [
                'success' => false,
                'message' => 'MikroTik returned no bridge hosts.',
                'error_code' => 'no_bridge_hosts',
                'technical_hint' => 'The read-only scanner reached the router, but /interface bridge host print terse returned no rows.',
                'stage' => 'parse_bridge_hosts',
            ];
        }

        $apLikeCount = collect($detectedDevices)
            ->whereIn('device_category', ['likely_ap', 'possible_ap'])
            ->count();

        if ($apLikeCount === 0) {
            return [
                'success' => false,
                'message' => 'No AP-like devices found.',
                'error_code' => 'no_ap_like_devices',
                'technical_hint' => 'The scan found devices, but none matched AP-like bridge/vendor/hostname signals.',
                'stage' => 'classify_devices',
            ];
        }

        return [
            'success' => true,
            'mode' => 'real',
            'duration_ms' => $scannerResult['duration_ms'] ?? 0,
            'gateway' => [
                'router_identity' => $identity ?: 'Unknown MikroTik',
                'board_name' => $resource['board_name'] ?? null,
                'routeros_version' => $resource['routeros_version'] ?? null,
                'gateway_mac' => $gatewayMac,
                'interface_macs' => $interfaceMacs,
                'uptime' => $resource['uptime'] ?? null,
                'cpu_usage_percent' => $resource['cpu_usage_percent'] ?? null,
                'memory_total' => $resource['memory_total'] ?? null,
                'memory_free' => $resource['memory_free'] ?? null,
                'memory_used_percent' => $resource['memory_used_percent'] ?? null,
            ],
            'counts' => [
                'bridge_hosts' => count($bridgeHosts),
                'dhcp_leases' => count($dhcpLeases),
                'arp_entries' => count($arpEntries),
            ],
            'fingerprint' => [
                'gateway_mac' => $gatewayMac,
                'fingerprint_hash' => hash('sha256', $gatewayMac . implode(',', $interfaceMacs)),
                'interface_macs' => $interfaceMacs,
                'ap_mac_snapshot' => $apMacSnapshot,
            ],
            'detected_devices' => $detectedDevices,
        ];
    }

    public function parseIdentity(string $output): ?string
    {
        $fields = $this->parseColonFields($output);

        if (! empty($fields['name'])) {
            return $fields['name'];
        }

        $rows = $this->parseTerseRows($output);

        if (! empty($rows[0]['name'])) {
            return $rows[0]['name'];
        }

        $line = trim(preg_replace('/\s+/', ' ', $output));

        return $line !== '' ? $line : null;
    }

    public function parseResource(string $output): array
    {
        $fields = $this->parseColonFields($output);

        if ($fields === []) {
            $fields = $this->parseTerseRows($output)[0] ?? [];
        }

        $memoryTotal = $this->parseBytes($fields['total-memory'] ?? $fields['total_memory'] ?? null);
        $memoryFree = $this->parseBytes($fields['free-memory'] ?? $fields['free_memory'] ?? null);

        return [
            'uptime' => $fields['uptime'] ?? null,
            'routeros_version' => $fields['version'] ?? null,
            'board_name' => $fields['board-name'] ?? $fields['board_name'] ?? null,
            'cpu_usage_percent' => $this->parsePercent($fields['cpu-load'] ?? $fields['cpu_load'] ?? null),
            'memory_total' => $memoryTotal,
            'memory_free' => $memoryFree,
            'memory_used_percent' => $this->memoryUsedPercent($memoryTotal, $memoryFree),
        ];
    }

    public function parseTerseRows(string $output): array
    {
        $rows = [];

        foreach (preg_split('/\r\n|\r|\n/', trim($output)) as $line) {
            $line = trim($line);

            if ($line === '') {
                continue;
            }

            $row = [];

            foreach (str_getcsv($line, ' ', '"', '\\') as $token) {
                $token = trim($token);

                if ($token === '' || ! str_contains($token, '=')) {
                    continue;
                }

                [$key, $value] = explode('=', $token, 2);
                $row[$key] = trim($value, '"');
            }

            if ($row !== []) {
                $rows[] = $row;
            }
        }

        return $rows;
    }

    private function detectedDevices(array $bridgeHosts, array $dhcpLeases, array $arpEntries, array $interfaceMacs): array
    {
        $devices = [];
        $gatewayMacs = array_flip($interfaceMacs);

        foreach ($bridgeHosts as $row) {
            $mac = $this->normalizeMac($row['mac-address'] ?? null);

            if (! $mac || isset($gatewayMacs[$mac])) {
                continue;
            }

            $devices[$mac] = $this->baseDevice($mac);
            $devices[$mac]['source_bridge'] = true;
        }

        foreach ($dhcpLeases as $row) {
            $mac = $this->normalizeMac($row['mac-address'] ?? null);

            if (! $mac || isset($gatewayMacs[$mac])) {
                continue;
            }

            $devices[$mac] = $devices[$mac] ?? $this->baseDevice($mac);
            $devices[$mac]['source_dhcp'] = true;
            $devices[$mac]['dhcp_ip'] = $row['address'] ?? null;
            $devices[$mac]['dhcp_hostname'] = $row['host-name'] ?? $row['client-id'] ?? null;
        }

        foreach ($arpEntries as $row) {
            $mac = $this->normalizeMac($row['mac-address'] ?? null);

            if (! $mac || isset($gatewayMacs[$mac])) {
                continue;
            }

            $devices[$mac] = $devices[$mac] ?? $this->baseDevice($mac);
            $devices[$mac]['source_arp'] = true;
            $devices[$mac]['arp_ip'] = $row['address'] ?? null;
        }

        return collect($devices)
            ->map(fn (array $device) => $this->classifyDevice($device))
            ->sortByDesc('confidence_score')
            ->values()
            ->all();
    }

    private function classifyDevice(array $device): array
    {
        $vendor = $this->vendorForMac($device['mac_address']);
        $hostName = strtolower((string) $device['dhcp_hostname']);
        $looksLikeAp = str_contains($hostName, 'ap')
            || str_contains($hostName, 'cpe')
            || in_array($vendor, ['TP-Link', 'Tenda', 'Ubiquiti'], true);

        $device['vendor'] = $vendor;

        if ($device['source_bridge'] && ! $device['source_dhcp'] && ! $device['source_arp']) {
            $device['confidence_score'] = 88;
            $device['device_category'] = 'likely_ap';

            return $device;
        }

        if ($device['source_bridge'] && $looksLikeAp) {
            $device['confidence_score'] = 70;
            $device['device_category'] = 'possible_ap';

            return $device;
        }

        $device['confidence_score'] = $device['source_bridge'] ? 25 : 10;
        $device['device_category'] = 'client_unknown';

        return $device;
    }

    private function baseDevice(string $mac): array
    {
        return [
            'mac_address' => $mac,
            'vendor' => 'Unknown',
            'source_bridge' => false,
            'source_dhcp' => false,
            'source_arp' => false,
            'dhcp_ip' => null,
            'dhcp_hostname' => null,
            'arp_ip' => null,
            'confidence_score' => 0,
            'device_category' => 'client_unknown',
        ];
    }

    private function interfaceMacs(array $interfaces, array $ethernetInterfaces): array
    {
        return collect(array_merge($ethernetInterfaces, $interfaces))
            ->pluck('mac-address')
            ->map(fn ($mac) => $this->normalizeMac($mac))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function parseColonFields(string $output): array
    {
        $fields = [];

        foreach (preg_split('/\r\n|\r|\n/', trim($output)) as $line) {
            if (preg_match('/^\s*([^:]+):\s*(.*?)\s*$/', $line, $matches)) {
                $fields[trim($matches[1])] = trim($matches[2]);
            }
        }

        return $fields;
    }

    private function parsePercent(?string $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        return (int) str_replace('%', '', $value);
    }

    private function parseBytes(?string $value): ?int
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (! preg_match('/^([\d.]+)\s*([KMGT]?i?B?)?$/i', trim($value), $matches)) {
            return is_numeric($value) ? (int) $value : null;
        }

        $number = (float) $matches[1];
        $unit = strtolower($matches[2] ?? '');
        $multipliers = [
            'kib' => 1024,
            'kb' => 1024,
            'mib' => 1024 ** 2,
            'mb' => 1024 ** 2,
            'gib' => 1024 ** 3,
            'gb' => 1024 ** 3,
        ];

        return (int) round($number * ($multipliers[$unit] ?? 1));
    }

    private function memoryUsedPercent(?int $total, ?int $free): ?int
    {
        if (! $total || $free === null) {
            return null;
        }

        return (int) round((($total - $free) / $total) * 100);
    }

    private function normalizeMac(?string $mac): ?string
    {
        if (! $mac) {
            return null;
        }

        $hex = strtoupper(preg_replace('/[^A-Fa-f0-9]/', '', $mac));

        if (strlen($hex) !== 12) {
            return null;
        }

        return implode(':', str_split($hex, 2));
    }

    private function vendorForMac(string $mac): string
    {
        $prefix = substr($mac, 0, 8);

        return match ($prefix) {
            'C0:25:E9', 'F4:F2:6D', '50:C7:BF' => 'TP-Link',
            '58:D9:D5', 'C8:3A:35' => 'Tenda',
            '24:A4:3C', '78:8A:20' => 'Ubiquiti',
            'A4:C3:F0', 'F0:18:98' => 'Apple',
            '3C:2E:FF', 'E8:50:8B' => 'Samsung',
            default => 'Unknown',
        };
    }
}
