<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Scan History Report</h2>
                <p class="text-sm text-gray-500 mt-1">Account-scoped scan history and scan counts.</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('reports.scans.csv') }}" class="px-4 py-2 bg-gray-900 text-white rounded-md text-sm font-semibold hover:bg-black">Export CSV</a>
                <a href="{{ route('reports.index') }}" class="px-4 py-2 bg-gray-100 text-gray-800 border border-gray-300 rounded-md text-sm font-semibold hover:bg-gray-200">Reports</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border border-gray-100">
                <div class="p-6 overflow-x-auto">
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
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($scanResults as $scanResult)
                            <tr class="border-b">
                                <td class="py-3 font-semibold">#{{ $scanResult->id }}</td>
                                <td class="py-3">{{ $scanResult->site?->name ?? 'N/A' }}</td>
                                <td class="py-3">{{ $scanResult->mikrotikDevice?->name ?? 'N/A' }}</td>
                                <td class="py-3">{{ $scanResult->scan_type }}</td>
                                <td class="py-3">{{ ucfirst($scanResult->scan_status) }}</td>
                                <td class="py-3">{{ $scanResult->detected_devices_count }}</td>
                                <td class="py-3">{{ $scanResult->likely_aps_count }}</td>
                                <td class="py-3">{{ $scanResult->fault_detections_count }}</td>
                                <td class="py-3">{{ $scanResult->started_at?->format('Y-m-d H:i') ?? 'N/A' }}</td>
                                <td class="py-3">{{ $scanResult->finished_at?->format('Y-m-d H:i') ?? 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="py-10 text-center text-gray-500">
                                    No scans yet. Open a site, add a MikroTik gateway, then run Scan for APs.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
