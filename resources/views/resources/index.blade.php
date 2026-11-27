@extends('layouts.app')

@section('title', $config['title'])

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">BERANDA / {{ strtoupper($config['title']) }}</p><h1>{{ $config['title'] }}</h1><p class="page-description">Kelola data dan referensi yang digunakan dalam perhitungan BPJS.</p></div>
        <a class="button button-primary" href="{{ route('resources.create', $resource) }}"><span aria-hidden="true">+</span> Tambah {{ str_replace('Data ', '', $config['title']) }}</a>
    </div>

    <section class="data-panel" aria-label="Daftar {{ strtolower($config['title']) }}">
        <form method="GET" class="table-toolbar">
            <label class="search-control"><span aria-hidden="true">⌕</span><span class="sr-only">Cari {{ strtolower($config['title']) }}</span><input type="search" name="q" value="{{ request('q') }}" placeholder="Cari data..."></label>
            @foreach($filters as $name => $options)
                <label class="filter-control"><span class="sr-only">Filter {{ $name === 'status' ? 'status' : $name }}</span><select name="{{ $name }}"><option value="">Semua {{ $name === 'divisi' ? 'Divisi' : ($name === 'golongan' ? 'Golongan' : 'Status') }}</option>@foreach($options as $value => $label)<option value="{{ $value }}" @selected((string) request($name) === (string) $value)>{{ $label }}</option>@endforeach</select></label>
            @endforeach
            <button type="submit" class="button button-secondary">Cari</button>
            @if(request()->hasAny(['q', 'divisi', 'golongan', 'status']))<a class="text-link" href="{{ route('resources.index', $resource) }}">Reset</a>@endif
        </form>
        <div class="table-scroll">
            <table class="data-table">
                <thead><tr>
                    @switch($resource)
                        @case('pegawai')<th>NIP</th><th>Nama Pegawai</th><th>Jenis Kelamin</th><th>Divisi</th><th>Jabatan</th><th>Golongan</th><th>Kelas BPJS</th>@break
                        @case('keluarga')<th>ID</th><th>NIP</th><th>Nama Pegawai</th><th>Nama Anggota</th><th>Hubungan</th><th>Status</th>@break
                        @case('perubahan-keluarga')<th>ID Riwayat</th><th>Tanggal Efektif</th><th>NIP</th><th>Nama Anggota</th><th>Jenis Perubahan</th><th>Keterangan</th>@break
                        @case('divisi')<th>ID Divisi</th><th>Nama Divisi</th><th>Pegawai</th>@break
                        @case('jabatan')<th>ID Jabatan</th><th>Nama Jabatan</th><th>Pegawai</th>@break
                        @case('tarif')<th>ID Tarif</th><th>Kelas BPJS</th><th>Tarif per orang / bulan</th><th>Keterangan</th>@break
                        @case('golongan')<th>ID Golongan</th><th>Nama Golongan</th><th>Kelas BPJS</th><th>Tarif / orang</th>@break
                        @case('klaim')<th>ID Klaim</th><th>NIP</th><th>Nama</th><th>Jenis Klaim</th><th>Jumlah Biaya</th><th>Status</th><th>Penanggung Jawab</th>@break
                        @case('naik-kelas')<th>ID</th><th>NIP</th><th>Nama</th><th>Kelas Asal</th><th>Kelas Tujuan</th><th>Alasan</th><th>Selisih</th><th>Penanggung</th>@break
                        @case('tagihan-rs')<th>ID Tagihan</th><th>NIP</th><th>Nama</th><th>Rumah Sakit</th><th>Total Tagihan</th><th>Ditanggung BPJS</th><th>Selisih</th><th>Status</th>@break
                    @endswitch
                    @unless($resource === 'perubahan-keluarga')<th>Aksi</th>@endunless
                </tr></thead>
                <tbody>
                    @forelse($records as $record)
                        <tr>
                            @switch($resource)
                                @case('pegawai')<td>{{ $record->nip }}</td><td><strong>{{ $record->nama }}</strong></td><td>{{ $record->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td><td>{{ $record->divisi->nama_divisi }}</td><td>{{ $record->jabatan->nama_jabatan }}</td><td>{{ $record->golongan->nama_golongan }}</td><td>Kelas {{ $record->golongan->tarif->kelas_bpjs }}</td>@break
                                @case('keluarga')<td>KL{{ str_pad((string) $record->id_keluarga, 3, '0', STR_PAD_LEFT) }}</td><td>{{ $record->nip }}</td><td>{{ $record->pegawai->nama }}</td><td><strong>{{ $record->nama }}</strong></td><td>{{ $record->hubungan }}</td><td><span class="status {{ $record->status_aktif ? 'status-success' : 'status-muted' }}">{{ $record->status_aktif ? 'Aktif' : 'Tidak aktif' }}</span></td>@break
                                @case('perubahan-keluarga')<td>RH{{ str_pad((string) $record->id_riwayat, 3, '0', STR_PAD_LEFT) }}</td><td>{{ $record->tanggal_perubahan->format('d M Y') }}</td><td>{{ $record->keluarga->nip }}</td><td>{{ $record->keluarga->nama }}</td><td>{{ $record->jenis_perubahan }}</td><td>{{ $record->keterangan ?: '—' }}</td>@break
                                @case('divisi')<td>DV{{ str_pad((string) $record->id_divisi, 3, '0', STR_PAD_LEFT) }}</td><td><strong>{{ $record->nama_divisi }}</strong></td><td>{{ $record->pegawai_count }}</td>@break
                                @case('jabatan')<td>JB{{ str_pad((string) $record->id_jabatan, 3, '0', STR_PAD_LEFT) }}</td><td><strong>{{ $record->nama_jabatan }}</strong></td><td>{{ $record->pegawai_count }}</td>@break
                                @case('tarif')<td>TR{{ str_pad((string) $record->id_tarif, 3, '0', STR_PAD_LEFT) }}</td><td>Kelas {{ $record->kelas_bpjs }}</td><td>{{ $record->kelas_bpjs === 1 ? 'Tarif placeholder' : 'Rp '.number_format($record->tarif_per_orang, 0, ',', '.') }}</td><td>Simulasi akademik</td>@break
                                @case('golongan')<td>GL{{ str_pad((string) $record->id_golongan, 3, '0', STR_PAD_LEFT) }}</td><td>{{ $record->nama_golongan }}</td><td>Kelas {{ $record->tarif->kelas_bpjs }}</td><td>{{ $record->tarif->kelas_bpjs === 1 ? 'Placeholder' : 'Rp '.number_format($record->tarif->tarif_per_orang, 0, ',', '.') }}</td>@break
                                @case('klaim')<td>KL{{ str_pad((string) $record->id_klaim, 3, '0', STR_PAD_LEFT) }}</td><td>{{ $record->nip }}</td><td>{{ $record->pegawai->nama }}</td><td>{{ $record->jenis_klaim }}</td><td>Rp {{ number_format($record->jumlah_biaya, 0, ',', '.') }}</td><td><span class="status {{ $record->status_persetujuan === 'Dalam Negosiasi' ? 'status-warning' : 'status-success' }}">{{ $record->status_persetujuan }}</span></td><td>{{ $record->penanggung_jawab }}</td>@break
                                @case('naik-kelas')<td>NK{{ str_pad((string) $record->id_naik_kelas, 3, '0', STR_PAD_LEFT) }}</td><td>{{ $record->nip }}</td><td>{{ $record->pegawai->nama }}</td><td>Kelas {{ $record->kelas_asal }}</td><td>Kelas {{ $record->kelas_tujuan }}</td><td>{{ $record->alasan }}</td><td>Rp {{ number_format($record->selisih_tarif, 0, ',', '.') }}</td><td>{{ $record->penanggung_selisih }}</td>@break
                                @case('tagihan-rs')<td>RS{{ str_pad((string) $record->id_tagihan, 3, '0', STR_PAD_LEFT) }}</td><td>{{ $record->nip }}</td><td>{{ $record->pegawai->nama }}</td><td>{{ $record->nama_rs }}</td><td>Rp {{ number_format($record->total_tagihan, 0, ',', '.') }}</td><td>Rp {{ number_format($record->ditanggung_bpjs, 0, ',', '.') }}</td><td>Rp {{ number_format($record->selisih_biaya, 0, ',', '.') }}</td><td><span class="status {{ $record->status_bayar === 'Lunas' ? 'status-success' : 'status-warning' }}">{{ $record->status_bayar }}</span></td>@break
                            @endswitch
                            @unless($resource === 'perubahan-keluarga')<td class="row-actions"><a class="text-link" href="{{ route('resources.edit', [$resource, $record->getKey()]) }}">Edit</a><form method="POST" action="{{ route('resources.destroy', [$resource, $record->getKey()]) }}" data-confirm-delete>@csrf @method('DELETE')<button class="text-button text-danger" type="submit">Hapus</button></form></td>@endunless
                        </tr>
                    @empty
                        <tr><td colspan="10"><div class="empty-state"><strong>{{ request('q') ? 'Tidak ada hasil yang cocok.' : 'Belum ada data untuk ditampilkan.' }}</strong><span>{{ request('q') ? 'Ubah kata pencarian atau kosongkan filter.' : 'Tambahkan data pertama untuk mengisi daftar ini.' }}</span>@unless(request('q'))<a class="button button-secondary" href="{{ route('resources.create', $resource) }}">Tambah data</a>@endunless</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-footer"><span>Menampilkan {{ $records->firstItem() ?? 0 }}–{{ $records->lastItem() ?? 0 }} dari {{ $records->total() }} data</span>{{ $records->links() }}</div>
    </section>
    <p class="page-note">Tarif dan contoh pada sistem ini merupakan simulasi studi kasus akademik, bukan ketentuan resmi BPJS.</p>
@endsection
