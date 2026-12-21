<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RekapPencairan extends Model
{
    public const STATUS_DISETUJUI = 'Disetujui';

    public const STATUS_DIEKSPOR = 'Diekspor ke Pusat';

    public const STATUSES = [
        self::STATUS_DISETUJUI,
        self::STATUS_DIEKSPOR,
    ];

    protected $table = 'rekap_pencairan';

    protected $primaryKey = 'id_pencairan';

    protected $fillable = [
        'nip',
        'id_perhitungan',
        'periode_bulan',
        'tanggal_disetujui',
        'jumlah',
        'status',
        'tanggal_ekspor',
        'id_keuangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_disetujui' => 'date',
            'tanggal_ekspor' => 'datetime',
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
