<?php

namespace App\Services;

final class PerhitunganPremi
{
    /**
     * @return array{jumlah_tanggungan: int, total_premi: int, subsidi_perusahaan: int, potongan_pegawai: int}
     */
    public function hitung(int $anggotaKeluargaAktif, int $tarifPerOrang, int $persentasePerusahaan = 60): array
    {
        if ($anggotaKeluargaAktif < 0 || $tarifPerOrang < 0 || $persentasePerusahaan < 0 || $persentasePerusahaan > 100) {
            throw new \InvalidArgumentException('Nilai perhitungan premi tidak valid.');
        }

        $jumlahTanggungan = $anggotaKeluargaAktif + 1;
        $totalPremi = $jumlahTanggungan * $tarifPerOrang;
        $subsidiPerusahaan = intdiv(($totalPremi * $persentasePerusahaan) + 50, 100);

        return [
            'jumlah_tanggungan' => $jumlahTanggungan,
            'total_premi' => $totalPremi,
            'subsidi_perusahaan' => $subsidiPerusahaan,
            'potongan_pegawai' => $totalPremi - $subsidiPerusahaan,
        ];
    }
}
