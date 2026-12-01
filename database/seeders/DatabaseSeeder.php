<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Both accounts use the factory password "password": local development only. */
    public function run(): void
    {
        $this->call(CarSeeder::class);

        User::factory()->create(['name' => 'Test User', 'email' => 'test@example.com']);
        User::factory()->admin()->create(['name' => 'Admin', 'email' => 'admin@example.com']);
    }
}
