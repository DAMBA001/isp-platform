<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $site->name }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $site->location ?? 'No location set' }}
                </p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('sites.index') }}"
                   class="px-4 py-2 bg-gray-100 text-gray-800 border border-gray-300 rounded-md text-sm font-semibold hover:bg-gray-200">
                    Back to Sites
                </a>

                <a href="{{ route('mikrotik-devices.create', $site) }}"
                   class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                    Add MikroTik
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded-md">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-sm text-gray-500">MikroTiks</p>
                    <p class="text-3xl font-bold">{{ $site->mikrotikDevices->count() }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-sm text-gray-500">Confirmed APs</p>
                    <p class="text-3xl font-bold">{{ $site->accessPoints->count() }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-sm text-gray-500">Chains</p>
                    <p class="text-3xl font-bold">{{ $site->chains->count() }}</p>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900">MikroTik Gateways</h3>
                            <p class="text-sm text-gray-500">
                                Add the MikroTik gateway used by this site.
                            </p>
                        </div>

                        <a href="{{ route('mikrotik-devices.create', $site) }}"
                           class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                            Add MikroTik
                        </a>
                    </div>

                    @if ($site->mikrotikDevices->count() === 0)
                        <div class="text-center py-10 border border-dashed border-gray-300 rounded-lg">
                            <h4 class="font-semibold text-gray-900">No MikroTik added yet</h4>
                            <p class="text-gray-500 mt-2">
                                Add your main MikroTik gateway before running scans.
                            </p>

                            <a href="{{ route('mikrotik-devices.create', $site) }}"
                               class="inline-block mt-4 px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                                Add First MikroTik
                            </a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                <tr class="border-b">
                                    <th class="text-left py-3">Name</th>
                                    <th class="text-left py-3">Host</th>
                                    <th class="text-left py-3">Connection</th>
                                    <th class="text-left py-3">Status</th>
                                    <th class="text-left py-3">Last Scan</th>
                                    <th class="text-right py-3">Action</th>
                                </tr>
                                </thead>

                                <tbody>
                                @foreach ($site->mikrotikDevices as $device)
                                    <tr class="border-b">
                                        <td class="py-3 font-semibold">{{ $device->name }}</td>

                                        <td class="py-3">
                                            {{ $device->host }}:{{ $device->ssh_port }}
                                        </td>

                                        <td class="py-3">
                                            {{ strtoupper($device->connection_type) }}
                                        </td>

                                        <td class="py-3">
                                            @if ($device->status === 'online')
                                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">
                                                    Online
                                                </span>
                                            @elseif ($device->status === 'offline')
                                                <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">
                                                    Offline
                                                </span>
                                            @else
                                                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">
                                                    {{ ucfirst($device->status) }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="py-3">
                                            {{ $device->last_scan_at ? $device->last_scan_at->diffForHumans() : 'Never' }}
                                        </td>

                                        <td class="py-3 text-right">
                                            <div class="flex justify-end gap-2">
                                                <form method="POST" action="{{ route('mikrotik-devices.test', [$site, $device]) }}">
                                                    @csrf

                                                    <button type="submit"
                                                            class="px-3 py-2 bg-gray-900 text-white rounded-md text-xs font-semibold hover:bg-black">
                                                        Test Connection
                                                    </button>
                                                </form>

                                                <form method="POST" action="{{ route('mikrotik-devices.free-scan', [$site, $device]) }}">
                                                    @csrf

                                                    <button type="submit"
                                                            class="px-3 py-2 bg-indigo-600 text-white rounded-md text-xs font-semibold hover:bg-indigo-700">
                                                        Run Free Scan
                                                    </button>
                                                </form>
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