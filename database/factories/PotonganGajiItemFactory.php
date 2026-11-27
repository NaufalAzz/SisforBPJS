<?php

namespace Database\Factories;

use App\Models\PotonganGaji;
use App\Models\PotonganGajiItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PotonganGajiItem>
 */
class PotonganGajiItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return ['id_potongan' => PotonganGaji::factory(), 'sumber_tipe' => 'tagihan_rs', 'sumber_id' => fake()->unique()->numberBetween(100000, 999999), 'nominal' => fake()->numberBetween(25000, 250000), 'keterangan' => fake()->sentence(6)];
    }
}
