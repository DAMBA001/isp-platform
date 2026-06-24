<?php

return [
    'success' => true,
    'duration_ms' => 1500,
    'raw' => [
        'identity' => ['output' => 'name: Field-Gateway-01'],
        'resource' => ['output' => "uptime: 2d4h10m\nversion: 7.14.3\nfree-memory: 64MiB\ntotal-memory: 128MiB\ncpu-load: 17%\nboard-name: RB4011iGS+"],
        'interfaces' => ['output' => "0 R name=ether1 type=ether mtu=1500 mac-address=AA:BB:CC:DD:EE:01\n1 R name=bridge1 type=bridge mtu=1500 mac-address=AA:BB:CC:DD:EE:02"],
        'ethernet' => ['output' => '0 R name=ether1 default-name=ether1 mac-address=AA:BB:CC:DD:EE:01'],
        'bridge_hosts' => ['output' => implode("\n", [
            '0 mac-address=C0:25:E9:10:11:01 bridge=bridge1 interface=ether2',
            '1 mac-address=24:A4:3C:10:11:02 bridge=bridge1 interface=ether3',
            '2 mac-address=A4:C3:F0:10:11:03 bridge=bridge1 interface=wlan1',
            '3 mac-address=00:11:22:10:11:04 bridge=bridge1 interface=ether4',
            '4 mac-address=00:11:22:10:11:05 bridge=bridge1 interface=ether5',
        ])],
        'dhcp_leases' => ['output' => implode("\n", [
            '0 address=192.168.88.10 mac-address=C0:25:E9:10:11:01 host-name=ap-market status=bound',
            '1 address=192.168.88.20 mac-address=A4:C3:F0:10:11:03 host-name=iphone-operator status=bound',
            '2 address=192.168.88.30 mac-address=00:11:22:10:11:05 host-name=edge-router status=bound',
        ])],
        'arp' => ['output' => implode("\n", [
            '0 address=10.0.10.2 mac-address=24:A4:3C:10:11:02 interface=bridge1',
            '1 address=192.168.88.1 mac-address=AA:BB:CC:DD:EE:01 interface=bridge1',
        ])],
    ],
];
