<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Branch;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Branches
        $nairobi = Branch::create(['name' => 'Nairobi HQ', 'location_city' => 'Nairobi']);
        $kakamega = Branch::create(['name' => 'Kakamega Branch', 'location_city' => 'Kakamega']);

        // 2. Create Roles
        $adminRole = Role::create(['name' => 'Admin', 'description' => 'Full access to all branches']);
        $secretaryRole = Role::create(['name' => 'Secretary', 'description' => 'Branch-specific access']);

        // 3. Create Users
        // Halima (The Boss)
        User::create([
            'name' => 'Halima (Admin)',
            'email' => 'halima@example.com',
            'password' => Hash::make('password'),
            'branch_id' => $nairobi->id,
            'role_id' => $adminRole->id,
        ]);

        // Nairobi Secretary
        User::create([
            'name' => 'Nairobi Secretary',
            'email' => 'nairobi@example.com',
            'password' => Hash::make('password'),
            'branch_id' => $nairobi->id,
            'role_id' => $secretaryRole->id,
        ]);

        // Kakamega Secretary
        User::create([
            'name' => 'Kakamega Secretary',
            'email' => 'kakamega@example.com',
            'password' => Hash::make('password'),
            'branch_id' => $kakamega->id,
            'role_id' => $secretaryRole->id,
        ]);
    }
}
