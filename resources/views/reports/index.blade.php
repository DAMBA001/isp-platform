<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reports Center</h2>
                <p class="text-sm text-gray-500 mt-1">Operational reports and CSV exports for MACHO APP.</p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="px-4 py-2 bg-gray-100 text-gray-800 border border-gray-300 rounded-md text-sm font-semibold hover:bg-gray-200">
                Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ([
                    ['title' => 'AP Inventory Report', 'text' => 'Confirmed APs, locations, status, and source MikroTik.', 'url' => route('reports.access-points'), 'csv' => route('reports.access-points.csv')],
                    ['title' => 'Scan History Report', 'text' => 'Manual, free, and scheduled scans with device and fault counts.', 'url' => route('reports.scans'), 'csv' => route('reports.scans.csv')],
                    ['title' => 'Fault Report', 'text' => 'Fault detections with severity, status, and suggested action.', 'url' => route('reports.faults'), 'csv' => route('reports.faults.csv')],
                    ['title' => 'Site Health Report', 'text' => 'Site-level counts, latest scans, faults, and unread alerts.', 'url' => route('reports.site-health'), 'csv' => null],
                    ['title' => 'Chain Map Report', 'text' => 'Visual chain maps for gateway-to-AP paths.', 'url' => route('reports.chain-maps'), 'csv' => null],
                ] as $report)
                    <div class="bg-white shadow-sm rounded-lg border border-gray-200 p-6">
                        <h3 class="text-lg font-bold text-gray-900">{{ $report['title'] }}</h3>
                        <p class="mt-2 text-sm text-gray-500">{{ $report['text'] }}</p>

                        <div class="mt-5 flex flex-wrap gap-2">
                            <a href="{{ $report['url'] }}"
                               class="px-4 py-2 bg-gray-900 text-white rounded-md text-sm font-semibold hover:bg-black">
                                Open Report
                            </a>

                            @if ($report['csv'])
                                <a href="{{ $report['csv'] }}"
                                   class="px-4 py-2 bg-gray-100 text-gray-800 border border-gray-300 rounded-md text-sm font-semibold hover:bg-gray-200">
                                    Export CSV
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
