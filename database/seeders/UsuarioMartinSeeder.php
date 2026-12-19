<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsuarioMartinSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'martin.trujillo1105@gmail.com'],
            [
                'name' => 'Martin Trujillo',
                'password' => '123456',
                'email_verified_at' => now(),
            ]
        );
    }
}
