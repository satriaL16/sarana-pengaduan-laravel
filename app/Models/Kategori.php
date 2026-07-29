<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['ket_kategori'])]
class Kategori extends Model
{
    public function inputAspirasis(): HasMany
    {
        return $this->hasMany(InputAspirasi::class);
    }
    public function aspirasis(): HasMany
    {
        return $this->hasMany(Aspirasi::class);
    }
}
