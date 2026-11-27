<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SI-BPJS') · SI-BPJS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="app-body">
    <a class="skip-link" href="#main-content">Lewati ke konten utama</a>
    <div class="app-shell">
        <button class="sidebar-backdrop" type="button" aria-label="Tutup menu" data-menu-close></button>
        <aside class="sidebar" id="app-sidebar" aria-label="Navigasi utama">
            <a class="brand-lockup" href="{{ route('dashboard') }}" aria-label="SI-BPJS, beranda">
                <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 44 44"><path d="M22 3 39 13v18L22 41 5 31V13L22 3Z"/><path d="M22 12v20M12 22h20"/></svg></span>
                <span><strong>SI-BPJS</strong><small>PT CONTOH SEJAHTERA</small></span>
            </a>
            <nav class="sidebar-nav">
                <span class="nav-caption">UTAMA</span>
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}"><span class="nav-icon"><x-icon name="dashboard" /></span><span>Dashboard</span></a>
                @if(auth()->user()->isAdmin())
                    <span class="nav-caption">MASTER DATA</span>
                    <a class="nav-link {{ request()->is('data/pegawai*') ? 'is-active' : '' }}" href="{{ route('resources.index', 'pegawai') }}"><span class="nav-icon"><x-icon name="user" /></span><span>Data Pegawai</span></a>
                    <a class="nav-link {{ request()->is('data/keluarga*') ? 'is-active' : '' }}" href="{{ route('resources.index', 'keluarga') }}"><span class="nav-icon"><x-icon name="users" /></span><span>Data Keluarga</span></a>
                    <a class="nav-link {{ request()->is('data/divisi*') ? 'is-active' : '' }}" href="{{ route('resources.index', 'divisi') }}"><span class="nav-icon"><x-icon name="building" /></span><span>Data Divisi</span></a>
                    <a class="nav-link {{ request()->is('data/jabatan*') ? 'is-active' : '' }}" href="{{ route('resources.index', 'jabatan') }}"><span class="nav-icon"><x-icon name="briefcase" /></span><span>Data Jabatan</span></a>
                    <a class="nav-link {{ request()->is('data/golongan*') ? 'is-active' : '' }}" href="{{ route('resources.index', 'golongan') }}"><span class="nav-icon"><x-icon name="badge" /></span><span>Golongan &amp; Kelas</span></a>
                    <a class="nav-link {{ request()->is('data/tarif*') ? 'is-active' : '' }}" href="{{ route('resources.index', 'tarif') }}"><span class="nav-icon"><x-icon name="tags" /></span><span>Tarif BPJS</span></a>
                    <span class="nav-caption">TRANSAKSI</span>
                    <a class="nav-link {{ request()->routeIs('premi.*') ? 'is-active' : '' }}" href="{{ route('premi.index') }}"><span class="nav-icon"><x-icon name="wallet" /></span><span>Premi Bulanan</span></a>
                    <a class="nav-link {{ request()->is('data/perubahan-keluarga*') ? 'is-active' : '' }}" href="{{ route('resources.index', 'perubahan-keluarga') }}"><span class="nav-icon"><x-icon name="heart" /></span><span>Perubahan Keluarga</span></a>
                    <a class="nav-link {{ request()->is('data/klaim*') ? 'is-active' : '' }}" href="{{ route('resources.index', 'klaim') }}"><span class="nav-icon"><x-icon name="file-warning" /></span><span>Klaim Exception</span></a>
                    <a class="nav-link {{ request()->is('data/naik-kelas*') ? 'is-active' : '' }}" href="{{ route('resources.index', 'naik-kelas') }}"><span class="nav-icon"><x-icon name="arrow-up" /></span><span>Pengajuan Naik Kelas</span></a>
                    <a class="nav-link {{ request()->is('data/tagihan-rs*') ? 'is-active' : '' }}" href="{{ route('resources.index', 'tagihan-rs') }}"><span class="nav-icon"><x-icon name="hospital" /></span><span>Tagihan Rumah Sakit</span></a>
                    <a class="nav-link {{ request()->routeIs('potongan.*') ? 'is-active' : '' }}" href="{{ route('potongan.index') }}"><span class="nav-icon"><x-icon name="receipt" /></span><span>Potongan Gaji</span></a>
                @endif
                <span class="nav-caption">PELAPORAN</span>
                <a class="nav-link {{ request()->routeIs('reports.*') ? 'is-active' : '' }}" href="{{ route('reports.index') }}"><span class="nav-icon"><x-icon name="chart" /></span><span>Pusat Laporan</span></a>
                <span class="nav-caption">AKUN</span>
                <a class="nav-link {{ request()->routeIs('profile') ? 'is-active' : '' }}" href="{{ route('profile') }}"><span class="nav-icon"><x-icon name="user" /></span><span>Profil</span></a>
            </nav>
            <div class="sidebar-user">
                <span class="avatar">{{ collect(explode(' ', auth()->user()->name))->take(2)->map(fn ($part) => strtoupper(substr($part, 0, 1)))->implode('') }}</span>
                <span class="user-copy"><strong>{{ auth()->user()->name }}</strong><small>{{ auth()->user()->isAdmin() ? 'Admin SDM–BPJS' : 'Pimpinan Perusahaan' }}</small></span>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="icon-button logout-button" type="submit" aria-label="Keluar dari sistem" title="Keluar"><x-icon name="log-out" /></button></form>
            </div>
        </aside>
        <div class="main-column">
            <header class="topbar">
                <button class="menu-trigger" type="button" data-menu-open aria-expanded="false" aria-controls="app-sidebar">Menu</button>
                <div class="breadcrumb"><span>SI-BPJS</span><span aria-hidden="true">/</span><strong>@yield('title', 'Dashboard')</strong></div>
                <div class="topbar-right">
                    <form class="period-switch" method="GET" action="{{ request()->url() }}">
                        @foreach(request()->except('periode', 'page') as $key => $value)<input type="hidden" name="{{ $key }}" value="{{ $value }}">@endforeach
                        <label for="global-period">Periode</label>
                        <input id="global-period" type="month" name="periode" value="{{ request('periode', now()->format('Y-m')) }}" aria-label="Pilih periode laporan" onchange="this.form.submit()">
                    </form>
                    <a class="avatar avatar-small" href="{{ route('profile') }}" aria-label="Profil {{ auth()->user()->name }}">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</a>
                </div>
            </header>
            <main class="main-content" id="main-content">
                @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
                @if(session('error'))<div class="alert alert-error" role="alert">{{ session('error') }}</div>@endif
                @if($errors->any())<div class="alert alert-error" role="alert">{{ $errors->first() }}</div>@endif
                @yield('content')
            </main>
        </div>
    </div>
    <dialog class="confirm-dialog" data-confirm-dialog>
        <form method="dialog"><h2>Hapus data ini?</h2><p>Data yang masih memiliki riwayat akan ditolak oleh sistem.</p><div class="dialog-actions"><button class="button button-secondary" value="cancel">Batal</button><button class="button button-danger" value="confirm">Lanjutkan</button></div></form>
    </dialog>
</body>
</html>
