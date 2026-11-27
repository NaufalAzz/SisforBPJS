<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['id_potongan', 'sumber_tipe', 'sumber_id', 'nominal', 'keterangan'])]
class PotonganGajiItem extends Model
{
    protected $table = 'potongan_gaji_item';

    protected function casts(): array
    {
        return ['nominal' => 'decimal:2'];
    }

    public function potonganGaji(): BelongsTo
    {
        return $this->belongsTo(PotonganGaji::class, 'id_potongan', 'id_potongan');
    }
}
