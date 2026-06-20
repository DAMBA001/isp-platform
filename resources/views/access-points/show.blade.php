<x-app-layout>
    @php
        $canManageOperationalData = app(\App\Services\RolePermissionService::class)
            ->canManageOperationalData(auth()->user());
    @endphp

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    {{ $accessPoint->name }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $accessPoint->mac_address }}
                </p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('access-points.index', ['site' => $accessPoint->site_id]) }}"
                   class="px-4 py-2 bg-gray-100 text-gray-800 border border-gray-300 rounded-md text-sm font-semibold hover:bg-gray-200">
                    Back to APs
                </a>

                <a href="{{ route('sites.show', $accessPoint->site) }}"
                   class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                    Open Site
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

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-sm text-gray-500">Status</p>
                    <p class="text-2xl font-bold text-gray-900">{{ ucfirst($accessPoint->status) }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-sm text-gray-500">Site</p>
                    <p class="text-lg font-bold text-gray-900">{{ $accessPoint->site?->name ?? 'N/A' }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-sm text-gray-500">MikroTik</p>
                    <p class="text-lg font-bold text-gray-900">{{ $accessPoint->mikrotikDevice?->name ?? 'N/A' }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-sm text-gray-500">Chain</p>
                    <p class="text-lg font-bold text-gray-900">
                        {{ $accessPoint->chainNode?->chain?->name ?? 'Unassigned' }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">AP Details</h3>

                        @if (! $canManageOperationalData)
                            <div class="p-4 bg-gray-50 text-gray-700 rounded-md text-sm">
                                This role can view AP inventory but cannot update AP metadata.
                            </div>
                        @else
                            <form method="POST" action="{{ route('access-points.update', $accessPoint) }}">
                                @csrf
                                @method('PATCH')

                            <div>
                                <x-input-label for="name" value="AP Name" />
                                <x-text-input id="name"
                                              name="name"
                                              type="text"
                                              class="mt-1 block w-full"
                                              value="{{ old('name', $accessPoint->name) }}"
                                              required />
                                <x-input-error :messages="$errors->get('name')" class="mt-2" />
                            </div>

                            <div class="mt-4">
                                <x-input-label for="location" value="Location" />
                                <x-text-input id="location"
                                              name="location"
                                              type="text"
                                              class="mt-1 block w-full"
                                              value="{{ old('location', $accessPoint->location) }}"
                                              placeholder="Example: Market entrance pole" />
                                <x-input-error :messages="$errors->get('location')" class="mt-2" />
                            </div>

                            <div class="mt-4">
                                <x-input-label for="status" value="Status" />
                                <select id="status"
                                        name="status"
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    @foreach (['online', 'missing', 'offline', 'flapping', 'unknown', 'replaced'] as $status)
                                        <option value="{{ $status }}" @selected(old('status', $accessPoint->status) === $status)>
                                            {{ ucfirst($status) }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('status')" class="mt-2" />
                            </div>

                            <div class="mt-4">
                                <x-input-label for="notes" value="Notes" />
                                <textarea id="notes"
                                          name="notes"
                                          rows="5"
                                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                          placeholder="Installation notes, tower/pole details, or customer-facing label">{{ old('notes', $accessPoint->notes) }}</textarea>
                                <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                            </div>

                            <div class="mt-6 flex justify-end">
                                <x-primary-button>
                                    Save AP
                                </x-primary-button>
                            </div>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">Inventory Snapshot</h3>

                        <div class="space-y-4 text-sm">
                            <div>
                                <p class="text-gray-500">MAC Address</p>
                                <p class="font-mono font-semibold">{{ $accessPoint->mac_address }}</p>
                            </div>

                            <div>
                                <p class="text-gray-500">Vendor</p>
                                <p class="font-semibold">{{ $accessPoint->vendor ?? 'Unknown' }}</p>
                            </div>

                            <div>
                                <p class="text-gray-500">First Seen</p>
                                <p class="font-semibold">
                                    {{ $accessPoint->first_seen_at ? $accessPoint->first_seen_at->format('Y-m-d H:i') : 'N/A' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Last Seen</p>
                                <p class="font-semibold">
                                    {{ $accessPoint->last_seen_at ? $accessPoint->last_seen_at->format('Y-m-d H:i') : 'N/A' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Source</p>
                                <p class="font-semibold">
                                    {{ $accessPoint->manually_added ? 'Manual' : 'Confirmed from scan' }}
                                </p>
                            </div>

                            <div>
                                <p class="text-gray-500">Chain Position</p>
                                <p class="font-semibold">
                                    {{ $accessPoint->chainNode ? 'Position ' . $accessPoint->chainNode->position : 'Not assigned' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
