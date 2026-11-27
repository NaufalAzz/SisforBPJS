<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['id_bpjs', 'potongan_bpjs', 'potongan_selisih_rs', 'total_potongan', 'difinalisasi_pada', 'difinalisasi_oleh'])]
class PotonganGaji extends Model
{
    protected $table = 'potongan_gaji';

    protected $primaryKey = 'id_potongan';

    protected function casts(): array
    {
        return ['potongan_bpjs' => 'decimal:2', 'potongan_selisih_rs' => 'decimal:2', 'total_potongan' => 'decimal:2', 'difinalisasi_pada' => 'datetime'];
    }

    public function bpjs(): BelongsTo
    {
        return $this->belongsTo(Bpjs::class, 'id_bpjs', 'id_bpjs');
    }

    public function items(): HasMany
    {
        return $this->hasMany(PotonganGajiItem::class, 'id_potongan', 'id_potongan');
    }
}
