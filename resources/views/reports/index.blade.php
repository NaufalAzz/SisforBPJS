@extends('layouts.app')

@section('title', 'Pusat Laporan')

@section('content')
    <div class="page-heading"><div><p class="eyebrow">PELAPORAN / PUSAT LAPORAN</p><h1>Pusat laporan</h1><p class="page-description">Laporan operasional yang bersumber dari transaksi dan data tersimpan.</p></div></div>
    <section class="report-intro"><div><p class="eyebrow">DOKUMEN OPERASIONAL</p><h2>Rekapitulasi SI-BPJS</h2><p>Pilih laporan untuk melihat data, mencetak, atau menyimpan salinan CSV.</p></div><span class="report-code">{{ now()->format('Y') }}</span></section>
    <div class="report-grid">
        @foreach($reports as $code => $title)
            <article class="report-card data-panel"><div class="report-thumbnail" aria-hidden="true"><small>PT CONTOH SEJAHTERA</small><strong>{{ $code }}</strong><i></i><i></i><i></i><b>SI</b></div><div class="report-card-copy"><span>{{ $code }}</span><h2>{{ $title }}</h2><p>Data operasional tersimpan</p><a href="{{ route('reports.show', ['code' => $code, 'periode' => request('periode', now()->format('Y-m'))]) }}">Buka laporan <span aria-hidden="true">→</span></a></div></article>
        @endforeach
    </div>
    <p class="page-note">Rekapitulasi premi menunjukkan dasar pembayaran dan tidak menjadi bukti bahwa pembayaran telah dilakukan.</p>
@endsection
