<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

echo "DB default: " . Config::get('database.default') . "\n";
echo "DB name: " . Config::get('database.connections.' . Config::get('database.default') . '.database') . "\n";
echo "Session driver: " . Config::get('session.driver') . "\n";
echo "Session table: " . Config::get('session.table') . "\n";

try {
    $exists = DB::getSchemaBuilder()->hasTable(Config::get('session.table'));
    echo "Laravel sees sessions table: " . ($exists ? "YES" : "NO") . "\n";
    if ($exists) {
        $count = DB::table(Config::get('session.table'))->count();
        echo "sessions count: $count\n";
    }
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
