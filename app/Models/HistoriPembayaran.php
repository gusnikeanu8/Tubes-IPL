<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoriPembayaran extends Model
{
    public const STATUS_BERHASIL = 'Berhasil';

    public const STATUS_GAGAL = 'Gagal';

    public const STATUS_DIPROSES = 'Diproses';

    public const STATUSES = [
        self::STATUS_BERHASIL,
        self::STATUS_GAGAL,
        self::STATUS_DIPROSES,
    ];

    protected $table = 'histori_pembayaran';

    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'nip',
        'id_perhitungan',
        'tanggal',
        'jumlah',
        'status',
        'id_keuangan',
        'no_referensi',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jumlah' => 'decimal:2',
        ];
    }

    public function pensiunan(): BelongsTo
    {
        return $this->belongsTo(Pensiunan::class, 'nip', 'nip');
    }

    public function perhitungan(): BelongsTo
    {
        return $this->belongsTo(PerhitunganPensiun::class, 'id_perhitungan', 'id_perhitungan');
    }

    public function keuangan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_keuangan', 'id');
    }
}
