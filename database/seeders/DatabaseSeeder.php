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
        $public = app()->environment('production');
        if ($public && User::exists()) {
            return;
        }

        $adminPassword = $public ? env('ADMIN_PASSWORD') : 'password';
        if ($public && strlen((string) $adminPassword) < 16) {
            throw new \RuntimeException('Generate ADMIN_PASSWORD in Render before initial setup.');
        }

        User::firstOrCreate(['email' => 'admin@example.com'], [
            'username' => 'admin',
            'password' => $adminPassword,
            'role' => 'admin',
        ]);

        User::firstOrCreate(['email' => 'test@example.com'], [
            'username' => 'testuser',
            'password' => $public ? bin2hex(random_bytes(32)) : 'password',
            'role' => 'user',
        ]);

        $this->call([
            TagSeeder::class,
            PostSeeder::class,
        ]);
    }
}
