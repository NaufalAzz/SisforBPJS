<?php

namespace App\Http\Controllers;

use App\Models\Bpjs;
use App\Models\KlaimException;
use App\Models\NaikKelas;
use App\Models\Pegawai;
use App\Models\PotonganGaji;
use App\Models\RiwayatKeluarga;
use App\Models\TagihanRs;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ReportController extends Controller
{
    private const REPORTS = [
        'O-01' => 'Data Pegawai dan Keluarga',
        'O-02' => 'Kelas BPJS Pegawai',
        'O-03' => 'Perubahan Data Keluarga',
        'O-04' => 'Premi BPJS Bulanan',
        'O-05' => 'Klaim Exception',
        'O-06' => 'Pengajuan Naik Kelas',
        'O-07' => 'Rekonsiliasi Tagihan Rumah Sakit',
        'O-08' => 'Potongan Gaji Bulanan',
        'O-09' => 'Rekapitulasi Premi per Divisi dan Perusahaan',
    ];

    public function index(): View
    {
        return view('reports.index', ['reports' => self::REPORTS]);
    }

    public function show(Request $request, string $code): View
    {
        abort_unless(isset(self::REPORTS[$code]), 404);
        $period = $request->string('periode', now()->format('Y-m'))->toString();
        abort_unless(preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $period) === 1, 422);

        $data = match ($code) {
            'O-01' => Pegawai::query()->with(['divisi', 'keluarga'])->orderBy('nip')->get(),
            'O-02' => Pegawai::query()->with(['divisi', 'golongan.tarif'])->orderBy('nip')->get(),
            'O-03' => RiwayatKeluarga::query()->with(['keluarga.pegawai.divisi'])->whereYear('tanggal_perubahan', substr($period, 0, 4))->whereMonth('tanggal_perubahan', substr($period, 5, 2))->orderByDesc('tanggal_perubahan')->get(),
            'O-04' => Bpjs::query()->with('pegawai.divisi')->where('periode', $period)->orderBy('nip')->get(),
            'O-05' => KlaimException::query()->with('pegawai.divisi')->whereYear('tanggal_kejadian', substr($period, 0, 4))->whereMonth('tanggal_kejadian', substr($period, 5, 2))->orderByDesc('id_klaim')->get(),
            'O-06' => NaikKelas::query()->with('pegawai.divisi')->whereYear('tanggal_kejadian', substr($period, 0, 4))->whereMonth('tanggal_kejadian', substr($period, 5, 2))->orderByDesc('id_naik_kelas')->get(),
            'O-07' => TagihanRs::query()->with('pegawai.divisi')->whereYear('tanggal_tagihan', substr($period, 0, 4))->whereMonth('tanggal_tagihan', substr($period, 5, 2))->orderByDesc('id_tagihan')->get(),
            'O-08' => PotonganGaji::query()->with(['bpjs.pegawai.divisi', 'items'])->whereHas('bpjs', fn ($query) => $query->where('periode', $period))->get(),
            'O-09' => Bpjs::query()->with('pegawai.divisi')->where('periode', $period)->get()->groupBy(fn (Bpjs $bpjs): string => $bpjs->pegawai->divisi->nama_divisi),
            default => throw new NotFoundHttpException,
        };

        return view('reports.show', [
            'code' => $code,
            'title' => self::REPORTS[$code],
            'data' => $data,
            'period' => $period,
        ]);
    }
}
