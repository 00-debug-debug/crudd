<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickLend — Sign In</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:       #171a27;
            --surface:  #1c1f30;
            --card:     #21253a;
            --input:    #181b28;
            --border:   rgba(255,255,255,0.07);
            --border-md:rgba(255,255,255,0.11);
            --text-1:   #f0f2f8;
            --text-2:   #8d93ad;
            --text-3:   #555c78;
            --grad:     linear-gradient(90deg, #f5c5a0 0%, #d96b95 100%);
            --grad-v:   linear-gradient(135deg, #f5c5a0 0%, #d96b95 100%);
            --red:      #e05c5c;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text-1);
            min-height: 100vh;
            display: flex;
            overflow: hidden;
        }

        /* ── LEFT PANEL ── */
        .left-panel {
            flex: 1;
            background: var(--bg);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 44px 52px;
            overflow: hidden;
        }

        /* Grid pattern on left */
        .left-panel::before {
            content: '';
            position: absolute; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 48px 48px;
            pointer-events: none;
        }

        /* Gradient blobs */
        .blob-a {
            position: absolute;
            width: 560px; height: 560px; border-radius: 50%;
            background: radial-gradient(circle, rgba(245,197,160,0.09) 0%, transparent 65%);
            top: -200px; left: -120px;
            pointer-events: none;
        }
        .blob-b {
            position: absolute;
            width: 480px; height: 480px; border-radius: 50%;
            background: radial-gradient(circle, rgba(217,107,149,0.08) 0%, transparent 65%);
            bottom: -160px; right: -80px;
            pointer-events: none;
        }

        .left-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative; z-index: 1;
        }

        .left-logo {
            width: 42px; height: 42px;
            border-radius: 12px;
            background: var(--grad-v);
            display: flex; align-items: center; justify-content: center;
            font-size: 19px; font-weight: 800; color: #fff;
            box-shadow: 0 6px 20px rgba(217,107,149,0.35);
            flex-shrink: 0;
        }

        .left-brand-name {
            font-size: 20px; font-weight: 800;
            background: var(--grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.3px;
        }

        .left-hero {
            position: relative; z-index: 1;
        }

        .left-hero h1 {
            font-size: clamp(38px, 5vw, 58px);
            font-weight: 900;
            line-height: 1.1;
            letter-spacing: -1.5px;
            color: var(--text-1);
            margin-bottom: 20px;
        }

        .left-hero h1 span {
            background: var(--grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .left-hero p {
            font-size: 15px;
            color: var(--text-2);
            line-height: 1.65;
            max-width: 380px;
        }

        /* Pill stat badges */
        .stat-pills {
            display: flex;
            gap: 10px;
            margin-top: 36px;
            flex-wrap: wrap;
        }

        .stat-pill {
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border-md);
            border-radius: 100px;
            padding: 8px 18px;
            font-size: 12.5px;
            color: var(--text-2);
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .stat-pill-dot {
            width: 7px; height: 7px; border-radius: 50%;
            background: var(--grad-v);
            flex-shrink: 0;
        }

        .left-footer {
            font-size: 12px;
            color: var(--text-3);
            position: relative; z-index: 1;
        }

        /* ── RIGHT PANEL ── */
        .right-panel {
            width: 480px;
            flex-shrink: 0;
            background: var(--surface);
            border-left: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 44px 52px;
        }

        .right-top {
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        .right-top-brand {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .right-logo-sm {
            width: 28px; height: 28px;
            border-radius: 8px;
            background: var(--grad-v);
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 800; color: #fff;
        }

        .right-brand-name {
            font-size: 15px; font-weight: 700;
            background: var(--grad);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ── Form area ── */
        .form-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-heading {
            font-size: 34px;
            font-weight: 800;
            color: var(--text-1);
            letter-spacing: -0.8px;
            margin-bottom: 6px;
        }

        .form-subheading {
            font-size: 14px;
            color: var(--text-3);
            margin-bottom: 36px;
        }

        .alert-err {
            background: rgba(224,92,92,0.09);
            border: 1px solid rgba(224,92,92,0.22);
            color: var(--red);
            padding: 11px 14px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 14px;
            position: relative;
        }

        input[type="email"], input[type="password"], input[type="text"] {
            width: 100%;
            background: var(--input);
            border: 1px solid var(--border-md);
            border-radius: 100px;
            color: var(--text-1);
            font-size: 14px;
            font-family: 'Inter', sans-serif;
            padding: 14px 22px;
            outline: none;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        input:focus {
            border-color: rgba(217,107,149,0.5);
            box-shadow: 0 0 0 3px rgba(217,107,149,0.1);
        }

        input::placeholder { color: var(--text-3); }

        .pw-wrap {
            position: relative;
        }

        .pw-wrap input {
            padding-right: 52px;
        }

        .pw-toggle {
            position: absolute;
            right: 18px; top: 50%; transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: var(--text-3); padding: 4px;
            display: flex; align-items: center;
            transition: color 0.15s;
        }

        .pw-toggle:hover { color: var(--text-2); }

        .remember-row {
            display: flex; align-items: center; gap: 9px;
            margin: 18px 0 26px;
        }

        .remember-row input[type="checkbox"] {
            width: 16px; height: 16px;
            accent-color: #d96b95;
            cursor: pointer;
            border-radius: 4px;
            padding: 0;
            border-radius: 4px;
        }

        .remember-row label {
            font-size: 13.5px;
            color: var(--text-2);
            cursor: pointer;
            font-weight: 400;
        }

        .btn-login {
            width: 100%;
            padding: 15px;
            border-radius: 100px;
            background: var(--grad);
            color: #fff;
            font-size: 15px; font-weight: 700;
            font-family: 'Inter', sans-serif;
            border: none; cursor: pointer;
            letter-spacing: 0.1px;
            box-shadow: 0 4px 20px rgba(217,107,149,0.35);
            transition: opacity 0.15s, transform 0.15s, box-shadow 0.15s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }

        .btn-login:hover {
            opacity: 0.92;
            transform: translateY(-1px);
            box-shadow: 0 8px 28px rgba(217,107,149,0.45);
        }

        .right-footer {
            font-size: 12px;
            color: var(--text-3);
        }

        @media (max-width: 820px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; border-left: none; }
        }
    </style>
</head>
<body>

    <!-- LEFT PANEL -->
    <div class="left-panel">
        <div class="blob-a"></div>
        <div class="blob-b"></div>

        <div class="left-brand">
            <div class="left-logo">Q</div>
            <div class="left-brand-name">QuickLend</div>
        </div>

        <div class="left-hero">
            <h1>Lend smarter,<br><span>collect faster.</span></h1>
            <p>A complete emergency money lending platform for tracking borrowers, loans, and payments — all in one place.</p>

            <div class="stat-pills">
                <div class="stat-pill">
                    <div class="stat-pill-dot"></div>
                    Emergency Loans
                </div>
                <div class="stat-pill">
                    <div class="stat-pill-dot"></div>
                    Personal Loans
                </div>
                <div class="stat-pill">
                    <div class="stat-pill-dot"></div>
                    Auto Overdue Detection
                </div>
            </div>
        </div>

        <div class="left-footer">© {{ date('Y') }} QuickLend · Emergency Money Lending System</div>
    </div>

    <!-- RIGHT PANEL -->
    <div class="right-panel">
        <div class="right-top">
            <div class="right-top-brand">
            </div>
        </div>

        <div class="form-area">
            <div class="form-heading">Sign In</div>
            <div class="form-subheading">Access your admin dashboard</div>

            @if ($errors->any())
                <div class="alert-err">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <input type="email" id="email" name="email"
                           placeholder="Email address"
                           value="{{ old('email') }}" required autofocus>
                </div>

                <div class="form-group pw-wrap">
                    <input type="password" id="password" name="password"
                           placeholder="Password" required>
                    <button type="button" class="pw-toggle" onclick="togglePw()" tabindex="-1">
                        <svg id="eyeIcon" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>

                <div class="remember-row">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Keep me signed in</label>
                </div>

                <button type="submit" class="btn-login">
                    <svg width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/></svg>
                    Sign In
                </button>
            </form>
        </div>

        <div class="right-footer">© {{ date('Y') }} QuickLend · All rights reserved.</div>
    </div>

<script>
function togglePw() {
    const pw = document.getElementById('password');
    const icon = document.getElementById('eyeIcon');
    if (pw.type === 'password') {
        pw.type = 'text';
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>';
    } else {
        pw.type = 'password';
        icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
    }
}
</script>
</body>
</html>
