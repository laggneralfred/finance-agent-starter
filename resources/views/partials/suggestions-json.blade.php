<div class="grid gap-6 md:grid-cols-2">
    @foreach ($suggestions['suggestions'] ?? [] as $s)
        <div class="bg-white shadow rounded-lg p-5 border border-gray-200">
            <h4 class="text-lg font-semibold text-indigo-700 mb-2">
                {{ $s['title'] }}
            </h4>
            <p class="text-gray-700 text-sm mb-3">
                {{ $s['rationale'] }}
            </p>
            <div class="bg-gray-50 border border-gray-200 rounded p-3 mb-3">
                <span class="font-medium text-gray-800">Action:</span>
                <span class="text-gray-700">{{ $s['action'] }}</span>
            </div>
            <p class="text-xs text-gray-500">
                <span class="font-medium">Time horizon:</span>
                {{ $s['time_horizon'] }}
            </p>
        </div>
    @endforeach

    @if (empty($suggestions['suggestions']))
        <p class="text-sm text-gray-500">No structured suggestions returned.</p>
    @endif
</div>
