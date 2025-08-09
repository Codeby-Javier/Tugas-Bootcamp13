<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriProdukTugas13Seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
{
    DB::table('kategori_produk_tugas_13')->insert([
        ['name' => 'Elektronik', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Pakaian', 'created_at' => now(), 'updated_at' => now()],
        ['name' => 'Makanan', 'created_at' => now(), 'updated_at' => now()],
    ]);
}

}
