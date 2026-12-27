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
    public function run(): void
    {
        // Admins can't self-register, so create one here. Change this password after first login.
        User::updateOrCreate(
            ['email' => 'admin@secondbazzar.test'],
            ['name' => 'Admin', 'password' => 'Admin@12345', 'role' => 'admin']
        )->forceFill(['email_verified_at' => now()])->save();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
