<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('galeri')->insert([
            [
                'judul' => 'Paskibra',
                'kategori' => 'Ekstrakurikuler',
                'deskripsi' => 'Kegiatan Paskibra melatih kedisiplinan dan kerja sama.',
                'gambar' => 'paskibra1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Pramuka',
                'kategori' => 'Ekstrakurikuler',
                'deskripsi' => 'Pramuka mengembangkan semangat gotong royong dan jiwa kepemimpinan.',
                'gambar' => 'pramuka1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Basket',
                'kategori' => 'Ekstrakurikuler',
                'deskripsi' => 'Ekskul basket tempat siswa menyalurkan bakat olahraga.',
                'gambar' => 'images/basket.jpeg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul' => 'Tari Tradisional',
                'kategori' => 'Ekstrakurikuler',
                'deskripsi' => 'Ekskul tari melestarikan budaya daerah melalui gerak dan seni.',
                'gambar' => 'tari1.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
