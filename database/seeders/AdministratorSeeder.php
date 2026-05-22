<?php

namespace Database\Seeders;

use App\Models\Administrator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdministratorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Administrator::create([
            'nama' => 'Admin Master',
            'email' => 'admin@nexaphone.com',
            'password' => Hash::make('admin123'),
            'no_hp' => '081234567890',
        ]);
    }
}