<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProdukTugas13Seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
{
    DB::table('produk_tugas_13')->insert([
        [
            'name' => 'Laptop Asus',
            'description' => 'Laptop Asus Core i5',
            'stock' => 10,
            'image' => 'laptop.jpg',
            'kategori_id' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ],
        [
            'name' => 'Kaos Polos',
            'description' => 'Kaos Polos Katun',
            'stock' => 50,
            'image' => 'kaos.jpg',
            'kategori_id' => 2,
            'created_at' => now(),
            'updated_at' => now()
        ]
    ]);
}

}
