<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nip', 'nama', 'hubungan', 'status_aktif', 'tanggal_mulai_aktif', 'tanggal_akhir_aktif'])]
class Keluarga extends Model
{
    protected $table = 'keluarga';

    protected $primaryKey = 'id_keluarga';

    protected function casts(): array
    {
        return ['status_aktif' => 'boolean', 'tanggal_mulai_aktif' => 'date', 'tanggal_akhir_aktif' => 'date'];
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'nip', 'nip');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatKeluarga::class, 'id_keluarga', 'id_keluarga');
    }
}
