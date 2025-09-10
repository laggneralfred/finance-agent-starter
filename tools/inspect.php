<?php
require "/var/www/html/vendor/autoload.php";
$app = require "/var/www/html/bootstrap/app.php";
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
echo "DB=" . config("database.default") . PHP_EOL;
echo "CACHE=" . config("cache.default") . PHP_EOL;
