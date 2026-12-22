<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_jenis', 'ikon_marker', 'warna_marker'])]
class JenisFasilitas extends Model
{
    use HasFactory;

    protected $table = 'jenis_fasilitas';

    public function fasilitas(): HasMany
    {
        return $this->hasMany(Fasilitas::class);
    }
}
