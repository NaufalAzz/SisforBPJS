<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nip', 'nama', 'jenis_kelamin', 'tanggal_lahir', 'pendidikan_terakhir', 'tanggal_mulai_kerja', 'status_pernikahan', 'no_hp', 'id_divisi', 'id_jabatan', 'id_golongan'])]
class Pegawai extends Model
{
    protected $table = 'pegawai';

    protected $primaryKey = 'nip';

    public $incrementing = false;

    protected $keyType = 'string';

    protected function casts(): array
    {
        return ['tanggal_lahir' => 'date', 'tanggal_mulai_kerja' => 'date'];
    }

    public function divisi(): BelongsTo
    {
        return $this->belongsTo(Divisi::class, 'id_divisi', 'id_divisi');
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'id_jabatan', 'id_jabatan');
    }

    public function golongan(): BelongsTo
    {
        return $this->belongsTo(GolonganKelas::class, 'id_golongan', 'id_golongan');
    }

    public function keluarga(): HasMany
    {
        return $this->hasMany(Keluarga::class, 'nip', 'nip');
    }

    public function bpjs(): HasMany
    {
        return $this->hasMany(Bpjs::class, 'nip', 'nip');
    }

    public function tagihanRs(): HasMany
    {
        return $this->hasMany(TagihanRs::class, 'nip', 'nip');
    }

    public function klaim(): HasMany
    {
        return $this->hasMany(KlaimException::class, 'nip', 'nip');
    }

    public function pengajuanNaikKelas(): HasMany
    {
        return $this->hasMany(NaikKelas::class, 'nip', 'nip');
    }
}
