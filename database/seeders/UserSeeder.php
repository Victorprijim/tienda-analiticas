<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@tienda.test'],
            ['name' => 'Administrador', 'password' => 'password123', 'is_admin' => true],
        );

        User::updateOrCreate(
            ['email' => 'cliente@tienda.test'],
            ['name' => 'Cliente Demo', 'password' => 'password123', 'is_admin' => false, 'phone' => '600123456', 'address' => 'Calle Mayor 12, 28013 Madrid'],
        );
    }
}
