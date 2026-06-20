<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Fault Report</h2>
                <p class="text-sm text-gray-500 mt-1">Fault detections and suggested field actions.</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('reports.faults.csv') }}" class="px-4 py-2 bg-gray-900 text-white rounded-md text-sm font-semibold hover:bg-black">Export CSV</a>
                <a href="{{ route('reports.index') }}" class="px-4 py-2 bg-gray-100 text-gray-800 border border-gray-300 rounded-md text-sm font-semibold hover:bg-gray-200">Reports</a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden border border-gray-100">
                <div class="p-6 overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                        <tr class="border-b">
                            <th class="text-left py-3">Site</th>
                            <th class="text-left py-3">Chain</th>
                            <th class="text-left py-3">Severity</th>
                            <th class="text-left py-3">Status</th>
                            <th class="text-left py-3">Last working AP</th>
                            <th class="text-left py-3">First missing AP</th>
                            <th class="text-left py-3">Affected APs</th>
                            <th class="text-left py-3">Suggested action</th>
                            <th class="text-left py-3">Created</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($faultDetections as $faultDetection)
                            <tr class="border-b">
                                <td class="py-3">{{ $faultDetection->site?->name ?? 'N/A' }}</td>
                                <td class="py-3 font-semibold">{{ $faultDetection->chain?->name ?? 'N/A' }}</td>
                                <td class="py-3">{{ ucfirst($faultDetection->severity) }}</td>
                                <td class="py-3">{{ ucfirst($faultDetection->status) }}</td>
                                <td class="py-3">{{ $faultDetection->lastWorkingAp?->name ?? 'None' }}</td>
                                <td class="py-3">{{ $faultDetection->firstMissingAp?->name ?? 'None' }}</td>
                                <td class="py-3">{{ $faultDetection->affectedApCount() }}</td>
                                <td class="py-3">{{ $faultDetection->suggested_action ?? 'N/A' }}</td>
                                <td class="py-3">{{ $faultDetection->created_at?->format('Y-m-d H:i') ?? 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="py-10 text-center text-gray-500">
                                    No fault detections yet. Build an AP chain and run Fault Check after a successful scan.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
