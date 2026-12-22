<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'pengaduan_id',
    'user_id',
    'role_verifikator',
    'aksi',
    'catatan',
    'foto_bukti',
])]
class LogVerifikasi extends Model
{
    use HasFactory;

    protected $table = 'log_verifikasis';

    public const UPDATED_AT = null;

    public const AKSI_LABELS = [
        'setujui' => 'Disetujui',
        'tolak' => 'Ditolak',
        'proses' => 'Diproses',
        'selesai' => 'Selesai Ditangani',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function pengaduan(): BelongsTo
    {
        return $this->belongsTo(Pengaduan::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function aksiLabel(): string
    {
        return self::AKSI_LABELS[$this->aksi] ?? ucfirst($this->aksi);
    }
}
