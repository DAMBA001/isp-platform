<x-app-layout>
    @php
        $canManageOperationalData = app(\App\Services\RolePermissionService::class)
            ->canManageOperationalData(auth()->user());
    @endphp

    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Sites
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Manage ISP locations, MikroTik gateways, scans, and AP chains.
                </p>
            </div>

            @if ($canManageOperationalData)
                <a href="{{ route('sites.create') }}"
                   class="inline-flex items-center justify-center px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                    Add Site
                </a>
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

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if ($sites->count() === 0)
                        <div class="text-center py-12 border border-dashed border-gray-300 rounded-lg bg-gray-50">
                            <p class="text-xs font-semibold uppercase tracking-wide text-indigo-700">First setup step</p>
                            <h3 class="text-lg font-semibold text-gray-900">No sites yet</h3>
                            <p class="text-gray-500 mt-2">
                                Create your first site, then add a MikroTik gateway and run Scan for APs to detect access points and connected devices.
                            </p>

                            @if ($canManageOperationalData)
                                <a href="{{ route('sites.create') }}"
                                   class="inline-flex items-center justify-center mt-4 px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                                    Create First Site
                                </a>
                            @else
                                <p class="mt-4 text-sm text-gray-500">Ask an owner or admin to create the first site.</p>
                            @endif
                        </div>
                    @else
                        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h3 class="font-bold text-gray-900">Your Sites</h3>
                                <p class="text-sm text-gray-500">Open a site to manage gateways, monitoring, scans, and chains.</p>
                            </div>

                            @if ($canManageOperationalData)
                                <a href="{{ route('sites.create') }}"
                                   class="inline-flex items-center justify-center px-3 py-2 bg-indigo-600 text-white rounded-md text-xs font-semibold hover:bg-indigo-700">
                                    Add Another Site
                                </a>
                            @endif
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                                <tr class="border-b">
                                    <th class="text-left py-3 px-3">Site Name</th>
                                    <th class="text-left py-3">Location</th>
                                    <th class="text-left py-3">Status</th>
                                    <th class="text-right py-3">Actions</th>
                                </tr>
                                </thead>

                                <tbody>
                                @foreach ($sites as $site)
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="py-3 px-3 font-semibold">
                                            {{ $site->name }}
                                        </td>

                                        <td class="py-3">
                                            {{ $site->location ?? '—' }}
                                        </td>

                                        <td class="py-3">
                                            <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs">
                                                {{ ucfirst($site->status) }}
                                            </span>
                                        </td>

                                        <td class="py-3 text-right">
                                            <div class="flex justify-end gap-3">
                                                <a href="{{ route('sites.show', $site) }}"
                                                   class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                                    Open Site
                                                </a>

                                                @if ($canManageOperationalData)
                                                    <a href="{{ route('mikrotik-devices.create', $site) }}"
                                                       class="text-green-700 hover:text-green-900 font-semibold">
                                                        Add MikroTik
                                                    </a>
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

            <div class="mt-6">
                <a href="{{ route('dashboard') }}"
                   class="text-sm text-gray-600 hover:text-gray-900">
                    ← Back to Dashboard
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
