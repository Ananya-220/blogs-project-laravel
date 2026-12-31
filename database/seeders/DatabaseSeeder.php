<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            RolesPermissionsSeeder::class,
        ]);

        $admin = User::firstOrCreate(
            ['email' => 'ananya@example.com'],
            [
                'name' => 'Ananya',
                'password' => bcrypt('12345678'),
            ]
        );

        $author = User::firstOrCreate(
            ['email' => 'ana@example.com'],
            [
                'name' => 'Ana',
                'password' => bcrypt('12345678'),
            ]
        );

        $user = User::firstOrCreate(
            ['email' => 'ananyasharma@example.com'],
            [
                'name' => 'Ananya Sharma',
                'password' => bcrypt('12345678'),
            ]
        );

        $admin->assignRole('Admin');
        $author->assignRole('Author');
        $user->assignRole('User');
    }
}
