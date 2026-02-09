<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    // database/seeders/DatabaseSeeder.php
// database/seeders/DatabaseSeeder.php

public function run(): void
{
    $admin = \App\Models\User::create([
        'name'     => 'Admin Toko',
        'email'    => 'admin@zainco.com',
        'password' => bcrypt('password123'),
    ]);

    \App\Models\Store::create([
        'owner_id' => $admin->id,
        'name'     => 'Mie Kopyok Pak Zain',
        'slug'     => 'mie-kopyok-pak-zain',
        'address'  => 'Jl. Contoh No. 123, Semarang', 
        'tax_percentage' => 0,
        'service_charge_percentage' => 0,
        'is_active' => true,
    ]);
    
}
}
