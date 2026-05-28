<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'AgriShield') }} — {{ request()->routeIs('login') ? 'Sign In' : 'Create Account' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            overflow: hidden;
        }

        /* ── FULL PAGE BACKGROUND ────────────────────────────────── */
        .page-bg {
            position: fixed;
            inset: 0;
            z-index: 0;
            /* Deep crimson-maroon gradient matching AgriShield brand */
            background: linear-gradient(135deg,
                #3d0a10 0%,
                #6b1520 20%,
                #9a3845 45%,
                #7a2535 70%,
                #3d0a10 100%
            );
        }
        .page-bg::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                radial-gradient(ellipse 65% 55% at 10% 25%, rgba(255, 120, 80, 0.18) 0%, transparent 55%),
                radial-gradient(ellipse 50% 50% at 88% 72%, rgba(80, 10, 20, 0.45) 0%, transparent 55%),
                radial-gradient(ellipse 80% 40% at 50% 100%, rgba(180, 40, 55, 0.2) 0%, transparent 50%);
        }

        /* Animated light bokeh */
        .bokeh-dot {
            position: absolute;
            border-radius: 50%;
            animation: bokehFloat var(--dur, 10s) ease-in-out infinite alternate;
        }
        @keyframes bokehFloat {
            0%   { transform: translate(0, 0) scale(1); opacity: 0.35; }
            100% { transform: translate(var(--dx, 20px), var(--dy, -30px)) scale(1.15); opacity: 0.55; }
        }

        /* ── CARD CONTAINER ──────────────────────────────────────── */
        .auth-card-container {
            position: relative;
            z-index: 10;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.5rem;
        }

        .card-stack {
            position: relative;
            width: 100%;
            max-width: 900px;
        }

        /* Offset decorative cards behind */
        .card-back {
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0.1);
            border-radius: 26px;
            border: 1px solid rgba(255,255,255,0.2);
            backdrop-filter: blur(4px);
            transform: rotate(-2.8deg) translate(-10px, 10px);
            z-index: 1;
        }
        .card-back-2 {
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0.05);
            border-radius: 26px;
            border: 1px solid rgba(255,255,255,0.1);
            transform: rotate(1.8deg) translate(8px, 14px);
            z-index: 0;
        }

        /* Main auth card */
        .auth-card {
            position: relative;
            z-index: 2;
            background: #fff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow:
                0 30px 90px rgba(0, 0, 0, 0.5),
                0 8px 30px rgba(100, 10, 20, 0.3);
            display: grid;
            grid-template-columns: 1fr;
            min-height: 560px;
        }
        @media (min-width: 768px) {
            .auth-card { grid-template-columns: 1fr 1fr; }
        }

        /* ── LEFT IMAGE PANEL ────────────────────────────────────── */
        .image-panel {
            display: none;
            position: relative;
            overflow: hidden;
        }
        @media (min-width: 768px) { .image-panel { display: block; } }

        .image-panel img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        /* Crimson gradient overlay on image */
        .image-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                160deg,
                rgba(61, 10, 16, 0.55) 0%,
                rgba(154, 56, 69, 0.3) 45%,
                rgba(30, 5, 8, 0.7) 100%
            );
        }

        /* Text block pinned to bottom of image */
        .image-text {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            padding: 1.75rem;
            background: linear-gradient(to top, rgba(40, 5, 10, 0.9) 0%, transparent 100%);
        }
        .image-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(8px);
            color: #fff;
            font-size: 0.62rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            padding: 4px 10px;
            border-radius: 99px;
            margin-bottom: 0.7rem;
        }
        .image-title {
            font-size: 1.35rem;
            font-weight: 800;
            color: #fff;
            line-height: 1.3;
            letter-spacing: -0.025em;
        }
        .image-sub {
            font-size: 0.72rem;
            color: rgba(255, 255, 255, 0.58);
            margin-top: 0.45rem;
            line-height: 1.55;
        }
        .image-stats {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
        }
        .stat-pill {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(8px);
            border-radius: 9px;
            padding: 0.4rem 0.8rem;
            text-align: center;
        }
        .stat-pill-val {
            font-size: 1rem;
            font-weight: 800;
            color: #fff;
            line-height: 1;
        }
        .stat-pill-lbl {
            font-size: 0.58rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255, 255, 255, 0.48);
            margin-top: 2px;
        }

        /* ── RIGHT FORM PANEL ────────────────────────────────────── */
        .form-panel {
            display: flex;
            flex-direction: column;
            padding: 2.25rem 2.25rem 1.75rem;
            background: #fff;
        }

        /* Top row: brand + back */
        .brand-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.75rem;
        }
        .brand-logo {
            display: flex;
            align-items: center;
            gap: 9px;
        }
        .brand-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, #9a3845, #6b1520);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(154, 56, 69, 0.35);
        }
        .brand-name {
            font-size: 0.95rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.025em;
        }
        .brand-name span { color: #9a3845; }
        .back-link {
            width: 33px; height: 33px;
            border-radius: 50%;
            border: 1.5px solid #e2e8f0;
            display: flex; align-items: center; justify-content: center;
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.2s;
            flex-shrink: 0;
        }
        .back-link:hover { border-color: #9a3845; color: #9a3845; }

        /* Heading */
        .form-title {
            font-size: 1.65rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.04em;
            line-height: 1.2;
        }
        .form-subtitle {
            font-size: 0.78rem;
            color: #94a3b8;
            margin-top: 0.35rem;
            font-weight: 400;
        }

        /* Switch line */
        .switch-line {
            font-size: 0.78rem;
            color: #94a3b8;
            margin-top: 1rem;
            margin-bottom: 1.25rem;
        }
        .switch-line a {
            color: #9a3845;
            font-weight: 700;
            text-decoration: none;
        }
        .switch-line a:hover { text-decoration: underline; }

        /* ── FORM FIELDS ─────────────────────────────────────────── */
        .field-block { margin-bottom: 0.85rem; }

        .field-label {
            display: block;
            font-size: 0.68rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 0.35rem;
        }
        .field-wrap {
            display: flex;
            align-items: stretch;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: #fff;
        }
        .field-wrap:focus-within {
            border-color: #9a3845;
            box-shadow: 0 0 0 3px rgba(154, 56, 69, 0.1);
        }
        .field-icon-box {
            width: 44px;
            background: #fdf2f4;
            border-right: 1.5px solid #f3e0e3;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            color: #c4a0a7;
            transition: all 0.2s;
        }
        .field-wrap:focus-within .field-icon-box {
            background: #fdf0f2;
            color: #9a3845;
            border-right-color: #f5c6cc;
        }
        .field-icon-box svg { width: 15px; height: 15px; }

        .field-input {
            flex: 1;
            padding: 0.72rem 0.9rem;
            border: none;
            outline: none;
            font-size: 0.875rem;
            font-family: 'Inter', sans-serif;
            color: #0f172a;
            background: transparent;
            -webkit-appearance: none;
            appearance: none;
        }
        .field-input::placeholder { color: #cbd5e1; }
        select.field-input { cursor: pointer; }

        .field-error {
            font-size: 0.68rem;
            color: #ef4444;
            margin-top: 0.3rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Checkbox + forgot row */
        .check-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 0.5rem 0 1.1rem;
        }
        .check-label {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.78rem;
            color: #475569;
            cursor: pointer;
            font-weight: 500;
        }
        .check-label input[type="checkbox"] {
            width: 14px; height: 14px;
            accent-color: #9a3845;
        }
        .forgot-link {
            font-size: 0.78rem;
            color: #94a3b8;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        .forgot-link:hover { color: #9a3845; }

        /* Submit button */
        .submit-btn {
            width: 100%;
            padding: 0.85rem 1.5rem;
            background: linear-gradient(135deg, #9a3845 0%, #6b1520 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 0.875rem;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.25s;
            box-shadow: 0 4px 18px rgba(154, 56, 69, 0.4);
            position: relative;
            overflow: hidden;
        }
        .submit-btn::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1), transparent);
            pointer-events: none;
        }
        .submit-btn:hover {
            background: linear-gradient(135deg, #b04055 0%, #7a2535 100%);
            box-shadow: 0 6px 24px rgba(154, 56, 69, 0.5);
            transform: translateY(-1px);
        }
        .submit-btn:active { transform: translateY(0); }
        .submit-btn svg { width: 14px; height: 14px; transition: transform 0.2s; }
        .submit-btn:hover svg { transform: translateX(3px); }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 1.1rem 0;
        }
        .divider-line { flex: 1; height: 1px; background: #f1f5f9; }
        .divider-text {
            font-size: 0.65rem;
            font-weight: 700;
            color: #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 0.14em;
        }

        /* Social buttons */
        .social-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.6rem;
        }
        .social-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 0.62rem 1rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 9px;
            font-size: 0.78rem;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            background: #fff;
            font-family: 'Inter', sans-serif;
            transition: all 0.2s;
            text-decoration: none;
        }
        .social-btn:hover { border-color: #9a3845; background: #fdf8f9; color: #9a3845; }

        /* Session status */
        .session-status {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #16a34a;
            padding: 0.55rem 0.75rem;
            border-radius: 8px;
            font-size: 0.78rem;
            font-weight: 500;
            margin-bottom: 1rem;
        }

        /* Password hints */
        .pwd-hints {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-top: 0.4rem;
        }
        .hint {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 0.67rem;
            color: #94a3b8;
            font-weight: 500;
        }
        .hint-dot {
            width: 5px; height: 5px;
            border-radius: 50%;
            background: #e2e8f0;
            flex-shrink: 0;
        }

        /* Register-specific compact spacing */
        @media (min-width: 768px) {
            .form-panel.register { padding: 1.75rem 2rem 1.5rem; }
            .register .field-block { margin-bottom: 0.6rem; }
            .register .form-title { font-size: 1.45rem; }
        }
    </style>
</head>
<body>

    <!-- Full-page crimson background -->
    <div class="page-bg">
        <div class="bokeh-dot" style="width:220px;height:220px;background:rgba(255,90,60,0.12);top:8%;left:4%;--dur:13s;--dx:25px;--dy:-20px;filter:blur(70px);"></div>
        <div class="bokeh-dot" style="width:300px;height:300px;background:rgba(80,5,10,0.5);top:55%;right:8%;--dur:16s;--dx:-18px;--dy:22px;filter:blur(90px);"></div>
        <div class="bokeh-dot" style="width:160px;height:160px;background:rgba(220,80,60,0.15);bottom:12%;left:25%;--dur:10s;--dx:12px;--dy:-28px;filter:blur(55px);"></div>
        <div class="bokeh-dot" style="width:180px;height:180px;background:rgba(154,56,69,0.2);top:30%;left:55%;--dur:14s;--dx:-22px;--dy:18px;filter:blur(65px);"></div>
    </div>

    <!-- Auth card wrapper -->
    <div class="auth-card-container">
        <div class="card-stack">
            <div class="card-back-2"></div>
            <div class="card-back"></div>

            <div class="auth-card">

                {{-- ═══ LEFT: IMAGE PANEL ═══ --}}
                <div class="image-panel">
                    <img src="{{ asset('auth-bg.png') }}" alt="Red poppy fields — AgriShield agricultural landscape">
                    <div class="image-overlay"></div>
                    <div class="image-text">
                        <div class="image-badge">🌾 Crop Insurance Platform</div>
                        <div class="image-title">Securing your harvest,<br>every season.</div>
                        <div class="image-sub">Transparent, fast, and digital — trusted by thousands of farmers across the country.</div>
                        <div class="image-stats">
                            <div class="stat-pill">
                                <div class="stat-pill-val">5.2K</div>
                                <div class="stat-pill-lbl">Farms</div>
                            </div>
                            <div class="stat-pill">
                                <div class="stat-pill-val">$12M</div>
                                <div class="stat-pill-lbl">Protected</div>
                            </div>
                            <div class="stat-pill">
                                <div class="stat-pill-val">99.8%</div>
                                <div class="stat-pill-lbl">Speed</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ═══ RIGHT: FORM PANEL ═══ --}}
                <div class="form-panel {{ request()->routeIs('register') ? 'register' : '' }}">

                    <div class="brand-top">
                        <div class="brand-logo">
                            <div class="brand-icon">🛡️</div>
                            <span class="brand-name">Agri<span>Shield</span></span>
                        </div>
                        <a href="/" class="back-link" title="Back to Home">
                            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" style="width:13px;height:13px;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                        </a>
                    </div>

                    {{ $slot }}

                </div>

            </div>{{-- /.auth-card --}}
        </div>{{-- /.card-stack --}}
    </div>{{-- /.auth-card-container --}}

</body>
</html>
