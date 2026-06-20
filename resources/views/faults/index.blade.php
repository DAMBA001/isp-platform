<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Faults
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Recent chain fault detections across your account.
                </p>
            </div>

            <a href="{{ route('chains.index') }}"
               class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                View Chains
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border border-gray-100">
                <div class="p-6">
                    @if ($faultDetections->count() === 0)
                        <div class="text-center py-10 border border-dashed border-gray-300 rounded-lg bg-gray-50">
                            <p class="text-xs font-semibold uppercase tracking-wide text-indigo-700">Fault Check</p>
                            <h3 class="font-semibold text-gray-900">No fault detections yet</h3>
                            <p class="text-gray-500 mt-2">
                                Build a chain, add confirmed APs, then run Fault Check from the chain page to analyze the likely break point.
                            </p>

                            <a href="{{ route('chains.index') }}"
                               class="inline-block mt-4 px-4 py-2 bg-indigo-600 text-white rounded-md text-sm font-semibold hover:bg-indigo-700">
                                Open Chains
                            </a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                                <tr class="border-b">
                                    <th class="text-left py-3">Site</th>
                                    <th class="text-left py-3">Chain</th>
                                    <th class="text-left py-3">Severity / Status</th>
                                    <th class="text-left py-3">First Missing AP</th>
                                    <th class="text-left py-3">Affected APs</th>
                                    <th class="text-left py-3">Created</th>
                                    <th class="text-right py-3">Action</th>
                                </tr>
                                </thead>

                                <tbody>
                                @foreach ($faultDetections as $faultDetection)
                                    <tr class="border-b">
                                        <td class="py-3">{{ $faultDetection->site?->name ?? 'N/A' }}</td>

                                        <td class="py-3 font-semibold">{{ $faultDetection->chain?->name ?? 'N/A' }}</td>

                                        <td class="py-3">
                                            <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs">
                                                {{ ucfirst($faultDetection->severity) }} / {{ ucfirst($faultDetection->status) }}
                                            </span>
                                        </td>

                                        <td class="py-3">{{ $faultDetection->firstMissingAp?->name ?? 'None' }}</td>

                                        <td class="py-3">{{ $faultDetection->affectedApCount() }}</td>

                                        <td class="py-3">{{ $faultDetection->created_at->diffForHumans() }}</td>

                                        <td class="py-3 text-right">
                                            @if ($faultDetection->chain)
                                                <a href="{{ route('chains.show', $faultDetection->chain) }}"
                                                   class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                                    View Chain
                                                </a>
                                            @endif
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
