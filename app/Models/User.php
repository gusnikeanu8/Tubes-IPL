<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['nama', 'email', 'password', 'role'])]
#[Hidden(['password'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function pensiunan(): HasOne
    {
        return $this->hasOne(Pensiunan::class, 'id_user', 'id');
    }

    public function pensiunanDikelolaHrd(): HasMany
    {
        return $this->hasMany(Pensiunan::class, 'id_hrd', 'id');
    }

    public function perhitunganKeuangan(): HasMany
    {
        return $this->hasMany(PerhitunganPensiun::class, 'id_keuangan', 'id');
    }

    public function rekapPencairanKeuangan(): HasMany
    {
        return $this->hasMany(RekapPencairan::class, 'id_keuangan', 'id');
    }
}
