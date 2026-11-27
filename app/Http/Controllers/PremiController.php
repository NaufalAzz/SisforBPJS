<?php

namespace App\Http\Controllers;

use App\Models\Bpjs;
use App\Models\Keluarga;
use App\Models\Pegawai;
use App\Services\PerhitunganPremi;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PremiController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->string('periode', now()->format('Y-m'))->toString();
        abort_unless(preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $period) === 1, 422);
        $premiums = Bpjs::query()->with('pegawai.divisi')->where('periode', $period)
            ->when($request->filled('divisi'), fn ($query) => $query->whereHas('pegawai', fn ($staff) => $staff->where('id_divisi', $request->integer('divisi'))))
            ->when($request->filled('kelas'), fn ($query) => $query->where('kelas_bpjs', $request->integer('kelas')))
            ->orderBy('nip')->paginate(15)->withQueryString();

        return view('premi.index', [
            'period' => $period,
            'premiums' => $premiums,
            'employees' => Pegawai::query()->orderBy('nama')->get(),
            'divisions' => DB::table('divisi')->orderBy('nama_divisi')->get(),
            'totals' => Bpjs::query()->where('periode', $period)->selectRaw('SUM(jumlah_tanggungan) participants, SUM(total_premi) premium, SUM(subsidi_perusahaan) company, SUM(potongan_pegawai) employee')->first(),
        ]);
    }

    public function store(Request $request, PerhitunganPremi $calculator): RedirectResponse
    {
        $validated = $request->validate([
            'nip' => ['required', 'string', Rule::exists('pegawai', 'nip')],
            'periode' => ['required', 'date_format:Y-m'],
            'biaya_tambahan' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
        ]);
        $pegawai = Pegawai::query()->with('golongan.tarif')->findOrFail($validated['nip']);
        $cutoff = CarbonImmutable::createFromFormat('Y-m', $validated['periode'])->endOfMonth()->toDateString();
        $activeDependents = Keluarga::query()->where('nip', $pegawai->nip)
            ->where(fn ($query) => $query->whereNull('tanggal_mulai_aktif')->orWhereDate('tanggal_mulai_aktif', '<=', $cutoff))
            ->where(fn ($query) => $query->whereNull('tanggal_akhir_aktif')->where('status_aktif', true)->orWhereDate('tanggal_akhir_aktif', '>=', $cutoff))
            ->count();
        $tariff = $pegawai->golongan->tarif;
        abort_if($tariff->kelas_bpjs === 1, 422, 'Tarif kelas 1 merupakan placeholder dan belum dapat digunakan untuk menghitung premi.');
        $calculation = $calculator->hitung($activeDependents, (int) $tariff->tarif_per_orang);

        $premium = DB::transaction(function () use ($pegawai, $validated, $tariff, $calculation): Bpjs {
            $existing = Bpjs::query()->where('nip', $pegawai->nip)->where('periode', $validated['periode'])->lockForUpdate()->first();
            if ($existing && $existing->status_proses === 'final') {
                abort(409, 'Premi periode ini sudah difinalisasi.');
            }

            return Bpjs::query()->updateOrCreate(
                ['nip' => $pegawai->nip, 'periode' => $validated['periode']],
                [
                    'kelas_bpjs' => $tariff->kelas_bpjs,
                    'jumlah_tanggungan' => $calculation['jumlah_tanggungan'],
                    'tarif_per_orang' => $tariff->tarif_per_orang,
                    'persentase_perusahaan' => 60,
                    'total_premi' => $calculation['total_premi'],
                    'subsidi_perusahaan' => $calculation['subsidi_perusahaan'],
                    'potongan_pegawai' => $calculation['potongan_pegawai'],
                    'biaya_tambahan' => $validated['biaya_tambahan'] ?? 0,
                    'status_proses' => 'draft',
                ],
            );
        });

        return redirect()->route('premi.index', ['periode' => $premium->periode])->with('success', 'Premi berhasil dihitung dan disimpan sebagai draft.');
    }
}
