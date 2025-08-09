<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('produk_tugas_13', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->integer('stock');
            $table->string('image')->nullable();
            $table->unsignedBigInteger('kategori_id');
            $table->timestamps();

            $table->foreign('kategori_id')
                  ->references('id')
                  ->on('kategori_produk_tugas_13')
                  ->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('produk_tugas_13');
    }
};
