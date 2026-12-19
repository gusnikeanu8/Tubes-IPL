<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BerkasPensiunan extends Model
{
    public const STATUS_MENUNGGU = 'Menunggu';

    public const STATUS_DISETUJUI = 'Disetujui';

    public const STATUS_DITOLAK = 'Ditolak';

    public const STATUSES = [
        self::STATUS_MENUNGGU,
        self::STATUS_DISETUJUI,
        self::STATUS_DITOLAK,
    ];

    public const JENIS_OPTIONS = [
        'SK Pensiun',
        'Buku Tabungan & Rekening',
        'Kartu Keluarga',
        'Surat Pengantar Pensiun',
        'KTP',
    ];

    public const ALLOWED_EXTENSIONS = ['pdf', 'jpg', 'jpeg', 'png'];

    public const MAX_SIZE_KB = 5120;

    protected $table = 'berkas_pensiunan';

    protected $primaryKey = 'id_berkas';

    protected $fillable = [
        'nip',
        'jenis_berkas',
        'nama_file_asli',
        'path_file',
        'mime_type',
        'ukuran_file',
        'keterangan',
        'status',
        'catatan_hrd',
        'tanggal_diajukan',
        'verified_by',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'ukuran_file' => 'integer',
            'tanggal_diajukan' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    public function pensiunan(): BelongsTo
    {
        return $this->belongsTo(Pensiunan::class, 'nip', 'nip');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by', 'id');
    }

    public function isMenunggu(): bool
    {
        return strcasecmp($this->status, self::STATUS_MENUNGGU) === 0;
    }

    public function isDisetujui(): bool
    {
        return strcasecmp($this->status, self::STATUS_DISETUJUI) === 0;
    }

    public function isDitolak(): bool
    {
        return strcasecmp($this->status, self::STATUS_DITOLAK) === 0;
    }

    public function dapatDihapusOlehPensiunan(): bool
    {
        return ! $this->isDisetujui();
    }

    public function getUkuranLabelAttribute(): string
    {
        $bytes = $this->ukuran_file;

        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2, ',', '.').' MB';
        }

        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1, ',', '.').' KB';
        }

        return $bytes.' B';
    }
}
