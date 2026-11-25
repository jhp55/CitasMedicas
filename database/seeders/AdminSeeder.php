<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@citasmedicas.test')],
            [
                'name' => env('ADMIN_NAME', 'Super Administrador'),
                'password' => env('ADMIN_PASSWORD', 'Cambiar12345!'),
                'role' => 'admin',
            ]
        );
    }
}
