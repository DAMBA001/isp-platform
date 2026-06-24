<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="macho-section-title text-cyan-300">Chain builder</p>
                <h2 class="mt-1 text-2xl font-black tracking-tight leading-tight">
                    Create Chain
                </h2>
                <p class="mt-2 text-sm">
                    Define the physical AP path from the MikroTik gateway outward.
                </p>
            </div>

            <a href="{{ route('chains.index') }}"
               class="macho-secondary-action border-white/20 bg-white/10 text-white hover:bg-white/15">
                Back to Chains
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="macho-card">
                <div class="p-6">
                    <div class="macho-alert macho-alert-warning mb-6">
                        <h3 class="font-black text-amber-950">Physical order matters</h3>
                        <p class="mt-2 text-sm text-amber-900">Create the chain for the real installation, not the order devices appear in a scan. Add the AP nearest the MikroTik as position 1, then add each downstream AP in the order signal, cable, or wireless backhaul actually travels.</p>
                    </div>
                    <form method="POST" action="{{ route('chains.store') }}">
                        @csrf

                        <div>
                            <x-input-label for="name" value="Chain Name" />
                            <x-text-input id="name"
                                          name="name"
                                          type="text"
                                          class="mt-1 block w-full"
                                          value="{{ old('name') }}"
                                          placeholder="Example: Chain A - Main Road"
                                          required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="site_id" value="Site" />
                            <select id="site_id"
                                    name="site_id"
                                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                    required>
                                <option value="">Select site</option>
                                @foreach ($sites as $site)
                                    <option value="{{ $site->id }}" @selected((int) old('site_id', request('site')) === $site->id)>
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
                                <option value="">Select MikroTik</option>
                                @foreach ($mikrotikDevices as $device)
                                    <option value="{{ $device->id }}" @selected((int) old('mikrotik_device_id') === $device->id)>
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
                                    <option value="{{ $status }}" @selected(old('status', 'active') === $status)>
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
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                      placeholder="Example: Starts from the market tower and follows Main Road">{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                            <a href="{{ route('chains.index') }}"
                               class="macho-inline-link text-sm">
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
