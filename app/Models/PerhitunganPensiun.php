<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PerhitunganPensiun extends Model
{
    protected $table = 'perhitungan_pensiun';

    protected $primaryKey = 'id_perhitungan';

    public $timestamps = false;

    protected $fillable = [
        'nip',
        'id_gaji',
        'id_aturan',
        'id_keuangan',
        'tanggal',
        'masa_kerja',
        'masa_kerja_bulat',
        'total_upah',
        'bulan_up',
        'bulan_upmk',
        'faktor_up',
        'faktor_upmk',
        'up',
        'upmk',
        'total',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
            'masa_kerja' => 'integer',
            'masa_kerja_bulat' => 'integer',
            'total_upah' => 'decimal:2',
            'bulan_up' => 'integer',
            'bulan_upmk' => 'integer',
            'faktor_up' => 'decimal:2',
            'faktor_upmk' => 'decimal:2',
            'up' => 'decimal:2',
            'upmk' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function pensiunan(): BelongsTo
    {
        return $this->belongsTo(Pensiunan::class, 'nip', 'nip');
    }

    public function gaji(): BelongsTo
    {
        return $this->belongsTo(GajiPensiun::class, 'id_gaji', 'id_gaji');
    }

    public function aturan(): BelongsTo
    {
        return $this->belongsTo(AturanPerhitungan::class, 'id_aturan', 'id_aturan');
    }

    public function keuangan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_keuangan', 'id');
    }

    public function historiPembayaran(): HasMany
    {
        return $this->hasMany(HistoriPembayaran::class, 'id_perhitungan', 'id_perhitungan');
    }
}
