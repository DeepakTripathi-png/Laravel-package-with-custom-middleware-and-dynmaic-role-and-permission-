<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'Admin')->first();

        if (!$adminRole) {
            return;
        }

        $allPermissions = Permission::pluck('id')->toArray();

        $adminRole->permissions()->sync($allPermissions);
    }
}
