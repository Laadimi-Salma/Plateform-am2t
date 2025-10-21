<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Module;
use Illuminate\Support\Facades\DB;

echo "Runtime check: Module relations\n\n";

$module = Module::first();
if (! $module) {
    echo "No Module rows found.\n";
    exit(0);
}

echo "Module id: {$module->id_module} - {$module->nomModule}\n";
echo "Courses: " . $module->courses()->count() . "\n";
echo "Exams: " . $module->exams()->count() . "\n";
echo "Exercises: " . $module->exercises()->count() . "\n";
echo "Resource models: " . $module->resourceModels()->count() . "\n";
echo "Schedules: " . $module->schedules()->count() . "\n";
echo "Course sessions (module relation): " . $module->courseSessions()->count() . "\n";

echo "\nDone.\n";
