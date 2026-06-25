<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="macho-section-title text-cyan-300">Notification readiness</p>
                <h2 class="macho-page-title mt-1">Notification Settings</h2>
                <p class="mt-2 max-w-2xl text-sm">
                    In-app alerts are active today. Email, WhatsApp, SMS, and push notifications are planned placeholders only; no external provider is connected yet.
                </p>
            </div>

            <a href="{{ route('alerts.index') }}" class="macho-dark-action">Open alerts</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto space-y-6">
            <section class="macho-card-dark macho-purple-wash">
                <div class="p-6 sm:p-8">
                    <div class="grid gap-6 lg:grid-cols-[.9fr_1.1fr] lg:items-center">
                        <div>
                            <p class="text-[11px] font-black uppercase tracking-[.2em] text-cyan-300">Current status</p>
                            <h3 class="mt-2 text-3xl font-black text-white">Alerts stay inside MACHO APP for now</h3>
                            <p class="mt-3 text-sm leading-6 text-slate-300">
                                The active notification channel is the in-app alert center. Operators can review info, warning, and critical events, then mark alerts read where their role allows it.
                            </p>
                        </div>

                        <div class="rounded-2xl border border-cyan-300/20 bg-cyan-400/10 p-5">
                            <p class="font-black text-cyan-100">External notifications are not connected yet</p>
                            <p class="mt-2 text-sm leading-6 text-slate-200">
                                This page does not send messages, save phone numbers, contact providers, or require SMS/WhatsApp/email secrets. It is a safe readiness placeholder for future provider work.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    ['Email alerts', 'Coming soon', 'Planned for owner/admin/technician alert delivery after provider selection.'],
                    ['WhatsApp alerts', 'Coming soon', 'Planned for field escalation where operators choose an approved WhatsApp provider later.'],
                    ['SMS alerts', 'Coming soon', 'Planned for urgent gateway or chain-break escalation after privacy and cost controls are defined.'],
                    ['Push/mobile app', 'Future roadmap', 'Not active in this MVP. Mobile/push behavior should be designed after core notification policy is stable.'],
                ] as [$title, $status, $text])
                    <article class="macho-card p-6">
                        <span class="macho-badge bg-slate-100 text-slate-700">{{ $status }}</span>
                        <h3 class="mt-4 text-lg font-black text-slate-950">{{ $title }}</h3>
                        <p class="mt-3 text-sm leading-6 text-slate-500">{{ $text }}</p>
                    </article>
                @endforeach
            </section>

            <section class="macho-card">
                <div class="p-6">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div>
                            <p class="macho-section-title">Escalation policy preview</p>
                            <h3 class="mt-2 text-2xl font-black text-slate-950">What future notifications should prioritize</h3>
                            <p class="mt-3 max-w-2xl text-sm leading-6 text-slate-500">
                                Future channels should start from existing in-app alerts, respect roles, avoid duplicate noise, and never expose secrets or customer router credentials.
                            </p>
                        </div>
                        <a href="{{ route('alerts.index') }}" class="macho-secondary-action">Review in-app alerts</a>
                    </div>

                    <div class="mt-6 grid gap-3 md:grid-cols-2">
                        @foreach ([
                            'Critical: gateway offline, likely chain break, repeated monitoring scan failure.',
                            'Warning: scan failed, AP missing, free scan blocked, plan limit reached.',
                            'Info: successful scans, setup milestones, routine operational events.',
                            'Resolved/read: handled in-app today through existing read/acknowledged alert state.',
                        ] as $item)
                            <div class="rounded-xl border border-slate-200 bg-slate-50/80 p-4 text-sm font-semibold text-slate-700">
                                {{ $item }}
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
