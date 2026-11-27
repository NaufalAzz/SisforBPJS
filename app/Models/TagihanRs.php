<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['nip', 'nama_rs', 'total_tagihan', 'ditanggung_bpjs', 'selisih_biaya', 'status_bayar', 'tanggal_tagihan', 'status_pembebanan'])]
class TagihanRs extends Model
{
    protected $table = 'tagihan_rs';

    protected $primaryKey = 'id_tagihan';

    protected function casts(): array
    {
        return ['total_tagihan' => 'decimal:2', 'ditanggung_bpjs' => 'decimal:2', 'selisih_biaya' => 'decimal:2', 'tanggal_tagihan' => 'date'];
    }

    public function pegawai(): BelongsTo
    {
        return $this->belongsTo(Pegawai::class, 'nip', 'nip');
    }

    public function potonganItem(): HasOne
    {
        return $this->hasOne(PotonganGajiItem::class, 'sumber_id', 'id_tagihan')
            ->where('sumber_tipe', 'tagihan_rs');
    }
}
