<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleAndUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
$adminRole = Role::create(['name' => 'Admin']);
    $sellerRole = Role::create(['name' => 'Seller']);
    $customerRole = Role::create(['name' => 'Pelanggan']);

    // Buat Akun Admin Utama
    User::create([
        'name' => 'Aryaduta Satria',
        'email' => 'aryadutasatriaa@gmail.com',
        'password' => Hash::make('Aryadutaas20'),
        'role_id' => $adminRole->id,   
    ]);
        }
}
