<?php

namespace Database\Seeders;

use App\Models\Bpjs;
use App\Models\Divisi;
use App\Models\GolonganKelas;
use App\Models\Jabatan;
use App\Models\Keluarga;
use App\Models\KlaimException;
use App\Models\NaikKelas;
use App\Models\Pegawai;
use App\Models\PotonganGaji;
use App\Models\RiwayatKeluarga;
use App\Models\TagihanRs;
use App\Models\TarifKelas;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            return;
        }

        $operasional = Divisi::query()->firstOrCreate(['nama_divisi' => 'Operasional']);
        $keuangan = Divisi::query()->firstOrCreate(['nama_divisi' => 'Keuangan']);
        Divisi::query()->firstOrCreate(['nama_divisi' => 'Teknologi']);
        Divisi::query()->firstOrCreate(['nama_divisi' => 'SDM']);

        $staf = Jabatan::query()->firstOrCreate(['nama_jabatan' => 'Staf']);
        $analis = Jabatan::query()->firstOrCreate(['nama_jabatan' => 'Analis']);
        $tarif1 = TarifKelas::query()->firstOrCreate(['kelas_bpjs' => 1], ['tarif_per_orang' => 0]);
        if (! GolonganKelas::query()->where('id_tarif', $tarif1->id_tarif)->exists()) {
            $tarif1->update(['tarif_per_orang' => 0]);
        }
        $tarif2 = TarifKelas::query()->firstOrCreate(['kelas_bpjs' => 2], ['tarif_per_orang' => 100000]);
        $tarif3 = TarifKelas::query()->firstOrCreate(['kelas_bpjs' => 3], ['tarif_per_orang' => 80000]);
        $golongan1 = GolonganKelas::query()->firstOrCreate(['nama_golongan' => 'G1'], ['id_tarif' => $tarif2->id_tarif]);
        $golongan2 = GolonganKelas::query()->firstOrCreate(['nama_golongan' => 'G2'], ['id_tarif' => $tarif3->id_tarif]);
        GolonganKelas::query()->firstOrCreate(['nama_golongan' => 'G3'], ['id_tarif' => $tarif1->id_tarif]);

        $raka = Pegawai::query()->firstOrCreate(['nip' => 'PG001'], [
            'nama' => 'Raka Pratama', 'jenis_kelamin' => 'L', 'tanggal_lahir' => '1990-05-14',
            'pendidikan_terakhir' => 'S1', 'tanggal_mulai_kerja' => '2018-02-01',
            'status_pernikahan' => 'Menikah', 'no_hp' => '081234560001',
            'id_divisi' => $operasional->id_divisi, 'id_jabatan' => $staf->id_jabatan, 'id_golongan' => $golongan1->id_golongan,
        ]);
        $sinta = Pegawai::query()->firstOrCreate(['nip' => 'PG002'], [
            'nama' => 'Sinta Lestari', 'jenis_kelamin' => 'P', 'tanggal_lahir' => '1993-08-21',
            'pendidikan_terakhir' => 'S1', 'tanggal_mulai_kerja' => '2020-06-15',
            'status_pernikahan' => 'Belum menikah', 'no_hp' => '081234560002',
            'id_divisi' => $keuangan->id_divisi, 'id_jabatan' => $analis->id_jabatan, 'id_golongan' => $golongan2->id_golongan,
        ]);

        $dina = Keluarga::query()->firstOrCreate(['nip' => $raka->nip, 'nama' => 'Dina Pratama'], [
            'hubungan' => 'Pasangan', 'status_aktif' => true, 'tanggal_mulai_aktif' => '2017-10-02',
        ]);
        $arka = Keluarga::query()->firstOrCreate(['nip' => $raka->nip, 'nama' => 'Arka Pratama'], [
            'hubungan' => 'Anak', 'status_aktif' => true, 'tanggal_mulai_aktif' => '2026-11-03',
        ]);
        RiwayatKeluarga::query()->firstOrCreate(['id_keluarga' => $arka->id_keluarga, 'jenis_perubahan' => 'Kelahiran'], [
            'tanggal_perubahan' => '2026-11-03', 'keterangan' => 'Pencatatan kelahiran dalam data simulasi.',
        ]);

        $rakaBpjs = Bpjs::query()->firstOrCreate(['nip' => $raka->nip, 'periode' => '2026-11'], [
            'kelas_bpjs' => 2, 'jumlah_tanggungan' => 3, 'tarif_per_orang' => 100000,
            'persentase_perusahaan' => 60, 'total_premi' => 300000, 'subsidi_perusahaan' => 180000,
            'potongan_pegawai' => 120000, 'biaya_tambahan' => 250000,
            'gaji_pokok_eksternal' => 5000000, 'status_proses' => 'final',
        ]);
        $sintaBpjs = Bpjs::query()->firstOrCreate(['nip' => $sinta->nip, 'periode' => '2026-11'], [
            'kelas_bpjs' => 3, 'jumlah_tanggungan' => 1, 'tarif_per_orang' => 80000,
            'persentase_perusahaan' => 60, 'total_premi' => 80000, 'subsidi_perusahaan' => 48000,
            'potongan_pegawai' => 32000, 'biaya_tambahan' => 0,
            'gaji_pokok_eksternal' => 4500000, 'status_proses' => 'final',
        ]);

        $bill = TagihanRs::query()->firstOrCreate(['nip' => $raka->nip, 'nama_rs' => 'RS Contoh Sejahtera'], [
            'total_tagihan' => 1500000, 'ditanggung_bpjs' => 1300000, 'selisih_biaya' => 200000,
            'status_bayar' => 'Belum bayar', 'tanggal_tagihan' => '2026-11-18', 'status_pembebanan' => 'disetujui_pegawai',
        ]);
        KlaimException::query()->firstOrCreate(['nip' => $raka->nip, 'jenis_klaim' => 'Obat di luar tanggungan'], [
            'jumlah_biaya' => 150000, 'status_persetujuan' => 'Disetujui', 'penanggung_jawab' => 'Perusahaan', 'tanggal_kejadian' => '2026-11-10',
        ]);
        NaikKelas::query()->firstOrCreate(['nip' => $raka->nip, 'tanggal_kejadian' => '2026-11-18'], [
            'kelas_asal' => 2, 'kelas_tujuan' => 1, 'alasan' => 'Darurat/kelas penuh', 'selisih_tarif' => 100000, 'penanggung_selisih' => 'Perusahaan',
        ]);

        $rakaDeduction = PotonganGaji::query()->firstOrCreate(['id_bpjs' => $rakaBpjs->id_bpjs], [
            'potongan_bpjs' => 120000, 'potongan_selisih_rs' => 200000, 'total_potongan' => 320000, 'difinalisasi_pada' => now(),
        ]);
        PotonganGaji::query()->firstOrCreate(['id_bpjs' => $sintaBpjs->id_bpjs], [
            'potongan_bpjs' => 32000, 'potongan_selisih_rs' => 0, 'total_potongan' => 32000, 'difinalisasi_pada' => now(),
        ]);
        $rakaDeduction->items()->firstOrCreate(['sumber_tipe' => 'tagihan_rs', 'sumber_id' => $bill->id_tagihan], [
            'nominal' => 200000, 'keterangan' => 'Selisih RS yang disetujui untuk simulasi periode November 2026.',
        ]);

        User::query()->updateOrCreate(['username' => 'admin.sdm'], [
            'name' => 'Aditya Pranata', 'email' => 'admin.sdm@example.test', 'role' => 'admin',
            'password' => Hash::make((string) env('DEMO_ADMIN_PASSWORD', 'password')),
        ]);
        User::query()->updateOrCreate(['username' => 'pimpinan'], [
            'name' => 'Pimpinan Perusahaan', 'email' => 'pimpinan@example.test', 'role' => 'pimpinan',
            'password' => Hash::make((string) env('DEMO_LEADERSHIP_PASSWORD', 'password')),
        ]);
    }
}
