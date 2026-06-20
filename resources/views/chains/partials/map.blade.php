@php
    $fault = $latestFaultDetection ?? $chain->latestFaultDetection ?? null;
    $affectedApIds = collect($fault?->affected_ap_ids_json ?? [])->map(fn ($id) => (int) $id);
    $firstMissingApId = $fault?->first_missing_ap_id ? (int) $fault->first_missing_ap_id : null;
    $hasOpenFault = $fault && $fault->fault_type !== 'healthy' && $fault->status === 'open';
    $compact = $compact ?? false;
@endphp

<div class="space-y-4">
    @if (! $compact)
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Network Map</h3>
                <p class="text-sm text-gray-500">
                    Gateway-to-AP path used by Fault Check to identify likely break points.
                </p>
            </div>

            @if ($hasOpenFault)
                <span class="px-3 py-1 bg-red-100 text-red-800 rounded text-sm font-semibold">
                    Fault Path
                </span>
            @elseif ($fault)
                <span class="px-3 py-1 bg-green-100 text-green-800 rounded text-sm font-semibold">
                    Healthy Path
                </span>
            @endif
        </div>
    @endif

    @if ($hasOpenFault && $fault->firstMissingAp)
        <div class="p-4 bg-red-50 border border-red-200 rounded-lg text-sm text-red-900">
            <span class="font-semibold">Likely break point: {{ $fault->firstMissingAp->name }}.</span>
            Downstream APs may be unreachable because they depend on this AP.
        </div>
    @endif

    <div class="overflow-x-auto">
        <div class="flex items-stretch gap-3 min-w-max pb-1">
            <div class="w-56 border-2 border-gray-800 bg-gray-900 text-white rounded-lg p-4 shadow-sm">
                <p class="text-xs uppercase tracking-wide text-gray-300">Gateway</p>
                <p class="mt-1 font-bold">{{ $chain->mikrotikDevice?->name ?? 'MikroTik Gateway' }}</p>
                <p class="mt-1 text-xs text-gray-300">{{ $chain->mikrotikDevice?->host ?? 'No host' }}</p>
                <p class="mt-2 text-xs">
                    {{ ucfirst($chain->mikrotikDevice?->status ?? 'unknown') }}
                </p>
            </div>

            @foreach ($chain->nodes as $node)
                @php
                    $ap = $node->accessPoint;
                    $isFaultPoint = $ap && $firstMissingApId === (int) $ap->id;
                    $isAffected = $ap && $affectedApIds->contains((int) $ap->id);
                    $nodeClasses = 'border-gray-200 bg-white text-gray-900';
                    $badgeClasses = 'bg-gray-100 text-gray-700';
                    $pathLabel = 'Working';

                    if ($hasOpenFault && $isFaultPoint) {
                        $nodeClasses = 'border-red-400 bg-red-50 text-red-950';
                        $badgeClasses = 'bg-red-100 text-red-800';
                        $pathLabel = 'Likely fault point';
                    } elseif ($hasOpenFault && $isAffected) {
                        $nodeClasses = 'border-yellow-400 bg-yellow-50 text-yellow-950';
                        $badgeClasses = 'bg-yellow-100 text-yellow-800';
                        $pathLabel = 'Affected downstream';
                    } elseif ($fault) {
                        $nodeClasses = 'border-green-300 bg-green-50 text-green-950';
                        $badgeClasses = 'bg-green-100 text-green-800';
                        $pathLabel = 'Healthy / working';
                    }
                @endphp

                <div class="flex items-center text-gray-400 font-bold" aria-hidden="true">-&gt;</div>

                <div class="w-60 border-2 {{ $nodeClasses }} rounded-lg p-4 shadow-sm">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <p class="text-xs uppercase tracking-wide text-gray-500">AP {{ $node->position }}</p>
                            <p class="mt-1 font-bold">{{ $ap?->name ?? 'Missing AP record' }}</p>
                        </div>

                        <span class="px-2 py-1 {{ $badgeClasses }} rounded text-xs font-semibold">
                            {{ $pathLabel }}
                        </span>
                    </div>

                    <p class="mt-2 text-xs font-mono">{{ $ap?->mac_address ?? 'N/A' }}</p>
                    <p class="mt-1 text-xs">{{ ucfirst($ap?->status ?? 'unknown') }}</p>

                    @if (! $compact)
                        <p class="mt-2 text-xs text-gray-600">
                            {{ $ap?->location ?: 'No location set' }}
                        </p>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    @if ($chain->nodes->count() === 0)
        <div class="p-4 bg-gray-50 border border-dashed border-gray-300 rounded-lg text-sm text-gray-600">
            No APs are in this chain yet. Add confirmed APs in upstream/downstream order so Fault Check can analyze this path.
        </div>
    @endif
</div>
