<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('berkas_pensiunan')) {
            $nipCharset = null;
            $nipCollation = null;

            if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true) && Schema::hasTable('pensiunan')) {
                $column = DB::selectOne(
                    'SELECT CHARACTER_SET_NAME AS charset_name, COLLATION_NAME AS collation_name
                     FROM information_schema.COLUMNS
                     WHERE TABLE_SCHEMA = DATABASE()
                       AND TABLE_NAME = ?
                       AND COLUMN_NAME = ?',
                    ['pensiunan', 'nip'],
                );

                $nipCharset = $column?->charset_name ?: null;
                $nipCollation = $column?->collation_name ?: null;
            }

            Schema::create('berkas_pensiunan', function (Blueprint $table) use ($nipCharset, $nipCollation) {
                $table->id('id_berkas');

                $nipColumn = $table->string('nip', 30);
                if ($nipCharset !== null) {
                    $nipColumn->charset($nipCharset);
                }
                if ($nipCollation !== null) {
                    $nipColumn->collation($nipCollation);
                }

                $table->string('jenis_berkas', 100);
                $table->string('nama_file_asli', 255);
                $table->string('path_file', 255);
                $table->string('mime_type', 100);
                $table->unsignedInteger('ukuran_file');
                $table->text('keterangan')->nullable();
                $table->string('status', 30)->default('Menunggu');
                $table->text('catatan_hrd')->nullable();
                $table->date('tanggal_diajukan');
                $table->foreignId('verified_by')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
                $table->timestamp('verified_at')->nullable();
                $table->timestamps();

                $table->index(['nip', 'status'], 'idx_berkas_nip_status');
                $table->index(['status', 'tanggal_diajukan'], 'idx_berkas_status_tanggal');
                $table->foreign('nip')->references('nip')->on('pensiunan')->cascadeOnUpdate()->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('berkas_pensiunan');
    }
};
