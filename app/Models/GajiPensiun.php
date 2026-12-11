<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GajiPensiun extends Model
{
    protected $table = 'gaji_pensiun';

    protected $primaryKey = 'id_gaji';

    protected $fillable = [
        'nip',
        'jabatan',
        'pokok',
        'tunjangan',
        'total',
    ];

    protected function casts(): array
    {
        return [
            'pokok' => 'decimal:2',
            'tunjangan' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function pensiunan(): BelongsTo
    {
        return $this->belongsTo(Pensiunan::class, 'nip', 'nip');
    }

    public function perhitungan(): HasMany
    {
        return $this->hasMany(PerhitunganPensiun::class, 'id_gaji', 'id_gaji');
    }
}
