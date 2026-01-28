<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Admin;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Create / Get Admin Role
        |--------------------------------------------------------------------------
        */
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);

        /*
        |--------------------------------------------------------------------------
        | Create / Get Admin User
        |--------------------------------------------------------------------------
        */
        $user = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'code'                  => 'CSINO00001',
                'role'                  => 'admin', // legacy (safe to keep)
                'role_id'               => $adminRole->id, // ENTERPRISE ROLE
                'mobile'                => '8400244394',
                'password'              => Hash::make('12345678'),
                'mobile_verified_at'    => now(),
                'email_verified_at'     => now(),
                'status'                => 'active',
                'created_by'            => 'admin',
                'created_by_id'         => 1,
                'created_by_ip_address' => '127.0.0.1',
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Create / Get Admin Profile
        |--------------------------------------------------------------------------
        */
        Admin::firstOrCreate(
            ['user_id' => $user->id],
            [
                'role_id'               => $adminRole->id,
                'name'                  => 'Admin',
                'address'               => 'Admin Address',
                'status'                => 'active',
                'created_by'            => 'admin',
                'created_by_id'         => 1,
                'created_by_ip_address' => '127.0.0.1',
            ]
        );
    }
}
