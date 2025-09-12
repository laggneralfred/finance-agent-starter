@extends('layouts.app')

@section('content')
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('AI Advice') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Account Overview --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Account Overview</h3>
                <dl class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm text-gray-700">
                    <div>
                        <dt class="font-medium">Total Equity</dt>
                        <dd>${{ number_format($portfolio['account']['equity'] ?? 0, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium">Cash Available</dt>
                        <dd>${{ number_format($portfolio['account']['cash'] ?? 0, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium">Monthly Income Forecast</dt>
                        <dd>
                            ${{ number_format($portfolio['account']['monthly_income'] ?? 0, 0) }}
                            <span class="text-gray-500">(target: 1500–1600)</span>
                        </dd>
                    </div>
                    <div>
                        <dt class="font-medium">Annual Income Forecast</dt>
                        <dd>${{ number_format($portfolio['account']['annual_income'] ?? 0, 0) }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Top Positions --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Top Positions</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left text-gray-700">
                        <thead class="border-b text-gray-900 font-medium">
                            <tr>
                                <th class="px-3 py-2">Symbol</th>
                                <th class="px-3 py-2">Value</th>
                                <th class="px-3 py-2">Yield %</th>
                                <th class="px-3 py-2">Monthly Income</th>
                                <th class="px-3 py-2">Daily Change %</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($portfolio['positions'] as $pos)
                                <tr class="border-b">
                                    <td class="px-3 py-2">{{ $pos['symbol'] ?? 'n/a' }}</td>
                                    <td class="px-3 py-2">
                                        {{ isset($pos['value']) ? '$' . number_format($pos['value'], 0) : 'n/a' }}
                                    </td>
                                    <td class="px-3 py-2">
                                        {{ isset($pos['yield']) ? number_format($pos['yield'] * 100, 1) . '%' : 'n/a' }}
                                    </td>
                                    <td class="px-3 py-2">
                                        {{ isset($pos['income']) ? '$' . number_format($pos['income'], 0) : 'n/a' }}
                                    </td>
                                    <td class="px-3 py-2">
                                        {{ isset($pos['change']) ? number_format($pos['change'], 2) . '%' : 'n/a' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>

            {{-- Benchmarks --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Benchmarks</h3>
                <dl class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm text-gray-700">
                    <div>
                        <dt class="font-medium">3m Treasuries</dt>
                        <dd>
                            {{ isset($portfolio['benchmarks']['treasury_3m'])
                                ? number_format($portfolio['benchmarks']['treasury_3m'], 2) . '%'
                                : 'n/a' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="font-medium">10y Treasuries</dt>
                        <dd>
                            {{ isset($portfolio['benchmarks']['treasury_10y'])
                                ? number_format($portfolio['benchmarks']['treasury_10y'], 2) . '%'
                                : 'n/a' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="font-medium">Fed Funds</dt>
                        <dd>
                            {{ isset($portfolio['benchmarks']['fed_funds'])
                                ? number_format($portfolio['benchmarks']['fed_funds'], 2) . '%'
                                : 'n/a' }}
                        </dd>
                    </div>
                    <div>
                        <dt class="font-medium">Inflation (YoY)</dt>
                        <dd>
                            {{ isset($portfolio['benchmarks']['inflation'])
                                ? number_format($portfolio['benchmarks']['inflation'], 2) . '%'
                                : 'n/a' }}
                        </dd>
                    </div>
                </dl>
            </div>
            {{-- Recent Transactions --}}
            @if (!empty($portfolio['transactions']))
                <div class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Recent Transactions (Last 5)</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm text-left text-gray-700">
                            <thead class="border-b text-gray-900 font-medium">
                                <tr>
                                    <th class="px-3 py-2">Date</th>
                                    <th class="px-3 py-2">Action</th>
                                    <th class="px-3 py-2">From</th>
                                    <th class="px-3 py-2">To</th>
                                    <th class="px-3 py-2">Amount</th>
                                    <th class="px-3 py-2">Horizon</th>
                                    <th class="px-3 py-2">Notes</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($portfolio['transactions'] as $tx)
                                    <tr class="border-b">
                                        <td class="px-3 py-2">{{ $tx['date'] ?? 'n/a' }}</td>
                                        <td class="px-3 py-2">{{ $tx['action'] ?? 'n/a' }}</td>
                                        <td class="px-3 py-2">{{ $tx['from_asset'] ?? 'n/a' }}</td>
                                        <td class="px-3 py-2">{{ $tx['to_asset'] ?? 'n/a' }}</td>
                                        <td class="px-3 py-2">
                                            @if (isset($tx['amount']))
                                                @php
                                                    $amount = (float) $tx['amount'];
                                                    $class =
                                                        $amount > 0
                                                            ? 'text-green-600 font-semibold'
                                                            : ($amount < 0
                                                                ? 'text-red-600 font-semibold'
                                                                : 'text-gray-600');
                                                @endphp
                                                <span class="{{ $class }}">
                                                    ${{ number_format($amount, 0) }}
                                                </span>
                                            @else
                                                n/a
                                            @endif
                                        </td>

                                        <td class="px-3 py-2">{{ $tx['time_horizon'] ?? 'n/a' }}</td>
                                        <td class="px-3 py-2 text-xs text-gray-600">
                                            {{ $tx['notes'] ?? 'n/a' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-3 py-2 text-center text-gray-500 italic">
                                            No recent transactions.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            {{-- AI Suggestions --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">AI Suggestions</h3>

                <div x-data="{ tab: 'json' }" class="space-y-6">
                    <nav class="flex space-x-6 border-b border-gray-200">
                        @if (!empty($suggestions['text']))
                            <button @click="tab = 'text'"
                                :class="tab === 'text' ? 'border-indigo-500 text-indigo-600' :
                                    'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                class="pb-2 px-1 border-b-2 font-medium text-sm">
                                Prose
                            </button>
                        @endif

                        <button @click="tab = 'json'"
                            :class="tab === 'json' ? 'border-indigo-500 text-indigo-600' :
                                'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                            class="pb-2 px-1 border-b-2 font-medium text-sm">
                            Structured
                        </button>

                        <button @click="tab = 'raw'"
                            :class="tab === 'raw' ? 'border-indigo-500 text-indigo-600' :
                                'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                            class="pb-2 px-1 border-b-2 font-medium text-sm">
                            Raw
                        </button>
                    </nav>

                    {{-- Prose Tab --}}
                    @if (!empty($suggestions['text']))
                        <div x-show="tab === 'text'" class="text-sm text-gray-700">
                            {!! nl2br(e($suggestions['text'])) !!}
                        </div>
                    @endif

                    {{-- JSON Tab --}}
                    <div x-show="tab === 'json'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse ($suggestions['json']['suggestions'] ?? [] as $s)
                            <div class="border rounded-lg p-4 bg-gray-50 shadow-sm">
                                <h4 class="font-semibold text-indigo-700">{{ $s['title'] }}</h4>
                                <p class="text-sm text-gray-700 mt-1">{{ $s['rationale'] }}</p>
                                <p class="text-sm mt-2"><strong>Action:</strong> {{ $s['action'] }}</p>
                                <p class="text-xs text-gray-500 mt-1">Time horizon: {{ $s['time_horizon'] }}</p>
                            </div>
                        @empty
                            <p class="text-gray-500 italic">AI hasn’t returned any structured suggestions yet.</p>
                        @endforelse
                    </div>

                    {{-- Raw Tab --}}
                    <div x-show="tab === 'raw'">
                        <pre class="bg-gray-900 text-green-200 text-xs p-4 rounded overflow-x-auto">
{{ json_encode($suggestions['raw'] ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}
                        </pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
