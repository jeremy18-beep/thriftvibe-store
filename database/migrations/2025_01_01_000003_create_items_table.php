<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('etalase_id')
                ->constrained('etalases')
                ->onDelete('cascade');
            $table->string('nama_barang', 150);
            $table->string('merek', 100);
            $table->string('ukuran', 50);
            $table->string('kondisi', 80);
            $table->unsignedBigInteger('harga');
            $table->unsignedInteger('stok')->default(1);
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
