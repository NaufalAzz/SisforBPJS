<?php

namespace Database\Factories;

use App\Models\GolonganKelas;
use App\Models\TarifKelas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GolonganKelas>
 */
class GolonganKelasFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return ['nama_golongan' => fake()->unique()->bothify('G##'), 'id_tarif' => TarifKelas::factory()];
    }
}
