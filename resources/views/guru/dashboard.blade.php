<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - AKSALA</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f1f5f9; margin: 0; color: #0f172a; }
        header { background: #0f172a; color: #fff; padding: 16px 24px; display: flex; justify-content: space-between; align-items: center; }
        .container { max-width: 1040px; margin: 24px auto; padding: 0 16px; }
        .panel { background: #fff; border-radius: 12px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        h2 { margin-top: 0; font-size: 18px; }
        input, textarea, select { width: 100%; padding: 9px; border: 1px solid #cbd5e1; border-radius: 8px; margin-bottom: 12px; box-sizing: border-box; }
        button { background: #2563eb; color: #fff; border: none; padding: 9px 14px; border-radius: 8px; font-weight: bold; cursor: pointer; }
        .status { background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; }
        .item { border-top: 1px solid #e2e8f0; padding-top: 12px; margin-top: 12px; }
        footer { text-align: center; padding: 20px; font-size: 13px; color: #64748b; }
    </style>
</head>
<body>
    <header>
        <div>
            <strong>AKSALA</strong> &mdash; Dashboard Guru
        </div>
        <div style="display:flex; gap:12px; align-items:center;">
            <span>{{ auth()->user()->name }} ({{ auth()->user()->nis }})</span>
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </div>
    </header>

    <div class="container">
        @if (session('status'))
            <div class="status">{{ session('status') }}</div>
        @endif

        <div class="panel">
            <h2>Tambah Bab</h2>
            <form method="POST" action="{{ route('guru.chapters.store') }}">
                @csrf
                <input type="text" name="title" placeholder="Judul Bab" required>
                <textarea name="description" rows="2" placeholder="Deskripsi singkat bab (opsional)"></textarea>
                <button type="submit">Simpan Bab</button>
            </form>
        </div>

        <div class="panel">
            <h2>Tambah Pertemuan, Materi, &amp; Link Game</h2>
            <form method="POST" action="{{ route('guru.meetings.store') }}" enctype="multipart/form-data">
                @csrf
                <select name="chapter_id" required>
                    <option value="">-- Pilih Bab --</option>
                    @foreach ($chapters as $chapter)
                        <option value="{{ $chapter->id }}">{{ $chapter->title }}</option>
                    @endforeach
                </select>
                <input type="text" name="title" placeholder="Judul Pertemuan" required>
                <textarea name="material_summary" rows="2" placeholder="Ringkasan materi"></textarea>
                <input type="file" name="material_file">
                <input type="url" name="game_link" placeholder="https://... (link game/kuis)">
                <textarea name="assignment_prompt" rows="2" placeholder="Instruksi tugas murid"></textarea>
                <button type="submit">Simpan Pertemuan</button>
            </form>
        </div>

        <div class="panel">
            <h2>Penilaian Tugas Murid</h2>
            @forelse ($submissions as $sub)
                <div class="item">
                    <strong>{{ $sub->user->name }}</strong> ({{ $sub->user->nis }}) &mdash;
                    <span>{{ $sub->meeting->title }}</span>
                    @if ($sub->notes)
                        <p style="margin:6px 0;">Catatan: {{ $sub->notes }}</p>
                    @endif
                    @if ($sub->submission_file)
                        <p style="margin:6px 0;"><a href="{{ asset('storage/' . $sub->submission_file) }}" target="_blank">Lihat File Tugas</a></p>
                    @endif
                    <form method="POST" action="{{ route('guru.submissions.grade', $sub) }}" style="margin-top:8px;">
                        @csrf
                        <input type="number" name="score" min="0" max="100" value="{{ $sub->score }}" placeholder="Nilai (0-100)" required>
                        <input type="text" name="feedback" value="{{ $sub->feedback }}" placeholder="Catatan umpan balik">
                        <button type="submit">Simpan Nilai</button>
                    </form>
                </div>
            @empty
                <p>Belum ada tugas yang dikumpulkan murid.</p>
            @endforelse
        </div>
    </div>

    <footer>AKSALA &bull; by Kania</footer>
</body>
</html>