<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Management (Guru) - AKSALA</title>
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
        .nav-links a.active { color: #0284c7; font-weight: 800; }
        .container { max-width: 1220px; margin: 22px auto; padding: 0 18px; }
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
        .tab-btn.active { background: #0284c7; color: #ffffff; border-color: #0284c7; }
        .tab-pane { display: none; }
        .tab-pane.active { display: block; }
        h2 { margin: 0 0 12px; font-size: 18px; color: #0369a1; }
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
        .row-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .row-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
        .absensi-grid { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(0, 1fr); gap: 18px; align-items: start; }
        @media (max-width: 960px) { .absensi-grid, .row-2, .row-3 { grid-template-columns: 1fr; } }
        .rekap-panel {
            background: #f8fafc;
            border: 1px solid #dbeafe;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 14px;
        }
        .rekap-tanggal-panel {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 16px;
            padding: 16px;
        }
        .btn-primary, .btn-link, .btn-danger, .btn-warning {
            border: none;
            padding: 9px 14px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 13px;
        }
        .btn-primary { background: #0284c7; color: #fff; }
        .btn-link { background: #0284c7; color: #fff; }
        .btn-green { background: #059669; color: #fff; }
        .btn-indigo { background: #4f46e5; color: #fff; }
        .btn-danger { background: #dc2626; color: #fff; }
        .btn-warning { background: #f59e0b; color: #0f172a; }
        .task-pills { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
        .task-pill-btn {
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #0f172a;
            padding: 10px 15px;
            border-radius: 12px;
            font-size: 13.5px;
            font-weight: 700;
            cursor: pointer;
            text-align: left;
        }
        .task-pill-btn.active {
            background: #0369a1;
            color: #ffffff;
            border-color: #0369a1;
        }
        .task-detail-panel { display: none; }
        .task-detail-panel.active { display: block; }
        .badge-done { background: #dcfce7; color: #166534; padding: 3px 9px; border-radius: 999px; font-weight: 800; font-size: 12px; display: inline-block; }
        .badge-wait { background: #fee2e2; color: #991b1b; padding: 3px 9px; border-radius: 999px; font-weight: 800; font-size: 12px; display: inline-block; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 8px 10px; text-align: left; vertical-align: top; }
        th.center, td.center { text-align: center; }
        .pill-h, .code-h { display: inline-block; background: #dcfce7; color: #166534; padding: 2px 8px; border-radius: 8px; font-weight: 800; font-size: 12px; }
        .pill-i, .code-i { display: inline-block; background: #e0f2fe; color: #0369a1; padding: 2px 8px; border-radius: 8px; font-weight: 800; font-size: 12px; }
        .pill-s, .code-s { display: inline-block; background: #fef3c7; color: #92400e; padding: 2px 8px; border-radius: 8px; font-weight: 800; font-size: 12px; }
        .pill-a, .code-a { display: inline-block; background: #fee2e2; color: #991b1b; padding: 2px 8px; border-radius: 8px; font-weight: 800; font-size: 12px; }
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
    @php
        $initialTab = request('tab', 'absensi');
        if (!in_array($initialTab, ['absensi', 'rekap_absen', 'tugas', 'pengumpulan', 'nilai'])) {
            $initialTab = 'absensi';
        }
        $selectedMeetingNum = (int) request('meeting_number', 1);
        $activeSession = $sessions->firstWhere('meeting_number', $selectedMeetingNum);
        $recordMap = $activeSession ? $activeSession->records->pluck('status', 'user_id') : collect();

        $orderedMeetings = $chapters
            ->flatMap(fn($c) => $c->meetings->map(function ($m) use ($c) {
                $m->chapter_name = $c->title;
                return $m;
            }))
            ->sortBy('meeting_number')
            ->values();

        $selectedTaskId = request('task_id')
            ? (int) request('task_id')
            : (int) ($orderedMeetings->first()?->id ?? 0);

        $allSessionRecords = $sessions->flatMap(fn($s) => $s->records);
        $orderedSessionsByDate = $sessions->sortBy(fn($s) => ($s->session_date ?? '') . '-' . str_pad((string) $s->meeting_number, 3, '0', STR_PAD_LEFT))->values();
        $orderedSessionsByMeeting = $sessions->sortBy('meeting_number')->values();

        $statusLetters = [
            'hadir' => ['H', 'code-h'],
            'izin'  => ['I', 'code-i'],
            'sakit' => ['S', 'code-s'],
            'alfa'  => ['A', 'code-a'],
        ];
    @endphp

    <header>
        <div class="nav-links">
            <a href="{{ route('dashboard') }}">&#8592; Dashboard Awal</a>
            <a href="{{ route('guru.academic') }}" class="active">Academic Management</a>
            <a href="{{ route('guru.learning') }}">Learning Center</a>
            <a href="{{ route('guru.voice') }}">Student Voice</a>
            <a href="{{ route('guru.progress') }}">Progress Tracking</a>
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

        @if ($errors->any())
            <div class="status-msg" style="background:#fee2e2; border-color:#fca5a5; color:#991b1b;">
                <ul style="margin:0; padding-left:18px;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="box">
            <form method="GET" action="{{ route('guru.academic') }}" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap; margin-bottom:14px;">
                <input type="hidden" name="tab" id="activeTabInput" value="{{ $initialTab }}">
                <select name="class_id" style="max-width:260px; margin:0;" onchange="this.form.submit()">
                    @forelse($classes as $cls)
                        <option value="{{ $cls->id }}" {{ (string)$selectedClassId === (string)$cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                    @empty
                        <option value="">Belum ada kelas</option>
                    @endforelse
                </select>
                <a href="{{ route('guru.attendance.export', ['class_id' => $selectedClassId]) }}" class="btn-link btn-indigo">Download Rekap Absen (.XLS)</a>
                <a href="{{ route('guru.grades.export', ['class_id' => $selectedClassId]) }}" class="btn-link btn-green">Download Rekap Nilai (.XLS)</a>
            </form>

            <div class="subtabs" role="tablist">
                <button type="button" class="tab-btn {{ $initialTab === 'absensi' ? 'active' : '' }}" data-tab="absensi" onclick="switchTab('absensi')">Absensi</button>
                <button type="button" class="tab-btn {{ $initialTab === 'rekap_absen' ? 'active' : '' }}" data-tab="rekap_absen" onclick="switchTab('rekap_absen')">Rekap Absen</button>
                <button type="button" class="tab-btn {{ $initialTab === 'tugas' ? 'active' : '' }}" data-tab="tugas" onclick="switchTab('tugas')">Tugas</button>
                <button type="button" class="tab-btn {{ $initialTab === 'pengumpulan' ? 'active' : '' }}" data-tab="pengumpulan" onclick="switchTab('pengumpulan')">Pengumpulan Tugas</button>
                <button type="button" class="tab-btn {{ $initialTab === 'nilai' ? 'active' : '' }}" data-tab="nilai" onclick="switchTab('nilai')">Nilai</button>
            </div>
        </div>

        {{-- TAB 1: ABSENSI + REKAP PER MURID + REKAP PER TANGGAL --}}
        <div id="pane-absensi" class="box tab-pane {{ $initialTab === 'absensi' ? 'active' : '' }}">
            <div class="absensi-grid">
                <div>
                    <h2>Input &amp; Edit Absensi per Pertemuan</h2>

                    <form method="GET" action="{{ route('guru.academic') }}" class="row-2" style="margin-bottom:14px;">
                        <input type="hidden" name="class_id" value="{{ $selectedClassId }}">
                        <input type="hidden" name="tab" value="absensi">
                        <div>
                            <label>Buka / Ketik Pertemuan Ke- (Bebas)</label>
                            <input type="number" name="meeting_number" min="1" max="200" value="{{ $selectedMeetingNum }}" required>
                        </div>
                        <div style="display:flex; align-items:flex-end;">
                            <button type="submit" class="btn-link" style="margin-bottom:12px;">Tampilkan Pertemuan {{ $selectedMeetingNum }}</button>
                        </div>
                    </form>

                    <form method="POST" action="{{ route('guru.attendance.save') }}">
                        @csrf
                        <input type="hidden" name="school_class_id" value="{{ $selectedClassId }}">
                        <div class="row-3">
                            <div>
                                <label>Pertemuan Ke- (Otomatis)</label>
                                <input
                                    type="number"
                                    name="meeting_number"
                                    value="{{ $nextMeeting ?? $selectedMeetingNum }}"
                                    readonly
                                    style="background:#f3f4f6; cursor:not-allowed;"
                                >
                                @error('meeting_number')
                                    <small style="color:#dc2626;">{{ $message }}</small>
                                @enderror
                            </div>
                            <div>
                                <label>Tanggal Absen</label>
                                <input
                                    type="date"
                                    name="session_date"
                                    value="{{ old('session_date', $minSessionDate ?? ($activeSession->session_date ?? now()->toDateString())) }}"
                                    min="{{ $minSessionDate ?? now()->toDateString() }}"
                                    required
                                >
                                @error('session_date')
                                    <small style="color:#dc2626;">{{ $message }}</small>
                                @enderror
                            </div>
                            <div>
                                <label>Topik Pertemuan (Opsional)</label>
                                <input
                                    type="text"
                                    name="topic"
                                    value="{{ old('topic', $activeSession->topic ?? '') }}"
                                    placeholder="Topik pertemuan..."
                                >
                            </div>
                        </div>

                        <div style="overflow-x:auto;">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Murid</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($students as $idx => $st)
                                        @php $curr = $recordMap[$st->id] ?? 'hadir'; @endphp
                                        <tr>
                                            <td>{{ $idx + 1 }}</td>
                                            <td>
                                                <strong>{{ $st->name }}</strong><br>
                                                <span style="color:#64748b; font-size:12px;">{{ $st->nis }}</span>
                                            </td>
                                            <td>
                                                <select name="statuses[{{ $st->id }}]" style="margin:0; max-width:140px;">
                                                    <option value="hadir" {{ $curr === 'hadir' ? 'selected' : '' }}>Hadir</option>
                                                    <option value="izin" {{ $curr === 'izin' ? 'selected' : '' }}>Izin</option>
                                                    <option value="sakit" {{ $curr === 'sakit' ? 'selected' : '' }}>Sakit</option>
                                                    <option value="alfa" {{ $curr === 'alfa' ? 'selected' : '' }}>Alfa</option>
                                                </select>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" style="color:#64748b;">Belum ada murid di kelas ini. Tambahkan murid di Progress Tracking.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <br>
                        <button type="submit" class="btn-primary">Simpan / Perbarui Absensi</button>
                    </form>
                </div>

                <div>
                    <div class="rekap-panel">
                        <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:8px;">
                            <h2 style="margin:0;">Rekap Absensi per Murid</h2>
                            <a href="{{ route('guru.attendance.export', ['class_id' => $selectedClassId]) }}" class="btn-link btn-indigo">Download (.XLS)</a>
                        </div>
                        <div style="overflow-x:auto;">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Nama Murid</th>
                                        <th title="Hadir">H</th>
                                        <th title="Izin">I</th>
                                        <th title="Sakit">S</th>
                                        <th title="Alfa">A</th>
                                        <th>% Hadir</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($students as $st)
                                        @php
                                            $studentRecs = $allSessionRecords->where('user_id', $st->id);
                                            $cntH = $studentRecs->where('status', 'hadir')->count();
                                            $cntI = $studentRecs->where('status', 'izin')->count();
                                            $cntS = $studentRecs->where('status', 'sakit')->count();
                                            $cntA = $studentRecs->where('status', 'alfa')->count();
                                            $totalRec = $studentRecs->count();
                                            $pctH = $totalRec > 0 ? round(($cntH / $totalRec) * 100) : 0;
                                        @endphp
                                        <tr>
                                            <td><strong>{{ $st->name }}</strong></td>
                                            <td><span class="pill-h">{{ $cntH }}</span></td>
                                            <td><span class="pill-i">{{ $cntI }}</span></td>
                                            <td><span class="pill-s">{{ $cntS }}</span></td>
                                            <td><span class="pill-a">{{ $cntA }}</span></td>
                                            <td><strong>{{ $totalRec > 0 ? $pctH . '%' : '-' }}</strong></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" style="color:#64748b;">Belum ada data rekap murid.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="rekap-tanggal-panel">
                        <h2 style="color:#047857;">Rekap Kehadiran per Tanggal / Pertemuan</h2>
                        <p style="margin:0 0 10px; font-size:12.5px; color:#334155;">
                            Jumlah murid hadir, izin, sakit, dan alfa pada tiap tanggal pertemuan.
                        </p>
                        <div style="overflow-x:auto;">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Tanggal &amp; Pert.</th>
                                        <th>H</th>
                                        <th>I</th>
                                        <th>S</th>
                                        <th>A</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($orderedSessionsByDate as $ses)
                                        @php
                                            $sRecs = $ses->records;
                                            $sH = $sRecs->where('status', 'hadir')->count();
                                            $sI = $sRecs->where('status', 'izin')->count();
                                            $sS = $sRecs->where('status', 'sakit')->count();
                                            $sA = $sRecs->where('status', 'alfa')->count();
                                        @endphp
                                        <tr>
                                            <td>
                                                <strong>{{ \Carbon\Carbon::parse($ses->session_date)->format('d/m/Y') }}</strong>
                                                <span style="color:#64748b;">(Pert. {{ $ses->meeting_number }})</span>
                                                @if($ses->topic)
                                                    <div style="font-size:11.5px; color:#475569;">{{ $ses->topic }}</div>
                                                @endif
                                            </td>
                                            <td><span class="pill-h">{{ $sH }}</span></td>
                                            <td><span class="pill-i">{{ $sI }}</span></td>
                                            <td><span class="pill-s">{{ $sS }}</span></td>
                                            <td><span class="pill-a">{{ $sA }}</span></td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" style="color:#64748b;">Belum ada tanggal absensi tersimpan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 2: REKAP ABSEN --}}
        <div id="pane-rekap_absen" class="box tab-pane {{ $initialTab === 'rekap_absen' ? 'active' : '' }}">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
                <h2 style="margin:0;">Rekap Absen per Nama Siswa &amp; Pertemuan</h2>
                <a href="{{ route('guru.attendance.export', ['class_id' => $selectedClassId]) }}" class="btn-link btn-indigo">Download Rekap Absen (.XLS)</a>
            </div>
            <p style="margin:0 0 14px; font-size:13px; color:#475569;">
                Keterangan: <strong>H</strong> = Hadir, <strong>I</strong> = Izin, <strong>S</strong> = Sakit, <strong>A</strong> = Alfa. Kolom pertemuan bertambah ke samping otomatis saat pertemuan baru diabsen.
            </p>

            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            @foreach($orderedSessionsByMeeting as $ses)
                                <th class="center">
                                    Pertemuan {{ $ses->meeting_number }}
                                    @if($ses->session_date)
                                        <div style="font-size:11px; font-weight:500; color:#64748b;">{{ \Carbon\Carbon::parse($ses->session_date)->format('d/m') }}</div>
                                    @endif
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $idx => $st)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td><strong>{{ $st->name }}</strong></td>
                                @foreach($orderedSessionsByMeeting as $ses)
                                    @php
                                        $recStatus = optional($ses->records->firstWhere('user_id', $st->id))->status;
                                        $badge = $recStatus ? ($statusLetters[$recStatus] ?? ['-', '']) : ['-', ''];
                                    @endphp
                                    <td class="center">
                                        @if($badge[1])
                                            <span class="{{ $badge[1] }}">{{ $badge[0] }}</span>
                                        @else
                                            <span style="color:#94a3b8;">-</span>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ 2 + max(1, $orderedSessionsByMeeting->count()) }}" style="color:#64748b;">Belum ada data siswa atau pertemuan absensi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- TAB 3: TUGAS --}}
        <div id="pane-tugas" class="box tab-pane {{ $initialTab === 'tugas' ? 'active' : '' }}">
            @if(auth()->user()->role === 'guru')
                <h2>Tambah Tugas Pertemuan Baru</h2>
                <form method="POST" action="{{ route('guru.meetings.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row-3">
                        <div>
                            <label>Kelas</label>
                            <select name="school_class_id" required>
                                @foreach($classes as $cls)
                                    <option value="{{ $cls->id }}" {{ (string)$selectedClassId === (string)$cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label>Bab</label>
                            <input type="text" name="chapter_title" placeholder="Contoh: Bab 3 Fungsi Linear" required>
                        </div>
                        <div>
                            <label>Pertemuan Ke- (Ketik Bebas)</label>
                            <input type="number" name="meeting_number" min="1" max="200" value="1" required>
                        </div>
                    </div>

                    <div class="row-2">
                        <div>
                            <label>Judul Tugas / Pertemuan</label>
                            <input type="text" name="title" placeholder="Contoh: Tugas Persamaan Garis" required>
                        </div>
                        <div>
                            <label>Tanggal / Tenggat</label>
                            <input type="date" name="due_date" value="{{ now()->addDays(7)->toDateString() }}">
                        </div>
                    </div>

                    <label>Tulisan / Instruksi Tugas</label>
                    <textarea name="assignment_prompt" rows="2" placeholder="Tuliskan instruksi atau soal tugas..."></textarea>

                    <label>Ringkasan Singkat (Opsional)</label>
                    <textarea name="material_summary" rows="2" placeholder="Catatan singkat tugas..."></textarea>

                    <div class="row-2">
                        <div>
                            <label>Unggah File / Gambar / Video (PDF, JPG, PNG, MP4, MOV, AVI, WEBM)</label>
                            <input type="file" name="material_file" accept=".pdf,.jpg,.jpeg,.png,.mp4,.mov,.avi,.webm">
                        </div>
                        <div>
                            <label>Link Video (Opsional)</label>
                            <input type="url" name="video_link" placeholder="https://youtube.com/...">
                        </div>
                    </div>

                    <button type="submit" class="btn-primary">Simpan Tugas</button>
                </form>
            @endif

            @if($orderedMeetings->isNotEmpty())
                <div style="margin-top:26px; border-top:2px solid #e2e8f0; padding-top:18px;">
                    <h2>Kelola / Edit / Ganti atau Hapus File/Video / Hapus Tugas</h2>
                    @foreach($orderedMeetings as $m)
                        <div style="border:1px solid #dbeafe; border-radius:14px; padding:14px; margin-bottom:14px; background:#f8fafc;">
                            <div style="display:flex; justify-content:space-between; align-items:center; gap:10px; flex-wrap:wrap; margin-bottom:10px;">
                                <div>
                                    <strong>{{ $m->chapter_name }}</strong> &bull; Pertemuan {{ $m->meeting_number }}: <strong>{{ $m->title }}</strong>
                                    @if($m->material_file)
                                        <div style="font-size:12px; color:#0369a1; margin-top:4px;">
                                            File/Video terpasang:
                                            <a href="{{ asset('storage/' . $m->material_file) }}" target="_blank" style="color:#0284c7; font-weight:700;">
                                                {{ basename($m->material_file) }}
                                            </a>
                                        </div>
                                    @endif
                                    @if($m->video_link)
                                        <div style="font-size:12px; color:#475569; margin-top:2px;">
                                            Link video: <a href="{{ $m->video_link }}" target="_blank" style="color:#0284c7;">{{ $m->video_link }}</a>
                                        </div>
                                    @endif
                                </div>

                                @if(auth()->user()->role === 'guru')
                                    <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
                                        @if($m->material_file)
                                            <form method="POST" action="{{ route('guru.meetings.file.destroy', $m) }}" style="margin:0;" onsubmit="return confirm('Hapus file/video lampiran tugas ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-warning">Hapus File/Video</button>
                                            </form>
                                        @endif

                                        <form method="POST" action="{{ route('guru.meetings.destroy', $m) }}" style="margin:0;" onsubmit="return confirm('Hapus tugas ini? Data pengumpulan siswa untuk tugas ini juga akan terhapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-danger">Hapus Tugas</button>
                                        </form>
                                    </div>
                                @endif
                            </div>

                            @if(auth()->user()->role === 'guru')
                                <form method="POST" action="{{ route('guru.meetings.update', $m) }}" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    <div class="row-3">
                                        <div>
                                            <label>Pertemuan Ke-</label>
                                            <input type="number" name="meeting_number" min="1" max="200" value="{{ $m->meeting_number }}" required>
                                        </div>
                                        <div>
                                            <label>Judul Tugas</label>
                                            <input type="text" name="title" value="{{ $m->title }}" required>
                                        </div>
                                        <div>
                                            <label>Tenggat</label>
                                            <input type="date" name="due_date" value="{{ $m->due_date }}">
                                        </div>
                                    </div>

                                    <label>Instruksi Tugas</label>
                                    <textarea name="assignment_prompt" rows="2">{{ $m->assignment_prompt }}</textarea>

                                    <label>Ringkasan Singkat (Opsional)</label>
                                    <textarea name="material_summary" rows="2">{{ $m->material_summary }}</textarea>

                                    <div class="row-2">
                                        <div>
                                            <label>Ganti File / Gambar / Video Baru (PDF, JPG, PNG, MP4, MOV, AVI, WEBM)</label>
                                            <input type="file" name="material_file" accept=".pdf,.jpg,.jpeg,.png,.mp4,.mov,.avi,.webm">
                                        </div>
                                        <div>
                                            <label>Link Video (Opsional)</label>
                                            <input type="url" name="video_link" value="{{ $m->video_link }}" placeholder="https://youtube.com/...">
                                        </div>
                                    </div>

                                    <button type="submit" class="btn-primary">Simpan Perubahan Tugas</button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- TAB 4: PENGUMPULAN TUGAS (PILIH PERTEMUAN 1, 2, 3, 4... -> LIHAT SIAPA YANG SUDAH MENGUMPULKAN & NILAI) --}}
        <div id="pane-pengumpulan" class="box tab-pane {{ $initialTab === 'pengumpulan' ? 'active' : '' }}">
            <h2>Pengumpulan Tugas per Pertemuan</h2>
            <p style="margin:0 0 12px; font-size:13.5px; color:#475569;">
                Pilih tugas pertemuan terlebih dahulu untuk melihat daftar siswa yang sudah mengumpulkan, belum mengumpulkan, serta memberi/mengedit nilai.
            </p>

            @if($orderedMeetings->isEmpty())
                <p style="color:#64748b;">Belum ada tugas yang dibuat pada kelas ini.</p>
            @else
                <div class="task-pills" role="tablist">
                    @foreach($orderedMeetings as $m)
                        @php
                            $doneCount = $m->submissions->filter(fn($s) => $s->user && $students->contains('id', $s->user_id))->count();
                        @endphp
                        <button
                            type="button"
                            class="task-pill-btn {{ (int)$m->id === $selectedTaskId ? 'active' : '' }}"
                            data-task-id="{{ $m->id }}"
                            onclick="switchTask({{ $m->id }})"
                        >
                            Tugas Pertemuan {{ $m->meeting_number }} &mdash; {{ $m->title }}
                            <span style="display:block; font-size:11.5px; font-weight:600; opacity:0.88; margin-top:2px;">
                                {{ $doneCount }}/{{ $students->count() }} siswa mengumpulkan
                            </span>
                        </button>
                    @endforeach
                </div>

                @foreach($orderedMeetings as $m)
                    <div id="task-panel-{{ $m->id }}" class="task-detail-panel {{ (int)$m->id === $selectedTaskId ? 'active' : '' }}">
                        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:14px; padding:12px 16px; margin-bottom:14px;">
                            <strong>Tugas Pertemuan {{ $m->meeting_number }}: {{ $m->title }}</strong>
                            <span style="color:#64748b;">({{ $m->chapter_name }})</span>
                            @if($m->due_date)
                                <div style="font-size:12.5px; color:#475569; margin-top:4px;">Tenggat: {{ $m->due_date }}</div>
                            @endif
                        </div>

                        <div style="overflow-x:auto;">
                            <table>
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Siswa</th>
                                        <th>Status</th>
                                        <th>Catatan &amp; File Tugas</th>
                                        <th style="min-width:260px;">Penilaian Guru</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($students as $idx => $st)
                                        @php $sub = $m->submissions->firstWhere('user_id', $st->id); @endphp
                                        <tr>
                                            <td>{{ $idx + 1 }}</td>
                                            <td>
                                                <strong>{{ $st->name }}</strong><br>
                                                <span style="color:#64748b; font-size:12px;">{{ $st->nis }}</span>
                                            </td>
                                            <td>
                                                @if($sub)
                                                    <span class="badge-done">Sudah Mengumpulkan</span>
                                                @else
                                                    <span class="badge-wait">Belum Mengumpulkan</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($sub)
                                                    @if($sub->notes)
                                                        <div style="margin-bottom:4px;">{{ $sub->notes }}</div>
                                                    @endif
                                                    @if($sub->submission_file)
                                                        <a href="{{ asset('storage/' . $sub->submission_file) }}" target="_blank" style="color:#0284c7; font-weight:700;">Buka File</a>
                                                    @endif
                                                    @if(!$sub->notes && !$sub->submission_file)
                                                        <span style="color:#64748b;">Terkumpul tanpa catatan/file</span>
                                                    @endif
                                                @else
                                                    <span style="color:#94a3b8;">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($sub && auth()->user()->role === 'guru')
                                                    <form method="POST" action="{{ route('guru.submissions.grade', $sub) }}" style="margin:0;">
                                                        @csrf
                                                        <div class="row-2" style="gap:8px; margin-bottom:6px;">
                                                            <input type="number" name="score" min="0" max="100" value="{{ $sub->score }}" placeholder="Nilai (0-100)" style="margin:0;" required>
                                                            <input type="text" name="feedback" value="{{ $sub->feedback }}" placeholder="Umpan balik..." style="margin:0;">
                                                        </div>
                                                        <button type="submit" class="btn-primary">Simpan / Edit Nilai</button>
                                                    </form>
                                                @elseif($sub)
                                                    <span>Skor: {{ $sub->score ?? '-' }}</span>
                                                @else
                                                    <span style="color:#94a3b8; font-size:12.5px;">Menunggu pengumpulan tugas</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" style="color:#64748b;">Belum ada siswa di kelas ini.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        {{-- TAB 5: REKAP NILAI --}}
        <div id="pane-nilai" class="box tab-pane {{ $initialTab === 'nilai' ? 'active' : '' }}">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:14px;">
                <h2 style="margin:0;">Rekap Nilai per Bab</h2>
                <a href="{{ route('guru.grades.export', ['class_id' => $selectedClassId]) }}" class="btn-link btn-green">Download Rekap (.XLS / Excel)</a>
            </div>

            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            @foreach($chapters as $ch)
                                <th>{{ $ch->title }}</th>
                            @endforeach
                            <th>Rata-Rata</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $idx => $st)
                            @php $allScores = []; @endphp
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td><strong>{{ $st->name }}</strong></td>
                                @foreach($chapters as $ch)
                                    @php
                                        $chScores = $st->submissions
                                            ->filter(fn($s) => optional($s->meeting)->chapter_id === $ch->id && !is_null($s->score))
                                            ->pluck('score')
                                            ->map(fn($v) => (float) $v);
                                        if ($chScores->isNotEmpty()) {
                                            $allScores = array_merge($allScores, $chScores->all());
                                        }
                                    @endphp
                                    <td>{{ $chScores->isNotEmpty() ? round($chScores->avg(), 1) : '-' }}</td>
                                @endforeach
                                <td><strong>{{ count($allScores) ? round(array_sum($allScores) / count($allScores), 1) : '-' }}</strong></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer>AKSALA &bull; by Kania</footer>

    <script>
        function switchTab(tabName) {
            document.querySelectorAll('.tab-btn[data-tab]').forEach(btn => {
                btn.classList.toggle('active', btn.dataset.tab === tabName);
            });
            document.querySelectorAll('.tab-pane').forEach(pane => {
                pane.classList.toggle('active', pane.id === 'pane-' + tabName);
            });
            const hiddenInput = document.getElementById('activeTabInput');
            if (hiddenInput) hiddenInput.value = tabName;
        }

        function switchTask(taskId) {
            document.querySelectorAll('.task-pill-btn[data-task-id]').forEach(btn => {
                btn.classList.toggle('active', Number(btn.dataset.taskId) === Number(taskId));
            });
            document.querySelectorAll('.task-detail-panel').forEach(panel => {
                panel.classList.toggle('active', panel.id === 'task-panel-' + taskId);
            });
        }
    </script>
</body>
</html>