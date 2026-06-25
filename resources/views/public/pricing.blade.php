<x-public-layout title="MACHO APP | Pricing">
    @php
        $plans = [
            [
                'name' => 'Starter',
                'headline' => 'First monitored site',
                'for' => 'For a single community WiFi operator or first field trial.',
                'limits' => ['1 site', '1 MikroTik gateway', '20 confirmed APs'],
                'features' => ['Manual/read-only scans', 'AP candidates and chain maps', 'Guided setup'],
                'monitoring' => 'Continuous monitoring not included',
                'reports' => 'Reports and alerts are upgrade features',
                'cta' => 'Get started',
                'url' => route('register'),
            ],
            [
                'name' => 'Growth ISP',
                'headline' => 'Expanding operations',
                'for' => 'For growing ISPs with multiple sites and routine field work.',
                'limits' => ['3 sites', '3 MikroTik gateways', '50 confirmed APs'],
                'features' => ['Continuous monitoring', 'Alerts included', 'Upgrade path to full reports'],
                'monitoring' => 'Continuous monitoring included',
                'reports' => 'Reports available on Pro ISP',
                'cta' => 'Coming soon',
                'url' => route('about'),
            ],
            [
                'name' => 'Pro ISP',
                'headline' => 'Multi-site visibility',
                'for' => 'For established operators that need reports and larger AP inventory.',
                'limits' => ['10 sites', '5 MikroTik gateways', '200 confirmed APs'],
                'features' => ['Continuous monitoring', 'Alerts included', 'Reports included'],
                'monitoring' => 'Continuous monitoring included',
                'reports' => 'Reports included',
                'cta' => 'Contact sales',
                'url' => route('about'),
            ],
        ];
    @endphp

    <main class="mx-auto max-w-6xl px-5 py-16 sm:px-8 sm:py-24">
        <div class="text-center">
            <p class="macho-section-title text-cyan-300">Pricing preview</p>
            <h1 class="mt-2 text-4xl font-black text-white sm:text-5xl">Start with clarity, grow with the network</h1>
            <p class="mx-auto mt-4 max-w-2xl text-slate-300">These plan cards are product positioning only. Payment integration is coming later, and no live payment processing is connected on this public site.</p>
        </div>

        <div class="mt-10 grid gap-4 md:grid-cols-3">
            @foreach ($plans as $plan)
                <section class="rounded-2xl border border-white/10 bg-white/5 p-7 {{ $plan['name'] === 'Growth ISP' ? 'ring-1 ring-violet-400/50' : '' }}">
                    <p class="text-xs font-black uppercase tracking-[.18em] text-cyan-300">{{ $plan['name'] }}</p>
                    <h2 class="mt-3 text-2xl font-black text-white">{{ $plan['headline'] }}</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-300">{{ $plan['for'] }}</p>

                    <ul class="mt-5 space-y-3 text-sm text-slate-300">
                        @foreach ($plan['limits'] as $limit)
                            <li>• {{ $limit }}</li>
                        @endforeach
                        @foreach ($plan['features'] as $feature)
                            <li>• {{ $feature }}</li>
                        @endforeach
                    </ul>

                    <div class="mt-5 rounded-xl border border-cyan-300/20 bg-cyan-400/10 p-4 text-xs leading-5 text-cyan-100">
                        {{ $plan['monitoring'] }} · {{ $plan['reports'] }}
                    </div>

                    <a href="{{ $plan['url'] }}" class="{{ $plan['name'] === 'Growth ISP' ? 'macho-primary-action' : 'macho-dark-action' }} mt-7 w-full">{{ $plan['cta'] }}</a>
                </section>
            @endforeach
        </div>
    </main>
</x-public-layout>
