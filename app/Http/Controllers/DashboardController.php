<?php

namespace App\Http\Controllers;

use App\Models\Bpjs;
use App\Models\KlaimException;
use App\Models\NaikKelas;
use App\Models\Pegawai;
use App\Models\TagihanRs;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $period = $request->string('periode', now()->format('Y-m'))->toString();
        abort_unless(preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $period) === 1, 422);

        $premiums = Bpjs::query()->with(['pegawai.divisi', 'pegawai.golongan.tarif'])
            ->where('periode', $period)->get();
        $periodEnd = CarbonImmutable::createFromFormat('Y-m', $period)->endOfMonth()->toDateString();
        $activeDependents = DB::table('keluarga')
            ->where(fn ($query) => $query->whereNull('tanggal_mulai_aktif')->orWhereDate('tanggal_mulai_aktif', '<=', $periodEnd))
            ->where(fn ($query) => $query->whereNull('tanggal_akhir_aktif')->where('status_aktif', true)->orWhereDate('tanggal_akhir_aktif', '>=', $periodEnd))
            ->count();
        $divisionTotals = $premiums->groupBy(fn (Bpjs $bpjs): string => $bpjs->pegawai->divisi->nama_divisi)
            ->map(fn ($items): int => (int) $items->sum('total_premi'));

        return view('dashboard', [
            'period' => $period,
            'employeeCount' => Pegawai::query()->count(),
            'participantCount' => $premiums->sum('jumlah_tanggungan'),
            'premiumTotal' => $premiums->sum('total_premi'),
            'companyTotal' => $premiums->sum('subsidi_perusahaan'),
            'employeeTotal' => $premiums->sum('potongan_pegawai'),
            'additionalTotal' => $premiums->sum('biaya_tambahan') + TagihanRs::query()->whereYear('tanggal_tagihan', substr($period, 0, 4))->whereMonth('tanggal_tagihan', substr($period, 5, 2))->sum('selisih_biaya'),
            'activeDependents' => $activeDependents,
            'divisionTotals' => $divisionTotals,
            'premiums' => $premiums,
            'claimTotal' => KlaimException::query()->where('status_persetujuan', 'Disetujui')->whereYear('tanggal_kejadian', substr($period, 0, 4))->whereMonth('tanggal_kejadian', substr($period, 5, 2))->sum('jumlah_biaya'),
            'unpaidBills' => TagihanRs::query()->whereIn('status_bayar', ['Belum bayar', 'Sebagian'])->whereYear('tanggal_tagihan', substr($period, 0, 4))->whereMonth('tanggal_tagihan', substr($period, 5, 2))->with('pegawai')->latest('id_tagihan')->limit(5)->get(),
            'recentClaims' => KlaimException::query()->with('pegawai')->latest('id_klaim')->limit(5)->get(),
            'upgradeTotal' => NaikKelas::query()->where('penanggung_selisih', 'Perusahaan')->whereYear('tanggal_kejadian', substr($period, 0, 4))->whereMonth('tanggal_kejadian', substr($period, 5, 2))->sum('selisih_tarif'),
        ]);
    }
}
