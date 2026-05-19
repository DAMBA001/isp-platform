<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Site
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('sites.store') }}">
                        @csrf

                        <div>
                            <x-input-label for="name" value="Site Name" />
                            <x-text-input id="name"
                                          name="name"
                                          type="text"
                                          class="mt-1 block w-full"
                                          value="{{ old('name') }}"
                                          placeholder="Example: Kiwanga Zone"
                                          required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="location" value="Location" />
                            <x-text-input id="location"
                                          name="location"
                                          type="text"
                                          class="mt-1 block w-full"
                                          value="{{ old('location') }}"
                                          placeholder="Example: Mukono Main Road" />
                            <x-input-error :messages="$errors->get('location')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="description" value="Description" />
                            <textarea id="description"
                                      name="description"
                                      rows="4"
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm"
                                      placeholder="Short notes about this site">{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div class="mt-6 flex items-center justify-between">
                            <a href="{{ route('sites.index') }}"
                               class="text-sm text-gray-600 hover:text-gray-900">
                                Cancel
                            </a>

                            <x-primary-button>
                                Save Site
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>