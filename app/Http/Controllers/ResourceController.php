<?php

namespace App\Http\Controllers;

use App\Models\Divisi;
use App\Models\GolonganKelas;
use App\Models\Jabatan;
use App\Models\Keluarga;
use App\Models\KlaimException;
use App\Models\NaikKelas;
use App\Models\Pegawai;
use App\Models\RiwayatKeluarga;
use App\Models\TagihanRs;
use App\Models\TarifKelas;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ResourceController extends Controller
{
    /** @var array<string, array{title: string, model: class-string<Model>, key: string, fields: array<string, array<string, mixed>>, search: array<int, string>}> */
    private const RESOURCES = [
        'divisi' => ['title' => 'Data Divisi', 'model' => Divisi::class, 'key' => 'id_divisi', 'fields' => ['nama_divisi' => ['label' => 'Nama divisi', 'rules' => ['required', 'string', 'max:50']]], 'search' => ['nama_divisi']],
        'jabatan' => ['title' => 'Data Jabatan', 'model' => Jabatan::class, 'key' => 'id_jabatan', 'fields' => ['nama_jabatan' => ['label' => 'Nama jabatan', 'rules' => ['required', 'string', 'max:50']]], 'search' => ['nama_jabatan']],
        'tarif' => ['title' => 'Tarif BPJS', 'model' => TarifKelas::class, 'key' => 'id_tarif', 'fields' => ['kelas_bpjs' => ['label' => 'Kelas BPJS', 'type' => 'select', 'options' => [1 => 'Kelas 1', 2 => 'Kelas 2', 3 => 'Kelas 3'], 'rules' => ['required', 'integer', 'between:1,3', 'unique:tarif_kelas,kelas_bpjs']], 'tarif_per_orang' => ['label' => 'Tarif per orang (Rp)', 'type' => 'number', 'rules' => ['required', 'numeric', 'min:0', 'max:999999999999.99']]], 'search' => ['kelas_bpjs']],
        'golongan' => ['title' => 'Golongan & Kelas', 'model' => GolonganKelas::class, 'key' => 'id_golongan', 'fields' => ['nama_golongan' => ['label' => 'Nama golongan', 'rules' => ['required', 'string', 'max:30', 'unique:golongan_kelas,nama_golongan']], 'id_tarif' => ['label' => 'Kelas BPJS', 'type' => 'relation', 'options_model' => TarifKelas::class, 'option_label' => 'kelas_bpjs', 'rules' => ['required', 'exists:tarif_kelas,id_tarif']]], 'search' => ['nama_golongan']],
        'pegawai' => ['title' => 'Data Pegawai', 'model' => Pegawai::class, 'key' => 'nip', 'fields' => ['nip' => ['label' => 'NIP', 'rules' => ['required', 'string', 'max:20', 'unique:pegawai,nip']], 'nama' => ['label' => 'Nama lengkap', 'rules' => ['required', 'string', 'max:100']], 'jenis_kelamin' => ['label' => 'Jenis kelamin', 'type' => 'select', 'options' => ['L' => 'Laki-laki', 'P' => 'Perempuan'], 'rules' => ['required', 'in:L,P']], 'tanggal_lahir' => ['label' => 'Tanggal lahir', 'type' => 'date', 'rules' => ['required', 'date', 'before:today']], 'pendidikan_terakhir' => ['label' => 'Pendidikan terakhir', 'rules' => ['required', 'string', 'max:20']], 'tanggal_mulai_kerja' => ['label' => 'Tanggal mulai kerja', 'type' => 'date', 'rules' => ['required', 'date']], 'status_pernikahan' => ['label' => 'Status pernikahan', 'type' => 'select', 'options' => ['Menikah' => 'Menikah', 'Belum menikah' => 'Belum menikah', 'Cerai' => 'Cerai'], 'rules' => ['required', 'in:Menikah,Belum menikah,Cerai']], 'no_hp' => ['label' => 'Nomor HP', 'rules' => ['nullable', 'string', 'max:15']], 'id_divisi' => ['label' => 'Divisi', 'type' => 'relation', 'options_model' => Divisi::class, 'option_label' => 'nama_divisi', 'rules' => ['required', 'exists:divisi,id_divisi']], 'id_jabatan' => ['label' => 'Jabatan', 'type' => 'relation', 'options_model' => Jabatan::class, 'option_label' => 'nama_jabatan', 'rules' => ['required', 'exists:jabatan,id_jabatan']], 'id_golongan' => ['label' => 'Golongan', 'type' => 'relation', 'options_model' => GolonganKelas::class, 'option_label' => 'nama_golongan', 'rules' => ['required', 'exists:golongan_kelas,id_golongan']]], 'search' => ['nip', 'nama']],
        'keluarga' => ['title' => 'Data Keluarga', 'model' => Keluarga::class, 'key' => 'id_keluarga', 'fields' => ['nip' => ['label' => 'Pegawai', 'type' => 'relation', 'options_model' => Pegawai::class, 'option_label' => 'nama', 'option_key' => 'nip', 'rules' => ['required', 'exists:pegawai,nip']], 'nama' => ['label' => 'Nama anggota keluarga', 'rules' => ['required', 'string', 'max:100']], 'hubungan' => ['label' => 'Hubungan', 'type' => 'select', 'options' => ['Pasangan' => 'Pasangan', 'Anak' => 'Anak'], 'rules' => ['required', 'in:Pasangan,Anak']], 'status_aktif' => ['label' => 'Status aktif', 'type' => 'select', 'options' => [1 => 'Aktif', 0 => 'Tidak aktif'], 'rules' => ['required', 'boolean']], 'tanggal_mulai_aktif' => ['label' => 'Tanggal mulai aktif', 'type' => 'date', 'rules' => ['nullable', 'date']]], 'search' => ['nip', 'nama']],
        'perubahan-keluarga' => ['title' => 'Perubahan Keluarga', 'model' => RiwayatKeluarga::class, 'key' => 'id_riwayat', 'fields' => ['nip' => ['label' => 'Pegawai terkait', 'type' => 'relation', 'options_model' => Pegawai::class, 'option_label' => 'nama', 'option_key' => 'nip', 'rules' => ['nullable', 'exists:pegawai,nip']], 'id_keluarga' => ['label' => 'Anggota yang berubah (opsional untuk kelahiran)', 'type' => 'relation', 'options_model' => Keluarga::class, 'option_label' => 'nama', 'rules' => ['nullable', 'exists:keluarga,id_keluarga']], 'nama' => ['label' => 'Nama anak (untuk kelahiran)', 'rules' => ['nullable', 'string', 'max:100']], 'hubungan' => ['label' => 'Hubungan anak', 'type' => 'select', 'options' => ['Anak' => 'Anak'], 'rules' => ['nullable', 'in:Anak']], 'jenis_perubahan' => ['label' => 'Jenis perubahan', 'type' => 'select', 'options' => ['Kelahiran' => 'Kelahiran', 'Perceraian' => 'Perceraian', 'Meninggal' => 'Meninggal', 'Perubahan data' => 'Perubahan data'], 'rules' => ['required', 'string', 'max:30']], 'tanggal_perubahan' => ['label' => 'Tanggal efektif', 'type' => 'date', 'rules' => ['required', 'date']], 'keterangan' => ['label' => 'Keterangan', 'type' => 'textarea', 'rules' => ['nullable', 'string', 'max:2000']]], 'search' => ['jenis_perubahan', 'keterangan']],
        'klaim' => ['title' => 'Klaim Exception', 'model' => KlaimException::class, 'key' => 'id_klaim', 'fields' => ['nip' => ['label' => 'Pegawai', 'type' => 'relation', 'options_model' => Pegawai::class, 'option_label' => 'nama', 'option_key' => 'nip', 'rules' => ['required', 'exists:pegawai,nip']], 'jenis_klaim' => ['label' => 'Jenis klaim', 'rules' => ['required', 'string', 'max:50']], 'jumlah_biaya' => ['label' => 'Jumlah biaya (Rp)', 'type' => 'number', 'rules' => ['required', 'numeric', 'min:0']], 'status_persetujuan' => ['label' => 'Status persetujuan', 'type' => 'select', 'options' => ['Disetujui' => 'Disetujui', 'Ditanggung Pegawai' => 'Ditanggung Pegawai', 'Dalam Negosiasi' => 'Dalam Negosiasi'], 'rules' => ['required', 'in:Disetujui,Ditanggung Pegawai,Dalam Negosiasi']], 'penanggung_jawab' => ['label' => 'Penanggung jawab', 'type' => 'select', 'options' => ['Perusahaan' => 'Perusahaan', 'Pegawai' => 'Pegawai'], 'rules' => ['required', 'in:Perusahaan,Pegawai']], 'tanggal_kejadian' => ['label' => 'Tanggal kejadian', 'type' => 'date', 'rules' => ['nullable', 'date']]], 'search' => ['nip', 'jenis_klaim', 'status_persetujuan']],
        'naik-kelas' => ['title' => 'Pengajuan Naik Kelas', 'model' => NaikKelas::class, 'key' => 'id_naik_kelas', 'fields' => ['nip' => ['label' => 'Pegawai', 'type' => 'relation', 'options_model' => Pegawai::class, 'option_label' => 'nama', 'option_key' => 'nip', 'rules' => ['required', 'exists:pegawai,nip']], 'kelas_asal' => ['label' => 'Kelas asal', 'type' => 'select', 'options' => [1 => 'Kelas 1', 2 => 'Kelas 2', 3 => 'Kelas 3'], 'rules' => ['required', 'integer', 'between:1,3']], 'kelas_tujuan' => ['label' => 'Kelas tujuan', 'type' => 'select', 'options' => [1 => 'Kelas 1', 2 => 'Kelas 2', 3 => 'Kelas 3'], 'rules' => ['required', 'integer', 'between:1,3', 'lt:kelas_asal']], 'alasan' => ['label' => 'Alasan', 'type' => 'select', 'options' => ['Permintaan sendiri' => 'Permintaan sendiri', 'Darurat/kelas penuh' => 'Darurat/kelas penuh'], 'rules' => ['required', 'string', 'max:30']], 'selisih_tarif' => ['label' => 'Selisih biaya (Rp)', 'type' => 'number', 'rules' => ['required', 'numeric', 'min:0']], 'penanggung_selisih' => ['label' => 'Penanggung selisih', 'type' => 'select', 'options' => ['Pegawai' => 'Pegawai', 'Perusahaan' => 'Perusahaan'], 'rules' => ['required', 'in:Pegawai,Perusahaan']], 'tanggal_kejadian' => ['label' => 'Tanggal kejadian', 'type' => 'date', 'rules' => ['nullable', 'date']]], 'search' => ['nip', 'alasan', 'penanggung_selisih']],
        'tagihan-rs' => ['title' => 'Tagihan Rumah Sakit', 'model' => TagihanRs::class, 'key' => 'id_tagihan', 'fields' => ['nip' => ['label' => 'Pegawai', 'type' => 'relation', 'options_model' => Pegawai::class, 'option_label' => 'nama', 'option_key' => 'nip', 'rules' => ['required', 'exists:pegawai,nip']], 'nama_rs' => ['label' => 'Nama rumah sakit', 'rules' => ['required', 'string', 'max:100']], 'total_tagihan' => ['label' => 'Total tagihan (Rp)', 'type' => 'number', 'rules' => ['required', 'numeric', 'min:0']], 'ditanggung_bpjs' => ['label' => 'Ditanggung BPJS (Rp)', 'type' => 'number', 'rules' => ['required', 'numeric', 'min:0', 'lte:total_tagihan']], 'status_bayar' => ['label' => 'Status bayar', 'type' => 'select', 'options' => ['Belum bayar' => 'Belum bayar', 'Sebagian' => 'Sebagian', 'Lunas' => 'Lunas'], 'rules' => ['required', 'in:Belum bayar,Sebagian,Lunas']], 'status_pembebanan' => ['label' => 'Persetujuan potongan selisih', 'type' => 'select', 'options' => ['belum_ditinjau' => 'Belum ditinjau', 'disetujui_pegawai' => 'Disetujui untuk potongan pegawai', 'ditanggung_perusahaan' => 'Ditanggung perusahaan'], 'rules' => ['required', 'in:belum_ditinjau,disetujui_pegawai,ditanggung_perusahaan']], 'tanggal_tagihan' => ['label' => 'Tanggal tagihan', 'type' => 'date', 'rules' => ['nullable', 'date']]], 'search' => ['nip', 'nama_rs', 'status_bayar']],
    ];

    public function index(Request $request, string $resource): View
    {
        $config = $this->config($resource);
        $query = $config['model']::query();
        $filters = [];
        if ($resource === 'pegawai') {
            $filters['divisi'] = Divisi::query()->orderBy('nama_divisi')->pluck('nama_divisi', 'id_divisi')->all();
            $filters['golongan'] = GolonganKelas::query()->orderBy('nama_golongan')->pluck('nama_golongan', 'id_golongan')->all();
            $query->when($request->filled('divisi'), fn (Builder $builder) => $builder->where('id_divisi', $request->integer('divisi')));
            $query->when($request->filled('golongan'), fn (Builder $builder) => $builder->where('id_golongan', $request->integer('golongan')));
        } elseif ($resource === 'keluarga') {
            $filters['status'] = [1 => 'Aktif', 0 => 'Tidak aktif'];
            $query->when($request->has('status') && $request->input('status') !== '', fn (Builder $builder) => $builder->where('status_aktif', $request->boolean('status')));
        } elseif ($resource === 'klaim') {
            $filters['status'] = ['Disetujui' => 'Disetujui', 'Ditanggung Pegawai' => 'Ditanggung Pegawai', 'Dalam Negosiasi' => 'Dalam Negosiasi'];
            $query->when($request->filled('status'), fn (Builder $builder) => $builder->where('status_persetujuan', $request->string('status')->toString()));
        } elseif ($resource === 'tagihan-rs') {
            $filters['status'] = ['Belum bayar' => 'Belum bayar', 'Sebagian' => 'Sebagian', 'Lunas' => 'Lunas'];
            $query->when($request->filled('status'), fn (Builder $builder) => $builder->where('status_bayar', $request->string('status')->toString()));
        }
        $query->when($request->string('q')->trim()->isNotEmpty(), function (Builder $builder) use ($request, $config, $resource): void {
            $term = '%'.$request->string('q')->trim().'%';
            $builder->where(function (Builder $search) use ($term, $config, $resource): void {
                $search->where(function (Builder $columns) use ($term, $config): void {
                    foreach ($config['search'] as $column) {
                        $columns->orWhere($column, 'like', $term);
                    }
                });
                if ($resource === 'perubahan-keluarga') {
                    $search->orWhereHas('keluarga', fn (Builder $family): Builder => $family->where('nama', 'like', $term)->orWhere('nip', 'like', $term));
                }
            });
        });
        if (in_array($resource, ['divisi', 'jabatan'], true)) {
            $query->withCount('pegawai');
        }
        if ($resource === 'pegawai') {
            $query->with(['divisi', 'jabatan', 'golongan.tarif']);
        } elseif (in_array($resource, ['keluarga', 'perubahan-keluarga', 'klaim', 'naik-kelas', 'tagihan-rs'], true)) {
            $query->with($resource === 'perubahan-keluarga' ? ['keluarga.pegawai'] : ['pegawai']);
        } elseif ($resource === 'golongan') {
            $query->with('tarif');
        }

        $records = $query->latest()->paginate(15)->withQueryString();

        return view('resources.index', compact('records', 'config', 'resource', 'filters'));
    }

    public function create(string $resource): View
    {
        $config = $this->config($resource);

        return view('resources.form', ['config' => $config, 'resource' => $resource, 'record' => null, 'options' => $this->options($config)]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $config = $this->config($resource);
        if ($resource === 'perubahan-keluarga') {
            return $this->storeFamilyChange($request);
        }
        $data = $request->validate($this->rules($config));
        if ($resource === 'tagihan-rs') {
            $data['selisih_biaya'] = (float) $data['total_tagihan'] - (float) $data['ditanggung_bpjs'];
        }
        if ($resource === 'keluarga' && ($data['status_aktif'] ?? false)) {
            $data['tanggal_mulai_aktif'] ??= now()->toDateString();
        }
        if ($resource === 'naik-kelas') {
            $expectedOwner = $data['alasan'] === 'Permintaan sendiri' ? 'Pegawai' : 'Perusahaan';
            if ($data['penanggung_selisih'] !== $expectedOwner) {
                return back()->withInput()->withErrors(['penanggung_selisih' => 'Penanggung selisih harus mengikuti alasan pengajuan.']);
            }
        }
        $config['model']::create($data);

        return redirect()->route('resources.index', $resource)->with('success', $config['title'].' berhasil ditambahkan.');
    }

    public function edit(string $resource, string $id): View
    {
        abort_if($resource === 'perubahan-keluarga', 404);
        $config = $this->config($resource);
        $record = $config['model']::query()->findOrFail($id);
        $options = $this->options($config);

        return view('resources.form', compact('config', 'resource', 'record', 'options'));
    }

    public function update(Request $request, string $resource, string $id): RedirectResponse
    {
        abort_if($resource === 'perubahan-keluarga', 404);
        $config = $this->config($resource);
        $record = $config['model']::query()->findOrFail($id);
        $data = $request->validate($this->rules($config, $record));
        if ($resource === 'tagihan-rs') {
            $data['selisih_biaya'] = (float) $data['total_tagihan'] - (float) $data['ditanggung_bpjs'];
        }
        if ($resource === 'naik-kelas') {
            $expectedOwner = $data['alasan'] === 'Permintaan sendiri' ? 'Pegawai' : 'Perusahaan';
            if ($data['penanggung_selisih'] !== $expectedOwner) {
                return back()->withInput()->withErrors(['penanggung_selisih' => 'Penanggung selisih harus mengikuti alasan pengajuan.']);
            }
        }
        if ($resource === 'keluarga' && (bool) $record->status_aktif !== (bool) $data['status_aktif']) {
            DB::transaction(function () use ($record, $data): void {
                $record->update($data + ['tanggal_akhir_aktif' => $data['status_aktif'] ? null : now()->toDateString()]);
                $record->riwayat()->create([
                    'jenis_perubahan' => 'Perubahan status',
                    'tanggal_perubahan' => now()->toDateString(),
                    'keterangan' => $data['status_aktif'] ? 'Status anggota keluarga diaktifkan.' : 'Status anggota keluarga dinonaktifkan.',
                ]);
            });
        } else {
            $record->update($data);
        }

        return redirect()->route('resources.index', $resource)->with('success', $config['title'].' berhasil diperbarui.');
    }

    public function destroy(string $resource, string $id): RedirectResponse
    {
        abort_if($resource === 'perubahan-keluarga', 404);
        $config = $this->config($resource);
        $record = $config['model']::query()->findOrFail($id);
        if ($resource === 'tagihan-rs' && $record->potonganItem()->exists()) {
            return back()->with('error', 'Tagihan yang sudah masuk potongan gaji tidak dapat dihapus.');
        }
        try {
            DB::transaction(fn () => $record->delete());
        } catch (\Throwable) {
            return back()->with('error', 'Data ini masih memiliki riwayat atau transaksi terkait. Arsipkan melalui status aktif bila tersedia.');
        }

        return back()->with('success', 'Data berhasil dihapus.');
    }

    private function storeFamilyChange(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nip' => ['required', 'string', 'exists:pegawai,nip'],
            'id_keluarga' => ['nullable', 'integer', 'exists:keluarga,id_keluarga'],
            'nama' => ['required_if:jenis_perubahan,Kelahiran', 'nullable', 'string', 'max:100'],
            'hubungan' => ['required_if:jenis_perubahan,Kelahiran', 'nullable', 'in:Anak'],
            'jenis_perubahan' => ['required', Rule::in(['Kelahiran', 'Perceraian', 'Meninggal', 'Perubahan data'])],
            'tanggal_perubahan' => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($data['jenis_perubahan'] !== 'Kelahiran') {
            $family = Keluarga::query()->where('nip', $data['nip'])->find($data['id_keluarga'] ?? null);
            if (! $family) {
                return back()->withInput()->withErrors(['id_keluarga' => 'Pilih anggota keluarga dari pegawai yang dipilih.']);
            }
            if (in_array($data['jenis_perubahan'], ['Perceraian', 'Meninggal'], true) && ! $family->status_aktif) {
                return back()->withInput()->withErrors(['id_keluarga' => 'Status anggota ini sudah tidak aktif.']);
            }
        }

        DB::transaction(function () use ($data): void {
            if ($data['jenis_perubahan'] === 'Kelahiran') {
                $family = Keluarga::query()->create([
                    'nip' => $data['nip'],
                    'nama' => $data['nama'],
                    'hubungan' => $data['hubungan'],
                    'status_aktif' => true,
                    'tanggal_mulai_aktif' => $data['tanggal_perubahan'],
                ]);
            } else {
                $family = Keluarga::query()->where('nip', $data['nip'])->findOrFail($data['id_keluarga']);
                if (in_array($data['jenis_perubahan'], ['Perceraian', 'Meninggal'], true)) {
                    $family->update(['status_aktif' => false, 'tanggal_akhir_aktif' => $data['tanggal_perubahan']]);
                }
            }

            $family->riwayat()->create([
                'jenis_perubahan' => $data['jenis_perubahan'],
                'tanggal_perubahan' => $data['tanggal_perubahan'],
                'keterangan' => $data['keterangan'] ?? null,
            ]);
        });

        return redirect()->route('resources.index', 'perubahan-keluarga')->with('success', 'Perubahan keluarga dan riwayatnya berhasil disimpan.');
    }

    /** @return array<string, mixed> */
    private function config(string $resource): array
    {
        return self::RESOURCES[$resource] ?? throw new NotFoundHttpException;
    }

    /** @return array<string, mixed> */
    private function rules(array $config, ?Model $record = null): array
    {
        $rules = [];
        foreach ($config['fields'] as $field => $definition) {
            $fieldRules = $definition['rules'];
            foreach ($fieldRules as $index => $rule) {
                if (is_string($rule) && str_starts_with($rule, 'unique:') && $record !== null) {
                    $fieldRules[$index] = Rule::unique($config['model']::query()->getModel()->getTable(), $field)->ignore($record->getKey(), $config['key']);
                }
            }
            $rules[$field] = $fieldRules;
        }

        return $rules;
    }

    /** @return array<string, array<int|string, string>> */
    private function options(array $config): array
    {
        $options = [];
        foreach ($config['fields'] as $field => $definition) {
            if (isset($definition['options'])) {
                $options[$field] = $definition['options'];
            } elseif ($config['model'] === RiwayatKeluarga::class && $field === 'id_keluarga') {
                $options[$field] = Keluarga::query()->orderBy('nip')->orderBy('nama')->get()
                    ->mapWithKeys(fn (Keluarga $family): array => [$family->id_keluarga => $family->nip.' · '.$family->nama])
                    ->all();
            } elseif (isset($definition['options_model'])) {
                $optionModel = $definition['options_model'];
                $optionKey = $definition['option_key'] ?? $optionModel::query()->getModel()->getKeyName();
                $options[$field] = $optionModel::query()->orderBy($definition['option_label'])->pluck($definition['option_label'], $optionKey)->all();
            }
        }

        return $options;
    }
}
