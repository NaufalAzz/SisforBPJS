<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['id_keluarga', 'jenis_perubahan', 'tanggal_perubahan', 'keterangan'])]
class RiwayatKeluarga extends Model
{
    protected $table = 'riwayat_keluarga';

    protected $primaryKey = 'id_riwayat';

    protected function casts(): array
    {
        return ['tanggal_perubahan' => 'date'];
    }

    public function keluarga(): BelongsTo
    {
        return $this->belongsTo(Keluarga::class, 'id_keluarga', 'id_keluarga');
    }
}
