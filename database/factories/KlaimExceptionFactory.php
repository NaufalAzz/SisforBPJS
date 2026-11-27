<?php

namespace Database\Factories;

use App\Models\KlaimException;
use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<KlaimException>
 */
class KlaimExceptionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return ['nip' => Pegawai::factory(), 'jenis_klaim' => fake()->words(3, true), 'jumlah_biaya' => fake()->numberBetween(25000, 500000), 'status_persetujuan' => 'Dalam Negosiasi', 'penanggung_jawab' => 'Pegawai', 'tanggal_kejadian' => fake()->date()];
    }
}
