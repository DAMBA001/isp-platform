<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Edit Chain
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $chain->name }}
                </p>
            </div>

            <a href="{{ route('chains.show', $chain) }}"
               class="px-4 py-2 bg-gray-100 text-gray-800 border border-gray-300 rounded-md text-sm font-semibold hover:bg-gray-200">
                Back to Chain
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('chains.update', $chain) }}">
                        @csrf
                        @method('PATCH')

                        <div>
                            <x-input-label for="name" value="Chain Name" />
                            <x-text-input id="name"
                                          name="name"
                                          type="text"
                                          class="mt-1 block w-full"
                                          value="{{ old('name', $chain->name) }}"
                                          required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="site_id" value="Site" />
                            <select id="site_id"
                                    name="site_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                    required>
                                @foreach ($sites as $site)
                                    <option value="{{ $site->id }}" @selected((int) old('site_id', $chain->site_id) === $site->id)>
                                        {{ $site->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('site_id')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="mikrotik_device_id" value="Source MikroTik" />
                            <select id="mikrotik_device_id"
                                    name="mikrotik_device_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                    required>
                                @foreach ($mikrotikDevices as $device)
                                    <option value="{{ $device->id }}" @selected((int) old('mikrotik_device_id', $chain->mikrotik_device_id) === $device->id)>
                                        {{ $device->name }} — {{ $device->site?->name }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('mikrotik_device_id')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="status" value="Status" />
                            <select id="status"
                                    name="status"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                    required>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" @selected(old('status', $chain->status) === $status)>
                                        {{ ucfirst($status) }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('status')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="description" value="Notes / Description" />
                            <textarea id="description"
                                      name="description"
                                      rows="4"
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $chain->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="mt-6 flex items-center justify-between">
                            <a href="{{ route('chains.show', $chain) }}"
                               class="text-sm text-gray-600 hover:text-gray-900">
                                Cancel
                            </a>

                            <x-primary-button>
                                Save Chain
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
