<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed roles first if they don't exist
        if (!Role::where('name', 'admin')->exists()) {
            Role::create([
                'name' => 'admin',
                'description' => 'Administrator yang memiliki akses penuh',
            ]);
        }

        if (!Role::where('name', 'gudang')->exists()) {
            Role::create([
                'name' => 'gudang',
                'description' => 'Pengguna gudang dengan akses read-only',
            ]);
        }

        // Get roles
        $adminRole = Role::where('name', 'admin')->first();
        $gudangRole = Role::where('name', 'gudang')->first();

        // Create admin user if not exists
        if (!User::where('email', 'admin@inventory.com')->exists()) {
            User::create([
                'name' => 'Admin User',
                'email' => 'admin@inventory.com',
                'password' => bcrypt('password'),
                'role_id' => $adminRole->id,
            ]);
        }

        // Create gudang user if not exists
        if (!User::where('email', 'gudang@inventory.com')->exists()) {
            User::create([
                'name' => 'Gudang User',
                'email' => 'gudang@inventory.com',
                'password' => bcrypt('password'),
                'role_id' => $gudangRole->id,
            ]);
        }
    }
}


