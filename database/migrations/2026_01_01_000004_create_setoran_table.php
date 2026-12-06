<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('setoran', function (Blueprint $table) {
            $table->id();
            $table->string('kode_setoran', 30)->unique();
            $table->foreignId('nasabah_id')->constrained('nasabah')->restrictOnDelete();
            $table->enum('status', ['diajukan', 'ditimbang', 'selesai', 'ditolak', 'dibatalkan'])->default('diajukan')->index();
            $table->text('catatan_nasabah')->nullable();
            $table->text('catatan_petugas')->nullable();
            $table->text('alasan_penolakan')->nullable();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignId('divalidasi_oleh')->nullable()->constrained('users')->restrictOnDelete();
            $table->dateTime('diajukan_pada')->index();
            $table->dateTime('ditimbang_pada')->nullable();
            $table->dateTime('divalidasi_pada')->nullable();
            $table->unsignedBigInteger('total_nilai')->default(0);
            $table->decimal('total_berat_aktual', 10, 2)->nullable();
            $table->timestamps();

            $table->index(['nasabah_id', 'status'], 'idx_setoran_nasabah_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('setoran');
    }
};
