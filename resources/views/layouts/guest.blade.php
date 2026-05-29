<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'AgriShield') }} — {{ request()->routeIs('login') ? 'Sign In' : 'Create Account' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,300;0,14..32,400;0,14..32,500;0,14..32,600;0,14..32,700;0,14..32,800;0,14..32,900;1,14..32,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            height: 100%;
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* ─── LAYOUT ─────────────────────────────────────────── */
        .auth-root {
            display: flex;
            min-height: 100vh;
            height: 100vh;
            overflow: hidden;
        }

        /* ─── LEFT — IMAGE PANEL ──────────────────────────────── */
        .left-panel {
            flex: 0 0 45%;
            position: relative;
            overflow: hidden;
        }

        @media (max-width: 768px) { .left-panel { display: none; } }

        .left-panel img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        /* Dark gradient overlay */
        .left-panel-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                180deg,
                rgba(10, 5, 5, 0.25) 0%,
                rgba(154, 56, 69, 0.15) 50%,
                rgba(10, 5, 5, 0.55) 100%
            );
        }

        /* Brand logo in top-left of image */
        .left-brand {
            position: absolute;
            top: 2.5rem;
            left: 2.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 10;
        }
        .left-brand-icon {
            width: 42px;
            height: 42px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .left-brand-icon svg { width: 22px; height: 22px; color: #fff; }
        .left-brand-name {
            font-size: 1.25rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.03em;
        }
        .left-brand-name em { color: #ff9999; font-style: normal; }

        /* Bottom caption on image */
        .left-caption {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            padding: 2.5rem;
            background: linear-gradient(to top, rgba(0,0,0,0.75) 0%, transparent 100%);
            z-index: 10;
        }
        .left-caption-tag {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(154, 56, 69, 0.85);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.2);
            color: #fff;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            padding: 5px 12px;
            border-radius: 99px;
            margin-bottom: 1rem;
        }
        .left-caption h2 {
            font-size: 1.6rem;
            font-weight: 800;
            color: #fff;
            line-height: 1.25;
            letter-spacing: -0.03em;
            margin-bottom: 0.5rem;
        }
        .left-caption p {
            font-size: 0.825rem;
            color: rgba(255,255,255,0.65);
            line-height: 1.6;
            max-width: 300px;
        }

        /* ─── RIGHT — FORM PANEL ──────────────────────────────── */
        .right-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #fff;
            overflow-y: auto;
        }

        .right-inner {
            display: flex;
            flex-direction: column;
            justify-content: center;
            flex: 1;
            padding: 3rem 3.5rem;
            max-width: 520px;
            margin: 0 auto;
            width: 100%;
        }

        @media (max-width: 960px) {
            .right-inner { padding: 2.5rem 2rem; }
        }

        /* Back arrow link */
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #94a3b8;
            font-size: 0.8125rem;
            font-weight: 500;
            text-decoration: none;
            margin-bottom: 2.5rem;
            transition: color 0.2s;
        }
        .back-btn:hover { color: #0f172a; }
        .back-btn svg { width: 15px; height: 15px; }

        /* Mobile logo (shown only on mobile) */
        .mobile-logo {
            display: none;
            align-items: center;
            gap: 8px;
            margin-bottom: 2rem;
        }
        @media (max-width: 768px) { .mobile-logo { display: flex; } }
        .mobile-logo-icon {
            width: 36px; height: 36px;
            background: #9a3845;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
        }
        .mobile-logo-icon svg { width: 18px; height: 18px; color: #fff; }
        .mobile-logo-name {
            font-size: 1.1rem;
            font-weight: 800;
            color: #0f172a;
            letter-spacing: -0.02em;
        }
        .mobile-logo-name em { color: #9a3845; font-style: normal; }
    </style>
</head>
<body>

<div class="auth-root">

    {{-- ═══ LEFT — FARM IMAGE PANEL ═══ --}}
    <div class="left-panel">
        <img src="{{ asset('premium-bg.png') }}" alt="AgriShield — Vast red agricultural fields at golden sunset">
        <div class="left-panel-overlay"></div>

        {{-- Top brand --}}
        <div class="left-brand">
            <div class="left-brand-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            <span class="left-brand-name">Agri<em>Shield</em></span>
        </div>

        {{-- Bottom caption --}}
        <div class="left-caption">
            <div class="left-caption-tag">
                <svg style="width:10px;height:10px;" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                Trusted Crop Insurance
            </div>
            <h2>Securing your harvest,<br>every season.</h2>
            <p>Fast, transparent, and fully digital — trusted by thousands of farmers across the country.</p>
        </div>
    </div>

    {{-- ═══ RIGHT — FORM PANEL ═══ --}}
    <div class="right-panel">
        <div class="right-inner">

            {{-- Mobile only logo --}}
            <div class="mobile-logo">
                <div class="mobile-logo-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <span class="mobile-logo-name">Agri<em>Shield</em></span>
            </div>

            {{-- Back to home --}}
            <a href="/" class="back-btn">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to home
            </a>

            {{-- Slot content from login.blade.php / register.blade.php --}}
            {{ $slot }}

        </div>
    </div>

</div>

<style>
    .form-title  { font-size: 2.25rem; font-weight: 800; color: #0f172a; letter-spacing: -0.04em; line-height: 1.15; margin-bottom: 0.5rem; }
    .form-subtitle { font-size: 0.8125rem; color: #94a3b8; margin-bottom: 0; }
    .switch-line { font-size: 0.8125rem; color: #94a3b8; font-weight: 400; margin-bottom: 2.25rem; margin-top: 0.35rem; }
    .switch-line a { color: #9a3845; font-weight: 700; text-decoration: none; }
    .switch-line a:hover { text-decoration: underline; }
    .session-status { background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a; padding: 0.75rem 1rem; border-radius: 10px; font-size: 0.8125rem; font-weight: 500; margin-bottom: 1.5rem; }

    .field-block  { margin-bottom: 1.1rem; }
    .field-label  { display: block; font-size: 0.8125rem; font-weight: 600; color: #374151; margin-bottom: 0.4rem; text-transform: none; letter-spacing: normal; }
    .field-wrap   { display: block; border: none; background: transparent; overflow: visible; }
    .field-icon-box { display: none; }

    .field-input {
        display: block;
        width: 100%;
        height: 48px;
        background: #fff;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 0 1rem;
        font-size: 0.9375rem;
        color: #0f172a;
        font-family: 'Inter', sans-serif;
        transition: border-color 0.18s, box-shadow 0.18s;
        -webkit-appearance: none;
        appearance: none;
    }
    .field-input::placeholder { color: #c4cdd6; }
    .field-input:focus { outline: none; border-color: #9a3845; box-shadow: 0 0 0 3px rgba(154, 56, 69, 0.12); }
    select.field-input { cursor: pointer; }

    .field-error { color: #ef4444; font-size: 0.78rem; font-weight: 500; margin-top: 0.35rem; display: block; }

    .check-row { display: flex; align-items: center; justify-content: space-between; margin-bottom: 1.5rem; margin-top: 0.5rem; }
    .check-label { display: flex; align-items: center; gap: 7px; font-size: 0.8125rem; color: #4b5563; font-weight: 500; cursor: pointer; }
    .check-label input[type="checkbox"] { width: 15px; height: 15px; accent-color: #9a3845; cursor: pointer; margin: 0; }
    .forgot-link { font-size: 0.8125rem; color: #9a3845; font-weight: 600; text-decoration: none; }
    .forgot-link:hover { text-decoration: underline; }

    .submit-btn {
        width: 100%;
        height: 52px;
        background: #9a3845;
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: 0.9375rem;
        font-weight: 700;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
        box-shadow: 0 4px 14px rgba(154, 56, 69, 0.35);
        letter-spacing: -0.01em;
        text-transform: none;
    }
    .submit-btn:hover { background: #7a2535; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(154, 56, 69, 0.4); }
    .submit-btn:active { transform: translateY(0); }
    .submit-btn svg { width: 16px; height: 16px; transition: transform 0.2s; }
    .submit-btn:hover svg { transform: translateX(3px); }

    .pwd-hints { display: flex; flex-wrap: wrap; gap: 0.8rem; margin-top: 0.5rem; }
    .hint { display: flex; align-items: center; gap: 5px; font-size: 0.7rem; color: #94a3b8; font-weight: 500; }
    .hint-dot { width: 5px; height: 5px; border-radius: 50%; background: #d1d5db; flex-shrink: 0; }

    .divider { display: none; }
    .social-grid { display: none; }
</style>

</body>
</html>
