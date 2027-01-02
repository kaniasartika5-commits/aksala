<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Center (Murid) - AKSALA</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #0f172a;
            background: linear-gradient(160deg, #ecfdf5 0%, #f8fafc 55%, #f0f9ff 100%);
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
            background: #d1fae5;
            color: #047857;
            padding: 6px 11px;
            border-radius: 9px;
            font-weight: 700;
        }
        .nav-links a.active { color: #059669; font-weight: 800; }
        .container { max-width: 1020px; margin: 22px auto; padding: 0 18px; }
        .box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 18px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
        }
        h2, h3 { margin: 0 0 10px; color: #047857; }
        input {
            width: 100%;
            padding: 9px 11px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #0f172a;
        }
        .btn-primary {
            background: #059669;
            color: #fff;
            border: none;
            padding: 10px 16px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
        }
        .btn-open-media {
            background: #ecfdf5;
            color: #047857;
            border: 1px solid #6ee7b7;
            padding: 7px 12px;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }
        .chapter-tabs { display: flex; flex-wrap: wrap; gap: 10px; }
        .ch-tab-btn {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            padding: 9px 16px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }
        .ch-tab-btn.active { background: #059669; color: #ffffff; border-color: #059669; }
        .ch-pane { display: none; }
        .ch-pane.active { display: block; }
        .comment-item {
            background: #f0fdf4;
            border-left: 3px solid #059669;
            padding: 10px 12px;
            border-radius: 8px;
            margin-top: 8px;
        }
        .comment-meta {
            font-size: 12px;
            color: #64748b;
            margin-top: 4px;
        }
        .etiquette-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            padding: 12px 14px;
            margin: 10px 0 8px;
            font-size: 13px;
            color: #14532d;
            line-height: 1.5;
        }
        .etiquette-box ul {
            margin: 6px 0 0;
            padding-left: 18px;
        }
        .template-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 8px;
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
        footer { text-align: center; padding: 20px; color: #64748b; font-size: 13px; }
    </style>
</head>
<body>
    @php
        $chapters = collect($chapters ?? [])->filter()->values();
        $authUserId = auth()->id();
        $tz = config('app.timezone', 'Asia/Jakarta');

        $formatWib = function ($value) use ($tz) {
            if (empty($value)) {
                return null;
            }
            try {
                return \Illuminate\Support\Carbon::parse($value)
                    ->timezone($tz)
                    ->format('d M Y H:i') . ' WIB';
            } catch (\Throwable $e) {
                return null;
            }
        };
    @endphp

    <header>
        <div class="nav-links">
            <a href="{{ route('dashboard') }}">&#8592; Dashboard Awal</a>
            <a href="{{ route('class.pick') }}" class="pick-link">&#8644; Pilih Pelajaran / Kelas</a>
            <a href="{{ route('murid.academic') }}">Academic Management</a>
            <a href="{{ route('murid.learning') }}" class="active">Learning Center</a>
            <a href="{{ route('murid.voice') }}">Student Voice</a>
            <a href="{{ route('murid.games') }}">Games</a>
        </div>
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="ch-tab-btn">Keluar</button>
        </form>
    </header>

    <div class="container">
        @if (session('status'))
            <div class="status-msg">{{ session('status') }}</div>
        @endif

        @if ($chapters->isNotEmpty())
            <div class="box">
                <h2 style="margin-bottom:10px;">Pilih Bab Bacaan</h2>
                <div class="chapter-tabs">
                    @foreach ($chapters as $i => $chapter)
                        <button
                            type="button"
                            class="ch-tab-btn {{ $i === 0 ? 'active' : '' }}"
                            data-ch="{{ $chapter->id }}"
                            onclick="switchChapter({{ $chapter->id }})"
                        >
                            {{ $chapter->title ?? 'Bab ' . ($i + 1) }}
                        </button>
                    @endforeach
                </div>
            </div>

            @foreach ($chapters as $i => $chapter)
                @php
                    $materials = collect($chapter->materials ?? [])->filter()->values();
                    $chapterTitle = $chapter->title ?? 'Bab ' . ($i + 1);
                @endphp

                <div id="ch-pane-{{ $chapter->id }}" class="box ch-pane {{ $i === 0 ? 'active' : '' }}">
                    <h2>{{ $chapterTitle }}</h2>
                    @if (!empty($chapter->description))
                        <p style="color:#475569; margin-top:0;">{{ $chapter->description }}</p>
                    @endif

                    @forelse ($materials as $mat)
                        @php
                            $comments = collect($mat->comments ?? [])
                                ->filter(fn ($cmt) => $cmt && (int) ($cmt->user_id ?? 0) === (int) $authUserId);
                            $hasAttachment = !empty($mat->attachment_file);
                            $hasMediaLink = !empty($mat->media_link);
                            $subTitle = $mat->subchapter_title ?? 'Subbab Bacaan';
                        @endphp

                        <div class="material-block" style="border-top:1px solid #e2e8f0; padding-top:14px; margin-top:14px;">
                            <h3>{{ $subTitle }}</h3>
                            @if (!empty($mat->content))
                                <p style="line-height:1.65; color:#1e293b;">{{ $mat->content }}</p>
                            @endif

                            @if ($hasAttachment || $hasMediaLink)
                                <form method="POST" action="{{ route('murid.materials.open', $mat) }}" style="margin:8px 0;">
                                    @csrf
                                    <button type="submit" class="btn-open-media">
                                        {{ $hasAttachment ? 'Buka & Catat File Materi' : 'Buka & Catat Link Video/Materi' }} &#8599;
                                    </button>
                                </form>
                            @endif

                            <p style="font-size:13px; color:#475569; margin-bottom:6px;">
                                Tanya / Keluhan Privat ke Guru (Hanya terlihat oleh kamu &amp; guru):
                            </p>

                            @foreach ($comments as $cmt)
                                @php
                                    $cmtTime = $formatWib($cmt->created_at ?? null);
                                    $replyTime = $formatWib($cmt->replied_at ?? $cmt->updated_at ?? null);
                                @endphp
                                <div class="comment-item">
                                    <div><strong>Kamu:</strong> {{ $cmt->message ?? '' }}</div>
                                    @if ($cmtTime)
                                        <div class="comment-meta">Dikirim: {{ $cmtTime }}</div>
                                    @endif

                                    @if (!empty($cmt->teacher_reply))
                                        <div style="margin-top:6px; color:#0369a1;">
                                            <strong>Balasan Guru:</strong> {{ $cmt->teacher_reply }}
                                        </div>
                                        @if ($replyTime && !empty($cmt->replied_at))
                                            <div class="comment-meta">Dibalas: {{ $replyTime }}</div>
                                        @endif
                                    @endif
                                </div>
                            @endforeach

                            <div class="etiquette-box">
                                <strong>Etika Bahasa Chat Privat dengan Guru:</strong>
                                <ul>
                                    <li>Awali dengan sapaan yang sopan (misalnya <em>Assalamualaikum / Selamat pagi, Bu/Pak</em>).</li>
                                    <li>Sebutkan bagian materi atau kendala secara jelas, hindari bahasa kasar, sindiran, atau singkatan berlebihan.</li>
                                    <li>Hargai waktu balasan guru; pesan ini bersifat privat untuk kamu dan guru.</li>
                                </ul>
                                <div class="template-chips">
                                    <button
                                        type="button"
                                        class="btn-open-media"
                                        data-template="Selamat pagi Bu/Pak, izin bertanya untuk subbab {{ $subTitle }} ({{ $chapterTitle }}). Bagian yang belum saya pahami adalah... Mohon arahannya, terima kasih."
                                        onclick="fillCommentTemplate(this)"
                                    >
                                        + Tanya Materi
                                    </button>
                                    <button
                                        type="button"
                                        class="btn-open-media"
                                        data-template="Permisi Bu/Pak, saya mengalami kendala saat membuka/memahami {{ $subTitle }} karena... Mohon solusinya, terima kasih."
                                        onclick="fillCommentTemplate(this)"
                                    >
                                        + Kendala Akses
                                    </button>
                                    <button
                                        type="button"
                                        class="btn-open-media"
                                        data-template="Selamat siang Bu/Pak, izin menyampaikan masukan terkait {{ $subTitle }}. Saya merasa... Terima kasih atas bimbingannya."
                                        onclick="fillCommentTemplate(this)"
                                    >
                                        + Masukan Belajar
                                    </button>
                                </div>
                            </div>

                            @if (\Illuminate\Support\Facades\Route::has('murid.materials.comment'))
                            <form action="{{ route('murid.materials.comment', $material ?? $item ?? 1) }}" method="POST">
                                @csrf
                                <button type="submit">+ Masukan Belajar</button>
                            </form>
                            @else
                            <button type="button" disabled title="Fitur masukan belum aktif">+ Masukan Belajar</button>
                            @endif

                            <form method="POST" action="{{ route('murid.materials.comment', $mat) }}" style="display:flex; gap:8px; margin-top:8px;">
                                @csrf
                                <input type="text" name="message" placeholder="Tulis pesan sopan untuk guru, contoh: Bu, bagian ini saya kurang paham..." required>
                                <button type="submit" class="btn-primary">Kirim</button>
                            </form>
                        </div>
                    @empty
                        <p style="color:#64748b;">Belum ada subbab bacaan pada bab ini.</p>
                    @endforelse
                </div>
            @endforeach
        @else
            <div class="box">
                <p style="color:#64748b; margin:0;">Belum ada bab materi bacaan yang tersedia.</p>
            </div>
        @endif
    </div>

    <footer>AKSALA &bull; by Kania</footer>

    <script>
        function switchChapter(chapterId) {
            document.querySelectorAll('.ch-tab-btn').forEach(btn => {
                btn.classList.toggle('active', Number(btn.dataset.ch) === Number(chapterId));
            });
            document.querySelectorAll('.ch-pane').forEach(pane => {
                pane.classList.toggle('active', pane.id === 'ch-pane-' + chapterId);
            });
        }

        function fillCommentTemplate(btn) {
            const template = btn.getAttribute('data-template') || '';
            const block = btn.closest('.material-block');
            const input = block ? block.querySelector('form[action*="comment"] input[name="message"]') : null;
            if (input) {
                input.value = template;
                input.focus();
            }
        }
    </script>
</body>
</html>
