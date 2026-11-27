<?php

namespace App\Http\Controllers;

use App\Models\Bpjs;
use App\Models\PotonganGaji;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PotonganController extends Controller
{
    public function index(Request $request): View
    {
        $period = $request->string('periode', now()->format('Y-m'))->toString();
        abort_unless(preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $period) === 1, 422);
        $deductions = PotonganGaji::query()->with(['bpjs.pegawai.divisi', 'items'])
            ->whereHas('bpjs', fn ($query) => $query->where('periode', $period))
            ->latest('id_potongan')->paginate(15)->withQueryString();
        $premiums = Bpjs::query()->with(['pegawai.divisi', 'potonganGaji'])->where('periode', $period)->orderBy('nip')->get();

        return view('potongan.index', compact('period', 'deductions', 'premiums'));
    }

    public function slip(Request $request, Bpjs $bpjs): View
    {
        $bpjs->load(['pegawai.divisi', 'pegawai.jabatan', 'potonganGaji.items']);

        return view('potongan.slip', ['premium' => $bpjs, 'user' => $request->user()]);
    }

    public function finalize(Request $request, Bpjs $bpjs): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);
        $validated = $request->validate([
            'gaji_pokok_eksternal' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
        ]);

        $periodEnd = CarbonImmutable::createFromFormat('Y-m', $bpjs->periode)->endOfMonth()->toDateString();
        abort_if($bpjs->status_proses === 'final', 409, 'Potongan periode ini sudah difinalisasi.');

        $approvedBills = $bpjs->pegawai->tagihanRs()->where('status_pembebanan', 'disetujui_pegawai')
            ->where(fn ($query) => $query->whereNull('tanggal_tagihan')->orWhereDate('tanggal_tagihan', '<=', $periodEnd))
            ->whereDoesntHave('potonganItem')
            ->get();
        $rsDeduction = (float) $approvedBills->sum('selisih_biaya');
        $totalDeduction = (float) $bpjs->potongan_pegawai + $rsDeduction;

        if (isset($validated['gaji_pokok_eksternal']) && $totalDeduction > (float) $validated['gaji_pokok_eksternal']) {
            return back()->withInput()->withErrors(['gaji_pokok_eksternal' => 'Total potongan melebihi gaji pokok eksternal.']);
        }

        DB::transaction(function () use ($request, $bpjs, $approvedBills, $rsDeduction, $totalDeduction, $validated): void {
            $lockedPremium = Bpjs::query()->whereKey($bpjs->getKey())->lockForUpdate()->firstOrFail();
            abort_if($lockedPremium->status_proses === 'final', 409, 'Potongan periode ini sudah difinalisasi.');
            $deduction = PotonganGaji::query()->updateOrCreate(
                ['id_bpjs' => $lockedPremium->id_bpjs],
                [
                    'potongan_bpjs' => $lockedPremium->potongan_pegawai,
                    'potongan_selisih_rs' => $rsDeduction,
                    'total_potongan' => $totalDeduction,
                    'difinalisasi_pada' => now(),
                    'difinalisasi_oleh' => $request->user()->id,
                ],
            );

            foreach ($approvedBills as $bill) {
                $deduction->items()->firstOrCreate(
                    ['sumber_tipe' => 'tagihan_rs', 'sumber_id' => $bill->id_tagihan],
                    ['nominal' => $bill->selisih_biaya, 'keterangan' => 'Selisih tagihan RS yang disetujui untuk potongan pegawai.'],
                );
            }

            $lockedPremium->update([
                'status_proses' => 'final',
                'gaji_pokok_eksternal' => $validated['gaji_pokok_eksternal'] ?? $lockedPremium->gaji_pokok_eksternal,
            ]);
        });

        return back()->with('success', 'Potongan periode berhasil difinalisasi. Nominal gaji berasal dari data eksternal.');
    }
}
