<x-app-layout>
    @php
        $canRunOperationalActions = app(\App\Services\RolePermissionService::class)
            ->canRunOperationalActions(auth()->user());
    @endphp

    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="macho-section-title text-cyan-300">Signal center</p>
                <h2 class="mt-1 text-2xl font-black tracking-tight leading-tight">
                    Alerts
                </h2>
                <p class="mt-2 text-sm">
                    Internal operational alerts for urgent MACHO APP issues.
                </p>
            </div>

            @if ($unreadCount > 0 && $canRunOperationalActions)
                <form method="POST" action="{{ route('alerts.read-all') }}">
                    @csrf

                    <button type="submit"
                            class="macho-primary-action">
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
                <div class="macho-kpi">
                    <p class="text-sm text-gray-500">Unread Alerts</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $unreadCount }}</p>
                </div>

                <div class="macho-kpi">
                    <p class="text-sm text-gray-500">Critical</p>
                    <p class="text-3xl font-bold text-red-700">{{ $alerts->where('severity', 'critical')->count() }}</p>
                </div>

                <div class="macho-kpi">
                    <p class="text-sm text-gray-500">Warnings</p>
                    <p class="text-3xl font-bold text-yellow-700">{{ $alerts->where('severity', 'warning')->count() }}</p>
                </div>
            </div>

            <div class="macho-card overflow-hidden">
                <div class="p-6">
                    @if ($alerts->count() === 0)
                        <x-ui.empty-state
                            title="No alerts yet"
                            message="Important fault, scan, and gateway issues will appear here when MACHO APP needs attention." />
                    @else
                        <div class="macho-table overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="bg-slate-50">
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
                                    <tr class="border-b {{ $alert->read_at ? '' : 'bg-cyan-50/40' }}">
                                        <td class="py-3">
                                            @if ($alert->read_at)
                                                <x-ui.status-badge status="read" />
                                            @else
                                                <span class="macho-badge bg-cyan-100 text-cyan-800">Unread</span>
                                            @endif
                                        </td>

                                        <td class="py-3">
                                            @if ($alert->severity === 'critical')
                                                <x-ui.severity-badge severity="critical" />
                                            @elseif ($alert->severity === 'warning')
                                                <x-ui.severity-badge severity="warning" />
                                            @else
                                                <x-ui.severity-badge :severity="$alert->severity" />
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

                                                @if (! $alert->read_at && $canRunOperationalActions)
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
