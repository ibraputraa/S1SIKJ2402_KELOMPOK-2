<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin WIBI',
            'email' => 'admin@wibi.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create karyawan user
        User::create([
            'name' => 'Karyawan WIBI',
            'email' => 'karyawan@wibi.com',
            'password' => Hash::make('password'),
            'role' => 'karyawan',
        ]);

        // Run seeders
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
            NotificationSeeder::class,
            TransactionSeeder::class,
        ]);
    }
}
