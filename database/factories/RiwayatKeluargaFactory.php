<?php

namespace Database\Factories;

use App\Models\Keluarga;
use App\Models\RiwayatKeluarga;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RiwayatKeluarga>
 */
class RiwayatKeluargaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return ['id_keluarga' => Keluarga::factory(), 'jenis_perubahan' => fake()->randomElement(['Kelahiran', 'Perubahan data']), 'tanggal_perubahan' => fake()->date(), 'keterangan' => fake()->sentence()];
    }
}
