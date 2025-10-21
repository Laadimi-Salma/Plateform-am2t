<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use Illuminate\Support\Facades\DB;

$results = DB::select("SELECT CONSTRAINT_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
    FROM information_schema.KEY_COLUMN_USAGE
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'etudiants' AND REFERENCED_TABLE_NAME IS NOT NULL");

if (empty($results)) {
    echo "No foreign keys on etudiants\n";
} else {
    echo "Foreign keys on etudiants:\n";
    foreach ($results as $r) {
        echo sprintf("- %s: %s -> %s(%s)\n", $r->CONSTRAINT_NAME, $r->COLUMN_NAME, $r->REFERENCED_TABLE_NAME, $r->REFERENCED_COLUMN_NAME);
    }
}
