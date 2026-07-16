<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin
        User::create([
            'name' => 'Administrator FST',
            'email' => 'admin@unu-lampung.ac.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Create Pimpinan (Dekan)
        User::create([
            'name' => 'Dekan FST',
            'email' => 'dekan@unu-lampung.ac.id',
            'password' => Hash::make('password'),
            'role' => 'pimpinan',
        ]);

        // 3. Create User Biasa (Dosen)
        User::create([
            'name' => 'Dosen FST',
            'email' => 'dosen@unu-lampung.ac.id',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // 4. Create Default Categories
        Category::insert([
            ['name' => 'Surat Masuk', 'description' => 'Arsip surat yang masuk dari instansi luar', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Surat Keluar', 'description' => 'Arsip surat yang dikirim keluar', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'SK Dekan', 'description' => 'Surat Keputusan Dekan', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Dokumen Akademik', 'description' => 'Jadwal, Kalender, Kurikulum', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
