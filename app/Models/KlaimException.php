<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['nip', 'jenis_klaim', 'jumlah_biaya', 'status_persetujuan', 'penanggung_jawab', 'tanggal_kejadian'])]
class KlaimException extends Model
{
    protected $table = 'klaim_exception';

    protected $primaryKey = 'id_klaim';

    protected function casts(): array
    {
        return ['jumlah_biaya' => 'decimal:2', 'tanggal_kejadian' => 'date'];
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'nip', 'nip');
    }
}
