<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pencairan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pencairan', 30)->unique();
            $table->foreignId('nasabah_id')->constrained('nasabah')->restrictOnDelete();
            $table->unsignedBigInteger('jumlah');
            $table->enum('metode', ['transfer_bank', 'e_wallet', 'tunai']);
            $table->string('nama_penyedia', 100)->nullable();
            $table->string('nomor_tujuan', 100)->nullable();
            $table->string('atas_nama', 120)->nullable();
            $table->enum('status', ['diajukan', 'disetujui', 'dibayar', 'ditolak'])->default('diajukan')->index();
            $table->text('catatan_admin')->nullable();
            $table->foreignId('diproses_oleh')->nullable()->constrained('users')->restrictOnDelete();
            $table->dateTime('diajukan_pada')->index();
            $table->dateTime('diproses_pada')->nullable();
            $table->timestamps();

            $table->index(['nasabah_id', 'status'], 'idx_pencairan_nasabah_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pencairan');
    }
};
