<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('rekap_pencairan')) {
            Schema::create('rekap_pencairan', function (Blueprint $table) {
                $table->id('id_pencairan');
                $table->string('nip', 30);
                $table->unsignedBigInteger('id_perhitungan')->unique();
                $table->string('periode_bulan', 7);
                $table->date('tanggal_disetujui');
                $table->decimal('jumlah', 15, 2);
                $table->string('status', 30);
                $table->dateTime('tanggal_ekspor')->nullable();
                $table->timestamps();
                $table->foreignId('id_keuangan')->constrained('users')->cascadeOnUpdate()->restrictOnDelete();

                $table->index(['nip', 'periode_bulan'], 'idx_rekap_nip_periode');
                $table->index(['periode_bulan', 'status'], 'idx_rekap_periode_status');
                $table->foreign('nip')->references('nip')->on('pensiunan')->cascadeOnUpdate()->restrictOnDelete();
                $table->foreign('id_perhitungan')->references('id_perhitungan')->on('perhitungan_pensiun')->cascadeOnUpdate()->restrictOnDelete();
            });
        }

        if (Schema::hasTable('histori_pembayaran')) {
            Schema::dropIfExists('histori_pembayaran');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_pencairan');
    }
};
