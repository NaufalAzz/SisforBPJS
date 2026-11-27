<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['nip', 'kelas_asal', 'kelas_tujuan', 'alasan', 'selisih_tarif', 'penanggung_selisih', 'tanggal_kejadian'])]
class NaikKelas extends Model
{
    protected $table = 'naik_kelas';

    protected $primaryKey = 'id_naik_kelas';

    protected function casts(): array
    {
        return ['selisih_tarif' => 'decimal:2', 'tanggal_kejadian' => 'date'];
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'nip', 'nip');
    }
}
