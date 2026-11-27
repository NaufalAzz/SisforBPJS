<?php

namespace Database\Factories;

use App\Models\Bpjs;
use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Bpjs>
 */
class BpjsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tariff = fake()->randomElement([80000, 100000]);
        $participants = fake()->numberBetween(1, 4);
        $total = $tariff * $participants;
        $company = (int) round($total * 0.6);

        return ['nip' => Pegawai::factory(), 'periode' => fake()->dateTimeBetween('-12 months', 'now')->format('Y-m'), 'kelas_bpjs' => $tariff === 100000 ? 2 : 3, 'jumlah_tanggungan' => $participants, 'tarif_per_orang' => $tariff, 'persentase_perusahaan' => 60, 'total_premi' => $total, 'subsidi_perusahaan' => $company, 'potongan_pegawai' => $total - $company, 'biaya_tambahan' => 0, 'gaji_pokok_eksternal' => null, 'status_proses' => 'draft'];
    }
}
