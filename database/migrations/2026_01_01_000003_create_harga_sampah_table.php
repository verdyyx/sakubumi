<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('harga_sampah', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_sampah_id')->constrained('kategori_sampah')->restrictOnDelete();
            $table->unsignedBigInteger('harga_per_kg');
            $table->dateTime('berlaku_mulai')->index();
            $table->foreignId('dibuat_oleh')->constrained('users')->restrictOnDelete();
            $table->timestamps();

            $table->index(['kategori_sampah_id', 'berlaku_mulai'], 'idx_harga_kategori_berlaku');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('harga_sampah');
    }
};
