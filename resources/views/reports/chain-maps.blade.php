<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Chain Map Report</h2>
                <p class="text-sm text-gray-500 mt-1">Visual gateway-to-AP chain maps.</p>
            </div>
            <a href="{{ route('reports.index') }}" class="px-4 py-2 bg-gray-100 text-gray-800 border border-gray-300 rounded-md text-sm font-semibold hover:bg-gray-200">Reports</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if ($chains->count() === 0)
                <div class="bg-white shadow-sm sm:rounded-lg p-10 text-center text-gray-500 border border-dashed border-gray-300">
                    <p class="text-xs font-semibold uppercase tracking-wide text-indigo-700">Chain Map Report</p>
                    <h3 class="mt-2 font-semibold text-gray-900">No chains yet</h3>
                    <p class="mt-2">Confirm APs from a scan result, then build chains to see visual gateway-to-AP maps here.</p>
                </div>
            @else
                <div class="space-y-5">
                    @foreach ($chains as $chain)
                        <div class="bg-white shadow-sm sm:rounded-lg p-6 border border-gray-100">
                            <div class="flex items-start justify-between gap-4 mb-4">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">{{ $chain->name }}</h3>
                                    <p class="text-sm text-gray-500">
                                        {{ $chain->site?->name ?? 'N/A' }} | Source: {{ $chain->mikrotikDevice?->name ?? 'N/A' }}
                                    </p>
                                </div>

                                <a href="{{ route('chains.show', $chain) }}" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold">Open chain</a>
                            </div>

                            @include('chains.partials.map', [
                                'chain' => $chain,
                                'latestFaultDetection' => $chain->latestFaultDetection,
                                'compact' => true,
                            ])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
