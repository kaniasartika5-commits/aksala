<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Center (Guru) - AKSALA</title>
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
        .nav-links a.active {
            color: #0284c7;
            font-weight: 800;
        }
        .container {
            max-width: 1140px;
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
        @media (max-width: 720px) {
            .row-2 { grid-template-columns: 1fr; }
        }
        .btn-primary, .btn-warn, .btn-danger, .btn-secondary {
            border: none;
            padding: 9px 14px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            font-size: 13px;
            display: inline-block;
            text-decoration: none;
        }
        .btn-primary { background: #0284c7; color: #ffffff; }
        .btn-secondary { background: #e2e8f0; color: #0f172a; }
        .btn-warn { background: #f59e0b; color: #0f172a; }
        .btn-danger { background: #dc2626; color: #ffffff; }

        /* Baris Pilihan Bab ke Pinggir + Tombol Garis Tiga */
        .chapter-nav-wrapper {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .burger-wrap {
            position: relative;
            flex: 0 0 auto;
        }
        .burger-btn {
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #0f172a;
            border-radius: 12px;
            padding: 9px 13px;
            font-size: 16px;
            font-weight: 800;
            line-height: 1;
            cursor: pointer;
        }
        .burger-btn:hover {
            background: #e0f2fe;
            border-color: #7dd3fc;
            color: #0369a1;
        }
        .burger-drawer {
            display: none;
            position: absolute;
            left: 0;
            top: 44px;
            min-width: 245px;
            max-width: 320px;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 16px;
            box-shadow: 0 14px 32px rgba(15, 23, 42, 0.14);
            padding: 10px;
            z-index: 40;
        }
        .burger-drawer.open { display: block; }
        .burger-drawer-title {
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            padding: 4px 10px 8px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 6px;
        }
        .burger-option {
            width: 100%;
            text-align: left;
            background: transparent;
            color: #0f172a;
            border: none;
            border-radius: 10px;
            padding: 9px 11px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            display: block;
            margin-bottom: 2px;
        }
        .burger-option:hover { background: #f1f5f9; }
        .burger-option.active {
            background: #e0f2fe;
            color: #0369a1;
        }

        .chapter-strip {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            gap: 8px;
            padding-bottom: 4px;
            scrollbar-width: thin;
        }
        .chapter-pill {
            flex: 0 0 auto;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #0f172a;
            padding: 9px 15px;
            border-radius: 999px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }
        .chapter-pill.active {
            background: #0284c7;
            color: #ffffff;
            border-color: #0284c7;
        }

        .chapter-panel { display: none; }
        .chapter-panel.active { display: block; }

        .material-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 15px;
            margin-bottom: 12px;
        }
        .action-row {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
            margin-top: 10px;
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
        .comment-box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #0284c7;
            padding: 10px 12px;
            border-radius: 10px;
            margin-top: 10px;
        }
        details.edit-panel {
            margin-top: 10px;
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 12px;
            padding: 12px 14px;
        }
        details.edit-panel summary {
            cursor: pointer;
            font-weight: 700;
            color: #0369a1;
            font-size: 13.5px;
        }
        .muted { color: #64748b; font-size: 13px; }
        footer { text-align: center; padding: 20px; color: #64748b; font-size: 13px; }
    </style>
</head>
<body>
    @php
        $orderedChapters = collect($chapters ?? [])->values();
        $activeChapterId = (int) request('chapter_id', $orderedChapters->first()?->id ?? 0);
        if ($orderedChapters->isNotEmpty() && !$orderedChapters->contains('id', $activeChapterId)) {
            $activeChapterId = (int) $orderedChapters->first()->id;
        }
    @endphp

    <header>
        <div class="nav-links">
            <a href="{{ route('dashboard') }}">&#8592; Dashboard Awal</a>
            <a href="{{ route('guru.academic') }}">Academic Management</a>
            <a href="{{ route('guru.learning') }}" class="active">Learning Center</a>
            <a href="{{ route('guru.voice') }}">Student Voice</a>
            <a href="{{ route('guru.progress') }}">Progress Tracking</a>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="chapter-pill" style="margin:0;">Keluar</button>
        </form>
    </header>

    <div class="container">
        @if (session('status'))
            <div class="status-msg">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="status-msg" style="background:#fee2e2; border-color:#fca5a5; color:#991b1b;">
                <ul style="margin:0; padding-left:18px;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(auth()->user()->role === 'guru')
            <div class="box">
                <h2>Tambah Bab &amp; Subbab Materi Bacaan</h2>
                <form method="POST" action="{{ route('guru.materials.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row-2">
                        <div>
                            <label>Kelas</label>
                            <select name="school_class_id" required>
                                @foreach($classes as $cls)
                                    <option value="{{ $cls->id }}" {{ (string)$selectedClassId === (string)$cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label>Nama Bab (Contoh: Bab 3 Fungsi Linear)</label>
                            <input type="text" name="chapter_title" placeholder="Bab 3: Fungsi Linear" required>
                        </div>
                    </div>

                    <div class="row-2">
                        <div>
                            <label>Judul Subbab</label>
                            <input type="text" name="subchapter_title" placeholder="Contoh: 3.2 Menentukan Gradien Garis" required>
                        </div>
                        <div>
                            <label>Link Video / Foto / Referensi (Opsional)</label>
                            <input type="url" name="media_link" placeholder="https://...">
                        </div>
                    </div>

                    <label>Isi Bacaan / Penjelasan Materi</label>
                    <textarea name="content" rows="4" placeholder="Tuliskan penjelasan bacaan untuk murid..."></textarea>

                    <label>Unggah Foto / Video / PDF Materi (Opsional)</label>
                    <input type="file" name="attachment_file" accept=".pdf,.jpg,.jpeg,.png,.mp4,.mov,.avi,.webm">

                    <button type="submit" class="btn-primary">Simpan Materi ke Learning Center</button>
                </form>
            </div>
        @endif

        {{-- Baris Pilihan Bab ke Pinggir + Tombol Garis Tiga (☰) --}}
        <div class="box">
            <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:10px;">
                <h2 style="margin:0;">Daftar Bab</h2>
                <form method="GET" action="{{ route('guru.learning') }}" style="display:flex; gap:8px; align-items:center; margin:0;">
                    <label for="class_filter" style="margin:0;">Kelas:</label>
                    <select id="class_filter" name="class_id" style="width:auto; min-width:190px; margin:0;" onchange="this.form.submit()">
                        @forelse($classes as $cls)
                            <option value="{{ $cls->id }}" {{ (string)$selectedClassId === (string)$cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                        @empty
                            <option value="">Belum ada kelas</option>
                        @endforelse
                    </select>
                </form>
            </div>

            @if($orderedChapters->isEmpty())
                <p class="muted" style="margin:0;">Belum ada materi di Learning Center.</p>
            @else
                <div class="chapter-nav-wrapper">
                    <div class="burger-wrap">
                        <button type="button" class="burger-btn" onclick="toggleBurgerMenu(event)" title="Daftar Pilihan Bab" aria-label="Buka menu pilihan bab">
                            &#9776;
                        </button>
                        <div id="burgerChapterMenu" class="burger-drawer">
                            <div class="burger-drawer-title">Pilih Bab</div>
                            @foreach($orderedChapters as $ch)
                                <button
                                    type="button"
                                    class="burger-option {{ (int)$ch->id === $activeChapterId ? 'active' : '' }}"
                                    data-burger-chapter="{{ $ch->id }}"
                                    onclick="pickChapter({{ $ch->id }})"
                                >
                                    {{ $ch->title }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="chapter-strip" role="tablist" aria-label="Pilihan Bab">
                        @foreach($orderedChapters as $ch)
                            <button
                                type="button"
                                class="chapter-pill {{ (int)$ch->id === $activeChapterId ? 'active' : '' }}"
                                data-pill-chapter="{{ $ch->id }}"
                                onclick="pickChapter({{ $ch->id }})"
                            >
                                {{ $ch->title }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Isi Bab yang Dipilih + Tombol Hapus Bab, Subbab, & File/Video --}}
        @foreach($orderedChapters as $ch)
            <div id="chapter-view-{{ $ch->id }}" class="box chapter-panel {{ (int)$ch->id === $activeChapterId ? 'active' : '' }}">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:14px;">
                    <h3 style="margin:0;">
                        {{ $ch->title }}
                        <span class="muted" style="font-weight:500;">({{ $ch->schoolClass->name ?? 'Umum' }})</span>
                    </h3>

                    @if(auth()->user()->role === 'guru')
                        <form method="POST" action="{{ route('guru.chapters.destroy', $ch) }}" style="margin:0;"
                              onsubmit="return confirm('Hapus bab {{ addslashes($ch->title) }} beserta seluruh subbab dan isinya?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger">Hapus Bab</button>
                        </form>
                    @endif
                </div>

                @forelse($ch->materials as $mat)
                    <div class="material-card">
                        <strong>{{ $mat->subchapter_title }}</strong>
                        @if($mat->content)
                            <p style="margin:6px 0; color:#334155; white-space:pre-line;">{{ $mat->content }}</p>
                        @endif
                        @if($mat->attachment_file)
                            <p style="margin:6px 0;">
                                <a href="{{ asset('storage/' . $mat->attachment_file) }}" target="_blank" style="color:#0284c7; font-weight:700;">
                                    Buka Lampiran File/Video ({{ basename($mat->attachment_file) }})
                                </a>
                            </p>
                        @endif
                        @if($mat->media_link)
                            <p style="margin:6px 0;">
                                <a href="{{ $mat->media_link }}" target="_blank" rel="noopener" style="color:#0284c7; font-weight:700;">
                                    Buka Tautan Video/Media
                                </a>
                            </p>
                        @endif

                        @if(auth()->user()->role === 'guru')
                            <div class="action-row">
                                @if($mat->attachment_file)
                                    <form method="POST" action="{{ route('guru.materials.file.destroy', $mat) }}" style="margin:0;"
                                          onsubmit="return confirm('Hapus file/video lampiran pada subbab {{ addslashes($mat->subchapter_title) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-warn">Hapus File/Video</button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('guru.materials.destroy', $mat) }}" style="margin:0;"
                                      onsubmit="return confirm('Hapus subbab {{ addslashes($mat->subchapter_title) }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Hapus Subbab</button>
                                </form>
                            </div>

                            <details class="edit-panel">
                                <summary>Edit Subbab / Ganti File atau Video</summary>
                                <form method="POST" action="{{ route('guru.materials.update', $mat) }}" enctype="multipart/form-data" style="margin-top:10px;">
                                    @csrf
                                    @method('PUT')

                                    <div class="row-2">
                                        <div>
                                            <label>Nama Bab</label>
                                            <input type="text" name="chapter_title" value="{{ $ch->title }}" required>
                                        </div>
                                        <div>
                                            <label>Judul Subbab</label>
                                            <input type="text" name="subchapter_title" value="{{ $mat->subchapter_title }}" required>
                                        </div>
                                    </div>

                                    <div class="row-2">
                                        <div>
                                            <label>Ganti File / Foto / Video Baru (PDF, JPG, PNG, MP4, MOV, AVI, WEBM)</label>
                                            <input type="file" name="attachment_file" accept=".pdf,.jpg,.jpeg,.png,.mp4,.mov,.avi,.webm">
                                        </div>
                                        <div>
                                            <label>Link Video / Foto / Referensi (Opsional)</label>
                                            <input type="url" name="media_link" value="{{ $mat->media_link }}" placeholder="https://...">
                                        </div>
                                    </div>

                                    <label>Isi Bacaan / Penjelasan Materi</label>
                                    <textarea name="content" rows="3" placeholder="Tuliskan penjelasan bacaan untuk murid...">{{ $mat->content }}</textarea>

                                    <button type="submit" class="btn-primary">Simpan Perubahan Subbab</button>
                                </form>
                            </details>
                        @endif

                        @foreach($mat->comments as $cmt)
                            <div class="comment-box">
                                <strong>{{ $cmt->user->name }}</strong> ({{ $cmt->user->nis }}): {{ $cmt->message }}
                                @if($cmt->teacher_reply)
                                    <p style="margin:6px 0 0; color:#0369a1;"><em>Balasan Guru:</em> {{ $cmt->teacher_reply }}</p>
                                @endif
                                @if(auth()->user()->role === 'guru')
                                    <form method="POST" action="{{ route('guru.material-comments.reply', $cmt) }}" style="margin-top:8px; display:flex; gap:8px;">
                                        @csrf
                                        <input type="text" name="teacher_reply" value="{{ $cmt->teacher_reply }}" placeholder="Balas privat ke {{ $cmt->user->name }}..." style="margin:0;" required>
                                        <button type="submit" class="btn-primary">Balas</button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @empty
                    <p class="muted" style="margin:0;">Belum ada subbab pada bab ini.</p>
                @endforelse
            </div>
        @endforeach
    </div>

    <footer>AKSALA &bull; by Kania</footer>

    <script>
        function pickChapter(chapterId) {
            document.querySelectorAll('[data-pill-chapter]').forEach(btn => {
                btn.classList.toggle('active', Number(btn.dataset.pillChapter) === Number(chapterId));
            });
            document.querySelectorAll('[data-burger-chapter]').forEach(btn => {
                btn.classList.toggle('active', Number(btn.dataset.burgerChapter) === Number(chapterId));
            });
            document.querySelectorAll('.chapter-panel').forEach(panel => {
                panel.classList.toggle('active', panel.id === 'chapter-view-' + chapterId);
            });
            const drawer = document.getElementById('burgerChapterMenu');
            if (drawer) drawer.classList.remove('open');
        }

        function toggleBurgerMenu(event) {
            event.stopPropagation();
            const drawer = document.getElementById('burgerChapterMenu');
            if (drawer) drawer.classList.toggle('open');
        }

        document.addEventListener('click', function () {
            const drawer = document.getElementById('burgerChapterMenu');
            if (drawer) drawer.classList.remove('open');
        });
    </script>
</body>
</html>