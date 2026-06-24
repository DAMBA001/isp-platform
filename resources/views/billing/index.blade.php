<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <p class="macho-section-title text-cyan-300">Plan and usage</p>
                <h2 class="mt-1 text-2xl font-black tracking-tight leading-tight">
                    Billing
                </h2>
                <p class="mt-2 text-sm">
                    Plan limits and account usage for MACHO APP.
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="macho-secondary-action border-white/20 bg-white/10 text-white hover:bg-white/15">
                Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="macho-card-dark macho-purple-wash">
                <div class="p-6">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                        <div>
                            <p class="text-sm text-slate-400">Current plan</p>
                            <h3 class="mt-1 text-3xl font-black text-white">
                                {{ $summary['plan_name'] ?? 'No Plan' }}
                            </h3>
                            <p class="mt-2 text-sm text-slate-300">
                                {{ $account?->company_name ?? 'Your account' }}
                            </p>
                        </div>

                        <button type="button"
                                class="macho-secondary-action border-white/20 bg-white/10 text-white opacity-70 cursor-not-allowed">
                            Upgrade coming soon
                        </button>
                    </div>

                    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <p class="text-sm text-slate-400">Sites</p>
                            <p class="mt-2 text-3xl font-black text-white">
                                {{ $summary['sites']['used'] ?? 0 }} / {{ $summary['sites']['max'] ?? 'Unlimited' }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <p class="text-sm text-slate-400">MikroTiks</p>
                            <p class="mt-2 text-3xl font-black text-white">
                                {{ $summary['mikrotiks']['used'] ?? 0 }} / {{ $summary['mikrotiks']['max'] ?? 'Unlimited' }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-white/10 bg-white/5 p-4">
                            <p class="text-sm text-slate-400">Confirmed APs</p>
                            <p class="mt-2 text-3xl font-black text-white">
                                {{ $summary['aps']['used'] ?? 0 }} / {{ $summary['aps']['max'] ?? 'Unlimited' }}
                            </p>
                        </div>
                    </div>
                    <div class="mt-6 flex items-center gap-4 rounded-xl border border-white/10 bg-white/5 p-4"><x-ui.progress-ring :value="is_numeric($summary['sites']['max'] ?? null) && ($summary['sites']['max'] ?? 0) > 0 ? (($summary['sites']['used'] ?? 0) / $summary['sites']['max']) * 100 : 0" class="bg-white/10" /><div><p class="font-black text-white">Site capacity signal</p><p class="mt-1 text-sm text-slate-300">Usage is tracked live against the active plan limit.</p></div></div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($plans as $plan)
                    <div class="macho-card relative overflow-hidden p-6 {{ ($summary['plan']?->id ?? null) === $plan->id ? 'border-violet-400 ring-4 ring-violet-100 macho-purple-glow' : '' }}">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ $plan->name }}</h3>
                                <p class="mt-1 text-sm text-gray-500">{{ $plan->formattedPrice() }}</p>
                            </div>

                            @if (($summary['plan']?->id ?? null) === $plan->id)
                                <span class="macho-badge bg-cyan-100 text-cyan-800">
                                    Current
                                </span>
                            @endif
                        </div>

                        <dl class="mt-5 space-y-2 text-sm">
                            <div class="flex justify-between gap-3">
                                <dt class="text-gray-500">Sites</dt>
                                <dd class="font-semibold text-gray-900">{{ $plan->max_sites }}</dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="text-gray-500">MikroTiks</dt>
                                <dd class="font-semibold text-gray-900">{{ $plan->max_mikrotiks }}</dd>
                            </div>
                            <div class="flex justify-between gap-3">
                                <dt class="text-gray-500">APs</dt>
                                <dd class="font-semibold text-gray-900">{{ $plan->max_aps }}</dd>
                            </div>
                        </dl>

                        @if (($summary['plan']?->id ?? null) === $plan->id && $plan->max_sites > 0)
                            <div class="mt-5"><p class="text-xs font-bold uppercase tracking-wide text-slate-500">Site capacity used</p><x-ui.progress-bar class="mt-2" :value="(($summary['sites']['used'] ?? 0) / $plan->max_sites) * 100" /></div>
                        @endif

                        <button type="button"
                                class="macho-secondary-action mt-6 w-full cursor-not-allowed opacity-70">
                            Upgrade coming soon
                        </button>
                    </div>
                @endforeach
            </div>

            <div class="macho-card">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900">Feature comparison</h3>

                    <div class="mt-4 overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                            <tr class="border-b">
                                <th class="text-left py-3 pr-6">Feature</th>
                                @foreach ($plans as $plan)
                                    <th class="text-left py-3 pr-6">{{ $plan->name }}</th>
                                @endforeach
                            </tr>
                            </thead>
                            <tbody>
                            <tr class="border-b">
                                <td class="py-3 pr-6 text-gray-500">Site limit</td>
                                @foreach ($plans as $plan)
                                    <td class="py-3 pr-6 font-semibold">{{ $plan->max_sites }}</td>
                                @endforeach
                            </tr>
                            <tr class="border-b">
                                <td class="py-3 pr-6 text-gray-500">MikroTik limit</td>
                                @foreach ($plans as $plan)
                                    <td class="py-3 pr-6 font-semibold">{{ $plan->max_mikrotiks }}</td>
                                @endforeach
                            </tr>
                            <tr class="border-b">
                                <td class="py-3 pr-6 text-gray-500">AP limit</td>
                                @foreach ($plans as $plan)
                                    <td class="py-3 pr-6 font-semibold">{{ $plan->max_aps }}</td>
                                @endforeach
                            </tr>
                            <tr class="border-b">
                                <td class="py-3 pr-6 text-gray-500">Continuous monitoring</td>
                                @foreach ($plans as $plan)
                                    <td class="py-3 pr-6 font-semibold">{{ $plan->supports_continuous_monitoring ? 'Yes' : 'No' }}</td>
                                @endforeach
                            </tr>
                            <tr class="border-b">
                                <td class="py-3 pr-6 text-gray-500">Alerts</td>
                                @foreach ($plans as $plan)
                                    <td class="py-3 pr-6 font-semibold">{{ $plan->supports_alerts ? 'Yes' : 'No' }}</td>
                                @endforeach
                            </tr>
                            <tr>
                                <td class="py-3 pr-6 text-gray-500">Reports</td>
                                @foreach ($plans as $plan)
                                    <td class="py-3 pr-6 font-semibold">{{ $plan->supports_reports ? 'Yes' : 'No' }}</td>
                                @endforeach
                            </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
