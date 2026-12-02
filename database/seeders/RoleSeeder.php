<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['Admin', 'Seller', 'Customer'];

        foreach ($roles as $index => $role) {
            if (!DB::table('roles')->where('name', $role)->exists()) {
                DB::table('roles')->insert([
                    'id' => $index + 1,
                    'name' => $role,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
