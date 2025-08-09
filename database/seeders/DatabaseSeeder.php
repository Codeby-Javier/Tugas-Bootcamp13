<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // --- pengguna (cek dulu untuk menghindari duplicate bila seeder dijalankan manual)
        $email = 'test@example.com';
        if (!DB::table('pengguna_tugas_13')->where('email', $email)->exists()) {
            $userId = DB::table('pengguna_tugas_13')->insertGetId([
                'name' => 'Test User',
                'email' => $email,
                'password' => bcrypt('password'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $userId = DB::table('pengguna_tugas_13')->where('email', $email)->value('id');
        }

        // --- kategori (gunakan kolom 'name' sesuai migration)
        $kategoriId = DB::table('kategori_produk_tugas_13')->insertGetId([
            'name' => 'Kategori Contoh',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // --- produk (butuh kategori_id)
        $productId = DB::table('produk_tugas_13')->insertGetId([
            'name' => 'Produk Contoh',
            'description' => 'Deskripsi produk contoh',
            'stock' => 10,
            'image' => null,
            'kategori_id' => $kategoriId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // --- pesanan contoh
        DB::table('pesanan_tugas_13')->insert([
            'user_id' => $userId,
            'product_id' => $productId,
            'quantity' => 2,
            'total' => 200000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
