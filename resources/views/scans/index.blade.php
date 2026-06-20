<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Scan History
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Account-scoped Scan for APs history across MikroTik gateways.
                </p>
            </div>

            <a href="{{ route('sites.index') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                Open Sites
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border border-gray-100">
                <div class="p-6">
                    @if ($scanResults->count() === 0)
                        <div class="text-center py-10 border border-dashed border-gray-300 rounded-lg bg-gray-50">
                            <p class="text-xs font-semibold uppercase tracking-wide text-indigo-700">Scan for APs</p>
                            <h3 class="font-semibold text-gray-900">No scans yet</h3>
                            <p class="text-gray-500 mt-2">
                                Open a site with a MikroTik gateway and run Scan for APs to detect access points and connected devices.
                            </p>

                            <a href="{{ route('sites.index') }}"
                               class="inline-block mt-4 px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                                Open Sites
                            </a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                                <tr class="border-b">
                                    <th class="text-left py-3">Scan ID</th>
                                    <th class="text-left py-3">Site</th>
                                    <th class="text-left py-3">MikroTik</th>
                                    <th class="text-left py-3">Type</th>
                                    <th class="text-left py-3">Status</th>
                                    <th class="text-left py-3">Devices</th>
                                    <th class="text-left py-3">Likely APs</th>
                                    <th class="text-left py-3">Faults</th>
                                    <th class="text-left py-3">Started</th>
                                    <th class="text-left py-3">Finished</th>
                                    <th class="text-right py-3">Action</th>
                                </tr>
                                </thead>

                                <tbody>
                                @foreach ($scanResults as $scanResult)
                                    <tr class="border-b">
                                        <td class="py-3 font-semibold">#{{ $scanResult->id }}</td>
                                        <td class="py-3">{{ $scanResult->site?->name ?? 'N/A' }}</td>
                                        <td class="py-3">{{ $scanResult->mikrotikDevice?->name ?? 'N/A' }}</td>
                                        <td class="py-3">{{ strtoupper($scanResult->scan_type) }}</td>
                                        <td class="py-3">
                                            <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs">
                                                {{ ucfirst($scanResult->scan_status) }}
                                            </span>
                                        </td>
                                        <td class="py-3">{{ $scanResult->detected_devices_count }}</td>
                                        <td class="py-3">{{ $scanResult->likely_aps_count }}</td>
                                        <td class="py-3">{{ $scanResult->fault_detections_count }}</td>
                                        <td class="py-3">{{ $scanResult->started_at?->format('Y-m-d H:i') ?? 'N/A' }}</td>
                                        <td class="py-3">{{ $scanResult->finished_at?->format('Y-m-d H:i') ?? 'N/A' }}</td>
                                        <td class="py-3 text-right">
                                            <a href="{{ route('scan-results.show', $scanResult) }}"
                                               class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                                View result
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
