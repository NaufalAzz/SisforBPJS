<?php

namespace Database\Factories;

use App\Models\Divisi;
use App\Models\GolonganKelas;
use App\Models\Jabatan;
use App\Models\Pegawai;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pegawai>
 */
class PegawaiFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nip' => fake()->unique()->numerify('PG#####'),
            'nama' => fake()->name(),
            'jenis_kelamin' => fake()->randomElement(['L', 'P']),
            'tanggal_lahir' => fake()->dateTimeBetween('-55 years', '-20 years')->format('Y-m-d'),
            'pendidikan_terakhir' => fake()->randomElement(['SMA', 'D3', 'S1', 'S2']),
            'tanggal_mulai_kerja' => fake()->dateTimeBetween('-15 years', '-1 year')->format('Y-m-d'),
            'status_pernikahan' => fake()->randomElement(['Menikah', 'Belum menikah', 'Cerai']),
            'no_hp' => fake()->numerify('08##########'),
            'id_divisi' => Divisi::factory(),
            'id_jabatan' => Jabatan::factory(),
            'id_golongan' => GolonganKelas::factory(),
        ];
    }
}
