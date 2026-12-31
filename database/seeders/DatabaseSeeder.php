<?php

namespace Database\Seeders;

use App\Models\Buku;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.test'],
            [
                'name' => 'Petugas Admin',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pembaca@example.test'],
            [
                'name' => 'Mahasiswa Pembaca',
                'password' => Hash::make('Pembaca123!'),
                'role' => 'pembaca',
            ]
        );

        $pemrograman = Kategori::firstOrCreate(['nama' => 'Pemrograman']);
        $framework = Kategori::firstOrCreate(['nama' => 'Framework']);

        Buku::updateOrCreate(
            ['kode' => 'BK001'],
            [
                'judul' => 'Dasar PHP',
                'kategori_id' => $pemrograman->id,
            ]
        );

        Buku::updateOrCreate(
            ['kode' => 'BK002'],
            [
                'judul' => 'Belajar Laravel',
                'kategori_id' => $framework->id,
            ]
        );
    }
}