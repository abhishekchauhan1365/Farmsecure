<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

$farmer = User::find(6);
if($farmer && $farmer->farmerProfile) {
    $farmer->farmerProfile->update(['region' => 'North']);
    echo "Updated farmer ID 6 region to 'North'\n";
} else {
    echo "Farmer 6 not found or no profile\n";
}
