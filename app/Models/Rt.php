<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['dusun_id', 'nomor_rt', 'nama_ketua_rt'])]
class Rt extends Model
{
    use HasFactory;

    public function dusun(): BelongsTo
    {
        return $this->belongsTo(Dusun::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function fasilitas(): HasMany
    {
        return $this->hasMany(Fasilitas::class);
    }
}
