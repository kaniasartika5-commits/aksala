<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Progress Tracking (Guru) - AKSALA</title>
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
            background: rgba(255, 255, 255, 0.92);
            border-bottom: 1px solid #e2e8f0;
            padding: 14px 22px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .nav-links a { color: #334155; text-decoration: none; margin-right: 14px; font-size: 14px; font-weight: 600; }
        .nav-links a.active { color: #d97706; font-weight: 800; }
        .container { max-width: 1140px; margin: 22px auto; padding: 0 18px; }
        .box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 18px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
        }
        .subtabs { display: flex; flex-wrap: wrap; gap: 10px; }
        .tab-btn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            padding: 10px 18px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }
        .tab-btn.active { background: #d97706; color: #ffffff; border-color: #d97706; }
        .tab-pane { display: none; }
        .tab-pane.active { display: block; }
        h2 { margin: 0 0 14px; font-size: 19px; color: #b45309; }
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
        .row-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; }
        .row-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; }
        @media (max-width: 760px) { .row-2, .row-3 { grid-template-columns: 1fr; } }
        .btn-primary {
            background: #d97706;
            color: #fff;
            border: none;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
        }
        .btn-danger {
            background: #dc2626;
            color: #fff;
            border: none;
            padding: 8px 13px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            font-size: 12.5px;
        }
        .btn-primary:disabled { opacity: 0.55; cursor: not-allowed; }
        .class-manage-list {
            margin-top: 22px;
            border-top: 1px solid #e2e8f0;
            padding-top: 16px;
        }
        .class-manage-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #f8fafc;
            margin-bottom: 8px;
        }
        table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 8px 10px; text-align: left; vertical-align: top; }
        .status-msg {
            background: #dcfce7;
            border: 1px solid #86efac;
            color: #166534;
            padding: 11px 14px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-weight: 600;
        }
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
            <a href="{{ route('guru.progress') }}" class="active">Progress Tracking</a>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="tab-btn">Keluar</button>
        </form>
    </header>

    <div class="container">
        @if (session('status'))
            <div class="status-msg">{{ session('status') }}</div>
        @endif

        <div class="box">
            <form method="GET" action="{{ route('guru.progress') }}" style="max-width:360px; margin-bottom:14px;">
                <select name="class_id" onchange="this.form.submit()">
                    @forelse($classes as $cls)
                        <option value="{{ $cls->id }}" {{ (string)$selectedClassId === (string)$cls->id ? 'selected' : '' }}>{{ $cls->name }} ({{ $cls->students->count() }} murid)</option>
                    @empty
                        <option value="">Belum ada kelas dibuat</option>
                    @endforelse
                </select>
            </form>

            <div class="subtabs" role="tablist">
                <button type="button" class="tab-btn active" data-p="kelas" onclick="switchProgress('kelas')">Kelola Kelas</button>
                <button type="button" class="tab-btn" data-p="pemantauan" onclick="switchProgress('pemantauan')">Pemantauan Murid</button>
                <button type="button" class="tab-btn" data-p="jurnal" onclick="switchProgress('jurnal')">Jurnal Mengajar</button>
                <button type="button" class="tab-btn" data-p="keluhan" onclick="switchProgress('keluhan')">Rangkuman Keluhan</button>
                <button type="button" class="tab-btn" data-p="games" onclick="switchProgress('games')">Games</button>
            </div>
        </div>

        <div id="p-pane-kelas" class="box tab-pane active">
            @if($classes->isEmpty())
                <div style="background:#fef3c7; border:1px solid #fcd34d; color:#92400e; padding:12px 14px; border-radius:12px; margin-bottom:16px; font-weight:600;">
                    Kamu belum memiliki kelas. Buat kelas terlebih dahulu di sebelah kiri, lalu cari dan tambahkan nama murid di sebelah kanan.
                </div>
            @endif

            <div class="row-2">
                <div>
                    <h2>Tambah Kelas Baru</h2>
                    <form method="POST" action="{{ route('guru.classes.store') }}">
                        @csrf
                        <label>Tahun Ajaran</label>
                        <input type="text" name="academic_year" value="2026/2027" placeholder="Contoh: 2026/2027 atau 2027/2028">

                        <label>Nama Kelas</label>
                        <input type="text" name="name" placeholder="Contoh: 7A, 8A, atau 9A" required>

                        <label>Semester</label>
                        <select name="semester">
                            <option value="Semester 1">Semester 1</option>
                            <option value="Semester 2">Semester 2</option>
                        </select>

                        <button type="submit" class="btn-primary">Buat Kelas</button>
                    </form>
                </div>

                <div>
                    <h2>Cari &amp; Tambahkan Murid ke Kelas</h2>
                    <form method="POST" action="{{ route('guru.classes.assign') }}" id="assignStudentForm">
                        @csrf
                        <label for="studentSearchInput">Cari Nama atau NIS Murid</label>
                        <input type="text" id="studentSearchInput" placeholder="Ketik nama murid (contoh: Aisyah, Bagas, MRD01)..." autocomplete="off">

                        <label for="studentSelect">Pilih Hasil Pencarian Murid</label>
                        <select name="user_id" id="studentSelect" required>
                            @foreach($allStudents as $st)
                                @php $classList = $st->classes->pluck('name')->implode(', '); @endphp
                                <option value="{{ $st->id }}" data-search="{{ strtolower($st->name . ' ' . $st->nis . ' ' . $classList) }}">
                                    {{ $st->name }} ({{ $st->nis }}){{ $classList ? ' — Kelas: ' . $classList : '' }}
                                </option>
                            @endforeach
                        </select>

                        <label for="targetClassSelect">Pilih Kelas Tujuan</label>
                        <select name="school_class_id" id="targetClassSelect" {{ $classes->isEmpty() ? 'disabled' : 'required' }}>
                            @forelse($classes as $cls)
                                <option value="{{ $cls->id }}" {{ (string)$selectedClassId === (string)$cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                            @empty
                                <option value="">Buat kelas terlebih dahulu</option>
                            @endforelse
                        </select>

                        <button type="submit" class="btn-primary" {{ $classes->isEmpty() ? 'disabled' : '' }}>Tambahkan ke Kelas</button>
                    </form>
                </div>
            </div>

            @if($classes->isNotEmpty())
                <div class="class-manage-list">
                    <h2>Daftar Kelas Tersimpan</h2>
                    @foreach($classes as $cls)
                        <div class="class-manage-item">
                            <div>
                                <strong>{{ $cls->name }}</strong>
                                <span style="color:#64748b; font-size:12.5px;">&bull; {{ $cls->students->count() }} murid</span>
                            </div>
                            <form
                                method="POST"
                                action="{{ route('guru.classes.destroy', $cls) }}"
                                style="margin:0;"
                                onsubmit="return confirm('Hapus kelas \'{{ addslashes($cls->name) }}\'? Data bab, tugas, nilai, dan absensi di kelas ini akan ikut terhapus.');"
                            >
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Hapus Kelas</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div id="p-pane-pemantauan" class="box tab-pane">
            <h2>Pemantauan Rinci Aktivitas Murid</h2>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Murid</th>
                            <th>Login Terakhir &amp; Jumlah</th>
                            <th>Terakhir Buka Materi</th>
                            <th>Terakhir Kumpul Tugas</th>
                            <th>Progres Tugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $st)
                            @php
                                $done = $st->submissions->count();
                                $pct = $totalMeetings > 0 ? round(($done / $totalMeetings) * 100) : 0;
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $st->name }}</strong><br>
                                    <span style="color:#64748b; font-size:12px;">{{ $st->nis }}</span>
                                </td>
                                <td>
                                    {{ $st->last_seen_at ? $st->last_seen_at->format('d/m/Y H:i') : 'Belum login' }}<br>
                                    <span style="color:#64748b; font-size:12px;">Total: {{ $st->login_count }}x login</span>
                                </td>
                                <td>
                                    {{ $st->last_material_viewed_at ? $st->last_material_viewed_at->format('d/m/Y H:i') : 'Belum buka materi' }}<br>
                                    @if($st->last_viewed_material_title)
                                        <span style="color:#047857; font-size:12px;">{{ $st->last_viewed_material_title }}</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $st->last_submitted_at ? $st->last_submitted_at->format('d/m/Y H:i') : 'Belum mengumpulkan' }}
                                </td>
                                <td>
                                    <strong>{{ $done }}/{{ $totalMeetings }}</strong> ({{ $pct }}%)
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="color:#64748b;">Belum ada murid di kelas ini atau kelas belum dibuat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div id="p-pane-jurnal" class="box tab-pane">
            <h2>Jurnal Mengajar Harian Guru (Catatan Posisi Materi per Kelas)</h2>
            <form method="POST" action="{{ route('guru.journals.store') }}" style="margin-bottom:22px;">
                @csrf
                <div class="row-3">
                    <div>
                        <label>Kelas</label>
                        <select name="school_class_id" {{ $classes->isEmpty() ? 'disabled' : 'required' }}>
                            @forelse($classes as $cls)
                                <option value="{{ $cls->id }}" {{ (string)$selectedClassId === (string)$cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                            @empty
                                <option value="">Buat kelas terlebih dahulu</option>
                            @endforelse
                        </select>
                    </div>
                    <div>
                        <label>Tanggal Mengajar</label>
                        <input type="date" name="journal_date" value="{{ now()->toDateString() }}" required>
                    </div>
                    <div>
                        <label>Pertemuan Ke- (Opsional)</label>
                        <input type="number" name="meeting_number" min="1" max="100" placeholder="Contoh: 4">
                    </div>
                </div>

                <div class="row-2">
                    <div>
                        <label>Materi / Topik yang Dibahas</label>
                        <input type="text" name="material_topic" placeholder="Contoh: Bab 3 Fungsi Linear - Menentukan Gradien" required>
                    </div>
                    <div>
                        <label>Nama File / Bahan Ajar yang Dipakai</label>
                        <input type="text" name="file_reference" placeholder="Contoh: PPT_Gradien_Kelas8.pdf atau LKPD_3.docx">
                    </div>
                </div>

                <label>Sampai Mana / Capaian Hari Ini (Untuk Acuan Kelas Berikutnya)</label>
                <input type="text" name="progress_status" placeholder="Contoh: Selesai contoh soal nomor 1–3, latihan soal nomor 4–6 untuk pertemuan berikutnya">

                <label>Catatan Tambahan Guru (Opsional)</label>
                <textarea name="notes" rows="2" placeholder="Catatan pengingat saat mengajar ke kelas paralel berikutnya..."></textarea>

                <button type="submit" class="btn-primary" {{ $classes->isEmpty() ? 'disabled' : '' }}>Simpan Catatan Jurnal</button>
            </form>

            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Tanggal &amp; Kelas</th>
                            <th>Materi</th>
                            <th>File / Bahan</th>
                            <th>Sampai Mana &amp; Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($journals as $j)
                            <tr>
                                <td>
                                    <strong>{{ $j->schoolClass->name ?? '-' }}</strong><br>
                                    <span style="color:#64748b; font-size:12px;">{{ $j->journal_date->format('d/m/Y') }}{{ $j->meeting_number ? ' • Pert. ' . $j->meeting_number : '' }}</span>
                                </td>
                                <td><strong>{{ $j->material_topic }}</strong></td>
                                <td>{{ $j->file_reference ?: '-' }}</td>
                                <td>
                                    {{ $j->progress_status ?: '-' }}
                                    @if($j->notes)
                                        <div style="color:#475569; font-size:12.5px; margin-top:4px;">{{ $j->notes }}</div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="color:#64748b;">Belum ada catatan jurnal mengajar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div id="p-pane-keluhan" class="box tab-pane">
            <h2>Rangkuman Keluhan &amp; Kesulitan Murid per Materi / Tugas</h2>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Murid</th>
                            <th>Materi / Tugas</th>
                            <th>Keluhan / Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $hasComplaint = false; @endphp
                        @foreach($materialComplaints as $mc)
                            @php $hasComplaint = true; @endphp
                            <tr>
                                <td>{{ $mc->user->name }}</td>
                                <td>{{ $mc->material->chapter->title ?? '' }} &mdash; {{ $mc->material->subchapter_title ?? '' }}</td>
                                <td>{{ $mc->message }}</td>
                            </tr>
                        @endforeach
                        @foreach($assignmentNotes as $an)
                            @php $hasComplaint = true; @endphp
                            <tr>
                                <td>{{ $an->user->name }}</td>
                                <td>Tugas Pertemuan {{ $an->meeting->meeting_number }}: {{ $an->meeting->title }}</td>
                                <td>{{ $an->notes }}</td>
                            </tr>
                        @endforeach
                        @unless($hasComplaint)
                            <tr>
                                <td colspan="3" style="color:#64748b;">Belum ada keluhan atau catatan kesulitan dari murid.</td>
                            </tr>
                        @endunless
                    </tbody>
                </table>
            </div>
        </div>

        <div id="p-pane-games" class="box tab-pane">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; flex-wrap:wrap; margin-bottom:16px;">
                <div>
                    <h2 style="margin:0 0 6px;">Games &amp; Latihan Bernilai Langsung</h2>
                    <p style="color:#475569; margin:0; font-size:13.5px;">
                        Buat judul + games interaktif (pilihan ganda &amp; esai bernilai otomatis) atau link eksternal langsung di halaman Games, serta pantau akumulasi poin latihan murid.
                    </p>
                </div>
                <a href="{{ route('guru.games', ['class_id' => $selectedClassId]) }}" class="btn-primary" style="text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
                    + Buat / Kelola Games Langsung &#8594;
                </a>
            </div>

            @if(isset($games) && $games->isNotEmpty())
                <div style="margin-bottom:18px;">
                    <h3 style="margin:0 0 10px; font-size:15px; color:#334155;">Paket Games di Kelas Ini</h3>
                    <div style="overflow-x:auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Judul</th>
                                    <th>Tipe</th>
                                    <th>Detail / Nilai</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($games as $g)
                                    @php
                                        $isInteractive = ($g->mode ?? 'interactive_quiz') === 'interactive_quiz';
                                    @endphp
                                    <tr>
                                        <td><strong>{{ $g->title }}</strong></td>
                                        <td>
                                            {{ $isInteractive ? 'Games Interaktif (PG & Esai)' : 'Link Saja' }}
                                        </td>
                                        <td>
                                            @if($isInteractive)
                                                {{ $g->questions->count() ?? 0 }} soal &bull; {{ $g->points_per_question ?? 10 }} poin/soal
                                            @else
                                                <a href="{{ $g->game_url }}" target="_blank" rel="noopener" style="color:#b45309;">{{ $g->game_url }}</a>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('guru.games', ['class_id' => $selectedClassId, 'game_id' => $g->id]) }}" style="color:#0284c7; font-weight:700; text-decoration:none;">
                                                Buka / Edit
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <p style="color:#64748b; margin:0 0 16px;">Belum ada games/latihan pada kelas ini. Klik tombol <strong>Buat / Kelola Games Langsung</strong> untuk mulai membuat.</p>
            @endif

            @if(isset($rekapMurid) && $rekapMurid->isNotEmpty())
                <div>
                    <h3 style="margin:0 0 10px; font-size:15px; color:#334155;">Akumulasi Poin Latihan Murid</h3>
                    <div style="overflow-x:auto;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Peringkat</th>
                                    <th>Nama Murid</th>
                                    <th>Jumlah Latihan</th>
                                    <th>Akumulasi Poin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rekapMurid as $idx => $row)
                                    <tr>
                                        <td><strong>#{{ $idx + 1 }}</strong></td>
                                        <td><strong>{{ $row['student']->name }}</strong></td>
                                        <td>{{ $row['attempts_count'] }}x</td>
                                        <td><strong>{{ $row['total_points'] }} poin</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <footer>AKSALA &bull; by Kania</footer>

    <script>
        function switchProgress(tab) {
            document.querySelectorAll('.tab-btn[data-p]').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.p === tab);
            });
            document.querySelectorAll('.tab-pane').forEach(pane => {
                pane.classList.toggle('active', pane.id === 'p-pane-' + tab);
            });
        }

        (function () {
            const searchInput = document.getElementById('studentSearchInput');
            const selectEl = document.getElementById('studentSelect');
            if (!searchInput || !selectEl) return;

            const allOptions = Array.from(selectEl.options).map(opt => ({
                value: opt.value,
                text: opt.text,
                search: opt.dataset.search || opt.text.toLowerCase(),
            }));

            searchInput.addEventListener('input', function () {
                const q = this.value.trim().toLowerCase();
                const filtered = q
                    ? allOptions.filter(item => item.search.includes(q))
                    : allOptions;

                selectEl.innerHTML = '';
                if (filtered.length === 0) {
                    const emptyOpt = document.createElement('option');
                    emptyOpt.value = '';
                    emptyOpt.text = 'Nama murid tidak ditemukan';
                    selectEl.appendChild(emptyOpt);
                    return;
                }

                filtered.forEach(item => {
                    const opt = document.createElement('option');
                    opt.value = item.value;
                    opt.text = item.text;
                    selectEl.appendChild(opt);
                });
            });
        })();
    </script>
</body>
</html>