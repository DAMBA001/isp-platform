<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Sites
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Manage your ISP locations and MikroTik gateways.
                </p>
            </div>

            <a href="{{ route('sites.create') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                Add Site
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if ($sites->count() === 0)
                        <div class="text-center py-12">
                            <h3 class="text-lg font-semibold text-gray-900">No sites yet</h3>
                            <p class="text-gray-500 mt-2">
                                Create your first site before adding a MikroTik.
                            </p>

                            <a href="{{ route('sites.create') }}"
                               class="inline-block mt-4 px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                                Create First Site
                            </a>
                        </div>
                    @else
                        <div class="mb-4 flex justify-between items-center">
                            <h3 class="font-bold text-gray-900">Your Sites</h3>

                            <a href="{{ route('sites.create') }}"
                               class="px-3 py-2 bg-indigo-600 text-white rounded-md text-xs font-semibold hover:bg-indigo-700">
                                Add Another Site
                            </a>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                <tr class="border-b">
                                    <th class="text-left py-3">Site Name</th>
                                    <th class="text-left py-3">Location</th>
                                    <th class="text-left py-3">Status</th>
                                    <th class="text-right py-3">Actions</th>
                                </tr>
                                </thead>

                                <tbody>
                                @foreach ($sites as $site)
                                    <tr class="border-b">
                                        <td class="py-3 font-semibold">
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

                                                <a href="{{ route('mikrotik-devices.create', $site) }}"
                                                   class="text-green-700 hover:text-green-900 font-semibold">
                                                    Add MikroTik
                                                </a>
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