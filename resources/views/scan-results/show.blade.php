<x-app-layout>
    @php
        $canRunOperationalActions = app(\App\Services\RolePermissionService::class)
            ->canRunOperationalActions(auth()->user());
    @endphp

    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Scan Result
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Site: {{ $site->name }} | MikroTik: {{ $device->name }} | Scan for APs detects access points and connected devices.
                </p>
            </div>

            <a href="{{ route('sites.show', $site) }}"
               class="px-4 py-2 bg-gray-100 text-gray-800 border border-gray-300 rounded-md text-sm font-semibold hover:bg-gray-200">
                Back to Site
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded-md">
                    {{ session('error') }}
                </div>
            @endif

            <div class="mb-3">
                <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Gateway Health</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-sm text-gray-500">Gateway Status</p>
                    <p class="text-2xl font-bold text-green-700">
                        {{ ucfirst($gatewayHealth?->status ?? 'unknown') }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-sm text-gray-500">CPU Usage</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ $gatewayHealth?->cpu_usage_percent ?? 0 }}%
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-sm text-gray-500">Memory Used</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ $gatewayHealth?->memory_used_percent ?? 0 }}%
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-sm text-gray-500">Uptime</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ $gatewayHealth?->uptime ?? 'N/A' }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-sm text-gray-500">Detected Devices</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $detectedDevices->count() }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-sm text-gray-500">Likely APs</p>
                    <p class="text-3xl font-bold text-indigo-700">{{ $likelyAps->count() }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-sm text-gray-500">Client Devices</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $clients->count() }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-sm text-gray-500">Scan Type</p>
                    <p class="text-xl font-bold text-gray-900">{{ strtoupper($scanResult->scan_type) }}</p>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden mb-6 border border-gray-100">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Gateway Details</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-gray-500">Router Identity</p>
                            <p class="font-semibold">{{ $gatewayHealth?->router_identity ?? 'N/A' }}</p>
                        </div>

                        <div>
                            <p class="text-gray-500">Board Name</p>
                            <p class="font-semibold">{{ $gatewayHealth?->board_name ?? 'N/A' }}</p>
                        </div>

                        <div>
                            <p class="text-gray-500">RouterOS Version</p>
                            <p class="font-semibold">{{ $gatewayHealth?->routeros_version ?? 'N/A' }}</p>
                        </div>

                        <div>
                            <p class="text-gray-500">DHCP Leases</p>
                            <p class="font-semibold">{{ $gatewayHealth?->dhcp_lease_count ?? 0 }}</p>
                        </div>

                        <div>
                            <p class="text-gray-500">ARP Entries</p>
                            <p class="font-semibold">{{ $gatewayHealth?->arp_count ?? 0 }}</p>
                        </div>

                        <div>
                            <p class="text-gray-500">Interfaces</p>
                            <p class="font-semibold">{{ $gatewayHealth?->interface_count ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden mb-6 border border-gray-100">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Fault Detection</h3>
                            <p class="text-sm text-gray-500">
                                Chain health results created from this scan.
                            </p>
                        </div>

                        <a href="{{ route('faults.index') }}"
                           class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold">
                            View all faults
                        </a>
                    </div>

                    @if ($faultDetections->count() === 0)
                        <div class="p-4 bg-gray-50 text-gray-700 rounded-md text-sm">
                            No chain fault checks were created for this scan. Build an AP chain, then run Fault Check from the chain page to analyze likely break points.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                <tr class="border-b">
                                    <th class="text-left py-3">Chain</th>
                                    <th class="text-left py-3">Result</th>
                                    <th class="text-left py-3">First Missing AP</th>
                                    <th class="text-left py-3">Last Working AP</th>
                                    <th class="text-left py-3">Affected</th>
                                    <th class="text-right py-3">Action</th>
                                </tr>
                                </thead>

                                <tbody>
                                @foreach ($faultDetections as $faultDetection)
                                    <tr class="border-b">
                                        <td class="py-3 font-semibold">{{ $faultDetection->chain?->name ?? 'N/A' }}</td>

                                        <td class="py-3">
                                            @if ($faultDetection->fault_type === 'healthy')
                                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">
                                                    Healthy
                                                </span>
                                            @else
                                                <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">
                                                    {{ ucfirst(str_replace('_', ' ', $faultDetection->fault_type)) }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="py-3">{{ $faultDetection->firstMissingAp?->name ?? 'None' }}</td>

                                        <td class="py-3">{{ $faultDetection->lastWorkingAp?->name ?? 'None' }}</td>

                                        <td class="py-3">{{ $faultDetection->affectedApCount() }}</td>

                                        <td class="py-3 text-right">
                                            @if ($faultDetection->chain)
                                                <a href="{{ route('chains.show', $faultDetection->chain) }}"
                                                   class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                                    View Chain
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border border-gray-100">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Detected Devices</h3>
                            <p class="text-sm text-gray-500">
                                Confirm likely APs into inventory or ignore devices that are not part of your AP network.
                            </p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                            <tr class="border-b">
                                <th class="text-left py-3">MAC Address</th>
                                <th class="text-left py-3">Vendor</th>
                                <th class="text-left py-3">Category</th>
                                <th class="text-left py-3">Score</th>
                                <th class="text-left py-3">DHCP IP</th>
                                <th class="text-right py-3">Action</th>
                            </tr>
                            </thead>

                            <tbody>
                            @forelse ($detectedDevices as $detectedDevice)
                                <tr class="border-b">
                                    <td class="py-3 font-mono font-semibold">
                                        {{ $detectedDevice->mac_address }}
                                    </td>

                                    <td class="py-3">
                                        {{ $detectedDevice->vendor ?? 'Unknown' }}
                                    </td>

                                    <td class="py-3">
                                        @if ($detectedDevice->device_category === 'likely_ap')
                                            <span class="px-2 py-1 bg-indigo-100 text-indigo-700 rounded text-xs">
                                                Likely AP
                                            </span>
                                        @elseif ($detectedDevice->device_category === 'ignored')
                                            <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs">
                                                Ignored
                                            </span>
                                        @else
                                            <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs">
                                                Client / Unknown
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-3">
                                        {{ $detectedDevice->confidence_score }}%
                                    </td>

                                    <td class="py-3">
                                        {{ $detectedDevice->dhcp_ip ?? 'No DHCP' }}
                                    </td>

                                    <td class="py-3 text-right">
                                        @if ($canRunOperationalActions && ! $detectedDevice->ignored)
                                            <div class="flex justify-end gap-2">
                                                <form method="POST" action="{{ route('detected-devices.confirm-ap', $detectedDevice) }}">
                                                    @csrf

                                                    <button type="submit"
                                                            class="px-3 py-2 bg-green-600 text-white rounded-md text-xs font-semibold hover:bg-green-700">
                                                        Confirm AP
                                                    </button>
                                                </form>

                                                <form method="POST" action="{{ route('detected-devices.ignore', $detectedDevice) }}">
                                                    @csrf

                                                    <button type="submit"
                                                            class="px-3 py-2 bg-gray-700 text-white rounded-md text-xs font-semibold hover:bg-gray-800">
                                                        Ignore
                                                    </button>
                                                </form>
                                            </div>
                                        @elseif ($detectedDevice->ignored)
                                            <span class="text-gray-400 text-xs">Ignored</span>
                                        @else
                                            <span class="text-gray-400 text-xs">Read only</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-gray-500">
                                        No devices were detected in this scan. Check MikroTik reachability, then run Scan for APs again.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
