<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Voice (Guru) - AKSALA</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #0f172a;
            background: linear-gradient(160deg, #f0f9ff 0%, #f8fafc 60%, #ecfdf5 100%);
            min-height: 100vh;
        }
        header {
            background: rgba(255, 255, 255, 0.95);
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
        .nav-links a.active {
            color: #0284c7;
            font-weight: 800;
        }
        .container {
            max-width: 1180px;
            margin: 22px auto;
            padding: 0 18px;
        }
        .box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 18px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
        }
        .box-collapsed {
            padding-bottom: 16px;
        }
        h2, h3 {
            margin: 0 0 12px;
            color: #0369a1;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 5px;
        }
        input, select, textarea {
            width: 100%;
            padding: 9px 11px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #0f172a;
            margin-bottom: 12px;
        }
        .row-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
        .row-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }
        @media (max-width: 820px) {
            .row-2, .row-3 { grid-template-columns: 1fr; }
        }

        /* Pilihan Kanan - Kiri: Forum Kelas vs Forum Privat */
        .choice-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 680px) {
            .choice-grid { grid-template-columns: 1fr; }
        }
        .choice-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 16px 18px;
            border-radius: 16px;
            border: 2px solid #e2e8f0;
            background: #f8fafc;
            color: #0f172a;
            text-decoration: none;
            transition: all 0.15s ease;
        }
        .choice-card:hover {
            border-color: #7dd3fc;
            background: #f0f9ff;
        }
        .choice-card.active {
            border-color: #0284c7;
            background: #e0f2fe;
        }
        .choice-title {
            font-size: 16px;
            font-weight: 800;
            color: #0369a1;
            margin: 0 0 4px;
        }

        .btn-primary, .btn-secondary, .btn-warning, .btn-danger, .btn-vc {
            border: none;
            padding: 9px 14px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }
        .btn-primary { background: #0284c7; color: #ffffff; }
        .btn-secondary { background: #e2e8f0; color: #0f172a; }
        .btn-warning { background: #f59e0b; color: #0f172a; }
        .btn-danger { background: #dc2626; color: #ffffff; }
        .btn-vc { background: #059669; color: #ffffff; }

        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }
        .badge-open { background: #dcfce7; color: #166534; }
        .badge-closed { background: #fee2e2; color: #991b1b; }

        .forum-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 12px;
            flex-wrap: wrap;
        }
        .header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .kebab-wrap {
            position: relative;
            display: inline-block;
        }
        .kebab-btn {
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #0f172a;
            border-radius: 10px;
            padding: 7px 12px;
            font-size: 16px;
            font-weight: 800;
            line-height: 1;
            cursor: pointer;
        }
        .kebab-btn:hover {
            background: #e0f2fe;
            color: #0369a1;
        }
        .kebab-menu {
            display: none;
            position: absolute;
            right: 0;
            top: 40px;
            min-width: 255px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.15);
            padding: 8px;
            z-index: 45;
        }
        .kebab-menu.open { display: block; }
        .kebab-section-label {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            color: #64748b;
            padding: 6px 10px 4px;
        }
        .kebab-link {
            display: block;
            padding: 8px 10px;
            border-radius: 9px;
            text-decoration: none;
            color: #0f172a;
            font-size: 13px;
            font-weight: 600;
        }
        .kebab-link:hover { background: #f1f5f9; }
        .kebab-link.active { background: #e0f2fe; color: #0369a1; font-weight: 700; }

        .private-layout {
            display: grid;
            grid-template-columns: 300px minmax(0, 1fr);
            gap: 16px;
            align-items: start;
        }
        @media (max-width: 860px) {
            .private-layout { grid-template-columns: 1fr; }
        }
        .student-list-vertical {
            display: flex;
            flex-direction: column;
            gap: 8px;
            max-height: 540px;
            overflow-y: auto;
            padding-right: 4px;
        }
        .student-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #0f172a;
            text-decoration: none;
            transition: background 0.15s, border-color 0.15s;
        }
        .student-row:hover {
            background: #f0f9ff;
            border-color: #7dd3fc;
        }
        .student-row.active {
            background: #e0f2fe;
            border-color: #0284c7;
            font-weight: 700;
        }
        .unread-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #fee2e2;
            color: #b91c1c;
            border-radius: 999px;
            padding: 3px 8px;
            font-size: 12px;
            font-weight: 800;
            flex-shrink: 0;
        }
        .red-dot {
            width: 9px;
            height: 9px;
            border-radius: 999px;
            background: #ef4444;
            display: inline-block;
        }

        .chat-thread {
            margin-top: 10px;
            margin-bottom: 16px;
        }
        .msg-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px;
            margin-bottom: 12px;
        }
        .msg-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 6px;
        }
        .voice-recorder {
            background: #f0f9ff;
            border: 1px dashed #7dd3fc;
            border-radius: 12px;
            padding: 10px 12px;
            margin-bottom: 12px;
        }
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
            <a href="{{ route('guru.voice') }}" class="active">Student Voice</a>
            <a href="{{ route('guru.progress') }}">Progress Tracking</a>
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
            <form method="GET" action="{{ route('guru.voice') }}" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap; margin:0;">
                <input type="hidden" name="tab" value="{{ $tab }}">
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

        {{-- Pilihan Kanan - Kiri: Forum Kelas vs Forum Privat --}}
        <div class="box">
            <div class="choice-grid">
                <a
                    href="{{ route('guru.voice', ['class_id' => $selectedClassId, 'session_id' => $activeSession?->id, 'tab' => 'class']) }}"
                    class="choice-card {{ $tab === 'class' ? 'active' : '' }}"
                >
                    <div>
                        <div class="choice-title">Forum Kelas</div>
                        <div class="muted">Diskusi bersama seluruh siswa di kelas</div>
                    </div>
                    <span class="badge {{ ($activeSession && $activeSession->isCurrentlyActive()) ? 'badge-open' : 'badge-closed' }}">
                        {{ ($activeSession && $activeSession->isCurrentlyActive()) ? 'Aktif' : 'Standby' }}
                    </span>
                </a>

                <a
                    href="{{ route('guru.voice', ['class_id' => $selectedClassId, 'session_id' => $activeSession?->id, 'tab' => 'private']) }}"
                    class="choice-card {{ $tab === 'private' ? 'active' : '' }}"
                >
                    <div>
                        <div class="choice-title">Forum Privat</div>
                        <div class="muted">Aspirasi &amp; obrolan privat per siswa</div>
                    </div>
                    @if ($totalUnreadPrivate > 0)
                        <span class="unread-pill">
                            <span class="red-dot"></span>
                            {{ $totalUnreadPrivate }} baru
                        </span>
                    @endif
                </a>
            </div>
        </div>

        @if ($tab === 'class')
            <div class="box">
                <h2>Mulai / Jadwalkan Forum Diskusi Kelas (Khusus Guru)</h2>
                <form method="POST" action="{{ route('guru.voice.sessions.store') }}">
                    @csrf
                    <div class="row-2">
                        <div>
                            <label>Kelas</label>
                            <select name="school_class_id" required>
                                @foreach ($classes as $cls)
                                    <option value="{{ $cls->id }}" {{ (string)$selectedClassId === (string)$cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label>Topik / Judul Forum</label>
                            <input type="text" name="title" placeholder="Contoh: Diskusi SPLDV Pertemuan 4" required>
                        </div>
                    </div>

                    <div class="row-3">
                        <div>
                            <label>Mulai (Hari, Tanggal &amp; Jam)</label>
                            <input type="datetime-local" name="starts_at" value="{{ now()->format('Y-m-d\TH:i') }}" required>
                        </div>
                        <div>
                            <label>Selesai (Hari, Tanggal &amp; Jam)</label>
                            <input type="datetime-local" name="ends_at" value="{{ now()->addHours(2)->format('Y-m-d\TH:i') }}" required>
                        </div>
                        <div>
                            <label>Link Video Call / Zoom / Meet (Opsional)</label>
                            <input type="url" name="vc_link" placeholder="https://zoom.us/j/... atau https://meet.google.com/...">
                        </div>
                    </div>

                    <label>Pengantar / Pertanyaan Pembuka Forum</label>
                    <textarea name="description" rows="2" placeholder="Tuliskan arahan diskusi untuk kelas..."></textarea>

                    <button type="submit" class="btn-primary">Buka Forum Kelas</button>
                </form>
            </div>

            @php
                $isForumActive = $activeSession ? $activeSession->isCurrentlyActive() : false;
            @endphp

            <div class="box {{ ($activeSession && !$isForumActive) ? 'box-collapsed' : '' }}">
                <div class="forum-top">
                    <div>
                        <h2 style="margin:0 0 6px;">Forum Diskusi Kelas</h2>
                        @if ($activeSession)
                            <div class="header-actions">
                                <strong>{{ $activeSession->title }}</strong>
                                <span class="badge {{ $isForumActive ? 'badge-open' : 'badge-closed' }}">
                                    {{ $isForumActive ? 'Sedang Berlangsung' : 'Sudah Selesai' }}
                                </span>
                                <span class="muted">
                                    {{ $activeSession->starts_at->translatedFormat('d M Y H:i') }} &ndash; {{ $activeSession->ends_at->translatedFormat('d M Y H:i') }}
                                </span>
                            </div>
                        @else
                            <p class="muted" style="margin:0;">Belum ada sesi forum diskusi pada kelas ini.</p>
                        @endif
                    </div>

                    <div class="header-actions">
                        @if ($activeSession && $isForumActive && $activeSession->vc_link)
                            <a href="{{ $activeSession->vc_link }}" target="_blank" rel="noopener" class="btn-vc">
                                Gabung Video Call (VC)
                            </a>
                        @endif

                        @if ($activeSession)
                            @if ($activeSession->is_open && $isForumActive)
                                <form method="POST" action="{{ route('guru.voice.sessions.close', $activeSession) }}" style="margin:0;"
                                      onsubmit="return confirm('Akhiri forum diskusi ini sekarang?');">
                                    @csrf
                                    <button type="submit" class="btn-warning">Akhiri Forum</button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('guru.voice.sessions.reopen', $activeSession) }}" style="margin:0;">
                                    @csrf
                                    <button type="submit" class="btn-primary">Buka Kembali</button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('guru.voice.sessions.destroy', $activeSession) }}" style="margin:0;"
                                  onsubmit="return confirm('Hapus permanen sesi forum {{ addslashes($activeSession->title) }} beserta seluruh isinya?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Hapus Forum</button>
                            </form>
                        @endif

                        <div class="kebab-wrap">
                            <button type="button" class="kebab-btn" onclick="toggleMenu('archiveMenuGuru', event)" title="Arsip Forum Sebelumnya">&#8942;</button>
                            <div id="archiveMenuGuru" class="kebab-menu">
                                <div class="kebab-section-label">Arsip Forum Sebelumnya</div>
                                @forelse ($sessions as $ses)
                                    <a
                                        href="{{ route('guru.voice', ['class_id' => $selectedClassId, 'session_id' => $ses->id, 'tab' => 'class']) }}"
                                        class="kebab-link {{ $activeSession && (int)$activeSession->id === (int)$ses->id ? 'active' : '' }}"
                                    >
                                        <div>{{ $ses->title }}</div>
                                        <span class="muted">{{ $ses->starts_at->format('d M Y') }} &bull; {{ $ses->isCurrentlyActive() ? 'Berlangsung' : 'Selesai' }}</span>
                                    </a>
                                @empty
                                    <div class="muted" style="padding:8px 10px;">Belum ada arsip forum.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                @if ($activeSession && $isForumActive)
                    @if ($activeSession->description)
                        <p style="margin:10px 0 0; color:#334155;">{{ $activeSession->description }}</p>
                    @endif

                    <details style="margin-top:12px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:10px 14px;">
                        <summary style="cursor:pointer; font-weight:700; color:#0369a1; font-size:13px;">Ubah Jadwal Tanggal/Jam atau Link VC Forum Ini</summary>
                        <form method="POST" action="{{ route('guru.voice.sessions.update', $activeSession) }}" style="margin-top:10px;">
                            @csrf
                            @method('PUT')
                            <div class="row-2">
                                <div>
                                    <label>Judul Forum</label>
                                    <input type="text" name="title" value="{{ $activeSession->title }}" required>
                                </div>
                                <div>
                                    <label>Link Video Call / Zoom / Meet</label>
                                    <input type="url" name="vc_link" value="{{ $activeSession->vc_link }}" placeholder="https://...">
                                </div>
                            </div>
                            <div class="row-2">
                                <div>
                                    <label>Mulai</label>
                                    <input type="datetime-local" name="starts_at" value="{{ $activeSession->starts_at->format('Y-m-d\TH:i') }}" required>
                                </div>
                                <div>
                                    <label>Selesai</label>
                                    <input type="datetime-local" name="ends_at" value="{{ $activeSession->ends_at->format('Y-m-d\TH:i') }}" required>
                                </div>
                            </div>
                            <label>Pengantar Forum</label>
                            <textarea name="description" rows="2">{{ $activeSession->description }}</textarea>
                            <button type="submit" class="btn-primary">Simpan Pengaturan Forum</button>
                        </form>
                    </details>

                    <div class="chat-thread">
                        @forelse ($activeSession->messages as $msg)
                            <div class="msg-card">
                                <div class="msg-meta">
                                    <div>
                                        <strong>{{ $msg->user->name ?? 'Pengguna' }}</strong>
                                        <span class="muted">({{ strtoupper($msg->user->role ?? 'user') }})</span>
                                        @if ($msg->edited_at)
                                            <span class="muted">&bull; diedit</span>
                                        @endif
                                    </div>
                                    <span class="muted">{{ $msg->created_at->translatedFormat('d M Y H:i') }}</span>
                                </div>

                                @if ($msg->body)
                                    <p style="margin:6px 0; white-space:pre-line;">{{ $msg->body }}</p>
                                @endif

                                @if ($msg->voice_file)
                                    <div style="margin:8px 0;">
                                        <span class="muted" style="display:block; margin-bottom:4px;">Voice Over:</span>
                                        <audio controls src="{{ asset('storage/' . $msg->voice_file) }}" style="max-width:100%;"></audio>
                                    </div>
                                @endif

                                @if ($msg->attachment_file)
                                    <p style="margin:6px 0;">
                                        <a href="{{ asset('storage/' . $msg->attachment_file) }}" target="_blank" style="color:#0284c7; font-weight:700;">
                                            Buka Lampiran ({{ basename($msg->attachment_file) }})
                                        </a>
                                    </p>
                                @endif

                                @if ($msg->media_link)
                                    <p style="margin:6px 0;">
                                        <a href="{{ $msg->media_link }}" target="_blank" rel="noopener" style="color:#0284c7; font-weight:700;">
                                            {{ $msg->media_link }}
                                        </a>
                                    </p>
                                @endif
                            </div>
                        @empty
                            <p class="muted" style="margin:0;">Belum ada pesan di sesi forum ini.</p>
                        @endforelse
                    </div>

                    <form method="POST" action="{{ route('guru.voice.messages.store', $activeSession) }}" enctype="multipart/form-data">
                        @csrf
                        <label>Kirim Pesan / Tanggapan ke Forum Kelas</label>
                        <textarea name="body" rows="3" placeholder="Tulis pesan, penjelasan, atau tanggapan di forum..."></textarea>

                        <div class="voice-recorder">
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:8px;">
                                <strong style="color:#0369a1; font-size:13px;">Voice Over (Rekam Suara atau Unggah Audio)</strong>
                                <div style="display:flex; gap:6px; align-items:center;">
                                    <button type="button" class="btn-secondary" data-rec-start="guruForumRec">Mulai Rekam</button>
                                    <button type="button" class="btn-warning" data-rec-stop="guruForumRec" disabled>Stop</button>
                                    <span class="muted" data-rec-status="guruForumRec">Siap merekam</span>
                                </div>
                            </div>
                            <audio data-rec-preview="guruForumRec" controls style="display:none; width:100%; margin-bottom:8px;"></audio>
                            <input type="file" name="voice_file" data-rec-input="guruForumRec" accept="audio/*,.webm,.mp3,.wav,.ogg,.m4a,.aac">
                        </div>

                        <div class="row-2">
                            <div>
                                <label>Unggah Foto / Video / Dokumen PDF (Opsional)</label>
                                <input type="file" name="attachment_file" accept=".pdf,.jpg,.jpeg,.png,.webp,.mp4,.mov,.avi,.webm">
                            </div>
                            <div>
                                <label>Link Referensi / Media (Opsional)</label>
                                <input type="url" name="media_link" placeholder="https://...">
                            </div>
                        </div>

                        <button type="submit" class="btn-primary">Kirim ke Forum Kelas</button>
                    </form>
                @endif
            </div>
        @else
            {{-- Forum Privat: Daftar nama ke bawah + hanya tampil pesan setelah nama murid diklik --}}
            <div class="box">
                <h2>Forum Privat Siswa</h2>
                <p class="muted" style="margin-top:-6px; margin-bottom:14px;">
                    Klik nama siswa pada daftar untuk membuka pesannya. Tanda merah menandakan ada pesan baru yang belum dibaca.
                </p>

                <div class="private-layout">
                    <div>
                        <div class="student-list-vertical">
                            @forelse ($students as $st)
                                @php
                                    $unreadCount = (int) ($unreadByStudent[$st->id] ?? 0);
                                    $isSelectedStudent = $selectedStudent && (int)$selectedStudent->id === (int)$st->id;
                                @endphp
                                <a
                                    href="{{ route('guru.voice', ['class_id' => $selectedClassId, 'student_id' => $st->id, 'session_id' => $activeSession?->id, 'tab' => 'private']) }}"
                                    class="student-row {{ $isSelectedStudent ? 'active' : '' }}"
                                >
                                    <div>
                                        <div>{{ $st->name }}</div>
                                        @if (!empty($st->nis))
                                            <div class="muted">{{ $st->nis }}</div>
                                        @endif
                                    </div>
                                    @if ($unreadCount > 0)
                                        <span class="unread-pill">
                                            <span class="red-dot"></span>
                                            {{ $unreadCount }}
                                        </span>
                                    @endif
                                </a>
                            @empty
                                <p class="muted" style="margin:0;">Belum ada data siswa pada kelas ini.</p>
                            @endforelse
                        </div>
                    </div>

                    <div>
                        @if ($selectedStudent)
                            <div style="border-bottom:1px solid #e2e8f0; padding-bottom:10px; margin-bottom:12px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                                <div>
                                    <h3 style="margin:0;">{{ $selectedStudent->name }}</h3>
                                    <span class="muted">{{ !empty($selectedStudent->nis) ? 'NIS: ' . $selectedStudent->nis : 'Aspirasi Privat' }}</span>
                                </div>
                                <a href="{{ route('guru.voice', ['class_id' => $selectedClassId, 'session_id' => $activeSession?->id, 'tab' => 'private']) }}" class="btn-secondary">
                                    Tutup Pesan
                                </a>
                            </div>

                            <div class="chat-thread">
                                @forelse ($selectedPrivateVoices as $pv)
                                    <div class="msg-card">
                                        <div class="msg-meta">
                                            <div>
                                                <strong>{{ $selectedStudent->name }}</strong>
                                                @if ($pv->edited_at)
                                                    <span class="muted">&bull; diedit</span>
                                                @endif
                                            </div>
                                            <span class="muted">{{ $pv->created_at->translatedFormat('d M Y H:i') }}</span>
                                        </div>

                                        @if ($pv->body)
                                            <p style="margin:6px 0; white-space:pre-line;">{{ $pv->body }}</p>
                                        @endif

                                        @if ($pv->voice_file)
                                            <div style="margin:8px 0;">
                                                <span class="muted" style="display:block; margin-bottom:4px;">Voice Over Murid:</span>
                                                <audio controls src="{{ asset('storage/' . $pv->voice_file) }}" style="max-width:100%;"></audio>
                                            </div>
                                        @endif

                                        @if ($pv->attachment_file)
                                            <p style="margin:6px 0;">
                                                <a href="{{ asset('storage/' . $pv->attachment_file) }}" target="_blank" style="color:#0284c7; font-weight:700;">
                                                    Buka Lampiran ({{ basename($pv->attachment_file) }})
                                                </a>
                                            </p>
                                        @endif

                                        @if ($pv->media_link)
                                            <p style="margin:6px 0;">
                                                <a href="{{ $pv->media_link }}" target="_blank" rel="noopener" style="color:#0284c7; font-weight:700;">
                                                    {{ $pv->media_link }}
                                                </a>
                                            </p>
                                        @endif

                                        @if ($pv->teacher_reply || $pv->reply_voice_file || $pv->reply_attachment_file)
                                            <div style="background:#f0f9ff; border-left:4px solid #0284c7; border-radius:10px; padding:10px 12px; margin-top:10px;">
                                                <strong style="color:#0369a1;">Balasan Guru:</strong>
                                                @if ($pv->teacher_reply)
                                                    <p style="margin:4px 0 0; white-space:pre-line;">{{ $pv->teacher_reply }}</p>
                                                @endif
                                                @if ($pv->reply_voice_file)
                                                    <div style="margin-top:6px;">
                                                        <audio controls src="{{ asset('storage/' . $pv->reply_voice_file) }}" style="max-width:100%;"></audio>
                                                    </div>
                                                @endif
                                                @if ($pv->reply_attachment_file)
                                                    <p style="margin:6px 0 0;">
                                                        <a href="{{ asset('storage/' . $pv->reply_attachment_file) }}" target="_blank" style="color:#0284c7; font-weight:700;">
                                                            Lampiran Balasan ({{ basename($pv->reply_attachment_file) }})
                                                        </a>
                                                    </p>
                                                @endif
                                            </div>
                                        @endif

                                        <form method="POST" action="{{ route('guru.voice.private.reply', $pv) }}" enctype="multipart/form-data" style="margin-top:10px; background:#ffffff; border:1px solid #e2e8f0; border-radius:12px; padding:10px 12px;">
                                            @csrf
                                            <label>Balas Privat ke {{ $selectedStudent->name }}</label>
                                            <textarea name="teacher_reply" rows="2" placeholder="Tuliskan balasan privat...">{{ $pv->teacher_reply }}</textarea>
                                            <div class="row-2">
                                                <div>
                                                    <label>Voice Over Balasan (Opsional)</label>
                                                    <input type="file" name="reply_voice_file" accept="audio/*,.webm,.mp3,.wav,.ogg,.m4a,.aac">
                                                </div>
                                                <div>
                                                    <label>File / Foto / Video Balasan (Opsional)</label>
                                                    <input type="file" name="reply_attachment_file" accept=".pdf,.jpg,.jpeg,.png,.webp,.mp4,.mov,.avi,.webm">
                                                </div>
                                            </div>
                                            <button type="submit" class="btn-primary">Kirim Balasan Privat</button>
                                        </form>
                                    </div>
                                @empty
                                    <p class="muted" style="margin:0;">Belum ada pesan dari {{ $selectedStudent->name }}.</p>
                                @endforelse
                            </div>
                        @else
                            <div style="background:#f8fafc; border:1px dashed #cbd5e1; border-radius:14px; padding:24px; text-align:center;">
                                <p class="muted" style="margin:0;">Belum ada pesan yang dibuka. Klik nama siswa di sebelah kiri untuk membuka pesannya.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>

    <footer>AKSALA &bull; by Kania</footer>

    <script>
        function toggleMenu(id, event) {
            event.stopPropagation();
            document.querySelectorAll('.kebab-menu.open').forEach(menu => {
                if (menu.id !== id) menu.classList.remove('open');
            });
            const el = document.getElementById(id);
            if (el) el.classList.toggle('open');
        }

        document.addEventListener('click', function () {
            document.querySelectorAll('.kebab-menu.open').forEach(menu => menu.classList.remove('open'));
        });

        const recorders = {};
        document.querySelectorAll('[data-rec-start]').forEach(startBtn => {
            const key = startBtn.dataset.recStart;
            const stopBtn = document.querySelector('[data-rec-stop="' + key + '"]');
            const statusEl = document.querySelector('[data-rec-status="' + key + '"]');
            const previewEl = document.querySelector('[data-rec-preview="' + key + '"]');
            const inputEl = document.querySelector('[data-rec-input="' + key + '"]');

            startBtn.addEventListener('click', async function () {
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    statusEl.textContent = 'Browser tidak mendukung rekam suara, silakan unggah file audio.';
                    return;
                }
                try {
                    const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                    const chunks = [];
                    const mr = new MediaRecorder(stream);
                    mr.ondataavailable = e => { if (e.data.size > 0) chunks.push(e.data); };
                    mr.onstop = () => {
                        const blob = new Blob(chunks, { type: 'audio/webm' });
                        const url = URL.createObjectURL(blob);
                        previewEl.src = url;
                        previewEl.style.display = 'block';
                        if (inputEl && window.DataTransfer) {
                            const dt = new DataTransfer();
                            const file = new File([blob], 'voice-over-' + Date.now() + '.webm', { type: 'audio/webm' });
                            dt.items.add(file);
                            inputEl.files = dt.files;
                        }
                        stream.getTracks().forEach(t => t.stop());
                        statusEl.textContent = 'Rekaman siap dikirim';
                    };
                    recorders[key] = mr;
                    mr.start();
                    startBtn.disabled = true;
                    if (stopBtn) stopBtn.disabled = false;
                    statusEl.textContent = 'Sedang merekam...';
                } catch (err) {
                    statusEl.textContent = 'Izin mikrofon ditolak / tidak tersedia.';
                }
            });

            if (stopBtn) {
                stopBtn.addEventListener('click', function () {
                    const mr = recorders[key];
                    if (mr && mr.state !== 'inactive') {
                        mr.stop();
                    }
                    startBtn.disabled = false;
                    stopBtn.disabled = true;
                });
            }
        });
    </script>
</body>
</html>