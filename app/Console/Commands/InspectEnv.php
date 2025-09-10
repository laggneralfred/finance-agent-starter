<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class InspectEnv extends Command
{
    protected $signature = "inspect:env";
    protected $description = "Print effective runtime config (DB/cache/queue/session/redis) and do quick sanity checks";

    public function handle(): int
    {
        $dbDefault    = config("database.default");
        $cacheDefault = config("cache.default");
        $queueConn    = config("queue.default");
        $sessionDrv   = config("session.driver");
        $redisClient  = config("database.redis.client") ?? config("redis.client");

        $this->line("DB           : {$dbDefault}");
        $this->line("CACHE        : {$cacheDefault}");
        $this->line("QUEUE        : {$queueConn}");
        $this->line("SESSION      : {$sessionDrv}");
        $this->line("REDIS CLIENT : " . ($redisClient ?: "n/a"));

        if ($dbDefault === "pgsql") {
            $conn = config("database.connections.pgsql");
            $this->line(sprintf(
                "PGSQL DSN    : host=%s db=%s user=%s",
                $conn["host"] ?? "?", $conn["database"] ?? "?", $conn["username"] ?? "?"
            ));
        }

        // DB ping
        try {
            DB::connection()->getPdo();
            $this->info("DB ping         : OK");
        } catch (\Throwable $e) {
            $this->error("DB ping         : FAIL - " . $e->getMessage());
        }

        // Cache roundtrip
        try {
            Cache::put("__inspect_probe", "ok", 60);
            $val = Cache::get("__inspect_probe");
            $this->info("Cache roundtrip : " . ($val === "ok" ? "OK" : "FAIL"));
        } catch (\Throwable $e) {
            $this->error("Cache roundtrip : FAIL - " . $e->getMessage());
        }

        // Redis ping (works with Predis or PhpRedis)
        try {
            $pong = Redis::connection()->client()->ping();
            $this->info("Redis ping      : " . (is_string($pong) ? $pong : json_encode($pong)));
        } catch (\Throwable $e) {
            $this->error("Redis ping      : FAIL - " . $e->getMessage());
        }

        return self::SUCCESS;
    }
}
