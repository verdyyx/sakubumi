<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_saldo', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dompet_id')->constrained('dompet')->restrictOnDelete();
            $table->enum('jenis', ['setoran', 'pencairan', 'pengembalian', 'penyesuaian'])->index();
            $table->unsignedBigInteger('jumlah');
            $table->unsignedBigInteger('saldo_sebelum');
            $table->unsignedBigInteger('saldo_sesudah');
            $table->string('referensi_type', 100)->nullable();
            $table->unsignedBigInteger('referensi_id')->nullable();
            $table->text('keterangan');
            $table->foreignId('dibuat_oleh')->constrained('users')->restrictOnDelete();
            $table->timestamp('created_at')->useCurrent()->index();

            $table->index(['dompet_id', 'created_at'], 'idx_transaksi_dompet_tanggal');
            $table->index(['referensi_type', 'referensi_id'], 'idx_transaksi_referensi');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_saldo');
    }
};
