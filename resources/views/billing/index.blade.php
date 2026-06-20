<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Billing
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Plan limits and account usage for MACHO APP.
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="px-4 py-2 bg-gray-900 text-white rounded-md text-sm font-semibold hover:bg-black">
                Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Current plan</p>
                            <h3 class="mt-1 text-2xl font-bold text-gray-900">
                                {{ $summary['plan_name'] ?? 'No Plan' }}
                            </h3>
                            <p class="mt-2 text-sm text-gray-600">
                                {{ $account?->company_name ?? 'Your account' }}
                            </p>
                        </div>

                        <button type="button"
                                class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md text-sm font-semibold border border-gray-300 cursor-not-allowed">
                            Upgrade coming soon
                        </button>
                    </div>

                    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="border border-gray-200 rounded-lg p-4">
                            <p class="text-sm text-gray-500">Sites</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900">
                                {{ $summary['sites']['used'] ?? 0 }} / {{ $summary['sites']['max'] ?? 'Unlimited' }}
                            </p>
                        </div>

                        <div class="border border-gray-200 rounded-lg p-4">
                            <p class="text-sm text-gray-500">MikroTiks</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900">
                                {{ $summary['mikrotiks']['used'] ?? 0 }} / {{ $summary['mikrotiks']['max'] ?? 'Unlimited' }}
                            </p>
                        </div>

                        <div class="border border-gray-200 rounded-lg p-4">
                            <p class="text-sm text-gray-500">Confirmed APs</p>
                            <p class="mt-2 text-3xl font-bold text-gray-900">
                                {{ $summary['aps']['used'] ?? 0 }} / {{ $summary['aps']['max'] ?? 'Unlimited' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($plans as $plan)
                    <div class="bg-white shadow-sm rounded-lg p-6 border {{ ($summary['plan']?->id ?? null) === $plan->id ? 'border-indigo-400' : 'border-gray-200' }}">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">{{ $plan->name }}</h3>
                                <p class="mt-1 text-sm text-gray-500">{{ $plan->formattedPrice() }}</p>
                            </div>

                            @if (($summary['plan']?->id ?? null) === $plan->id)
                                <span class="text-xs font-semibold text-indigo-700 bg-indigo-50 px-2 py-1 rounded">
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

                        <button type="button"
                                class="mt-6 w-full px-4 py-2 bg-gray-100 text-gray-700 rounded-md text-sm font-semibold border border-gray-300 cursor-not-allowed">
                            Upgrade coming soon
                        </button>
                    </div>
                @endforeach
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg">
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
