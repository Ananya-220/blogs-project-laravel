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
        // User::factory(10)->create();

        $admin = User::create([
            'name' => 'Ananya',
            'email' => 'ananya@example.com',
            'password' => '12345678'
        ]);

        $author = User::create([
            'name' => 'Ana' ,
            'email' => 'ana@example.com' ,
            'password' => '12345678'
        ]);

        $this->call([RolesPermissionsSeeder::class]);

        $admin->assignRole('Admin');
        $author->assignRole('Author');
    }
}
