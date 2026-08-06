<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Spatie\Permission\Models\Permission;

$oldPermissions = [
    'view bhc complaints',
    'registration inquiries',
    'registration inqierus', // variations
    'bhc-complaints-list',
    'bhc-complaints-create',
    'bhc-complaints-edit',
    'bhc-complaints-delete',
];

$deleted = 0;
foreach ($oldPermissions as $name) {
    // Check using LIKE or exact match
    $perms = Permission::where('name', 'like', "%$name%")->get();
    foreach ($perms as $p) {
        $p->delete();
        echo "Deleted old permission: " . $p->name . "\n";
        $deleted++;
    }
}

echo "Cleanup complete. Deleted $deleted permissions.\n";
