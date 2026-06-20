<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Activity
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Recent account events from scans, AP actions, and fault checks.
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="px-4 py-2 bg-gray-100 text-gray-800 border border-gray-300 rounded-md text-sm font-semibold hover:bg-gray-200">
                Back to Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-hidden">
                <div class="p-6">
                    @if ($events->count() === 0)
                        <div class="text-center py-10 border border-dashed border-gray-300 rounded-lg">
                            <h3 class="font-semibold text-gray-900">No activity yet</h3>
                            <p class="text-gray-500 mt-2">
                                Activity will appear after tests, scans, AP confirmations, and fault checks.
                            </p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-sm">
                                <thead>
                                <tr class="border-b">
                                    <th class="text-left py-3">Severity</th>
                                    <th class="text-left py-3">Title</th>
                                    <th class="text-left py-3">Message</th>
                                    <th class="text-left py-3">Site</th>
                                    <th class="text-left py-3">MikroTik</th>
                                    <th class="text-left py-3">Related</th>
                                    <th class="text-left py-3">Created</th>
                                </tr>
                                </thead>

                                <tbody>
                                @foreach ($events as $event)
                                    <tr class="border-b">
                                        <td class="py-3">
                                            <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs">
                                                {{ ucfirst($event->severity) }}
                                            </span>
                                        </td>

                                        <td class="py-3 font-semibold">{{ $event->title }}</td>

                                        <td class="py-3">{{ $event->message }}</td>

                                        <td class="py-3">{{ $event->site?->name ?? 'N/A' }}</td>

                                        <td class="py-3">{{ $event->mikrotikDevice?->name ?? 'N/A' }}</td>

                                        <td class="py-3">
                                            {{ $event->related_type ? $event->related_type . ' #' . $event->related_id : 'N/A' }}
                                        </td>

                                        <td class="py-3">{{ $event->created_at->diffForHumans() }}</td>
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
