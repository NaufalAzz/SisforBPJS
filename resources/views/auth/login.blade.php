<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk · SI-BPJS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="login-body">
    <main class="login-layout">
        <section class="login-panel" aria-labelledby="login-title">
            <a class="brand-lockup login-brand" href="{{ route('login') }}" aria-label="SI-BPJS">
                <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 44 44"><path d="M22 3 39 13v18L22 41 5 31V13L22 3Z"/><path d="M22 12v20M12 22h20"/></svg></span>
                <span><strong>SI-BPJS</strong><small>PT CONTOH SEJAHTERA</small></span>
            </a>
            <div class="login-form-wrap">
                <p class="eyebrow">PORTAL INTERNAL KARYAWAN</p>
                <h1 id="login-title">Selamat datang.</h1>
                <p class="login-intro">Kelola perlindungan kesehatan karyawan dalam satu sistem.</p>
                <form method="POST" action="{{ route('login.store') }}" class="login-form">
                    @csrf
                    <label for="username">Nama pengguna</label>
                    <input id="username" name="username" type="text" value="{{ old('username') }}" autocomplete="username" required autofocus>
                    @error('username')<span class="field-error">{{ $message }}</span>@enderror
                    <label for="password">Kata sandi</label>
                    <div class="password-wrap"><input id="password" name="password" type="password" autocomplete="current-password" required><button type="button" class="password-toggle" data-password-toggle aria-label="Lihat kata sandi">Lihat</button></div>
                    @error('password')<span class="field-error">{{ $message }}</span>@enderror
                    <div class="login-options"><label class="check-label"><input type="checkbox" name="remember" value="1"><span>Ingat saya</span></label><a href="mailto:admin.sdm@example.test?subject=Bantuan%20akses%20SI-BPJS">Bantuan akses</a></div>
                    <button class="button button-primary login-submit" type="submit">Masuk ke Sistem <span aria-hidden="true">⟶</span></button>
                </form>
            </div>
            <p class="login-footnote">Sistem internal perusahaan · Data simulasi studi kasus akademik.</p>
        </section>
        <aside class="login-art" aria-label="Perlindungan kesehatan terintegrasi">
            <button class="motion-toggle" type="button" data-motion-toggle aria-pressed="false">Jeda animasi</button>
            <div class="orbit orbit-one" aria-hidden="true"></div><div class="orbit orbit-two" aria-hidden="true"></div>
            <div class="floating-note note-participants"><span class="note-label">PESERTA AKTIF</span><strong>4 peserta</strong><small>2 pegawai · 2 keluarga</small></div>
            <div class="floating-note note-split"><span class="note-label">PEMBAGIAN PREMI</span><strong>60% <i></i> 40%</strong><small>Perusahaan · Karyawan</small></div>
            <div class="protection-mark" aria-hidden="true"><svg viewBox="0 0 180 210"><path d="M90 5 166 43v81l-76 79-76-79V43L90 5Z"/><circle cx="90" cy="103" r="43"/><path d="M90 78v50M65 103h50"/></svg></div>
            <div class="floating-note note-status"><span class="note-label">STATUS SISTEM</span><strong>Data terkelola</strong><small>Periode {{ now()->translatedFormat('F Y') }}</small></div>
            <div class="art-message"><p class="eyebrow">PERLINDUNGAN TERINTEGRASI</p><h2>Perlindungan yang terkelola.<br>Administrasi yang lebih mudah.</h2></div>
        </aside>
    </main>
</body>
</html>
