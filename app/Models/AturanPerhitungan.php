<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AturanPerhitungan extends Model
{
    protected $table = 'aturan_perhitungan';

    protected $primaryKey = 'id_aturan';

    protected $fillable = [
        'min_bulan',
        'max_bulan',
        'bulan_up',
        'bulan_upmk',
        'faktor_up',
        'faktor_upmk',
        'mulai',
        'sampai',
    ];

    protected function casts(): array
    {
        return [
            'min_bulan' => 'integer',
            'max_bulan' => 'integer',
            'bulan_up' => 'integer',
            'bulan_upmk' => 'integer',
            'faktor_up' => 'decimal:2',
            'faktor_upmk' => 'decimal:2',
            'mulai' => 'date',
            'sampai' => 'date',
        ];
    }

    public function perhitungan(): HasMany
    {
        return $this->hasMany(PerhitunganPensiun::class, 'id_aturan', 'id_aturan');
    }
}
