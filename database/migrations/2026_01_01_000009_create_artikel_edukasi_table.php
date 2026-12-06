<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('artikel_edukasi', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 200);
            $table->string('slug', 220)->unique();
            $table->enum('kategori', ['pemilahan', 'pengolahan', 'pengurangan', 'daur_ulang', 'nilai_ekonomi', 'lainnya'])->index();
            $table->text('ringkasan');
            $table->longText('isi');
            $table->string('gambar')->nullable();
            $table->enum('status', ['draft', 'terbit'])->default('draft')->index();
            $table->foreignId('penulis_id')->constrained('users')->restrictOnDelete();
            $table->dateTime('diterbitkan_pada')->nullable()->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('artikel_edukasi');
    }
};
