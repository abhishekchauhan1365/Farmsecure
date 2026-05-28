<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\InsurancePlan;

// Print all distinct crop_type and region values across all plans
$crops   = InsurancePlan::distinct()->pluck('crop_type')->sort()->values()->toArray();
$regions = InsurancePlan::distinct()->pluck('region')->sort()->values()->toArray();

echo "CROPS:   " . implode(', ', $crops) . "\n";
echo "REGIONS: " . implode(', ', $regions) . "\n";
