@extends('layouts.app')

@section('title', $code.' · '.$title)

@section('content')
    <div class="page-heading"><div><p class="eyebrow">PELAPORAN / {{ $code }}</p><h1>{{ $title }}</h1><p class="page-description">Dokumen berdasarkan data SI-BPJS yang tersimpan.</p></div><a class="button button-secondary" href="{{ route('reports.index') }}">Kembali ke laporan</a></div>
    <form method="GET" class="report-toolbar"><label class="period-switch"><span>Periode</span><input type="month" name="periode" value="{{ $period }}" aria-label="Periode laporan"></label><div><button type="button" class="button button-secondary" data-export-csv>Unduh CSV</button> <button type="button" class="button button-primary" data-print>Print</button></div></form>
    <article class="report-document" data-export-table>
        <header class="report-document-head"><a class="brand-lockup" href="{{ route('dashboard') }}"><span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 44 44"><path d="M22 3 39 13v18L22 41 5 31V13L22 3Z"/><path d="M22 12v20M12 22h20"/></svg></span><span><strong>SI-BPJS</strong><small>PT CONTOH SEJAHTERA</small></span></a><strong class="report-code">{{ $code }}</strong></header>
        <div class="report-title"><p class="eyebrow">LAPORAN OPERASIONAL</p><h2>{{ $title }}</h2><p>Periode {{ \Carbon\CarbonImmutable::createFromFormat('Y-m', $period)->translatedFormat('F Y') }}</p></div>
        <div class="report-meta"><div><small>Perusahaan</small><strong>PT Contoh Sejahtera</strong></div><div><small>Periode laporan</small><strong>{{ $period }}</strong></div><div><small>Dicetak pada</small><strong>{{ now()->translatedFormat('d F Y') }}</strong></div></div>
        <div class="table-scroll"><table class="data-table"><thead><tr>
            @switch($code)
                @case('O-01')<th>NIP</th><th>Nama pegawai</th><th>Divisi</th><th>Status nikah</th><th>Anggota keluarga</th>@break
                @case('O-02')<th>NIP</th><th>Nama pegawai</th><th>Divisi</th><th>Golongan</th><th>Kelas</th><th>Tarif / orang</th>@break
                @case('O-03')<th>Tanggal</th><th>NIP</th><th>Anggota keluarga</th><th>Perubahan</th><th>Keterangan</th>@break
                @case('O-04')<th>NIP</th><th>Nama</th><th>Divisi</th><th>Peserta</th><th>Premi</th><th>Perusahaan 60%</th><th>Pegawai 40%</th>@break
                @case('O-05')<th>Tanggal</th><th>NIP</th><th>Nama</th><th>Jenis klaim</th><th>Biaya</th><th>Status</th><th>Penanggung</th>@break
                @case('O-06')<th>Tanggal</th><th>NIP</th><th>Nama</th><th>Kelas asal</th><th>Kelas tujuan</th><th>Alasan</th><th>Selisih</th><th>Penanggung</th>@break
                @case('O-07')<th>Tanggal</th><th>NIP</th><th>Nama</th><th>Rumah sakit</th><th>Total</th><th>BPJS</th><th>Selisih</th><th>Status bayar</th>@break
                @case('O-08')<th>NIP</th><th>Nama</th><th>Premi pegawai</th><th>Selisih RS</th><th>Total potongan</th><th>Status</th>@break
                @case('O-09')<th>Divisi</th><th>Peserta</th><th>Total premi</th><th>Perusahaan 60%</th><th>Pegawai 40%</th>@break
            @endswitch
        </tr></thead><tbody>
            @php($rowCount = 0)
            @switch($code)
                @case('O-01')
                @foreach($data as $row) @php($rowCount++)<tr><td>{{ $row->nip }}</td><td>{{ $row->nama }}</td><td>{{ $row->divisi->nama_divisi }}</td><td>{{ $row->status_pernikahan }}</td><td>{{ $row->keluarga->where('status_aktif', true)->pluck('nama')->join(', ') ?: '—' }}</td></tr>@endforeach
                @break
                @case('O-02')
                @foreach($data as $row) @php($rowCount++)<tr><td>{{ $row->nip }}</td><td>{{ $row->nama }}</td><td>{{ $row->divisi->nama_divisi }}</td><td>{{ $row->golongan->nama_golongan }}</td><td>Kelas {{ $row->golongan->tarif->kelas_bpjs }}</td><td>{{ $row->golongan->tarif->kelas_bpjs === 1 ? 'Placeholder' : 'Rp '.number_format($row->golongan->tarif->tarif_per_orang, 0, ',', '.') }}</td></tr>@endforeach
                @break
                @case('O-03')
                @foreach($data as $row) @php($rowCount++)<tr><td>{{ $row->tanggal_perubahan->format('d/m/Y') }}</td><td>{{ $row->keluarga->nip }}</td><td>{{ $row->keluarga->nama }}</td><td>{{ $row->jenis_perubahan }}</td><td>{{ $row->keterangan ?: '—' }}</td></tr>@endforeach
                @break
                @case('O-04')
                @foreach($data as $row) @php($rowCount++)<tr><td>{{ $row->nip }}</td><td>{{ $row->pegawai->nama }}</td><td>{{ $row->pegawai->divisi->nama_divisi }}</td><td>{{ $row->jumlah_tanggungan }}</td><td>Rp {{ number_format($row->total_premi, 0, ',', '.') }}</td><td>Rp {{ number_format($row->subsidi_perusahaan, 0, ',', '.') }}</td><td>Rp {{ number_format($row->potongan_pegawai, 0, ',', '.') }}</td></tr>@endforeach
                @break
                @case('O-05')
                @foreach($data as $row) @php($rowCount++)<tr><td>{{ $row->tanggal_kejadian?->format('d/m/Y') ?: '—' }}</td><td>{{ $row->nip }}</td><td>{{ $row->pegawai->nama }}</td><td>{{ $row->jenis_klaim }}</td><td>Rp {{ number_format($row->jumlah_biaya, 0, ',', '.') }}</td><td>{{ $row->status_persetujuan }}</td><td>{{ $row->penanggung_jawab }}</td></tr>@endforeach
                @break
                @case('O-06')
                @foreach($data as $row) @php($rowCount++)<tr><td>{{ $row->tanggal_kejadian?->format('d/m/Y') ?: '—' }}</td><td>{{ $row->nip }}</td><td>{{ $row->pegawai->nama }}</td><td>{{ $row->kelas_asal }}</td><td>{{ $row->kelas_tujuan }}</td><td>{{ $row->alasan }}</td><td>Rp {{ number_format($row->selisih_tarif, 0, ',', '.') }}</td><td>{{ $row->penanggung_selisih }}</td></tr>@endforeach
                @break
                @case('O-07')
                @foreach($data as $row) @php($rowCount++)<tr><td>{{ $row->tanggal_tagihan?->format('d/m/Y') ?: '—' }}</td><td>{{ $row->nip }}</td><td>{{ $row->pegawai->nama }}</td><td>{{ $row->nama_rs }}</td><td>Rp {{ number_format($row->total_tagihan, 0, ',', '.') }}</td><td>Rp {{ number_format($row->ditanggung_bpjs, 0, ',', '.') }}</td><td>Rp {{ number_format($row->selisih_biaya, 0, ',', '.') }}</td><td>{{ $row->status_bayar }}</td></tr>@endforeach
                @break
                @case('O-08')
                @foreach($data as $row) @php($rowCount++)<tr><td>{{ $row->bpjs->nip }}</td><td>{{ $row->bpjs->pegawai->nama }}</td><td>Rp {{ number_format($row->potongan_bpjs, 0, ',', '.') }}</td><td>Rp {{ number_format($row->potongan_selisih_rs, 0, ',', '.') }}</td><td>Rp {{ number_format($row->total_potongan, 0, ',', '.') }}</td><td>{{ $row->difinalisasi_pada ? 'Final' : 'Draft' }}</td></tr>@endforeach
                @break
                @case('O-09')
                @foreach($data as $division => $items) @php($rowCount++)<tr><td>{{ $division }}</td><td>{{ $items->sum('jumlah_tanggungan') }}</td><td>Rp {{ number_format($items->sum('total_premi'), 0, ',', '.') }}</td><td>Rp {{ number_format($items->sum('subsidi_perusahaan'), 0, ',', '.') }}</td><td>Rp {{ number_format($items->sum('potongan_pegawai'), 0, ',', '.') }}</td></tr>@endforeach
                @break
            @endswitch
            @if($rowCount === 0)<tr><td colspan="8"><div class="report-empty">Belum ada data pada laporan periode ini.</div></td></tr>@endif
        </tbody></table></div>
        <p class="report-footnote">Nilai tarif dan contoh merupakan data simulasi akademik. O-09 adalah dasar rekapitulasi pembayaran, bukan bukti pembayaran.</p>
    </article>
@endsection
