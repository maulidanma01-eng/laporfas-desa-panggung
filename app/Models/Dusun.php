<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode_dusun', 'nama_dusun'])]
class Dusun extends Model
{
    use HasFactory;

    public function rts(): HasMany
    {
        return $this->hasMany(Rt::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
