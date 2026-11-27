<?php

namespace Database\Factories;

use App\Models\TarifKelas;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TarifKelas>
 */
class TarifKelasFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $class = fake()->unique()->randomElement([1, 2, 3]);

        return ['kelas_bpjs' => $class, 'tarif_per_orang' => $class === 1 ? 0 : fake()->randomElement([80000, 100000])];
    }
}
