<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'jenis_fasilitas_id',
    'rt_id',
    'kode_fasilitas',
    'nama_fasilitas',
    'alamat_lokasi',
    'latitude',
    'longitude',
    'kondisi_awal',
])]
class Fasilitas extends Model
{
    use HasFactory;

    protected $table = 'fasilitas';

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function jenisFasilitas(): BelongsTo
    {
        return $this->belongsTo(JenisFasilitas::class);
    }

    public function rt(): BelongsTo
    {
        return $this->belongsTo(Rt::class);
    }

    public function pengaduans(): HasMany
    {
        return $this->hasMany(Pengaduan::class);
    }
}
