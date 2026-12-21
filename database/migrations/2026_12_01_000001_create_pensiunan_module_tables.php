<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('pensiunan')) {
            Schema::create('pensiunan', function (Blueprint $table) {
                $table->string('nip', 30)->primary();
                $table->string('nama', 100);
                $table->string('golongan', 30);
                $table->date('tanggal_masuk')->nullable();
                $table->date('tanggal_pensiunan');
                $table->string('status', 30);
                $table->timestamps();
                $table->string('nama_bank', 100)->nullable();
                $table->string('nomor_rekening', 30)->nullable();
                $table->string('nama_pemilik_rekening', 100)->nullable();
                $table->foreignId('id_user')->unique()->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
                $table->foreignId('id_hrd')->nullable()->constrained('users')->cascadeOnUpdate()->restrictOnDelete();
            });
        }

        if (! Schema::hasTable('gaji_pensiun')) {
            Schema::create('gaji_pensiun', function (Blueprint $table) {
                $table->id('id_gaji');
                $table->string('nip', 30)->unique();
                $table->string('jabatan', 100)->nullable();
                $table->decimal('pokok', 15, 2)->nullable();
                $table->decimal('tunjangan', 15, 2)->nullable();
                $table->decimal('total', 15, 2);
                $table->timestamps();

                $table->foreign('nip')->references('nip')->on('pensiunan')->cascadeOnUpdate()->restrictOnDelete();
            });
        }

        if (! Schema::hasTable('aturan_perhitungan')) {
            Schema::create('aturan_perhitungan', function (Blueprint $table) {
                $table->id('id_aturan');
                $table->unsignedSmallInteger('min_bulan');
                $table->unsignedSmallInteger('max_bulan')->nullable();
                $table->unsignedTinyInteger('bulan_up');
                $table->unsignedTinyInteger('bulan_upmk');
                $table->decimal('faktor_up', 5, 2)->default(2.00);
                $table->decimal('faktor_upmk', 5, 2)->default(1.00);
                $table->date('mulai');
                $table->date('sampai')->nullable();
                $table->timestamps();

                $table->index(['min_bulan', 'max_bulan'], 'idx_aturan_masa_kerja');
            });
        }

        if (! Schema::hasTable('perhitungan_pensiun')) {
            Schema::create('perhitungan_pensiun', function (Blueprint $table) {
                $table->id('id_perhitungan');
                $table->string('nip', 30);
                $table->unsignedBigInteger('id_gaji');
                $table->unsignedBigInteger('id_aturan');
                $table->foreignId('id_keuangan')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
                $table->dateTime('tanggal')->useCurrent();
                $table->unsignedSmallInteger('masa_kerja');
                $table->unsignedSmallInteger('masa_kerja_bulat');
                $table->decimal('total_upah', 15, 2);
                $table->unsignedTinyInteger('bulan_up');
                $table->unsignedTinyInteger('bulan_upmk');
                $table->decimal('faktor_up', 5, 2);
                $table->decimal('faktor_upmk', 5, 2);
                $table->decimal('up', 16, 2);
                $table->decimal('upmk', 16, 2);
                $table->decimal('total', 16, 2);

                $table->index(['nip', 'tanggal'], 'idx_perhitungan_nip_tanggal');
                $table->foreign('nip')->references('nip')->on('pensiunan')->cascadeOnUpdate()->restrictOnDelete();
                $table->foreign('id_gaji')->references('id_gaji')->on('gaji_pensiun')->cascadeOnUpdate()->restrictOnDelete();
                $table->foreign('id_aturan')->references('id_aturan')->on('aturan_perhitungan')->cascadeOnUpdate()->restrictOnDelete();
            });
        }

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
    }

    public function down(): void
    {
        Schema::dropIfExists('rekap_pencairan');
        Schema::dropIfExists('histori_pembayaran');
        Schema::dropIfExists('perhitungan_pensiun');
        Schema::dropIfExists('aturan_perhitungan');
        Schema::dropIfExists('gaji_pensiun');
        Schema::dropIfExists('pensiunan');
    }
};
