<?php

namespace Database\Factories;

use App\Models\NaikKelas;
use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<NaikKelas>
 */
class NaikKelasFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return ['nip' => Pegawai::factory(), 'kelas_asal' => 3, 'kelas_tujuan' => 2, 'alasan' => 'Permintaan sendiri', 'selisih_tarif' => fake()->numberBetween(10000, 100000), 'penanggung_selisih' => 'Pegawai', 'tanggal_kejadian' => fake()->date()];
    }
}
