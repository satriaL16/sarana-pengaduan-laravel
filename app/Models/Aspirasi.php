<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'input_aspirasi_id',
    'kategori_id',
    'status',
    'feedback',
    'foto_proses_path',
    'foto_selesai_path',
])]
class Aspirasi extends Model
{
    public function inputAspirasi(): BelongsTo
    {
        return $this->belongsTo(InputAspirasi::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }
}
