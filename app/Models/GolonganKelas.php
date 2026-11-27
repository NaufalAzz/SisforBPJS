<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_golongan', 'id_tarif'])]
class GolonganKelas extends Model
{
    protected $table = 'golongan_kelas';

    protected $primaryKey = 'id_golongan';

    public function tarif(): BelongsTo
    {
        return $this->belongsTo(TarifKelas::class, 'id_tarif', 'id_tarif');
    }

    public function pegawai(): HasMany
    {
        return $this->hasMany(Pegawai::class, 'id_golongan', 'id_golongan');
    }
}
