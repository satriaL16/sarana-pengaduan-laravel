<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['siswa_id', 'kategori_id', 'lokasi', 'ket', 'foto_path'])]
class InputAspirasi extends Model
{
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    public function aspirasi(): HasOne
    {
        return $this->hasOne(Aspirasi::class);
    }
}
