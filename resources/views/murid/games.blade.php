<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Games (Murid) - AKSALA</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #0f172a;
            background:
                radial-gradient(circle at 12% 14%, rgba(125, 211, 252, 0.35), transparent 42%),
                radial-gradient(circle at 88% 18%, rgba(254, 240, 138, 0.42), transparent 44%),
                linear-gradient(160deg, #fffbeb 0%, #f8fafc 55%, #f0f9ff 100%);
            min-height: 100vh;
        }
        header {
            background: rgba(255, 255, 255, 0.94);
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .nav-links { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
        .nav-links a { color: #334155; text-decoration: none; margin-right: 10px; font-size: 14px; font-weight: 600; }
        .nav-links a.pick-link {
            background: #fef3c7;
            color: #b45309;
            padding: 6px 11px;
            border-radius: 9px;
            font-weight: 700;
        }
        .nav-links a.active { color: #d97706; font-weight: 800; }
        .container { max-width: 1060px; margin: 22px auto; padding: 0 18px; }
        .box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 18px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
        }
        h2, h3 { margin: 0 0 10px; color: #b45309; }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        @media (max-width: 680px) { .stats-grid { grid-template-columns: 1fr; } }
        .stat-card {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 14px;
            padding: 14px 16px;
        }
        .stat-val { font-size: 24px; font-weight: 800; color: #b45309; }

        .last-score-banner {
            background: #ecfdf5;
            border: 1px solid #6ee7b7;
            color: #065f46;
            border-radius: 16px;
            padding: 14px 18px;
            margin-bottom: 18px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .game-picker-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 12px;
        }
        .game-choice-card {
            display: block;
            text-decoration: none;
            color: #0f172a;
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 14px;
            padding: 14px 16px;
            transition: all 0.15s ease;
        }
        .game-choice-card:hover {
            border-color: #f59e0b;
            background: #fffbeb;
        }
        .game-choice-card.active {
            border-color: #d97706;
            background: #fef3c7;
        }
        .game-choice-title {
            font-size: 16px;
            font-weight: 800;
            color: #b45309;
            margin-bottom: 4px;
        }

        .play-topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 14px;
            padding: 12px 16px;
            margin-bottom: 14px;
        }
        .timer-pill {
            background: #dc2626;
            color: #ffffff;
            padding: 6px 12px;
            border-radius: 999px;
            font-weight: 800;
            font-size: 14px;
        }
        .timer-pill.free {
            background: #0284c7;
        }
        .alert-warning {
            background: #fef2f2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            border-radius: 12px;
            padding: 10px 14px;
            margin-bottom: 14px;
            font-size: 13.5px;
            font-weight: 600;
            display: none;
        }

        .q-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 14px;
        }
        .opt-label {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 10px;
            border-radius: 10px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            margin-bottom: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        textarea {
            width: 100%;
            padding: 9px 11px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
        }
        .btn-primary, .btn-play, .btn-back {
            background: #d97706;
            color: #ffffff;
            border: none;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            font-size: 13.5px;
            text-decoration: none;
            display: inline-block;
        }
        .btn-back { background: #e2e8f0; color: #0f172a; }
        .logout-btn {
            background: #ffffff;
            color: #0f172a;
            border: 1px solid #cbd5e1;
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }
        table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 8px 10px; text-align: left; }
        .status-msg {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            padding: 11px 14px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-weight: 600;
        }
        .muted { color: #64748b; font-size: 13px; }
        footer { text-align: center; padding: 20px; color: #64748b; font-size: 13px; }
    </style>
</head>
<body>
    <header>
        <div class="nav-links">
            <a href="{{ route('dashboard') }}">&#8592; Dashboard Awal</a>
            <a href="{{ route('class.pick') }}" class="pick-link">&#8644; Pilih Pelajaran / Kelas</a>
            <a href="{{ route('murid.academic') }}">Academic Management</a>
            <a href="{{ route('murid.learning') }}">Learning Center</a>
            <a href="{{ route('murid.voice') }}">Student Voice</a>
            <a href="{{ route('murid.games') }}" class="active">Games</a>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="logout-btn">Keluar</button>
        </form>
    </header>

    <div class="container">
        @if (session('status'))
            <div class="status-msg">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="status-msg" style="background:#fee2e2; border-color:#fca5a5; color:#991b1b;">
                <ul style="margin:0; padding-left:18px;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($lastAttemptResult)
            <div class="last-score-banner">
                <div>
                    <strong>Nilai Terakhir: {{ $lastAttemptResult->game->title ?? 'Games' }}</strong><br>
                    <span style="font-size:13px;">Benar {{ $lastAttemptResult->correct_count }} dari {{ $lastAttemptResult->total_questions }} soal</span>
                </div>
                <div style="font-size:22px; font-weight:800;">+{{ $lastAttemptResult->score }} Poin</div>
            </div>
        @endif

        <div class="box">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="muted">Akumulasi Poin Latihan</div>
                    <div class="stat-val">{{ $accumulatedPoints }} Poin</div>
                </div>
                <div class="stat-card">
                    <div class="muted">Latihan Diselesaikan</div>
                    <div class="stat-val">{{ $totalAttemptsCount }}x</div>
                </div>
                <div class="stat-card">
                    <div class="muted">Rata-rata Skor</div>
                    <div class="stat-val">{{ $avgScore }}</div>
                </div>
            </div>
        </div>

        {{-- PILIH DULU GAMES MANA YANG MAU DIMAINKAN --}}
        <div class="box">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:12px;">
                <h2 style="margin:0;">Pilih Judul Games</h2>
                @if ($activeGame)
                    <a href="{{ route('murid.games', ['class_id' => $selectedClassId]) }}" class="btn-back">&#8592; Kembali ke Daftar Games</a>
                @endif
            </div>

            @if ($games->isNotEmpty())
                <div class="game-picker-grid">
                    @foreach ($games as $g)
                        <a href="{{ route('murid.games', ['class_id' => $selectedClassId, 'game_id' => $g->id]) }}"
                           class="game-choice-card {{ $activeGame && (int)$activeGame->id === (int)$g->id ? 'active' : '' }}">
                            <div class="game-choice-title">{{ $g->title }}</div>
                            @if ($g->isInteractive())
                                <div class="muted">
                                    {{ $g->questions->count() }} soal &bull;
                                    {{ $g->has_timer ? ('Waktu ' . $g->duration_minutes . ' mnt') : 'Tanpa batas waktu' }}
                                </div>
                            @else
                                <div class="muted">Tautan eksternal</div>
                            @endif
                        </a>
                    @endforeach
                </div>
            @else
                <p class="muted" style="margin:0;">Belum ada games yang tersedia untuk kelas ini.</p>
            @endif
        </div>

        {{-- TAMPILAN PENGERJAAN GAMES YANG DIPILIH --}}
        @if ($activeGame)
            <div class="box">
                @if ($activeGame->isInteractive())
                    <div class="play-topbar">
                        <div>
                            <h3 style="margin:0;">{{ $activeGame->title }}</h3>
                            @if ($activeGame->description)
                                <div class="muted">{{ $activeGame->description }}</div>
                            @endif
                        </div>

                        @if ($activeGame->has_timer && (int)$activeGame->duration_minutes > 0)
                            <div id="countdownDisplay" class="timer-pill">Sisa Waktu: --:--</div>
                        @else
                            <div class="timer-pill free">Tanpa Batas Waktu</div>
                        @endif
                    </div>

                    <div id="exitWarningBox" class="alert-warning"></div>

                    @if ($activeGame->questions->isNotEmpty())
                        <form id="gamePlayForm" method="POST" action="{{ route('murid.games.submit', $activeGame) }}">
                            @csrf
                            <input type="hidden" name="exit_count" id="exitCountInput" value="0">
                            <input type="hidden" name="anti_cheat_log" id="antiCheatLogInput" value="">

                            @foreach ($activeGame->questions as $idx => $q)
                                <div class="q-box">
                                    <div style="display:flex; justify-content:space-between; gap:8px; margin-bottom:6px;">
                                        <strong>Soal #{{ $idx + 1 }}</strong>
                                        <span class="muted">{{ $q->effectivePoints() }} poin</span>
                                    </div>

                                    @if ($q->question_text)
                                        <p style="margin:0 0 8px; white-space:pre-line;">{{ $q->question_text }}</p>
                                    @endif

                                    @if ($q->question_image)
                                        <div style="margin-bottom:10px;">
                                            <img src="{{ asset('storage/' . $q->question_image) }}" alt="Gambar soal" style="max-width:300px; border-radius:10px; border:1px solid #cbd5e1;">
                                        </div>
                                    @endif

                                    @if ($q->question_type === 'multiple_choice' && is_array($q->options))
                                        @foreach (['A', 'B', 'C', 'D'] as $optKey)
                                            <label class="opt-label">
                                                <input type="radio" name="answers[{{ $q->id }}]" value="{{ $optKey }}">
                                                <span><strong>{{ $optKey }}.</strong> {{ $q->options[$optKey] ?? '' }}</span>
                                            </label>
                                        @endforeach
                                    @else
                                        <textarea name="answers[{{ $q->id }}]" rows="2" placeholder="Tuliskan jawaban esaimu..."></textarea>
                                    @endif
                                </div>
                            @endforeach

                            <button type="submit" class="btn-primary">Kirim Jawaban &amp; Lihat Nilai</button>
                        </form>
                    @else
                        <p class="muted">Belum ada soal pada games ini.</p>
                    @endif
                @else
                    <h3>{{ $activeGame->title }}</h3>
                    @if ($activeGame->description)
                        <p class="muted" style="margin-bottom:10px;">{{ $activeGame->description }}</p>
                    @endif
                    @if ($activeGame->game_url)
                        <a href="{{ $activeGame->game_url }}" target="_blank" rel="noopener" class="btn-play">Buka Tautan &#8599;</a>
                    @endif
                @endif
            </div>
        @endif

        <div class="box">
            <h2>Riwayat &amp; Rekap Poin Latihan Saya</h2>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Judul Games</th>
                            <th>Benar</th>
                            <th>Nilai / Poin</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($myAttempts as $att)
                            <tr>
                                <td><strong>{{ $att->game->title ?? 'Games' }}</strong></td>
                                <td>{{ $att->correct_count }}/{{ $att->total_questions }}</td>
                                <td><strong>+{{ $att->score }} poin</strong> <span class="muted">(maks {{ $att->max_score }})</span></td>
                                <td class="muted">{{ optional($att->submitted_at)->translatedFormat('d M Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="muted">Kamu belum mengerjakan games bernilai.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer>AKSALA &bull; by Kania</footer>

    @if ($activeGame && $activeGame->isInteractive() && $activeGame->questions->isNotEmpty())
        <script>
            (function () {
                const formEl = document.getElementById('gamePlayForm');
                const exitInput = document.getElementById('exitCountInput');
                const logInput = document.getElementById('antiCheatLogInput');
                const warnBox = document.getElementById('exitWarningBox');
                if (!formEl) return;

                let isSubmitting = false;
                let exitCount = 0;
                const logs = [];
                let lastViolationAt = 0;

                function recordViolation(reason) {
                    if (isSubmitting) return;
                    const now = Date.now();
                    // Cegah double-hitung dalam jeda kurang dari 1 detik
                    if (now - lastViolationAt < 1000) return;
                    lastViolationAt = now;

                    exitCount += 1;
                    const jam = new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                    logs.push(`${jam}: ${reason}`);

                    if (exitInput) exitInput.value = String(exitCount);
                    if (logInput) logInput.value = logs.join(' | ');

                    if (warnBox) {
                        warnBox.style.display = 'block';
                        warnBox.textContent = `Peringatan! Terdeteksi keluar/pindah halaman (${exitCount}x). Aktivitas ini tercatat dan akan terlihat oleh guru.`;
                    }
                }

                document.addEventListener('visibilitychange', function () {
                    if (document.hidden && !isSubmitting) {
                        recordViolation('Pindah tab / minimize jendela');
                    }
                });

                window.addEventListener('blur', function () {
                    if (!isSubmitting) {
                        recordViolation('Keluar fokus halaman games');
                    }
                });

                window.addEventListener('beforeunload', function (e) {
                    if (!isSubmitting) {
                        recordViolation('Mencoba menutup / me-refresh / keluar halaman');
                        e.preventDefault();
                        e.returnValue = '';
                    }
                });

                formEl.addEventListener('submit', function () {
                    isSubmitting = true;
                });

                @if ($activeGame->has_timer && (int)$activeGame->duration_minutes > 0)
                    let remainingSeconds = {{ (int)$activeGame->duration_minutes * 60 }};
                    const displayEl = document.getElementById('countdownDisplay');

                    function renderTimer() {
                        const mins = Math.floor(remainingSeconds / 60);
                        const secs = remainingSeconds % 60;
                        if (displayEl) {
                            displayEl.textContent = 'Sisa Waktu: ' + String(mins).padStart(2, '0') + ':' + String(secs).padStart(2, '0');
                        }
                    }

                    renderTimer();
                    const intervalId = setInterval(function () {
                        remainingSeconds -= 1;
                        if (remainingSeconds <= 0) {
                            clearInterval(intervalId);
                            renderTimer();
                            isSubmitting = true;
                            alert('Waktu pengerjaan telah habis! Jawabanmu akan otomatis dikirim.');
                            formEl.submit();
                            return;
                        }
                        renderTimer();
                    }, 1000);
                @endif
            })();
        </script>
    @endif
</body>
</html>