<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Cuenta de demostración para probar el CRUD desde la demo pública
        User::query()->updateOrCreate(
            ['email' => 'demo@pokedex.test'],
            [
                'name' => 'Demo',
                'password' => Hash::make('demo1234'),
                'email_verified_at' => now(),
            ],
        );
    }
}
