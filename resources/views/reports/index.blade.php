<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="macho-section-title text-cyan-300">Export center</p>
                <h2 class="mt-1 text-2xl font-black tracking-tight leading-tight">Reports Center</h2>
                <p class="mt-2 text-sm">Operational reports and CSV exports for MACHO APP.</p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="macho-secondary-action border-white/20 bg-white/10 text-white hover:bg-white/15">
                Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="macho-panel-muted mb-5 text-sm text-slate-600">
                Reports become more useful after scans, AP confirmations, and fault checks. New to MACHO APP?
                @if (app(\App\Services\RolePermissionService::class)->canManageOperationalData(auth()->user()))
                    <a href="{{ route('setup.index') }}" class="macho-inline-link">Follow guided setup</a> to create your first operational data.
                @else
                    Ask an owner or admin to complete the first setup milestones.
                @endif
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ([
                    ['title' => 'AP Inventory Report', 'text' => 'Confirmed APs, locations, status, and source MikroTik.', 'url' => route('reports.access-points'), 'csv' => route('reports.access-points.csv')],
                    ['title' => 'Scan History Report', 'text' => 'Manual, free, and scheduled scans with device and fault counts.', 'url' => route('reports.scans'), 'csv' => route('reports.scans.csv')],
                    ['title' => 'Fault Report', 'text' => 'Fault detections with severity, status, and suggested action.', 'url' => route('reports.faults'), 'csv' => route('reports.faults.csv')],
                    ['title' => 'Site Health Report', 'text' => 'Site-level counts, latest scans, faults, and unread alerts.', 'url' => route('reports.site-health'), 'csv' => null],
                    ['title' => 'Chain Map Report', 'text' => 'Visual chain maps for gateway-to-AP paths.', 'url' => route('reports.chain-maps'), 'csv' => null],
                ] as $report)
                    <div class="macho-card group relative overflow-hidden p-6 transition hover:-translate-y-1 hover:border-cyan-300 hover:shadow-xl">
                        <div class="absolute right-0 top-0 h-20 w-20 rounded-bl-[3rem] bg-gradient-to-br from-cyan-100 via-blue-100 to-violet-100 opacity-70"></div>
                        <div class="relative flex items-start gap-3"><span class="grid h-10 w-10 place-items-center rounded-xl bg-cyan-50 text-cyan-700"><x-ui.icon name="report" class="h-5 w-5" /></span><h3 class="pt-1 text-lg font-black text-slate-950">{{ $report['title'] }}</h3></div>
                        <p class="mt-2 text-sm text-gray-500">{{ $report['text'] }}</p>

                        <div class="mt-5 flex flex-wrap gap-2">
                            <a href="{{ $report['url'] }}"
                               class="macho-primary-action">
                                Open Report
                            </a>

                            @if ($report['csv'])
                                <a href="{{ $report['csv'] }}"
                                   class="macho-secondary-action">
                                    <x-ui.icon name="report" class="mr-1 h-4 w-4" /> Export CSV
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
