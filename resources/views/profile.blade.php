@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <div class="page-heading"><div><p class="eyebrow">AKUN / PROFIL</p><h1>Profil pengguna</h1><p class="page-description">Informasi akun dan pengaturan keamanan.</p></div></div>
    <div class="profile-grid">
        <section class="profile-card"><div class="profile-cover"></div><div class="profile-person"><span class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</span><h2>{{ $user->name }}</h2><p>{{ $user->isAdmin() ? 'Administrator SDM' : 'Pimpinan Perusahaan' }}</p><span class="status status-success">Akses {{ $user->isAdmin() ? 'administratif' : 'baca saja' }}</span></div></section>
        <section class="profile-card profile-details"><h2>Informasi akun</h2><dl class="profile-values"><div><dt>Nama pengguna</dt><dd>{{ $user->username }}</dd></div><div><dt>Alamat email</dt><dd>{{ $user->email }}</dd></div><div><dt>Peran</dt><dd>{{ $user->role === 'admin' ? 'Admin SDM–BPJS' : 'Pimpinan Perusahaan' }}</dd></div><div><dt>Akun dibuat</dt><dd>{{ $user->created_at?->translatedFormat('d F Y') ?? '—' }}</dd></div></dl>
            <form method="POST" action="{{ route('profile.update') }}" class="profile-security form-grid">@csrf @method('PUT')<div class="field-wide"><h2>Ubah kata sandi</h2><p class="page-description">Gunakan sedikitnya 10 karakter, termasuk huruf dan angka.</p></div><div class="form-field"><label for="current_password">Kata sandi saat ini</label><input id="current_password" name="current_password" type="password" autocomplete="current-password" required></div><div class="form-field"><label for="password">Kata sandi baru</label><input id="password" name="password" type="password" autocomplete="new-password" required></div><div class="form-field"><label for="password_confirmation">Konfirmasi kata sandi baru</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div><div class="field-wide form-actions"><button class="button button-primary" type="submit">Simpan kata sandi</button></div></form>
        </section>
    </div>
@endsection
