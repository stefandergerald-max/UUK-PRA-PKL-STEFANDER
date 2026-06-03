<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Input Data Awal Peminjam (Sesuai Soal)
        DB::table('peminjam')->insert([
            [
                'nama_peminjam' => 'Ahmad Fauzan',
                'kelas' => 'XI',
                'jurusan' => 'PPLG 1',
                'no_hp' => '081234567890',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_peminjam' => 'Rizky Pratama',
                'kelas' => 'XI',
                'jurusan' => 'PPLG 2',
                'no_hp' => '085712345678',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_peminjam' => 'Dinda Putri',
                'kelas' => 'XI',
                'jurusan' => 'PPLG 1',
                'no_hp' => '089987654321',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        // 2. Input Data Awal Barang (Sesuai Soal)
        DB::table('barang')->insert([
            [
                'nama_barang' => 'Laptop Asus',
                'kategori_barang' => 'Laptop',
                'stok' => 10,
                'kondisi_barang' => 'Baik',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_barang' => 'Mouse Logitech',
                'kategori_barang' => 'Aksesoris',
                'stok' => 15,
                'kondisi_barang' => 'Baik',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_barang' => 'Keyboard Mechanical',
                'kategori_barang' => 'Aksesoris',
                'stok' => 8,
                'kondisi_barang' => 'Baik',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);

        DB::table('users')->insert([
                'name' => 'Admin TEFA',
                'email' => 'admin@tefa.com',
                'password' => Hash::make('admin123'), // Password otomatis di-enkripsi aman
                'created_at' => now(),
                'updated_at' => now()
        ]);
    }
}
