<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nama_divisi'])]
class Divisi extends Model
{
    protected $table = 'divisi';

    protected $primaryKey = 'id_divisi';

    public function pegawai(): HasMany
    {
        return $this->hasMany(Pegawai::class, 'id_divisi', 'id_divisi');
    }
}
