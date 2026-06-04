<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Menggunakan updateOrCreate agar tidak terjadi error duplikat
        // jika kamu sebelumnya sudah telanjur menjalankan perintah db:seed
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'], // Dicari berdasarkan email ini
            [
                'name' => 'Mutiara oktaviani', // Nama yang baru
                'password' => Hash::make('password123'),
            ]
        );
    }
}
