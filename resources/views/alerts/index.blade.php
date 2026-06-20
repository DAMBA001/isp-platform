<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Alerts
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Internal operational alerts for urgent MACHO APP issues.
                </p>
            </div>

            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('alerts.read-all') }}">
                    @csrf

                    <button type="submit"
                            class="px-4 py-2 bg-gray-900 text-white rounded-md text-sm font-semibold hover:bg-black">
                        Mark all read
                    </button>
                </form>
            @endif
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
                    <p class="text-sm text-gray-500">Unread Alerts</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $unreadCount }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-sm text-gray-500">Critical</p>
                    <p class="text-3xl font-bold text-red-700">{{ $alerts->where('severity', 'critical')->count() }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-sm text-gray-500">Warnings</p>
                    <p class="text-3xl font-bold text-yellow-700">{{ $alerts->where('severity', 'warning')->count() }}</p>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border border-gray-100">
                <div class="p-6">
                    @if ($alerts->count() === 0)
                        <div class="text-center py-10 border border-dashed border-gray-300 rounded-lg bg-gray-50">
                            <p class="text-xs font-semibold uppercase tracking-wide text-green-700">All clear</p>
                            <h3 class="font-semibold text-gray-900">No alerts yet</h3>
                            <p class="text-gray-500 mt-2">
                                Important fault, scan, and gateway issues will appear here when MACHO APP needs attention.
                            </p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                                <tr class="border-b">
                                    <th class="text-left py-3">Status</th>
                                    <th class="text-left py-3">Severity</th>
                                    <th class="text-left py-3">Title</th>
                                    <th class="text-left py-3">Message</th>
                                    <th class="text-left py-3">Site</th>
                                    <th class="text-left py-3">MikroTik</th>
                                    <th class="text-left py-3">Related</th>
                                    <th class="text-left py-3">Created</th>
                                    <th class="text-right py-3">Action</th>
                                </tr>
                                </thead>

                                <tbody>
                                @foreach ($alerts as $alert)
                                    <tr class="border-b {{ $alert->read_at ? '' : 'bg-indigo-50/40' }}">
                                        <td class="py-3">
                                            @if ($alert->read_at)
                                                <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs font-semibold">Read</span>
                                            @else
                                                <span class="px-2 py-1 bg-indigo-100 text-indigo-800 rounded text-xs font-semibold">Unread</span>
                                            @endif
                                        </td>

                                        <td class="py-3">
                                            @if ($alert->severity === 'critical')
                                                <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs font-semibold">Critical</span>
                                            @elseif ($alert->severity === 'warning')
                                                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs font-semibold">Warning</span>
                                            @else
                                                <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs font-semibold">{{ ucfirst($alert->severity) }}</span>
                                            @endif
                                        </td>

                                        <td class="py-3 font-semibold">{{ $alert->title }}</td>
                                        <td class="py-3">{{ $alert->message }}</td>
                                        <td class="py-3">{{ $alert->site?->name ?? 'N/A' }}</td>
                                        <td class="py-3">{{ $alert->mikrotikDevice?->name ?? 'N/A' }}</td>
                                        <td class="py-3">{{ $alert->related_type ? $alert->related_type . ' #' . $alert->related_id : 'N/A' }}</td>
                                        <td class="py-3">{{ $alert->created_at->diffForHumans() }}</td>
                                        <td class="py-3 text-right">
                                            <div class="flex justify-end gap-3">
                                                @if ($alert->related_type === 'FaultDetection' && $alert->related_id)
                                                    <a href="{{ route('faults.index') }}"
                                                       class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                                        View faults
                                                    </a>
                                                @elseif ($alert->related_type === 'ScanResult' && $alert->related_id)
                                                    <a href="{{ route('scan-results.show', $alert->related_id) }}"
                                                       class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                                        View scan
                                                    </a>
                                                @elseif ($alert->site)
                                                    <a href="{{ route('sites.show', $alert->site) }}"
                                                       class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                                        View site
                                                    </a>
                                                @endif

                                                @if (! $alert->read_at)
                                                    <form method="POST" action="{{ route('alerts.read', $alert) }}">
                                                        @csrf

                                                        <button type="submit"
                                                                class="text-gray-700 hover:text-gray-900 font-semibold">
                                                            Mark read
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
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
