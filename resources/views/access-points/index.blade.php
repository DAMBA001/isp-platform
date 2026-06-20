<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Access Points
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Confirmed AP inventory{{ $site ? ' for ' . $site->name : '' }}.
                </p>
            </div>

            <div class="flex gap-2">
                @if ($site)
                    <a href="{{ route('sites.show', $site) }}"
                       class="px-4 py-2 bg-gray-100 text-gray-800 border border-gray-300 rounded-md text-sm font-semibold hover:bg-gray-200">
                        Back to Site
                    </a>
                @endif

                <a href="{{ route('sites.index') }}"
                   class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                    View Sites
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-sm text-gray-500">Confirmed APs</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $accessPoints->count() }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-sm text-gray-500">Online</p>
                    <p class="text-3xl font-bold text-green-700">{{ $accessPoints->where('status', 'online')->count() }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-sm text-gray-500">Missing / Offline</p>
                    <p class="text-3xl font-bold text-red-700">
                        {{ $accessPoints->whereIn('status', ['missing', 'offline'])->count() }}
                    </p>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border border-gray-100">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Confirmed Access Points</h3>
                            <p class="text-sm text-gray-500">
                                These APs were confirmed from scan results and can later be placed into chains.
                            </p>
                        </div>
                    </div>

                    @if ($accessPoints->count() === 0)
                        <div class="text-center py-10 border border-dashed border-gray-300 rounded-lg bg-gray-50">
                            <p class="text-xs font-semibold uppercase tracking-wide text-indigo-700">AP Inventory</p>
                            <h4 class="font-semibold text-gray-900">No confirmed APs yet</h4>
                            <p class="text-gray-500 mt-2">
                                Run Scan for APs from a site, then open the scan result and confirm likely APs into inventory.
                            </p>

                            <a href="{{ route('sites.index') }}"
                               class="inline-block mt-4 px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                                Open Sites to Scan
                            </a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                                <tr class="border-b">
                                    <th class="text-left py-3">Name</th>
                                    <th class="text-left py-3">MAC Address</th>
                                    <th class="text-left py-3">Site</th>
                                    <th class="text-left py-3">MikroTik</th>
                                    <th class="text-left py-3">Status</th>
                                    <th class="text-left py-3">Last Seen</th>
                                    <th class="text-right py-3">Action</th>
                                </tr>
                                </thead>

                                <tbody>
                                @foreach ($accessPoints as $accessPoint)
                                    <tr class="border-b">
                                        <td class="py-3 font-semibold">{{ $accessPoint->name }}</td>

                                        <td class="py-3 font-mono">{{ $accessPoint->mac_address }}</td>

                                        <td class="py-3">
                                            <a href="{{ route('sites.show', $accessPoint->site) }}"
                                               class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                                {{ $accessPoint->site?->name ?? 'N/A' }}
                                            </a>
                                        </td>

                                        <td class="py-3">{{ $accessPoint->mikrotikDevice?->name ?? 'N/A' }}</td>

                                        <td class="py-3">
                                            @if ($accessPoint->status === 'online')
                                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Online</span>
                                            @elseif (in_array($accessPoint->status, ['missing', 'offline']))
                                                <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">{{ ucfirst($accessPoint->status) }}</span>
                                            @else
                                                <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs">{{ ucfirst($accessPoint->status) }}</span>
                                            @endif
                                        </td>

                                        <td class="py-3">
                                            {{ $accessPoint->last_seen_at ? $accessPoint->last_seen_at->diffForHumans() : 'Never' }}
                                        </td>

                                        <td class="py-3 text-right">
                                            <a href="{{ route('access-points.show', $accessPoint) }}"
                                               class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                                Open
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
