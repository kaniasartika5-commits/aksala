<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AKSALA - Portal Pembelajaran</title>
    <style>
        body { font-family: Arial, sans-serif; background: #0f172a; color: #f8fafc; margin: 0; min-height: 100vh; display: flex; flex-direction: column; }
        header { padding: 18px 28px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid rgba(255,255,255,0.1); }
        .brand { font-size: 20px; font-weight: bold; letter-spacing: 0.5px; }
        .container { max-width: 980px; margin: 36px auto; padding: 0 20px; flex: 1; }
        .hero { background: #1e293b; border-radius: 16px; padding: 28px; margin-bottom: 24px; }
        .hero h1 { margin: 0 0 10px; font-size: 28px; }
        .hero p { margin: 0 0 20px; color: #cbd5e1; line-height: 1.6; }
        .actions { display: flex; flex-wrap: wrap; gap: 12px; }
        .btn { display: inline-block; text-decoration: none; padding: 11px 18px; border-radius: 10px; font-weight: bold; font-size: 14px; }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-secondary { background: #334155; color: #f8fafc; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; }
        .card { background: #1e293b; border-radius: 14px; padding: 20px; border: 1px solid rgba(255,255,255,0.08); }
        .card h2 { margin: 0 0 8px; font-size: 18px; color: #93c5fd; }
        .card p { margin: 0 0 14px; color: #cbd5e1; font-size: 14px; line-height: 1.5; }
        footer { text-align: center; padding: 20px; font-size: 13px; color: #94a3b8; }
    </style>
</head>
<body>
    <header>
        <div class="brand">AKSALA</div>
        <div>
            @auth
                <span style="margin-right:12px; font-size:14px;">{{ auth()->user()->name }}</span>
                <a class="btn btn-primary" href="{{ auth()->user()->role === 'guru' ? route('guru.dashboard') : route('murid.dashboard') }}">Ke Dashboard</a>
            @else
                <a class="btn btn-primary" href="{{ route('login') }}">Masuk NIS</a>
            @endauth
        </div>
    </header>

    <div class="container">
        <div class="hero">
            <h1>Selamat Datang di AKSALA</h1>
            <p>Ruang belajar digital terpadu untuk mengelola bab, pertemuan, materi, tautan game interaktif, pengumpulan tugas, dan umpan balik penilaian.</p>
            <div class="actions">
                <a class="btn btn-primary" href="{{ route('login') }}">Masuk ke Akun (NIS)</a>
                <a class="btn btn-secondary" href="{{ route('guru.dashboard') }}">Mode Dashboard Guru</a>
                <a class="btn btn-secondary" href="{{ route('murid.dashboard') }}">Mode Dashboard Murid</a>
            </div>
        </div>

        <div class="grid">
            <div class="card">
                <h2>Mode Guru</h2>
                <p>Kelola bab dan pertemuan, unggah materi, sematkan tautan game/kuis, serta beri nilai dan catatan pada tugas murid.</p>
                <a class="btn btn-secondary" href="{{ route('guru.dashboard') }}">Buka Mode Guru</a>
            </div>
            <div class="card">
                <h2>Mode Murid</h2>
                <p>Akses ringkasan dan file materi per pertemuan, buka game interaktif, kirim atau perbarui tugas, dan pantau nilai.</p>
                <a class="btn btn-secondary" href="{{ route('murid.dashboard') }}">Buka Mode Murid</a>
            </div>
            <div class="card">
                <h2>Akses Masuk</h2>
                <p>Gunakan NIS dan sandi yang terdaftar untuk masuk sesuai peran akun (1 Guru &amp; 32 Murid).</p>
                <a class="btn btn-secondary" href="{{ route('login') }}">Halaman Login</a>
            </div>
        </div>
    </div>

    <footer>AKSALA &bull; by Kania</footer>
</body>
</html>