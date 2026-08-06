<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Define standard permissions
        $permissions = [
            'view dashboard',
            'manage users',
            'manage roles',
            'view bhc complaints',
            'create bhc complaints',
            'edit bhc complaints',
            'delete bhc complaints',
            'view registration inquiries',
            'view reports',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $dgRole = Role::firstOrCreate(['name' => 'Director_General']);
        $ddRole = Role::firstOrCreate(['name' => 'DD']);
        $agentRole = Role::firstOrCreate(['name' => 'Agent']);

        // Give permissions to roles
        $adminRole->syncPermissions(Permission::all());
        
        $dgRole->syncPermissions([
            'view dashboard',
            'view bhc complaints',
            'view registration inquiries',
            'view reports'
        ]);
        
        $ddRole->syncPermissions([
            'view dashboard',
            'view bhc complaints',
            'view registration inquiries',
            'view reports'
        ]);

        $agentRole->syncPermissions([
            'view dashboard',
            'view bhc complaints',
            'create bhc complaints',
            'view registration inquiries',
            'view reports'
        ]);

        // Assign roles to existing users based on their usertype column
        $users = User::all();
        foreach ($users as $user) {
            if ($user->usertype == 'admin') {
                $user->assignRole('admin');
            } elseif ($user->usertype == 'Director_General') {
                $user->assignRole('Director_General');
            } elseif ($user->usertype == 'DD') {
                $user->assignRole('DD');
            } elseif ($user->usertype == 'Agent') {
                $user->assignRole('Agent');
            }
        }
    }
}
