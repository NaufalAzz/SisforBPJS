<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['nip', 'periode', 'kelas_bpjs', 'jumlah_tanggungan', 'tarif_per_orang', 'persentase_perusahaan', 'total_premi', 'subsidi_perusahaan', 'potongan_pegawai', 'biaya_tambahan', 'gaji_pokok_eksternal', 'status_proses'])]
class Bpjs extends Model
{
    protected $table = 'bpjs';

    protected $primaryKey = 'id_bpjs';

    protected function casts(): array
    {
        return ['total_premi' => 'decimal:2', 'subsidi_perusahaan' => 'decimal:2', 'potongan_pegawai' => 'decimal:2', 'biaya_tambahan' => 'decimal:2', 'gaji_pokok_eksternal' => 'decimal:2'];
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'nip', 'nip');
    }

    public function potonganGaji(): HasOne
    {
        return $this->hasOne(PotonganGaji::class, 'id_bpjs', 'id_bpjs');
    }
}
