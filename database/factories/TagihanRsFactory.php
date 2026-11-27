<?php

namespace Database\Factories;

use App\Models\Pegawai;
use App\Models\TagihanRs;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TagihanRs>
 */
class TagihanRsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $total = fake()->numberBetween(200000, 5000000);
        $covered = fake()->numberBetween(100000, $total);

        return ['nip' => Pegawai::factory(), 'nama_rs' => 'RS '.fake()->company(), 'total_tagihan' => $total, 'ditanggung_bpjs' => $covered, 'selisih_biaya' => $total - $covered, 'status_bayar' => 'Belum bayar', 'tanggal_tagihan' => fake()->date(), 'status_pembebanan' => 'belum_ditinjau'];
    }
}
