<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AKSALA - Integrated Learning Platform</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #0f172a;
            background:
                radial-gradient(circle at 12% 14%, rgba(125, 211, 252, 0.28), transparent 42%),
                radial-gradient(circle at 88% 18%, rgba(167, 243, 208, 0.3), transparent 44%),
                linear-gradient(160deg, #f4faff 0%, #f8fafc 60%, #fafdf9 100%);
            display: flex;
            flex-direction: column;
        }
        .wrap { max-width: 940px; width: 100%; margin: 24px auto; padding: 0 18px; flex: 1; }
        .topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; gap: 12px; flex-wrap: wrap; }
        .user-pill {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            padding: 8px 14px;
            border-radius: 999px;
            font-size: 13px;
            color: #1e293b;
        }
        .pick-btn {
            background: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
            padding: 8px 14px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .pick-btn:hover { background: #bae6fd; }
        .logout-btn {
            background: #ffffff;
            color: #0f172a;
            border: 1px solid #cbd5e1;
            padding: 8px 14px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }
        .logout-btn:hover { background: #f1f5f9; }
        .hero {
            background: linear-gradient(135deg, #e0f2fe 0%, #eff6ff 55%, #ecfdf5 100%);
            border: 1px solid rgba(56, 189, 248, 0.35);
            border-radius: 24px;
            padding: 32px 26px;
            text-align: center;
            margin-bottom: 22px;
            box-shadow: 0 12px 28px rgba(2, 132, 199, 0.07);
        }
        .brand-row { display: inline-flex; align-items: center; gap: 10px; font-size: 28px; font-weight: 800; letter-spacing: 1.5px; color: #0369a1; margin-bottom: 8px; }
        .sub-brand { font-size: 11px; font-weight: 800; letter-spacing: 2.2px; color: #0284c7; margin-bottom: 14px; text-transform: uppercase; }
        .hero h1 { margin: 0 0 8px; font-size: 31px; line-height: 1.25; color: #0f172a; }
        .tagline { margin: 0; color: #334155; font-size: 15px; font-weight: 500; }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
        @media (max-width: 680px) { .grid { grid-template-columns: 1fr; } .hero h1 { font-size: 24px; } }
        .menu-card {
            display: block;
            text-decoration: none;
            color: #0f172a;
            border-radius: 22px;
            padding: 24px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
            transition: transform 0.16s ease, box-shadow 0.16s ease;
        }
        .menu-card:hover { transform: translateY(-3px); box-shadow: 0 14px 28px rgba(15, 23, 42, 0.08); }
        .card-academic { background: linear-gradient(155deg, #ffffff 35%, #e0f2fe 100%); }
        .card-learning { background: linear-gradient(155deg, #ffffff 35%, #d1fae5 100%); }
        .card-voice { background: linear-gradient(155deg, #ffffff 35%, #ede9fe 100%); }
        .card-progress { background: linear-gradient(155deg, #ffffff 35%, #fef3c7 100%); }
        .icon-box {
            width: 44px;
            height: 44px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 14px;
            background: #ffffff;
            box-shadow: 0 4px 10px rgba(15, 23, 42, 0.05);
        }
        .menu-card h2 { margin: 0 0 6px; font-size: 21px; font-weight: 800; color: #0f172a; }
        .menu-card p { margin: 0; color: #475569; font-size: 14.5px; line-height: 1.45; }
        footer { text-align: center; padding: 20px; color: #64748b; font-size: 13px; }
    </style>
</head>
<body>
    @php
        $isGuru = $user->role === 'guru';
        $academicUrl = $isGuru ? route('guru.academic') : route('murid.academic');
        $learningUrl = $isGuru ? route('guru.learning') : route('murid.learning');
        $voiceUrl = $isGuru ? route('guru.voice') : route('murid.voice');
        $progressUrl = $isGuru ? route('guru.progress') : route('murid.games');
    @endphp

    <div class="wrap">
        <div class="topbar">
            <div class="user-pill">
                <strong>{{ $user->name }}</strong> &bull; {{ strtoupper($user->role) }} ({{ $user->nis }})
                @if($activeClass) &bull; <strong>{{ $activeClass->name }}</strong> @endif
            </div>
            <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                @if($totalClasses > 0)
                    <a href="{{ route('class.pick') }}" class="pick-btn">&#8644; {{ $isGuru ? 'Ganti Kelas' : 'Pilih Pelajaran / Kelas' }}</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="logout-btn">Keluar</button>
                </form>
            </div>
        </div>

        <section class="hero">
            <div class="brand-row">&#128214; AKSALA</div>
            <div class="sub-brand">Integrated Learning Platform</div>
            <h1>Everything in One Learning Space.</h1>
            <p class="tagline">Learn. Organize. Connect. Grow.</p>
        </section>

        <section class="grid">
            <a href="{{ $academicUrl }}" class="menu-card card-academic">
                <div class="icon-box">&#128203;</div>
                <h2>Academic Management</h2>
                <p>{{ $isGuru ? 'Tab absensi, tugas, & rekap nilai per bab.' : 'Tab absensi, tugas, & nilai saya.' }}</p>
            </a>

            <a href="{{ $learningUrl }}" class="menu-card card-learning">
                <div class="icon-box">&#128218;</div>
                <h2>Learning Center</h2>
                <p>Materi dan bacaan per bab.</p>
            </a>

            <a href="{{ $voiceUrl }}" class="menu-card card-voice">
                <div class="icon-box">&#128172;</div>
                <h2>Student Voice</h2>
                <p>Forum kelas dan diskusi dengan guru.</p>
            </a>

            <a href="{{ $progressUrl }}" class="menu-card card-progress">
                <div class="icon-box">&#128200;</div>
                <h2>{{ $isGuru ? 'Progress Tracking' : 'Games & Aktivitas' }}</h2>
                <p>{{ $isGuru ? 'Tab kelas, pemantauan, keluhan, & games.' : 'Mainkan games interaktif dari guru.' }}</p>
            </a>
        </section>
    </div>

    <footer>AKSALA &bull; by Kania</footer>
</body>
</html>