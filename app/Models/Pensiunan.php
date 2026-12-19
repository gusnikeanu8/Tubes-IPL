<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pensiunan extends Model
{
    protected $table = 'pensiunan';

    protected $primaryKey = 'nip';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'nip',
        'nama',
        'golongan',
        'tanggal_masuk',
        'tanggal_pensiunan',
        'status',
        'nama_bank',
        'nomor_rekening',
        'nama_pemilik_rekening',
        'id_user',
        'id_hrd',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk' => 'date',
            'tanggal_pensiunan' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function hrd(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_hrd', 'id');
    }

    public function gaji(): HasOne
    {
        return $this->hasOne(GajiPensiun::class, 'nip', 'nip');
    }

    public function perhitungan(): HasMany
    {
        return $this->hasMany(PerhitunganPensiun::class, 'nip', 'nip')
            ->orderByDesc('tanggal')
            ->orderByDesc('id_perhitungan');
    }

    public function perhitunganTerbaru(): HasOne
    {
        return $this->hasOne(PerhitunganPensiun::class, 'nip', 'nip')
            ->latestOfMany('id_perhitungan');
    }

    public function historiPembayaran(): HasMany
    {
        return $this->hasMany(HistoriPembayaran::class, 'nip', 'nip')
            ->orderByDesc('tanggal')
            ->orderByDesc('id_pembayaran');
    }

    public function berkas(): HasMany
    {
        return $this->hasMany(BerkasPensiunan::class, 'nip', 'nip')
            ->orderByDesc('tanggal_diajukan')
            ->orderByDesc('id_berkas');
    }
}
