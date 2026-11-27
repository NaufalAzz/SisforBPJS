<?php

namespace Database\Factories;

use App\Models\Keluarga;
use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Keluarga>
 */
class KeluargaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return ['nip' => Pegawai::factory(), 'nama' => fake()->name(), 'hubungan' => fake()->randomElement(['Pasangan', 'Anak']), 'status_aktif' => true, 'tanggal_mulai_aktif' => fake()->date()];
    }
}
