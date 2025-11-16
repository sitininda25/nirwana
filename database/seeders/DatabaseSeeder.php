<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Jalankan semua seeder.
     */
    public function run(): void
    {
        // Tambahkan semua seeder yang ingin dijalankan di sini
        $this->call([
            GaleriSeeder::class,
            EnsureAdminSeeder::class,
        ]);
    }
}
