@extends('layouts.app.sidebar')

@section('content')
    <h2 class="text-2xl font-bold mb-6">Advice Logs</h2>

    <div class="space-y-6">
        @foreach ($logs as $log)
            <div class="bg-white p-4 rounded shadow">
                <div class="text-sm text-gray-500 mb-2">
                    {{ $log->created_at->format('Y-m-d H:i') }}
                </div>

                <!-- Side by side collapsible sections -->
                <div class="flex flex-col md:flex-row md:space-x-6">
                    <!-- Inputs -->
                    <details class="flex-1 mb-2 md:mb-0">
                        <summary class="cursor-pointer font-semibold text-indigo-600">Inputs</summary>
                        <pre class="bg-gray-100 p-2 rounded text-xs whitespace-pre-wrap mb-2">
{{ $log->portfolio_summary }}
                        </pre>
                        <div class="grid md:grid-cols-2 gap-4 text-xs">
                            <div>
                                <h4 class="font-semibold">Account Overview</h4>
                                <pre class="bg-gray-50 p-2 rounded">{{ json_encode($log->acct, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                            <div>
                                <h4 class="font-semibold">Cash</h4>
                                <pre class="bg-gray-50 p-2 rounded">{{ json_encode($log->cash, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                            <div class="md:col-span-2">
                                <h4 class="font-semibold">Positions</h4>
                                <pre class="bg-gray-50 p-2 rounded">{{ json_encode($log->positions, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                            <div>
                                <h4 class="font-semibold">Goals</h4>
                                <pre class="bg-gray-50 p-2 rounded">{{ json_encode($log->goals, JSON_PRETTY_PRINT) }}</pre>
                            </div>
                        </div>
                    </details>

                    <!-- AI Suggestions -->
                    <details class="flex-1">
                        <summary class="cursor-pointer font-semibold text-indigo-600">AI Suggestions</summary>
                        <div class="grid gap-4 mt-2">
                            @foreach (($log->suggestions['json']['suggestions'] ?? []) as $s)
                                <div class="bg-gray-50 p-3 rounded border">
                                    <h4 class="font-semibold text-indigo-700">{{ $s['title'] }}</h4>
                                    <p class="text-sm text-gray-600 mt-1">{{ $s['rationale'] }}</p>
                                    <p class="text-sm mt-1"><strong>Action:</strong> {{ $s['action'] }}</p>
                                    <p class="text-xs text-gray-500 mt-1"><strong>Time horizon:</strong> {{ $s['time_horizon'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </details>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $logs->links() }}
    </div>
@endsection
