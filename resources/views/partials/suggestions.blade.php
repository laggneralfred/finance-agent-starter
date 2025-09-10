<div class="space-y-6">
    @php
        // Split suggestions into individual items by numbered list or bullet points
        $lines = preg_split('/\n+/', $suggestions['text']);
        $items = [];
        $current = [];

        foreach ($lines as $line) {
            if (preg_match('/^\d+\)/', $line) || preg_match('/^\d+\./', $line)) {
                if (!empty($current)) {
                    $items[] = implode("\n", $current);
                    $current = [];
                }
                $current[] = $line;
            } else {
                $current[] = $line;
            }
        }
        if (!empty($current)) {
            $items[] = implode("\n", $current);
        }
    @endphp

    @foreach ($items as $item)
        <div class="bg-white shadow rounded-lg p-4 border border-gray-200">
            <div class="prose prose-sm max-w-none">
                {!! nl2br(e($item)) !!}
            </div>
        </div>
    @endforeach

    {{-- Risk disclosure (look for it separately) --}}
    @if (str_contains($suggestions['text'], 'Risk disclosure'))
        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded">
            <p class="font-semibold text-yellow-800">Risk Disclosure</p>
            <p class="text-sm text-yellow-700 mt-2">
                {!! nl2br(e(Str::after($suggestions['text'], 'Risk disclosure'))) !!}
            </p>
        </div>
    @endif
</div>
