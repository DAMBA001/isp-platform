<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Site Health Report</h2>
                <p class="text-sm text-gray-500 mt-1">Site-level operational health summary.</p>
            </div>
            <a href="{{ route('reports.index') }}" class="px-4 py-2 bg-gray-100 text-gray-800 border border-gray-300 rounded-md text-sm font-semibold hover:bg-gray-200">Reports</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border border-gray-100">
                <div class="p-6 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                        <tr class="border-b">
                            <th class="text-left py-3">Site</th>
                            <th class="text-left py-3">MikroTiks</th>
                            <th class="text-left py-3">Confirmed APs</th>
                            <th class="text-left py-3">Chains</th>
                            <th class="text-left py-3">Latest scan</th>
                            <th class="text-left py-3">Open faults</th>
                            <th class="text-left py-3">Unread alerts</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($sites as $site)
                            <tr class="border-b">
                                <td class="py-3 font-semibold">{{ $site->name }}</td>
                                <td class="py-3">{{ $site->mikrotik_devices_count }}</td>
                                <td class="py-3">{{ $site->confirmed_access_points_count }}</td>
                                <td class="py-3">{{ $site->chains_count }}</td>
                                <td class="py-3">{{ isset($latestScans[$site->id]) ? \Illuminate\Support\Carbon::parse($latestScans[$site->id])->format('Y-m-d H:i') : 'Never' }}</td>
                                <td class="py-3">{{ $openFaultCounts[$site->id] ?? 0 }}</td>
                                <td class="py-3">{{ $unreadAlertCounts[$site->id] ?? 0 }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-gray-500">
                                    No sites yet. Create a site first, then add gateways, scans, APs, and chains.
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
