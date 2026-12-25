<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Kelas - AKSALA</title>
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
            gap: 10px;
        }
        .container { max-width: 820px; margin: 32px auto; padding: 0 18px; }
        .box {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
        }
        h1 { margin: 0 0 8px; font-size: 22px; color: #0369a1; }
        h2 { margin: 20px 0 12px; font-size: 16px; color: #0f172a; }
        p.sub { margin: 0 0 18px; color: #475569; font-size: 14px; }
        .year-list { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
        .year-link {
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #0f172a;
            font-weight: 700;
            font-size: 14px;
        }
        .year-link.active {
            background: #0284c7;
            color: #ffffff;
            border-color: #0284c7;
        }
        .class-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 12px; }
        .class-card-btn {
            width: 100%;
            text-align: left;
            padding: 15px 16px;
            border-radius: 14px;
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .class-card-btn:hover {
            border-color: #0284c7;
            background: #f0f9ff;
        }
        .class-card-btn.current {
            border-color: #059669;
            background: #ecfdf5;
        }
        .class-title { font-size: 15px; font-weight: 800; color: #0f172a; display: block; }
        .class-meta { font-size: 12px; color: #64748b; margin-top: 4px; display: block; }
        .btn-logout {
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            padding: 8px 14px;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <header>
        <strong>AKSALA</strong>
        <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="btn-logout">Keluar</button>
        </form>
    </header>

    <div class="container">
        <div class="box">
            <h1>Pilih Kelas</h1>
            <p class="sub">Halo, <strong>{{ $user->name }}</strong>. Silakan pilih kelas untuk mulai mengajar atau belajar.</p>

            @if($user->role === 'guru')
                <h2>1. Pilih Tahun Ajaran</h2>
                @if($academicYears->isEmpty())
                    <p style="color:#64748b; font-size:14px;">Belum ada kelas yang dibuat. Silakan buat kelas di menu Progress Tracking.</p>
                @else
                    <div class="year-list">
                        @foreach($academicYears as $yr)
                            <a
                                href="{{ route('class.pick', ['academic_year' => $yr]) }}"
                                class="year-link {{ $selectedYear === $yr ? 'active' : '' }}"
                            >
                                {{ $yr }}
                            </a>
                        @endforeach
                    </div>

                    <h2>2. Kelas pada Tahun Ajaran {{ $selectedYear }}</h2>
                    @if($filteredClasses->isEmpty())
                        <p style="color:#64748b; font-size:14px;">Tidak ada kelas pada tahun ajaran ini.</p>
                    @else
                        <div class="class-grid">
                            @foreach($filteredClasses as $cls)
                                <form method="POST" action="{{ route('class.select') }}" style="margin:0;">
                                    @csrf
                                    <input type="hidden" name="school_class_id" value="{{ $cls->id }}">
                                    <button type="submit" class="class-card-btn {{ (int)$activeClassId === (int)$cls->id ? 'current' : '' }}">
                                        <span class="class-title">{{ $cls->name }}</span>
                                        <span class="class-meta">{{ $cls->students->count() }} murid</span>
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    @endif
                @endif
            @else
                @if($filteredClasses->isEmpty())
                    <p style="color:#64748b; font-size:14px;">Kamu belum terdaftar di kelas manapun.</p>
                @else
                    <div class="class-grid">
                        @foreach($filteredClasses as $cls)
                            <form method="POST" action="{{ route('class.select') }}" style="margin:0;">
                                @csrf
                                <input type="hidden" name="school_class_id" value="{{ $cls->id }}">
                                <button type="submit" class="class-card-btn {{ (int)$activeClassId === (int)$cls->id ? 'current' : '' }}">
                                    <span class="class-title">{{ $cls->display_name ?? $cls->name }}</span>
                                    <span class="class-meta">Guru: {{ $cls->teacher->name ?? '-' }}</span>
                                </button>
                            </form>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </div>
</body>
</html>