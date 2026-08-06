<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

$permissions = [
    'complaint-list',
    'complaint-create',
    'complaint-edit',
    'complaint-delete',
    'complaint-action',
    'complaint-history'
];

foreach ($permissions as $permission) {
    Permission::firstOrCreate(['name' => $permission]);
}

$adminRole = Role::where('name', 'Admin')->first();
if (!$adminRole) {
    $adminRole = Role::where('name', 'admin')->first();
}

if ($adminRole) {
    $adminRole->givePermissionTo($permissions);
    echo "Permissions created and assigned to Admin.\n";
} else {
    echo "Permissions created. Admin role not found.\n";
}
