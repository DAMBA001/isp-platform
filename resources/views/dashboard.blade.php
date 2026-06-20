<x-app-layout>
    @php
        $rolePermissions = app(\App\Services\RolePermissionService::class);
        $canManageOperationalData = $rolePermissions->canManageOperationalData(auth()->user());
        $canRunOperationalActions = $rolePermissions->canRunOperationalActions(auth()->user());
        $canManageBilling = $rolePermissions->canManageBilling(auth()->user());
    @endphp

    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    MACHO APP Dashboard
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Operations command center for MikroTik gateways, AP chains, monitoring, and faults.
                </p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('sites.index') }}"
                   class="px-4 py-2 bg-gray-900 text-white rounded-md text-sm font-semibold hover:bg-black">
                    View Sites
                </a>

                @if ($canManageOperationalData)
                    <a href="{{ route('sites.create') }}"
                       class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                        Add Site
                    </a>
                @endif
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

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-800 rounded-md">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg mb-6 border border-gray-100">
                <div class="p-6">
                    <div class="flex flex-col gap-5 md:flex-row md:items-center md:justify-between">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-indigo-700">Next recommended action</p>
                            <h3 class="mt-1 text-lg font-bold text-gray-900">
                                Welcome{{ auth()->user()->account ? ', ' . auth()->user()->account->company_name : '' }}
                            </h3>
                            <p class="mt-1 text-xs text-gray-500">
                                Signed in as {{ ucfirst(auth()->user()->role ?? 'viewer') }}
                            </p>

                            <p class="mt-3 text-gray-600">
                                {{ $setupProgress['next_action']['label'] ?? 'Start by creating a site, then add your MikroTik gateway under that site.' }}
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            @if ($canManageOperationalData || $canRunOperationalActions)
                                <a href="{{ $setupProgress['next_action']['url'] ?? route('sites.index') }}"
                                   class="inline-flex items-center justify-center px-5 py-3 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                                    {{ $setupProgress['next_action']['action'] ?? 'Open Sites' }}
                                </a>
                            @endif

                            <a href="{{ route('sites.index') }}"
                               class="inline-flex items-center justify-center px-5 py-3 bg-gray-100 text-gray-900 border border-gray-300 rounded-md text-sm font-semibold hover:bg-gray-200">
                                Manage Sites
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            @if ($setupProgress)
                <div class="bg-white shadow-sm sm:rounded-lg mb-6 border border-gray-100">
                    <div class="p-6">
                        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Getting Started</h3>
                                <p class="mt-1 text-sm text-gray-500">
                                    Setup Progress: {{ $setupProgress['completed'] }}/{{ $setupProgress['total'] }} complete
                                </p>
                            </div>

                            <div class="md:text-right">
                                <p class="text-3xl font-bold text-gray-900">{{ $setupProgress['percentage'] }}%</p>
                                <p class="text-xs text-gray-500">account setup</p>
                            </div>
                        </div>

                        <div class="mt-4 h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-indigo-600 rounded-full"
                                 style="width: {{ $setupProgress['percentage'] }}%"></div>
                        </div>

                        <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-3">
                            @foreach ($setupProgress['steps'] as $step)
                                <a href="{{ $step['url'] }}"
                                   class="flex items-center justify-between gap-4 p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                                    <div>
                                        <p class="font-semibold text-gray-900">{{ $step['label'] }}</p>
                                        <p class="mt-1 text-xs text-gray-500">{{ $step['action'] }}</p>
                                    </div>

                                    @if ($step['completed'])
                                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs font-semibold">
                                            Completed
                                        </span>
                                    @else
                                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs font-semibold">
                                            Pending
                                        </span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <div class="mb-3">
                <h3 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Operations Summary</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 lg:grid-cols-8 gap-4 mb-6">
                <a href="{{ route('sites.index') }}"
                   class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition block border border-gray-100">
                    <p class="text-sm text-gray-500">Sites</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $sitesCount }}</p>
                    <p class="mt-2 text-xs text-indigo-600 font-semibold">Open sites →</p>
                </a>

                <a href="{{ route('sites.index') }}"
                   class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition block border border-gray-100">
                    <p class="text-sm text-gray-500">MikroTiks</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $mikrotiksCount }}</p>
                    <p class="mt-2 text-xs text-indigo-600 font-semibold">Manage gateways -></p>
                </a>

                <a href="{{ route('access-points.index') }}"
                   class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition block border border-gray-100">
                    <p class="text-sm text-gray-500">Confirmed APs</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $accessPointsCount }}</p>
                    <p class="mt-2 text-xs text-indigo-600 font-semibold">Open inventory -></p>
                </a>

                <a href="{{ route('chains.index') }}"
                   class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition block border border-gray-100">
                    <p class="text-sm text-gray-500">Chains</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $chainsCount }}</p>
                    <p class="mt-2 text-xs text-indigo-600 font-semibold">Build chains -></p>
                </a>

                <a href="{{ route('faults.index') }}"
                   class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition block border border-gray-100">
                    <p class="text-sm text-gray-500">Open Faults</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $openFaultsCount }}</p>
                    <p class="mt-2 text-xs text-indigo-600 font-semibold">Review faults -></p>
                </a>

                <a href="{{ route('scans.index') }}"
                   class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition block border border-gray-100">
                    <p class="text-sm text-gray-500">Recent Scans</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $recentScansCount }}</p>
                    <p class="mt-2 text-xs text-indigo-600 font-semibold">Last 7 days -></p>
                </a>

                <a href="{{ route('scans.index') }}"
                   class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition block border border-gray-100">
                    <p class="text-sm text-gray-500">Latest Scan</p>
                    <p class="text-lg font-bold text-gray-900">
                        {{ $latestScan?->created_at?->diffForHumans() ?? 'Never' }}
                    </p>
                    <p class="mt-2 text-xs text-indigo-600 font-semibold">View history -></p>
                </a>

                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                    <p class="text-sm text-gray-500">Plan</p>
                    <p class="text-xl font-bold text-gray-900">
                        {{ $planSummary['plan_name'] ?? 'No Plan' }}
                    </p>
                    <div class="mt-3 space-y-1 text-xs text-gray-600">
                        <p>Sites: {{ $planSummary['sites']['used'] ?? $sitesCount }} / {{ $planSummary['sites']['max'] ?? 'Unlimited' }}</p>
                        <p>MikroTiks: {{ $planSummary['mikrotiks']['used'] ?? $mikrotiksCount }} / {{ $planSummary['mikrotiks']['max'] ?? 'Unlimited' }}</p>
                        <p>APs: {{ $planSummary['aps']['used'] ?? $accessPointsCount }} / {{ $planSummary['aps']['max'] ?? 'Unlimited' }}</p>
                    </div>
                    @if ($canManageBilling)
                        <a href="{{ route('billing.index') }}"
                           class="mt-3 inline-block text-xs text-indigo-600 font-semibold hover:text-indigo-800">
                            Open Billing ->
                        </a>
                    @endif
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg mb-6 border border-gray-100">
                <div class="p-6">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Continuous Monitoring</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                Scheduled scans for plans that include continuous monitoring. {{ $monitoringEnabledCount }} MikroTik{{ $monitoringEnabledCount === 1 ? '' : 's' }} enabled.
                            </p>
                        </div>

                        <a href="{{ route('sites.index') }}"
                           class="px-4 py-2 bg-gray-900 text-white rounded-md text-sm font-semibold hover:bg-black">
                            Manage Gateways
                        </a>
                    </div>

                    <div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="border border-gray-200 rounded-lg p-4">
                            <p class="text-sm text-gray-500">Monitoring Enabled</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900">{{ $monitoringEnabledCount }}</p>
                        </div>

                        <div class="border border-gray-200 rounded-lg p-4">
                            <p class="text-sm text-gray-500">Due Scans</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900">{{ $dueMonitoringScansCount }}</p>
                        </div>

                        <div class="border border-gray-200 rounded-lg p-4">
                            <p class="text-sm text-gray-500">Latest Monitoring Scan</p>
                            <p class="mt-2 text-lg font-bold text-gray-900">
                                {{ $latestMonitoringScan?->created_at?->diffForHumans() ?? 'Never' }}
                            </p>
                            <p class="mt-1 text-xs text-gray-500">
                                {{ $latestMonitoringScan ? ucfirst($latestMonitoringScan->scan_status) : 'No scheduled scans yet' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg mb-6 border border-gray-100">
                <div class="p-6">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Network Health</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                Fault Check analyzes AP chains for likely break points.
                            </p>
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('chains.index') }}"
                               class="px-4 py-2 bg-gray-900 text-white rounded-md text-sm font-semibold hover:bg-black">
                                View Chains
                            </a>
                            <a href="{{ route('faults.index') }}"
                               class="px-4 py-2 bg-gray-100 text-gray-800 border border-gray-300 rounded-md text-sm font-semibold hover:bg-gray-200">
                                View Faults
                            </a>
                        </div>
                    </div>

                    <div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="border border-gray-200 rounded-lg p-4">
                            <p class="text-sm text-gray-500">Total Chains</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900">{{ $chainsCount }}</p>
                        </div>

                        <div class="border border-gray-200 rounded-lg p-4">
                            <p class="text-sm text-gray-500">Healthy Chains</p>
                            <p class="mt-2 text-3xl font-bold text-green-700">{{ $healthyChainsCount }}</p>
                        </div>

                        <div class="border border-gray-200 rounded-lg p-4">
                            <p class="text-sm text-gray-500">Chains With Active Faults</p>
                            <p class="mt-2 text-3xl font-bold text-red-700">{{ $chainsWithActiveFaultsCount }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg mb-6 border border-gray-100">
                <div class="p-6">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">Alerts</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                {{ $unreadAlertCount }} unread alert{{ $unreadAlertCount === 1 ? '' : 's' }}
                            </p>
                        </div>

                        <a href="{{ route('alerts.index') }}"
                           class="px-4 py-2 bg-gray-900 text-white rounded-md text-sm font-semibold hover:bg-black">
                            Open Alerts
                        </a>
                    </div>

                    @if ($recentHighAlerts->count() === 0)
                        <div class="mt-4 p-4 bg-gray-50 border border-dashed border-gray-300 rounded-lg text-sm text-gray-600">
                            No recent warning or critical alerts. Urgent scan, gateway, and fault issues will appear here.
                        </div>
                    @else
                        <div class="mt-4 overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                <tr class="border-b">
                                    <th class="text-left py-3">Severity</th>
                                    <th class="text-left py-3">Title</th>
                                    <th class="text-left py-3">Site</th>
                                    <th class="text-left py-3">Created</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach ($recentHighAlerts as $alert)
                                    <tr class="border-b">
                                        <td class="py-3">{{ ucfirst($alert->severity) }}</td>
                                        <td class="py-3 font-semibold">{{ $alert->title }}</td>
                                        <td class="py-3">{{ $alert->site?->name ?? 'N/A' }}</td>
                                        <td class="py-3">{{ $alert->created_at->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            @if ($recentFaults->count() > 0)
                <div class="bg-white shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-900">Recent Faults</h3>

                            <a href="{{ route('faults.index') }}"
                               class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold">
                                View all
                            </a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                <tr class="border-b">
                                    <th class="text-left py-3">Site</th>
                                    <th class="text-left py-3">Chain</th>
                                    <th class="text-left py-3">Result</th>
                                    <th class="text-left py-3">First Missing AP</th>
                                    <th class="text-right py-3">Action</th>
                                </tr>
                                </thead>

                                <tbody>
                                @foreach ($recentFaults as $fault)
                                    <tr class="border-b">
                                        <td class="py-3">{{ $fault->site?->name ?? 'N/A' }}</td>
                                        <td class="py-3 font-semibold">{{ $fault->chain?->name ?? 'N/A' }}</td>
                                        <td class="py-3">{{ ucfirst(str_replace('_', ' ', $fault->fault_type)) }}</td>
                                        <td class="py-3">{{ $fault->firstMissingAp?->name ?? 'None' }}</td>
                                        <td class="py-3 text-right">
                                            @if ($fault->chain)
                                                <a href="{{ route('chains.show', $fault->chain) }}"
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
                    </div>
                </div>
            @endif

            @if ($recentEvents->count() > 0)
                <div class="bg-white shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-900">Recent Activity</h3>

                            <a href="{{ route('activity.index') }}"
                               class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold">
                                View all
                            </a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                <tr class="border-b">
                                    <th class="text-left py-3">Severity</th>
                                    <th class="text-left py-3">Title</th>
                                    <th class="text-left py-3">Site</th>
                                    <th class="text-left py-3">Created</th>
                                </tr>
                                </thead>

                                <tbody>
                                @foreach ($recentEvents as $event)
                                    <tr class="border-b">
                                        <td class="py-3">{{ ucfirst($event->severity) }}</td>
                                        <td class="py-3 font-semibold">{{ $event->title }}</td>
                                        <td class="py-3">{{ $event->site?->name ?? 'N/A' }}</td>
                                        <td class="py-3">{{ $event->created_at->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg border border-gray-100">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900">Quick Actions</h3>
                    <p class="mt-1 text-sm text-gray-500">Jump into the most common operations without changing your current account scope.</p>

                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                        @if ($canManageOperationalData)
                            <a href="{{ route('sites.create') }}"
                               class="block p-5 border border-gray-200 rounded-lg hover:bg-gray-50">
                                <h4 class="font-bold text-gray-900">Create Site</h4>
                                <p class="text-sm text-gray-500 mt-1">
                                    Add a network location like Kiwanga Zone or Main Site.
                                </p>
                            </a>

                            <a href="{{ route('sites.index') }}"
                               class="block p-5 border border-gray-200 rounded-lg hover:bg-gray-50">
                                <h4 class="font-bold text-gray-900">Add MikroTik</h4>
                                <p class="text-sm text-gray-500 mt-1">
                                    Open a site and add a MikroTik gateway.
                                </p>
                            </a>
                        @endif

                        <a href="{{ route('access-points.index') }}"
                           class="block p-5 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <h4 class="font-bold text-gray-900">View AP Inventory</h4>
                            <p class="text-sm text-gray-500 mt-1">
                                Browse confirmed access points from scan results.
                            </p>
                        </a>

                        <a href="{{ route('chains.index') }}"
                           class="block p-5 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <h4 class="font-bold text-gray-900">Build Chains</h4>
                            <p class="text-sm text-gray-500 mt-1">
                                Arrange confirmed APs in upstream/downstream order.
                            </p>
                        </a>

                        <a href="{{ route('faults.index') }}"
                           class="block p-5 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <h4 class="font-bold text-gray-900">View Faults</h4>
                            <p class="text-sm text-gray-500 mt-1">
                                Review open and recent chain fault detections.
                            </p>
                        </a>

                        <a href="{{ route('scans.index') }}"
                           class="block p-5 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <h4 class="font-bold text-gray-900">View Scan History</h4>
                            <p class="text-sm text-gray-500 mt-1">
                                Inspect previous scan results and fault counts.
                            </p>
                        </a>

                        <a href="{{ route('activity.index') }}"
                           class="block p-5 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <h4 class="font-bold text-gray-900">View Activity</h4>
                            <p class="text-sm text-gray-500 mt-1">
                                Review recent account operations and events.
                            </p>
                        </a>

                        @if ($canManageBilling)
                            <a href="{{ route('billing.index') }}"
                               class="block p-5 border border-gray-200 rounded-lg hover:bg-gray-50">
                                <h4 class="font-bold text-gray-900">View Billing</h4>
                                <p class="text-sm text-gray-500 mt-1">
                                    Check plan limits and account usage.
                                </p>
                            </a>
                        @endif

                        <a href="{{ route('reports.index') }}"
                           class="block p-5 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <h4 class="font-bold text-gray-900">Open Reports</h4>
                            <p class="text-sm text-gray-500 mt-1">
                                View operational reports and CSV exports.
                            </p>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
