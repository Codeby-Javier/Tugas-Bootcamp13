<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pesanan_tugas_13', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('product_id');
            $table->integer('quantity');
            $table->decimal('total', 10, 2);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('pengguna_tugas_13')->onDelete('cascade');
            $table->foreign('product_id')->references('id')->on('produk_tugas_13')->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('pesanan_tugas_13');
    }
};
