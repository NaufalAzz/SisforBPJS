<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kelas_bpjs', 'tarif_per_orang'])]
class TarifKelas extends Model
{
    protected $table = 'tarif_kelas';

    protected $primaryKey = 'id_tarif';

    protected function casts(): array
    {
        return ['kelas_bpjs' => 'integer', 'tarif_per_orang' => 'decimal:2'];
    }

    public function golongan(): HasMany
    {
        return $this->hasMany(GolonganKelas::class, 'id_tarif', 'id_tarif');
    }
}
