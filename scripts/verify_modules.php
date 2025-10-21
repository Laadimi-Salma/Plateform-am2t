<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Checking module_id columns and foreign keys referencing modules(id_module)\n\n";

$schema = DB::getDatabaseName();

$cols = DB::select("SELECT TABLE_NAME,COLUMN_NAME,COLUMN_TYPE,IS_NULLABLE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND COLUMN_NAME = 'module_id'", [$schema]);
if (count($cols) === 0) {
    echo "No module_id columns found.\n";
    exit(0);
}

foreach ($cols as $col) {
    echo "Table: {$col->TABLE_NAME}\n";
    echo "  Column: {$col->COLUMN_NAME}\n";
    echo "  Type: {$col->COLUMN_TYPE}\n";
    echo "  Nullable: {$col->IS_NULLABLE}\n";
    $fk = DB::select("SELECT CONSTRAINT_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND COLUMN_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL", [$schema, $col->TABLE_NAME, $col->COLUMN_NAME]);
    if (count($fk) > 0) {
        foreach ($fk as $f) {
            echo "  FK constraint: {$f->CONSTRAINT_NAME} -> {$f->REFERENCED_TABLE_NAME}({$f->REFERENCED_COLUMN_NAME})\n";
        }
    } else {
        echo "  FK constraint: NONE\n";
    }
    echo "\n";
}

// Also show modules primary key type
$mod = DB::select("SELECT COLUMN_NAME,COLUMN_TYPE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND TABLE_NAME = 'modules'", [$schema]);
echo "modules table columns:\n";
foreach ($mod as $m) {
    echo "  {$m->COLUMN_NAME}: {$m->COLUMN_TYPE}\n";
}

echo "\nDone.\n";
