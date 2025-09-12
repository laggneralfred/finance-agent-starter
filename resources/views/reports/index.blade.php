@extends('layouts.app')

@section('content')
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Benchmarks --}}
            <div class="bg-white p-6 rounded shadow">
                <h2 class="text-lg font-bold mb-4">Benchmarks</h2>
                <ul class="grid grid-cols-2 gap-4">
                    <li>3m Treasuries: {{ number_format($benchmarks['treasury_3m'], 2) }}%</li>
                    <li>10y Treasuries: {{ number_format($benchmarks['treasury_10y'], 2) }}%</li>
                    <li>Fed Funds: {{ number_format($benchmarks['fed_funds'], 2) }}%</li>
                    <li>Inflation (YoY): {{ number_format($benchmarks['inflation'], 2) }}%</li>
                </ul>
            </div>

            {{-- Dividends --}}
            <div class="bg-white p-6 rounded shadow">
                <h2 class="text-lg font-bold mb-4">Recent Dividends</h2>
                @foreach ($dividends as $ticker => $records)
                    <h3 class="font-semibold mt-6">{{ $ticker }}</h3>
                    <table class="min-w-full text-sm border">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-3 py-2 text-left">Ex-Date</th>
                                <th class="px-3 py-2 text-right">Amount</th>
                                <th class="px-3 py-2 text-left">Currency</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($records as $div)
                                <tr class="border-t">
                                    <td class="px-3 py-2">{{ $div['ex_dividend_date'] ?? 'n/a' }}</td>
                                    <td class="px-3 py-2 text-right">
                                        ${{ number_format($div['cash_amount'] ?? 0, 2) }}
                                    </td>
                                    <td class="px-3 py-2">{{ $div['currency'] ?? 'USD' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-3 py-2 text-gray-500">No recent data</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                @endforeach
            </div>

            {{-- Price % Change --}}
            <div class="bg-white p-6 rounded shadow">
                <h2 class="text-lg font-bold mb-4">Price History (last 7 days, % change)</h2>
                <canvas id="historyChart"></canvas>
            </div>
    
            {{-- Volume --}}
            <div class="bg-white p-6 rounded shadow">
                <h2 class="text-lg font-bold mb-4">Trading Volume (last 7 days)</h2>
                <canvas id="volumeChart"></canvas>
            </div>

        </div>
    </div>

  @push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const rawHistory = @json($history);

    // Build labels from the first ticker (assume aligned days)
    const firstTicker = Object.keys(rawHistory)[0];
    const labels = (rawHistory[firstTicker] || []).map(p =>
      new Date(p.t).toISOString().split('T')[0]  // "2025-09-12"
    );

    // --- Price % Change Chart ---
    const priceCtx = document.getElementById('historyChart').getContext('2d');
    const priceDatasets = Object.entries(rawHistory).map(([ticker, points]) => {
        if (!points.length) return null;
        const firstClose = points[0].c;
        return {
            label: ticker,
            data: points.map(p => ((p.c - firstClose) / firstClose) * 100),
            borderWidth: 2,
            fill: false,
        };
    }).filter(Boolean);

    new Chart(priceCtx, {
        type: 'line',
        data: { labels, datasets: priceDatasets },
        options: {
            responsive: true,
            plugins: {
                tooltip: {
                    callbacks: {
                        label: (ctx) => `${ctx.dataset.label}: ${ctx.formattedValue}%`
                    }
                }
            },
            scales: {
                y: {
                    ticks: { callback: v => v + "%" },
                    title: { display: true, text: "Change (%)" }
                },
                x: {
                    title: { display: true, text: "Date" }
                }
            }
        }
    });

    // --- Volume Chart ---
    const volumeCtx = document.getElementById('volumeChart').getContext('2d');
    const volumeDatasets = Object.entries(rawHistory).map(([ticker, points]) => {
        if (!points.length) return null;
        return {
            label: ticker,
            data: points.map(p => p.v),
            borderWidth: 1,
        };
    }).filter(Boolean);

    new Chart(volumeCtx, {
        type: 'bar',
        data: { labels, datasets: volumeDatasets },
        options: {
            responsive: true,
            plugins: {
                tooltip: {
                    callbacks: {
                        label: (ctx) => `${ctx.dataset.label}: ${ctx.formattedValue}`
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: { display: true, text: "Volume" }
                },
                x: {
                    title: { display: true, text: "Date" }
                }
            }
        }
    });
});
</script>
@endpush

@endsection
