<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Phone;

class PhoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Phone::create([
            'nama' => 'Samsung Galaxy A55',
            'harga' => 5999000,
            'cpu' => 'Exynos 1480',
            'ram' => '8 GB',
            'rom' => '256 GB',
            'baterai' => '5000 mAh',
            'stok' => 10,
            'os' => 'Android',
            'tahun' => 2025,
            'deskripsi' => 'HP Android premium dengan kamera stabil dan baterai tahan lama.'
            ]);

        Phone::create([
            'nama' => 'iPhone 15',
            'harga' => 15999000,
            'cpu' => 'Apple A16 Bionic',
            'ram' => '6 GB',
            'rom' => '256 GB',
            'baterai' => '3877 mAh',
            'stok' => 5,
            'os' => 'iOS',
            'tahun' => 2025,
            'deskripsi' => 'iPhone terbaru dengan performa cepat dan kamera premium.'
            ]);   
    }
}
