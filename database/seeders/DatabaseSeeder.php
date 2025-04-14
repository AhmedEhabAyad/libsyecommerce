<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'admin',
            'email' => 'libsyecommerce@gmail.com',
            'phone' => '971552166975',
            'type' => 'admin',
            "password" => Hash::make("libsy@ecommerce1")
        ]);
    }
}
