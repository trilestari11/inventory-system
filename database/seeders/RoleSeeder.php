<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create([
            'name' => 'admin',
            'description' => 'Administrator yang memiliki akses penuh',
        ]);

        Role::create([
            'name' => 'gudang',
            'description' => 'Pengguna gudang dengan akses read-only',
        ]);
    }
}
