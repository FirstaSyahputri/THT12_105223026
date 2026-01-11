<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category; // Pastikan ini diimpor!

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'IT & Jaringan', 'description' => 'Masalah terkait perangkat keras, perangkat lunak, dan koneksi jaringan.'],
            ['name' => 'Fasilitas Kelas', 'description' => 'Masalah terkait kursi, meja, AC, proyektor, atau kebersihan kelas.'],
            ['name' => 'Kantin & Makanan', 'description' => 'Keluhan atau saran terkait kualitas makanan atau pelayanan kantin.'],
            ['name' => 'Keamanan Kampus', 'description' => 'Laporan terkait keamanan, kehilangan barang, atau kejadian darurat.'],
            ['name' => 'Lainnya', 'description' => 'Kategori umum untuk laporan yang tidak tercakup di kategori lain.'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}