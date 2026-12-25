<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Games Langsung (Guru) - AKSALA</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #0f172a;
            background: linear-gradient(160deg, #fffbeb 0%, #f8fafc 55%, #f0f9ff 100%);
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
        .nav-links a {
            color: #334155;
            text-decoration: none;
            margin-right: 14px;
            font-size: 14px;
            font-weight: 600;
        }
        .nav-links a.active { color: #d97706; font-weight: 800; }
        .container { max-width: 1180px; margin: 22px auto; padding: 0 18px; }
        .box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 18px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
        }
        h2, h3 { margin: 0 0 12px; color: #b45309; }
        label { display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 5px; }
        input, select, textarea {
            width: 100%;
            padding: 9px 11px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #0f172a;
            margin-bottom: 12px;
        }
        input[type="checkbox"] { width: auto; margin: 0; }
        .row-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .row-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
        @media (max-width: 780px) { .row-2, .row-3 { grid-template-columns: 1fr; } }

        .btn-primary, .btn-secondary, .btn-danger, .btn-success {
            border: none;
            padding: 9px 14px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            font-size: 13px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-primary { background: #d97706; color: #ffffff; }
        .btn-secondary { background: #e2e8f0; color: #0f172a; }
        .btn-danger { background: #dc2626; color: #ffffff; }
        .btn-success { background: #059669; color: #ffffff; }

        /* Daftar judul games + tombol titik tiga / gear */
        .game-cards { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 12px; margin-bottom: 16px; }
        .game-card-item {
            position: relative;
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 14px;
            padding: 12px 14px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
        }
        .game-card-item.active {
            background: #fffbeb;
            border-color: #d97706;
        }
        .game-title-link {
            text-decoration: none;
            color: #0f172a;
            font-weight: 800;
            font-size: 15px;
            display: block;
            margin-bottom: 4px;
        }
        .game-title-link:hover { color: #b45309; }

        .gear-wrap { position: relative; display: inline-block; }
        .gear-btn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            border-radius: 9px;
            padding: 5px 9px;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
        }
        .gear-btn:hover { background: #f1f5f9; }
        .gear-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 34px;
            min-width: 210px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
            padding: 6px;
            z-index: 40;
        }
        .gear-menu.open { display: block; }
        .gear-item, .gear-form-btn {
            display: block;
            width: 100%;
            text-align: left;
            background: transparent;
            border: none;
            padding: 8px 10px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: #0f172a;
            text-decoration: none;
            cursor: pointer;
        }
        .gear-item:hover, .gear-form-btn:hover { background: #f1f5f9; }
        .gear-form-btn.danger { color: #dc2626; }

        .quiz-builder {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 18px;
        }
        .q-card {
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 12px;
        }
        .badge {
            display: inline-block;
            padding: 3px 9px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
            background: #e0f2fe;
            color: #0369a1;
        }
        .badge-points { background: #fef3c7; color: #92400e; }
        .badge-done { background: #dcfce7; color: #166534; }
        .badge-warn { background: #fee2e2; color: #991b1b; }

        .finish-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 14px;
            padding: 14px 16px;
            margin-top: 14px;
        }

        table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 9px 10px; text-align: left; vertical-align: top; }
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
            <a href="{{ route('guru.academic') }}">Academic Management</a>
            <a href="{{ route('guru.learning') }}">Learning Center</a>
            <a href="{{ route('guru.voice') }}">Student Voice</a>
            <a href="{{ route('guru.progress') }}">Progress Tracking</a>
            <a href="{{ route('guru.games') }}" class="active">Games</a>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="btn-secondary">Keluar</button>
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

        <div class="box">
            <form method="GET" action="{{ route('guru.games') }}" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap; margin:0;">
                <label for="class_id" style="margin:0;">Pilih Kelas:</label>
                <select name="class_id" id="class_id" style="max-width:280px; margin:0;" onchange="this.form.submit()">
                    @forelse ($classes as $cls)
                        <option value="{{ $cls->id }}" {{ (string)$selectedClassId === (string)$cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                    @empty
                        <option value="">Belum ada kelas</option>
                    @endforelse
                </select>
            </form>
        </div>

        {{-- 1. TAMBAH JUDUL + GAMES LANGSUNG + PENGATURAN WAKTU --}}
        <div class="box">
            <h2>Tambah Judul &amp; Buat Games Langsung</h2>
            <form method="POST" action="{{ route('guru.games.store') }}">
                @csrf
                <div class="row-3">
                    <div>
                        <label>Kelas</label>
                        <select name="school_class_id" required>
                            @foreach ($classes as $cls)
                                <option value="{{ $cls->id }}" {{ (string)$selectedClassId === (string)$cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label>Judul Games</label>
                        <input type="text" name="title" placeholder="Contoh: Fungsi Linear / Latihan Bab 3" required>
                    </div>
                    <div>
                        <label>Mode Pembuatan</label>
                        <select name="mode" id="gameModeSelect" onchange="toggleModeFields()">
                            <option value="interactive_quiz">Buat Games Langsung (PG &amp; Esai Bernilai)</option>
                            <option value="external_link">Tambah Link Saja (Tanpa Nilai di Games)</option>
                        </select>
                    </div>
                </div>

                <div id="interactiveFields">
                    <div class="row-3">
                        <div>
                            <label>Poin Default per Soal</label>
                            <input type="number" name="points_per_question" min="1" max="1000" value="10">
                        </div>
                        <div>
                            <label>Pengaturan Waktu</label>
                            <label style="display:flex; align-items:center; gap:8px; font-weight:600; margin-top:8px; cursor:pointer;">
                                <input type="checkbox" name="has_timer" id="hasTimerCheck" value="1" onchange="toggleTimerDuration()">
                                <span>Pakai batas waktu (timer)</span>
                            </label>
                        </div>
                        <div id="durationWrap" style="display:none;">
                            <label>Durasi Waktu (Menit)</label>
                            <input type="number" name="duration_minutes" min="1" max="600" value="15" placeholder="Contoh: 15">
                        </div>
                    </div>

                    <label>Catatan Singkat (Opsional)</label>
                    <input type="text" name="description" placeholder="Catatan singkat untuk murid...">
                </div>

                <div id="externalLinkFields" style="display:none;">
                    <label>Link Eksternal (Quizizz / Materi)</label>
                    <input type="url" name="game_url" placeholder="https://...">
                    <label>Catatan Singkat (Opsional)</label>
                    <textarea name="description" rows="2" placeholder="Catatan untuk murid..."></textarea>
                </div>

                <button type="submit" class="btn-primary">+ Buat Games</button>
            </form>
        </div>

        {{-- 2. DAFTAR JUDUL GAMES (KLIK PILIH GAMES + MENU TITIK TIGA / GEAR) --}}
        <div class="box">
            <h2>Daftar Games di Kelas Ini</h2>
            <p class="muted" style="margin-top:-6px; margin-bottom:14px;">
                Klik judul games untuk membuka/mengelola games tersebut, atau klik ikon <strong>&#8942;</strong> untuk opsi cepat.
            </p>

            @if ($games->isNotEmpty())
                <div class="game-cards">
                    @foreach ($games as $g)
                        @php $isAct = $activeGame && (int)$activeGame->id === (int)$g->id; @endphp
                        <div class="game-card-item {{ $isAct ? 'active' : '' }}">
                            <div>
                                <a href="{{ route('guru.games', ['class_id' => $selectedClassId, 'game_id' => $g->id]) }}" class="game-title-link">
                                    {{ $g->title }}
                                </a>
                                @if ($g->isInteractive())
                                    <span class="badge">{{ $g->questions->count() }} soal</span>
                                    <span class="badge {{ $g->is_finished ? 'badge-done' : 'badge-points' }}">
                                        {{ $g->is_finished ? 'Selesai' : 'Draft Soal' }}
                                    </span>
                                    @if ($g->has_timer)
                                        <span class="badge badge-points">{{ $g->duration_minutes }} mnt</span>
                                    @endif
                                @else
                                    <span class="badge">Link Saja</span>
                                @endif
                            </div>

                            <div class="gear-wrap">
                                <button type="button" class="gear-btn" onclick="toggleGear('gear-{{ $g->id }}', event)" title="Opsi Games">&#8942;</button>
                                <div id="gear-{{ $g->id }}" class="gear-menu">
                                    <a href="{{ route('guru.games', ['class_id' => $selectedClassId, 'game_id' => $g->id]) }}" class="gear-item">
                                        Buka Games &amp; Nilai
                                    </a>
                                    @if ($g->isInteractive())
                                        <a href="{{ route('guru.games', ['class_id' => $selectedClassId, 'game_id' => $g->id, 'edit_questions' => 1]) }}" class="gear-item">
                                            Edit / Tambah Soal
                                        </a>
                                        @if ($g->is_finished)
                                            <form method="POST" action="{{ route('guru.games.reopen', $g) }}" style="margin:0;">
                                                @csrf
                                                <button type="submit" class="gear-form-btn">Buka Kembali Penyusunan</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('guru.games.finish', $g) }}" style="margin:0;">
                                                @csrf
                                                <button type="submit" class="gear-form-btn">Tandai Selesai</button>
                                            </form>
                                        @endif
                                    @endif
                                    <form method="POST" action="{{ route('guru.games.destroy', $g) }}" style="margin:0;" onsubmit="return confirm('Hapus games \'{{ addslashes($g->title) }}\'?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="gear-form-btn danger">Hapus Games</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="muted" style="margin:0;">Belum ada games pada kelas ini.</p>
            @endif

            @if ($activeGame)
                <hr style="border:none; border-top:1px solid #e2e8f0; margin:16px 0;">
                <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap; margin-bottom:14px;">
                    <div>
                        <h3 style="margin:0 0 6px;">{{ $activeGame->title }}</h3>
                        @if ($activeGame->isInteractive())
                            <span class="badge">{{ $activeGame->points_per_question }} poin / soal</span>
                            <span class="badge {{ $activeGame->is_finished ? 'badge-done' : 'badge-points' }}">
                                Status: {{ $activeGame->is_finished ? 'Selesai' : 'Sedang Disusun' }}
                            </span>
                            <span class="badge">
                                Waktu: {{ $activeGame->has_timer ? ($activeGame->duration_minutes . ' menit') : 'Tanpa batas waktu' }}
                            </span>
                        @else
                            <span class="badge">Link Saja</span>
                            @if ($activeGame->game_url)
                                <div style="margin-top:6px;"><a href="{{ $activeGame->game_url }}" target="_blank" rel="noopener" style="color:#b45309; font-weight:700;">{{ $activeGame->game_url }}</a></div>
                            @endif
                        @endif
                        @if ($activeGame->description)
                            <p class="muted" style="margin:6px 0 0;">{{ $activeGame->description }}</p>
                        @endif
                    </div>

                    @if ($activeGame->isInteractive() && $activeGame->is_finished && !$showQuestionForm)
                        <a href="{{ route('guru.games', ['class_id' => $selectedClassId, 'game_id' => $activeGame->id, 'edit_questions' => 1]) }}" class="btn-secondary">
                            &#9881; Edit / Tambah Soal
                        </a>
                    @endif
                </div>

                @if ($activeGame->isInteractive())
                    @if ($showQuestionForm)
                        <div class="quiz-builder">
                            <h3>Tambah Soal (Pilihan Ganda / Esai &amp; Foto)</h3>
                            <form method="POST" action="{{ route('guru.games.questions.store', $activeGame) }}" enctype="multipart/form-data">
                                @csrf
                                <div class="row-2">
                                    <div>
                                        <label>Tipe Soal</label>
                                        <select name="question_type" id="qTypeSelect" onchange="toggleQuestionType()">
                                            <option value="multiple_choice">Pilihan Ganda (A, B, C, D)</option>
                                            <option value="essay">Esai</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label>Poin Soal (Opsional, default {{ $activeGame->points_per_question }})</label>
                                        <input type="number" name="points" min="1" max="1000" placeholder="Contoh: 10 atau 20">
                                    </div>
                                </div>

                                <label>Kalimat / Teks Soal</label>
                                <textarea name="question_text" rows="2" placeholder="Tuliskan pertanyaan..."></textarea>

                                <label>Foto / Gambar Soal (Opsional)</label>
                                <input type="file" name="question_image" accept=".jpg,.jpeg,.png,.webp">

                                <div id="mcFields">
                                    <div class="row-2">
                                        <div>
                                            <label>Pilihan A</label>
                                            <input type="text" name="option_a" placeholder="Opsi A">
                                        </div>
                                        <div>
                                            <label>Pilihan B</label>
                                            <input type="text" name="option_b" placeholder="Opsi B">
                                        </div>
                                        <div>
                                            <label>Pilihan C</label>
                                            <input type="text" name="option_c" placeholder="Opsi C">
                                        </div>
                                        <div>
                                            <label>Pilihan D</label>
                                            <input type="text" name="option_d" placeholder="Opsi D">
                                        </div>
                                    </div>
                                    <label>Kunci Jawaban Benar</label>
                                    <select name="correct_mc">
                                        <option value="A">A</option>
                                        <option value="B">B</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                    </select>
                                </div>

                                <div id="essayFields" style="display:none;">
                                    <label>Kunci / Kata Kunci Esai</label>
                                    <input type="text" name="correct_essay" placeholder="Tulis kunci atau kata kunci jawaban...">
                                </div>

                                <button type="submit" class="btn-primary">+ Tambah Soal</button>
                            </form>
                        </div>
                    @endif

                    <h3>Daftar Soal ({{ $activeGame->questions->count() }})</h3>
                    @forelse ($activeGame->questions as $idx => $q)
                        <div class="q-card">
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; flex-wrap:wrap;">
                                <div>
                                    <strong>Soal #{{ $idx + 1 }}</strong>
                                    <span class="badge">{{ $q->question_type === 'multiple_choice' ? 'Pilihan Ganda' : 'Esai' }}</span>
                                    <span class="badge badge-points">+{{ $q->effectivePoints() }} poin</span>
                                </div>
                                @if ($showQuestionForm)
                                    <form method="POST" action="{{ route('guru.games.questions.destroy', $q) }}" style="margin:0;" onsubmit="return confirm('Hapus soal ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger" style="padding:6px 10px;">Hapus</button>
                                    </form>
                                @endif
                            </div>

                            @if ($q->question_text)
                                <p style="margin:8px 0 6px; white-space:pre-line;">{{ $q->question_text }}</p>
                            @endif

                            @if ($q->question_image)
                                <div style="margin:8px 0;">
                                    <img src="{{ asset('storage/' . $q->question_image) }}" alt="Gambar soal" style="max-width:260px; border-radius:10px; border:1px solid #cbd5e1;">
                                </div>
                            @endif

                            @if ($q->question_type === 'multiple_choice' && is_array($q->options))
                                <ul style="margin:6px 0; padding-left:18px; font-size:13.5px;">
                                    @foreach (['A', 'B', 'C', 'D'] as $optKey)
                                        <li><strong>{{ $optKey }}.</strong> {{ $q->options[$optKey] ?? '-' }}</li>
                                    @endforeach
                                </ul>
                                <div class="muted"><strong>Kunci Jawaban:</strong> {{ $q->correct_answer }}</div>
                            @else
                                <div class="muted"><strong>Kunci / Kata Kunci Esai:</strong> {{ $q->correct_answer }}</div>
                            @endif
                        </div>
                    @empty
                        <p class="muted">Belum ada soal pada games ini.</p>
                    @endforelse

                    {{-- TOMBOL SELESAI DI PALING BAWAH PENYUSUNAN SOAL --}}
                    @if ($showQuestionForm)
                        <div class="finish-bar">
                            <div>
                                <strong>Sudah selesai menyusun soal?</strong>
                                <div class="muted">Klik Selesai agar form tambah soal disembunyikan dan status games menjadi Selesai.</div>
                            </div>
                            <form method="POST" action="{{ route('guru.games.finish', $activeGame) }}" style="margin:0;">
                                @csrf
                                <button type="submit" class="btn-success">&#10003; Selesai</button>
                            </form>
                        </div>
                    @endif

                    <h3 style="margin-top:22px;">Nilai &amp; Deteksi Keluar-Masuk pada "{{ $activeGame->title }}"</h3>
                    <div style="overflow-x:auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Nama Murid</th>
                                    <th>Benar</th>
                                    <th>Nilai / Poin</th>
                                    <th>Keluar / Pindah Halaman</th>
                                    <th>Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($activeGameAttempts as $att)
                                    <tr>
                                        <td><strong>{{ $att->user->name ?? 'Murid' }}</strong></td>
                                        <td>{{ $att->correct_count }}/{{ $att->total_questions }}</td>
                                        <td><span class="badge badge-points">{{ $att->score }} / {{ $att->max_score }} poin</span></td>
                                        <td>
                                            @if ((int)$att->exit_count > 0)
                                                <span class="badge badge-warn">{{ $att->exit_count }}x keluar</span>
                                                @if ($att->anti_cheat_log)
                                                    <div class="muted" style="margin-top:4px;">{{ $att->anti_cheat_log }}</div>
                                                @endif
                                            @else
                                                <span class="badge badge-done">Aman (0x)</span>
                                            @endif
                                        </td>
                                        <td class="muted">{{ optional($att->submitted_at)->translatedFormat('d M Y H:i') }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="muted">Belum ada murid yang mengerjakan games ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif
            @endif
        </div>

        {{-- 3. REKAP AKUMULASI POIN LATIHAN MURID --}}
        <div class="box">
            <h2>Rekap Akumulasi Poin Latihan Murid</h2>
            <p class="muted" style="margin-top:-6px; margin-bottom:12px;">
                Yang sering latihan dan menjawab benar akan memiliki akumulasi poin lebih tinggi.
            </p>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Peringkat</th>
                            <th>Nama Murid</th>
                            <th>Jumlah Latihan</th>
                            <th>Akumulasi Poin</th>
                            <th>Total Keluar-Masuk</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rekapMurid as $i => $row)
                            <tr>
                                <td><strong>#{{ $i + 1 }}</strong></td>
                                <td><strong>{{ $row['student']->name }}</strong></td>
                                <td>{{ $row['attempts_count'] }}x</td>
                                <td><span class="badge badge-points">{{ $row['total_points'] }} poin</span></td>
                                <td>{{ $row['total_exits'] }}x</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="muted">Belum ada data murid atau riwayat latihan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer>AKSALA &bull; by Kania</footer>

    <script>
        function toggleModeFields() {
            const mode = document.getElementById('gameModeSelect').value;
            document.getElementById('interactiveFields').style.display = mode === 'interactive_quiz' ? 'block' : 'none';
            document.getElementById('externalLinkFields').style.display = mode === 'external_link' ? 'block' : 'none';
        }
        function toggleTimerDuration() {
            const checked = document.getElementById('hasTimerCheck').checked;
            document.getElementById('durationWrap').style.display = checked ? 'block' : 'none';
        }
        function toggleQuestionType() {
            const qType = document.getElementById('qTypeSelect').value;
            document.getElementById('mcFields').style.display = qType === 'multiple_choice' ? 'block' : 'none';
            document.getElementById('essayFields').style.display = qType === 'essay' ? 'block' : 'none';
        }
        function toggleGear(id, event) {
            event.stopPropagation();
            document.querySelectorAll('.gear-menu.open').forEach(menu => {
                if (menu.id !== id) menu.classList.remove('open');
            });
            const el = document.getElementById(id);
            if (el) el.classList.toggle('open');
        }
        document.addEventListener('click', function () {
            document.querySelectorAll('.gear-menu.open').forEach(menu => menu.classList.remove('open'));
        });
    </script>
</body>
</html>