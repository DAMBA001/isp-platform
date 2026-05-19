<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    MACHO APP Dashboard
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    MikroTik AP chain monitoring and fault-location system.
                </p>
            </div>

            <div class="flex gap-2">
                <a href="{{ route('sites.index') }}"
                   class="px-4 py-2 bg-gray-900 text-white rounded-md text-sm font-semibold hover:bg-black">
                    View Sites
                </a>

                <a href="{{ route('sites.create') }}"
                   class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                    Add Site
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

            <div class="bg-white shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900">
                        Welcome{{ auth()->user()->account ? ', ' . auth()->user()->account->company_name : '' }}
                    </h3>

                    <p class="mt-2 text-gray-600">
                        Start by creating a site, then add your MikroTik gateway under that site.
                    </p>

                    <div class="mt-5 flex flex-wrap gap-3">
                        <a href="{{ route('sites.create') }}"
                           class="px-5 py-3 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                            Create First Site
                        </a>

                        <a href="{{ route('sites.index') }}"
                           class="px-5 py-3 bg-gray-100 text-gray-900 border border-gray-300 rounded-md text-sm font-semibold hover:bg-gray-200">
                            Manage Sites
                        </a>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <a href="{{ route('sites.index') }}"
                   class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition block">
                    <p class="text-sm text-gray-500">Sites</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $sitesCount }}</p>
                    <p class="mt-2 text-xs text-indigo-600 font-semibold">Open sites →</p>
                </a>

                <a href="{{ route('sites.index') }}"
                   class="bg-white p-6 rounded-lg shadow-sm hover:shadow-md transition block">
                    <p class="text-sm text-gray-500">MikroTiks</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $mikrotiksCount }}</p>
                    <p class="mt-2 text-xs text-indigo-600 font-semibold">Add under a site →</p>
                </a>

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-sm text-gray-500">Confirmed APs</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $accessPointsCount }}</p>
                    <p class="mt-2 text-xs text-gray-500">After first scan</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-sm text-gray-500">Plan</p>
                    <p class="text-xl font-bold text-gray-900">
                        {{ auth()->user()->account?->subscriptions()->latest()->first()?->plan?->name ?? 'No Plan' }}
                    </p>
                    <p class="mt-2 text-xs text-gray-500">Trial account</p>
                </div>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900">Quick Actions</h3>

                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                        <a href="{{ route('sites.create') }}"
                           class="block p-5 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <h4 class="font-bold text-gray-900">Create Site</h4>
                            <p class="text-sm text-gray-500 mt-1">
                                Add a network location like Kiwanga Zone or Main Site.
                            </p>
                        </a>

                        <a href="{{ route('sites.index') }}"
                           class="block p-5 border border-gray-200 rounded-lg hover:bg-gray-50">
                            <h4 class="font-bold text-gray-900">Manage Sites</h4>
                            <p class="text-sm text-gray-500 mt-1">
                                Open a site and add MikroTik gateways.
                            </p>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>