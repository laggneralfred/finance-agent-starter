<?php

namespace App\Jobs;

use App\Services\FredService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class UpdateFredBenchmarksJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(FredService $fred): void
    {
        $threeM = $fred->latest('DTB3');
        $tenY   = $fred->latest('DGS10');
        $fed    = $fred->latest('DFF');
        $cpiNow = $fred->latest('CPIAUCSL');
        $cpiAgo = $fred->latest('CPIAUCSL', now()->subYear()->toDateString());
        $infl   = ($cpiNow && $cpiAgo) ? (($cpiNow - $cpiAgo) / $cpiAgo) : null;

        Log::info("FRED update ran", [
            '3m'        => $threeM,
            '10y'       => $tenY,
            'fedFunds'  => $fed,
            'inflation' => $infl,
        ]);

        // TODO: save to DB if needed
    }
}
