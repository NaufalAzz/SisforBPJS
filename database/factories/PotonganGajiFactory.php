<?php

namespace Database\Factories;

use App\Models\Bpjs;
use App\Models\PotonganGaji;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PotonganGaji>
 */
class PotonganGajiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $premiumDeduction = fake()->numberBetween(30000, 180000);

        return ['id_bpjs' => Bpjs::factory(), 'potongan_bpjs' => $premiumDeduction, 'potongan_selisih_rs' => 0, 'total_potongan' => $premiumDeduction, 'difinalisasi_pada' => null, 'difinalisasi_oleh' => null];
    }
}
