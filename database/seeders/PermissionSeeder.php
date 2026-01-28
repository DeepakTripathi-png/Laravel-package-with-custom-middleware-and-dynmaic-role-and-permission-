<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [

            // Dashboard
            ['key_name' => 'dashboard.view', 'group_name' => 'Dashboard'],

            // Chips
            ['key_name' => 'chip.view', 'group_name' => 'Chips'],
            ['key_name' => 'chip.create', 'group_name' => 'Chips'],
            ['key_name' => 'chip.edit', 'group_name' => 'Chips'],

            // Referral Bonus
            ['key_name' => 'referral_bonus.view', 'group_name' => 'Referral Bonus'],
            ['key_name' => 'referral_bonus.create', 'group_name' => 'Referral Bonus'],

            // Game Setting
            ['key_name' => 'game_setting.view', 'group_name' => 'Game Setting'],
            ['key_name' => 'game_setting.create', 'group_name' => 'Game Setting'],

            // General Settings
            ['key_name' => 'general_setting.view', 'group_name' => 'General Setting'],
            ['key_name' => 'general_setting.update', 'group_name' => 'General Setting'],

            // Visual Settings
            ['key_name' => 'visual_setting.view', 'group_name' => 'Visual Setting'],
            ['key_name' => 'visual_setting.update', 'group_name' => 'Visual Setting'],

            // Roles & Permissions
            ['key_name' => 'role.view', 'group_name' => 'Roles'],
            ['key_name' => 'role.create', 'group_name' => 'Roles'],
            ['key_name' => 'role.edit', 'group_name' => 'Roles'],

            // System Users
            ['key_name' => 'user.view', 'group_name' => 'System Users'],
            ['key_name' => 'user.create', 'group_name' => 'System Users'],
            ['key_name' => 'user.edit', 'group_name' => 'System Users'],
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['key_name' => $permission['key_name']],
                ['group_name' => $permission['group_name']]
            );
        }
    }
}
