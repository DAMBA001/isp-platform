<x-app-layout>
    @php
        $canRunOperationalActions = app(\App\Services\RolePermissionService::class)
            ->canRunOperationalActions(auth()->user());
    @endphp

    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Chains
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Ordered AP paths{{ $site ? ' for ' . $site->name : '' }} from MikroTik gateway outward.
                </p>
            </div>

            <div class="flex gap-2">
                @if ($site)
                    <a href="{{ route('sites.show', $site) }}"
                       class="px-4 py-2 bg-gray-100 text-gray-800 border border-gray-300 rounded-md text-sm font-semibold hover:bg-gray-200">
                        Back to Site
                    </a>
                @endif

                @if ($canRunOperationalActions)
                    <a href="{{ route('chains.create', $site ? ['site' => $site->id] : []) }}"
                       class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                        Create Chain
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

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border border-gray-100">
                <div class="p-6">
                    @if ($chains->count() === 0)
                        <div class="text-center py-10 border border-dashed border-gray-300 rounded-lg bg-gray-50">
                            <p class="text-xs font-semibold uppercase tracking-wide text-indigo-700">Chain Builder</p>
                            <h3 class="font-semibold text-gray-900">No chains yet</h3>
                            <p class="text-gray-500 mt-2">
                                Confirm APs from a scan result, then create a chain in upstream/downstream order for Fault Check.
                            </p>

                            @if ($canRunOperationalActions)
                                <a href="{{ route('chains.create') }}"
                                   class="inline-block mt-4 px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                                    Create First Chain
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                                <tr class="border-b">
                                    <th class="text-left py-3">Chain</th>
                                    <th class="text-left py-3">Site</th>
                                    <th class="text-left py-3">Source MikroTik</th>
                                    <th class="text-left py-3">APs</th>
                                    <th class="text-left py-3">Status</th>
                                    <th class="text-right py-3">Actions</th>
                                </tr>
                                </thead>

                                <tbody>
                                @foreach ($chains as $chain)
                                    <tr class="border-b">
                                        <td class="py-3 font-semibold">{{ $chain->name }}</td>

                                        <td class="py-3">
                                            <a href="{{ route('sites.show', $chain->site) }}"
                                               class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                                {{ $chain->site?->name ?? 'N/A' }}
                                            </a>
                                        </td>

                                        <td class="py-3">{{ $chain->mikrotikDevice?->name ?? 'N/A' }}</td>

                                        <td class="py-3">{{ $chain->nodes_count }}</td>

                                        <td class="py-3">
                                            <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs">
                                                {{ ucfirst($chain->status) }}
                                            </span>
                                        </td>

                                        <td class="py-3 text-right">
                                            <div class="flex justify-end gap-3">
                                                <a href="{{ route('chains.show', $chain) }}"
                                                   class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                                    View
                                                </a>

                                                @if ($canRunOperationalActions)
                                                    <a href="{{ route('chains.edit', $chain) }}"
                                                       class="text-gray-700 hover:text-gray-900 font-semibold">
                                                        Edit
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

        </div>
    </div>
</x-app-layout>
