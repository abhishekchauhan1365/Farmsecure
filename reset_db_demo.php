<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Policy;
use App\Models\Claim;
use App\Models\ClaimDocument;
use App\Models\ClaimLog;
use App\Models\AuditLog;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;

try {
    DB::beginTransaction();

    // 1. Delete all claim related data to avoid foreign key errors
    ClaimDocument::query()->delete();
    ClaimLog::query()->delete();
    Claim::query()->delete();
    echo "Claims and related documents/logs deleted.\n";

    // 2. Delete all policies
    Policy::query()->delete();
    echo "All Policies deleted (Reset to 0).\n";

    // 3. Clear audit logs and notifications to make the dashboard clean for the demo
    AuditLog::query()->delete();
    Notification::query()->delete();
    echo "Audit logs and notifications cleared.\n";

    // 4. Delete the specific user
    $userToDelete = User::where('email', 'abhishekchauhan1365@gmail.com')->first();
    if ($userToDelete) {
        // Delete their profile if it exists
        if ($userToDelete->farmerProfile) {
            $userToDelete->farmerProfile->delete();
        }
        $userToDelete->delete();
        echo "User 'abhishekchauhan1365@gmail.com' successfully removed.\n";
    } else {
        echo "User 'abhishekchauhan1365@gmail.com' not found.\n";
    }

    DB::commit();
    echo "\nDemo reset completed successfully!\n";
} catch (\Exception $e) {
    DB::rollBack();
    echo "Error during reset: " . $e->getMessage() . "\n";
}
