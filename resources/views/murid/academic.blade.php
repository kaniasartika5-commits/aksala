<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academic Management (Murid) - AKSALA</title>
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
        .nav-links { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
        .nav-links a { color: #334155; text-decoration: none; margin-right: 10px; font-size: 14px; font-weight: 600; }
        .nav-links a.pick-link {
            background: #e0f2fe;
            color: #0369a1;
            padding: 6px 11px;
            border-radius: 9px;
            font-weight: 700;
        }
        .nav-links a.active { color: #0284c7; font-weight: 800; }
        .container { max-width: 1000px; margin: 22px auto; padding: 0 18px; }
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
        h2 { margin: 0 0 14px; font-size: 19px; color: #0369a1; }
        label { display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 5px; }
        input, textarea {
            width: 100%;
            padding: 9px 11px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #0f172a;
            margin-bottom: 12px;
        }
        .btn-primary {
            background: #0284c7;
            color: #fff;
            border: none;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
        }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 8px 10px; text-align: left; }
        .progress-bar { width: 100%; height: 14px; background: #e2e8f0; border-radius: 999px; overflow: hidden; margin: 8px 0 14px; }
        .progress-fill { height: 100%; background: #0284c7; }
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
            <a href="{{ route('class.pick') }}" class="pick-link">&#8644; Pilih Pelajaran / Kelas</a>
            <a href="{{ route('murid.academic') }}" class="active">Academic Management</a>
            <a href="{{ route('murid.learning') }}">Learning Center</a>
            <a href="{{ route('murid.voice') }}">Student Voice</a>
            <a href="{{ route('murid.games') }}">Games</a>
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
            <div class="subtabs" role="tablist">
                <button type="button" class="tab-btn active" data-tab="absensi" onclick="switchTab('absensi')">Absensi</button>
                <button type="button" class="tab-btn" data-tab="tugas" onclick="switchTab('tugas')">Tugas ({{ $completionPercent }}%)</button>
                <button type="button" class="tab-btn" data-tab="nilai" onclick="switchTab('nilai')">Nilai</button>
            </div>
        </div>

        <div id="pane-absensi" class="box tab-pane active">
            <h2>Rekap Kehadiran Saya (Hanya Lihat)</h2>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Pertemuan</th>
                            <th>Tanggal</th>
                            <th>Topik</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendanceRecords as $rec)
                            <tr>
                                <td>Pertemuan {{ $rec->session->meeting_number ?? '-' }}</td>
                                <td>{{ $rec->session->session_date ?? '-' }}</td>
                                <td>{{ $rec->session->topic ?? '-' }}</td>
                                <td><strong>{{ strtoupper($rec->status) }}</strong></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" style="color:#64748b;">Belum ada catatan kehadiran yang diinput guru.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div id="pane-tugas" class="box tab-pane">
            <h2>Progres &amp; Pengumpulan Tugas</h2>
            <p style="margin:0;">Selesai dikumpulkan: <strong>{{ $completedAssignments }} / {{ $totalAssignments }} tugas ({{ $completionPercent }}%)</strong></p>
            <div class="progress-bar">
                <div class="progress-fill" style="width: {{ $completionPercent }}%;"></div>
            </div>

            @forelse($chapters as $chapter)
                @foreach($chapter->meetings as $meeting)
                    @php $mySub = $meeting->submissions->first(); @endphp
                    <div style="border-top:1px solid #e2e8f0; padding-top:14px; margin-top:14px;">
                        <strong>Pertemuan {{ $meeting->meeting_number }}: {{ $meeting->title }}</strong>
                        @if($meeting->due_date)
                            <span style="color:#64748b; font-size:13px;"> &bull; Tenggat: {{ $meeting->due_date }}</span>
                        @endif
                        @if($meeting->assignment_prompt)
                            <p style="margin:6px 0; color:#334155;">{{ $meeting->assignment_prompt }}</p>
                        @endif
                        @if($meeting->material_file)
                            <p style="margin:6px 0;"><a href="{{ asset('storage/' . $meeting->material_file) }}" target="_blank" style="color:#0284c7;">Buka File/Gambar/Video Tugas dari Guru</a></p>
                        @endif
                        @if($meeting->video_link)
                            <p style="margin:6px 0;"><a href="{{ $meeting->video_link }}" target="_blank" rel="noopener" style="color:#0284c7;">Buka Link Video Pendukung</a></p>
                        @endif

                        <p style="margin:8px 0; font-size:14px;">
                            Status: <strong>{{ $mySub ? 'Sudah Dikumpulkan' : 'Belum Dikumpulkan' }}</strong>
                        </p>

                        <form method="POST" action="{{ route('murid.meetings.submit', $meeting) }}" enctype="multipart/form-data">
                            @csrf
                            <label>Unggah File Tugas (Foto, Video, atau PDF)</label>
                            <input type="file" name="submission_file">

                            <label>Catatan Tugas / Bagian yang Belum Dipahami (Terlihat oleh Guru &amp; Kamu)</label>
                            <textarea name="notes" rows="2" placeholder="Tuliskan jawaban atau bagian mana yang masih kurang paham...">{{ $mySub->notes ?? '' }}</textarea>

                            <button type="submit" class="btn-primary">{{ $mySub ? 'Perbarui Pengumpulan Tugas' : 'Kirim Tugas' }}</button>
                        </form>
                    </div>
                @endforeach
            @empty
                <p style="color:#64748b;">Belum ada tugas yang tersedia.</p>
            @endforelse
        </div>

        <div id="pane-nilai" class="box tab-pane">
            <h2>Nilai &amp; Umpan Balik Saya</h2>
            <div style="overflow-x:auto;">
                <table>
                    <thead>
                        <tr>
                            <th>Tugas / Pertemuan</th>
                            <th>Status</th>
                            <th>Nilai</th>
                            <th>Catatan Guru</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $hasAnyMeeting = false; @endphp
                        @foreach($chapters as $chapter)
                            @foreach($chapter->meetings as $meeting)
                                @php
                                    $hasAnyMeeting = true;
                                    $mySub = $meeting->submissions->first();
                                @endphp
                                <tr>
                                    <td>Pertemuan {{ $meeting->meeting_number }}: {{ $meeting->title }}</td>
                                    <td>{{ $mySub ? 'Sudah Dikumpulkan' : 'Belum Dikumpulkan' }}</td>
                                    <td><strong>{{ $mySub && !is_null($mySub->score) ? $mySub->score . ' / 100' : '-' }}</strong></td>
                                    <td>{{ $mySub->feedback ?? '-' }}</td>
                                </tr>
                            @endforeach
                        @endforeach
                        @unless($hasAnyMeeting)
                            <tr>
                                <td colspan="4" style="color:#64748b;">Belum ada data nilai tugas.</td>
                            </tr>
                        @endunless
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
        }
    </script>
</body>
</html>