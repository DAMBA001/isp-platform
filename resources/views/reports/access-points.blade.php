<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">AP Inventory Report</h2>
                <p class="text-sm text-gray-500 mt-1">Confirmed access points for this account.</p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('reports.access-points.csv') }}" class="px-4 py-2 bg-gray-900 text-white rounded-md text-sm font-semibold hover:bg-black">Export CSV</a>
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
                            <th class="text-left py-3">AP name</th>
                            <th class="text-left py-3">MAC</th>
                            <th class="text-left py-3">Vendor</th>
                            <th class="text-left py-3">Site</th>
                            <th class="text-left py-3">Source MikroTik</th>
                            <th class="text-left py-3">Status</th>
                            <th class="text-left py-3">Location</th>
                            <th class="text-left py-3">First seen</th>
                            <th class="text-left py-3">Last seen</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($accessPoints as $accessPoint)
                            <tr class="border-b">
                                <td class="py-3 font-semibold">{{ $accessPoint->name }}</td>
                                <td class="py-3 font-mono">{{ $accessPoint->mac_address }}</td>
                                <td class="py-3">{{ $accessPoint->vendor ?? 'N/A' }}</td>
                                <td class="py-3">{{ $accessPoint->site?->name ?? 'N/A' }}</td>
                                <td class="py-3">{{ $accessPoint->mikrotikDevice?->name ?? 'N/A' }}</td>
                                <td class="py-3">{{ ucfirst($accessPoint->status) }}</td>
                                <td class="py-3">{{ $accessPoint->location ?? 'N/A' }}</td>
                                <td class="py-3">{{ $accessPoint->first_seen_at?->format('Y-m-d H:i') ?? 'N/A' }}</td>
                                <td class="py-3">{{ $accessPoint->last_seen_at?->format('Y-m-d H:i') ?? 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-10 text-center text-gray-500">
                                    No confirmed APs yet. Run Scan for APs from a site, then confirm likely APs into inventory.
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
