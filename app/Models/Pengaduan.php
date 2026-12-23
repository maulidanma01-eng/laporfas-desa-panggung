<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'kode_tiket',
    'user_id',
    'nama_pelapor',
    'alamat_pelapor',
    'no_hp_pelapor',
    'jenis_fasilitas_id',
    'fasilitas_id',
    'rt_id',
    'deskripsi',
    'tingkat_keparahan',
    'jumlah_titik',
    'foto_kerusakan',
    'foto_tambahan',
    'latitude',
    'longitude',
    'status',
])]
class Pengaduan extends Model
{
    use HasFactory;

    public const STATUS_LABELS = [
        'diterima' => 'Laporan Diterima',
        'verifikasi_rt' => 'Proses Verifikasi RT',
        'verifikasi_kadus' => 'Proses Verifikasi Kadus',
        'terverifikasi' => 'Laporan Terverifikasi',
        'diproses' => 'Proses Penanganan',
        'selesai' => 'Selesai Ditangani',
        'ditolak' => 'Ditolak',
    ];

    public const KEPARAHAN_LABELS = [
        'ringan' => 'Ringan',
        'sedang' => 'Sedang',
        'berat' => 'Berat',
    ];

    public const STATUS_FLOW = [
        'diterima',
        'verifikasi_rt',
        'verifikasi_kadus',
        'terverifikasi',
        'diproses',
        'selesai',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_titik' => 'integer',
            'foto_tambahan' => 'array',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jenisFasilitas(): BelongsTo
    {
        return $this->belongsTo(JenisFasilitas::class);
    }

    public function fasilitas(): BelongsTo
    {
        return $this->belongsTo(Fasilitas::class);
    }

    public function rt(): BelongsTo
    {
        return $this->belongsTo(Rt::class);
    }

    public function logVerifikasis(): HasMany
    {
        return $this->hasMany(LogVerifikasi::class)->orderBy('created_at')->orderBy('id');
    }

    public function scopeOwnedByWarga(Builder $query, User $user): Builder
    {
        $query->where('user_id', $user->id);

        if ($user->rt_id) {
            $query->where('rt_id', $user->rt_id);
        }

        return $query;
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function keparahanLabel(): string
    {
        return self::KEPARAHAN_LABELS[$this->tingkat_keparahan] ?? ucfirst($this->tingkat_keparahan);
    }

    public static function generateKodeTiket(): string
    {
        do {
            $kode = 'LPF-'.now()->format('Ymd').'-'.Str::upper(Str::random(4));
        } while (self::where('kode_tiket', $kode)->exists());

        return $kode;
    }
}
