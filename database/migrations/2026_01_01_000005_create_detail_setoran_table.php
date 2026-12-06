<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_setoran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('setoran_id')->constrained('setoran')->restrictOnDelete();
            $table->foreignId('kategori_sampah_id')->constrained('kategori_sampah')->restrictOnDelete();
            $table->decimal('berat_perkiraan', 10, 2);
            $table->decimal('berat_aktual', 10, 2)->nullable();
            $table->unsignedBigInteger('harga_per_kg')->nullable();
            $table->unsignedBigInteger('subtotal')->nullable();
            $table->timestamps();

            $table->index(['setoran_id', 'kategori_sampah_id'], 'idx_detail_setoran_kategori');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_setoran');
    }
};
