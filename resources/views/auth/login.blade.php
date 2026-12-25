<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - AKSALA</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #0f172a;
            background:
                radial-gradient(circle at 12% 15%, rgba(56, 189, 248, 0.32), transparent 42%),
                radial-gradient(circle at 88% 20%, rgba(167, 243, 208, 0.38), transparent 44%),
                radial-gradient(circle at 80% 88%, rgba(221, 214, 254, 0.4), transparent 46%),
                linear-gradient(160deg, #eef8ff 0%, #f8fafc 52%, #ecfdf5 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px 16px;
            position: relative;
            overflow-x: hidden;
        }
        .bg-layer {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }
        .giant-bg-text {
            position: absolute;
            top: 12%;
            left: 50%;
            transform: translateX(-50%) rotate(-4deg);
            font-size: clamp(88px, 17vw, 210px);
            font-weight: 900;
            letter-spacing: 12px;
            color: rgba(2, 132, 199, 0.08);
            white-space: nowrap;
            user-select: none;
        }
        .bg-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }
        .center-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            z-index: 1;
        }
        .card {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(148, 163, 184, 0.28);
            border-radius: 24px;
            padding: 30px 28px;
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.09);
        }
        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #e0f2fe;
            color: #0369a1;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1px;
            padding: 6px 12px;
            border-radius: 999px;
            margin-bottom: 12px;
        }
        h1 {
            margin: 0 0 6px;
            font-size: 25px;
            color: #0f172a;
        }
        .subtitle {
            margin: 0 0 20px;
            font-size: 14px;
            color: #475569;
            line-height: 1.5;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
        }
        input {
            width: 100%;
            padding: 11px 13px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0f172a;
            font-size: 14px;
            margin-bottom: 14px;
        }
        input:focus {
            outline: none;
            border-color: #0284c7;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
        }
        .password-wrap {
            position: relative;
            margin-bottom: 14px;
        }
        .password-wrap input {
            margin-bottom: 0;
            padding-right: 44px;
        }
        .eye-btn {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            padding: 0;
            border: none;
            border-radius: 9px;
            background: transparent;
            color: #475569;
            box-shadow: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .eye-btn:hover {
            background: #f1f5f9;
            color: #0f172a;
            filter: none;
        }
        .submit-btn {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #0284c7, #2563eb);
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(37, 99, 235, 0.22);
        }
        .submit-btn:hover {
            filter: brightness(1.04);
        }
        .error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            padding: 10px 12px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 14px;
        }
        footer {
            text-align: center;
            font-size: 13px;
            color: #64748b;
            padding-top: 14px;
            position: relative;
            z-index: 1;
        }
    </style>
</head>
<body>
    <div class="bg-layer" aria-hidden="true">
        <div class="giant-bg-text">AKSALA</div>
        <svg class="bg-svg" viewBox="0 0 1440 900" fill="none" xmlns="http://www.w3.org/2000/svg">
            <defs>
                <pattern id="aksaraMotif" width="210" height="210" patternUnits="userSpaceOnUse">
                    <text x="16" y="46" fill="#0284c7" fill-opacity="0.14" font-size="24" font-family="serif">ᮃᮊ᮪ᮞᮜ</text>
                    <text x="118" y="96" fill="#059669" fill-opacity="0.14" font-size="22" font-family="serif">ᮘᮎ</text>
                    <text x="28" y="156" fill="#7c3aed" fill-opacity="0.14" font-size="22" font-family="serif">ᮛᮥᮀ</text>
                    <circle cx="160" cy="38" r="16" stroke="#0284c7" stroke-opacity="0.12" stroke-width="1.6"/>
                    <path d="M105 162 L138 132 L170 162" stroke="#d97706" stroke-opacity="0.12" stroke-width="1.6"/>
                </pattern>
            </defs>
            <rect width="1440" height="900" fill="url(#aksaraMotif)"/>
            <path d="M0 785 Q360 740 720 780 T1440 770 L1440 900 L0 900 Z" fill="#bae6fd" fill-opacity="0.34"/>
            <rect x="1030" y="640" width="280" height="135" rx="10" fill="#ffffff" fill-opacity="0.72" stroke="#7dd3fc" stroke-opacity="0.6"/>
            <polygon points="1018,642 1170,572 1322,642" fill="#e0f2fe" fill-opacity="0.88" stroke="#38bdf8" stroke-opacity="0.6"/>
            <rect x="1128" y="596" width="84" height="20" rx="5" fill="#0284c7" fill-opacity="0.18"/>
            <rect x="1062" y="672" width="32" height="32" rx="6" fill="#bae6fd" fill-opacity="0.6"/>
            <rect x="1116" y="672" width="32" height="32" rx="6" fill="#bae6fd" fill-opacity="0.6"/>
            <rect x="1170" y="672" width="32" height="32" rx="6" fill="#bae6fd" fill-opacity="0.6"/>
            <rect x="1224" y="672" width="32" height="32" rx="6" fill="#bae6fd" fill-opacity="0.6"/>
            <circle cx="135" cy="726" r="42" fill="#86efac" fill-opacity="0.36"/>
            <rect x="131" y="754" width="8" height="34" fill="#64748b" fill-opacity="0.35"/>
            <circle cx="205" cy="738" r="32" fill="#a7f3d0" fill-opacity="0.38"/>
            <rect x="202" y="760" width="6" height="26" fill="#64748b" fill-opacity="0.35"/>
        </svg>
    </div>

    <div class="center-wrap">
        <div class="card">
            <div class="brand-badge">&#128214; AKSALA &bull; INTEGRATED LEARNING</div>
            <h1>Masuk ke AKSALA</h1>
            <p class="subtitle">Silakan masukkan NIS dan kata sandi akun Anda untuk membuka ruang belajar.</p>

            @if ($errors->any())
                <div class="error">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ url('/login') }}">
                @csrf
                <label for="nis">NIS</label>
                <input id="nis" type="text" name="nis" value="{{ old('nis') }}" placeholder="Masukkan NIS" required autofocus>

                <label for="password">Password</label>
                <div class="password-wrap">
                    <input id="password" type="password" name="password" placeholder="Masukkan kata sandi" required>
                    <button type="button" class="eye-btn" id="togglePasswordBtn" aria-label="Tampilkan atau sembunyikan kata sandi" title="Lihat / Sembunyikan Sandi">
                        <svg id="eyeIconOpen" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                        <svg id="eyeIconClosed" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                            <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>

                <button type="submit" class="submit-btn">Masuk</button>
            </form>
        </div>
    </div>

    <footer>AKSALA &bull; by Kania</footer>

    <script>
        (function () {
            const btn = document.getElementById('togglePasswordBtn');
            const input = document.getElementById('password');
            const iconOpen = document.getElementById('eyeIconOpen');
            const iconClosed = document.getElementById('eyeIconClosed');

            btn.addEventListener('click', function () {
                const isHidden = input.type === 'password';
                input.type = isHidden ? 'text' : 'password';
                iconOpen.style.display = isHidden ? 'none' : 'inline';
                iconClosed.style.display = isHidden ? 'inline' : 'none';
            });
        })();
    </script>
</body>
</html>