<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="macho-section-title text-cyan-300">Guided setup</p>
                <h2 class="macho-page-title mt-1">Build your first monitored network</h2>
                <p class="mt-2 max-w-2xl text-sm">Follow the field-safe path from a new account to AP visibility and fault checks. MACHO APP remains read-only on MikroTik.</p>
            </div>
            <a href="{{ route('dashboard') }}" class="macho-dark-action">Back to dashboard</a>
        </div>
    </x-slot>

    @php
        $guidance = [
            'site_created' => ['icon' => 'sites', 'title' => 'What is a site?', 'text' => 'A site is one physical location you want to monitor, such as a tower, estate, or branch.'],
            'mikrotik_added' => ['icon' => 'router', 'title' => 'Connect the gateway, not every AP', 'text' => 'Add the MikroTik gateway for this site. Use a dedicated read-only account; MACHO APP does not configure routers.'],
            'connection_tested' => ['icon' => 'health', 'title' => 'Test connection first', 'text' => 'Confirm that the app server can safely reach the gateway before asking it to discover devices.'],
            'scan_completed' => ['icon' => 'scan', 'title' => 'Scan for AP candidates', 'text' => 'Mock mode is safe for demos. Real mode is read-only and should begin with one verified gateway.'],
            'ap_confirmed' => ['icon' => 'wifi', 'title' => 'Review before confirming', 'text' => 'Match MAC, management IP, and physical location. Confidence is a candidate signal, not topology proof.'],
            'chain_created' => ['icon' => 'network', 'title' => 'Enter physical AP order', 'text' => 'Build from the gateway-nearest AP to each downstream hop. Scan order never proves the physical chain.'],
            'fault_check_run' => ['icon' => 'fault', 'title' => 'Run a fault check', 'text' => 'Fault Check compares the ordered chain with a successful scan to identify a likely break point.'],
        ];
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto space-y-6 sm:px-6 lg:px-8">
            <section class="macho-card-dark macho-purple-wash overflow-hidden">
                <div class="relative grid gap-6 p-6 sm:grid-cols-[1fr_auto] sm:items-center sm:p-8">
                    <div>
                        <p class="text-xs font-black uppercase tracking-[.18em] text-cyan-300">Account setup</p>
                        <h3 class="mt-2 text-2xl font-black">{{ $setupProgress['is_complete'] ? 'Network is set up' : ($setupProgress['next_action']['label'] ?? 'Start your setup') }}</h3>
                        <p class="mt-2 max-w-xl text-sm leading-6 text-slate-300">{{ $setupProgress['is_complete'] ? 'Keep the network healthy with scans, fault checks, reports, and readiness checks.' : 'Each milestone links to the existing safe workflow; nothing runs automatically from this guide.' }}</p>
                    </div>
                    <div class="flex items-center gap-4 rounded-2xl border border-white/10 bg-white/5 p-4"><x-ui.progress-ring :value="$setupProgress['percentage']" class="bg-white/10" /><div><p class="text-2xl font-black">{{ $setupProgress['percentage'] }}%</p><p class="text-xs text-cyan-200">{{ $setupProgress['completed'] }}/{{ $setupProgress['total'] }} milestones</p></div></div>
                </div>
            </section>

            <div class="macho-alert macho-alert-warning">
                <div class="flex gap-3"><x-ui.icon name="shield" class="h-5 w-5 shrink-0" /><p><span class="font-black">Scanner mode: {{ strtoupper($scannerMode) }}.</span> {{ $scannerMode === 'real' ? 'Validate results in the field with a dedicated read-only user; never treat a candidate as confirmed topology.' : 'Use mock mode to learn the workflow without contacting hardware.' }} <a href="{{ route('scanner-readiness.index') }}" class="ml-1 font-black underline">Open scanner readiness</a>.</p></div>
            </div>

            <section class="grid gap-4 lg:grid-cols-2">
                @foreach ($setupProgress['steps'] as $step)
                    @php($guide = $guidance[$step['key']])
                    <article class="macho-card relative overflow-hidden p-6 {{ $step['completed'] ? 'border-emerald-200' : 'macho-purple-edge' }}">
                        <div class="flex items-start gap-4">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl {{ $step['completed'] ? 'bg-emerald-50 text-emerald-700' : 'macho-purple-icon' }}"><x-ui.icon :name="$guide['icon']" class="h-5 w-5" /></span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center justify-between gap-2"><p class="macho-section-title">Step {{ $loop->iteration }}</p><x-ui.status-badge :status="$step['completed'] ? 'completed' : 'pending'" /></div>
                                <h3 class="mt-1 text-lg font-black text-slate-950">{{ $step['label'] }}</h3>
                                <p class="mt-2 text-sm font-bold text-slate-700">{{ $guide['title'] }}</p>
                                <p class="mt-1 text-sm leading-6 text-slate-500">{{ $guide['text'] }}</p>
                                <div class="mt-4 flex flex-wrap gap-2"><a href="{{ $step['url'] }}" class="{{ $step['completed'] ? 'macho-secondary-action' : 'macho-primary-action' }}">{{ $step['completed'] ? 'Review step' : $step['action'] }}</a>
                                    @if ($step['key'] === 'scan_completed')<a href="{{ route('scanner-readiness.index') }}" class="macho-secondary-action">Readiness</a>@endif
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>
        </div>
    </div>
</x-app-layout>
