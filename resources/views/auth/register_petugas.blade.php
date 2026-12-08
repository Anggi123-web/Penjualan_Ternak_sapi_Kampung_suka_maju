<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal Registrasi Internal Khusus Pengurus Kampung dan Mantri Hewan — Sistem Penjualan Sapi SIPETER Suka Maju">
    <title>Portal Khusus Registrasi Petugas — Sistem Penjualan Sapi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Unified SIPETER Design System & Dark/Light Mode Theme -->
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}?v={{ file_exists(public_path('css/theme.css')) ? filemtime(public_path('css/theme.css')) : time() }}">
    <script src="{{ asset('js/theme-manager.js') }}"></script>

    <style>
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-page, #0f172a);
            color: var(--text-primary, #f1f5f9);
            min-height: 100vh;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            padding: 2.5rem 1rem;
            transition: var(--theme-transition);
        }

        /* Animated Background */
        .bg-gradient {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        .bg-gradient::before {
            content: '';
            position: absolute;
            width: 550px;
            height: 550px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(139, 92, 246, 0.15) 0%, transparent 70%);
            top: -150px;
            right: -100px;
            animation: float 16s ease-in-out infinite;
        }

        .bg-gradient::after {
            content: '';
            position: absolute;
            width: 480px;
            height: 480px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.12) 0%, transparent 70%);
            bottom: -100px;
            left: -80px;
            animation: float 18s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(25px, -25px) scale(1.05); }
        }

        .grid-pattern {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: 0;
            pointer-events: none;
        }

        .petugas-container {
            width: 100%;
            max-width: 680px;
            position: relative;
            z-index: 1;
            margin: 0 auto;
        }

        /* Header Navigation */
        .header-nav {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.75rem;
        }

        .header-brand {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .brand-logo-img {
            max-height: 48px;
            width: auto;
            object-fit: contain;
            display: block;
        }

        /* Top Secret Pill */
        .secret-badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            background: rgba(239, 68, 68, 0.12);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.3);
            margin-bottom: 0.75rem;
        }

        [data-theme="light"] .secret-badge-pill {
            background: rgba(220, 38, 38, 0.1);
            color: #b91c1c;
            border-color: rgba(220, 38, 38, 0.25);
        }

        .petugas-card {
            background: var(--bg-card, #1e293b);
            border: 1px solid var(--border-color, rgba(148, 163, 184, 0.15));
            border-radius: 24px;
            padding: 2.25rem;
            box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.35);
            backdrop-filter: blur(12px);
            transition: var(--theme-transition);
            position: relative;
            overflow: hidden;
        }

        .petugas-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #8b5cf6, #f59e0b, #10b981);
        }

        .portal-title {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--text-heading, #ffffff);
            line-height: 1.25;
            margin-bottom: 0.35rem;
        }

        .portal-subtitle {
            font-size: 0.9rem;
            color: var(--text-secondary, #94a3b8);
            line-height: 1.5;
            margin-bottom: 1.75rem;
        }

        /* Role Switcher Tabs */
        .role-switch-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.85rem;
            margin-bottom: 1.5rem;
        }

        .role-btn {
            background: var(--input-bg, #0f172a);
            border: 2px solid var(--border-color, rgba(148, 163, 184, 0.2));
            border-radius: 16px;
            padding: 1rem 0.85rem;
            cursor: pointer;
            text-align: left;
            transition: all 0.25s ease;
            position: relative;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            color: var(--text-primary);
        }

        .role-btn:hover {
            border-color: rgba(148, 163, 184, 0.45);
            transform: translateY(-2px);
        }

        .role-icon-box {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
            transition: all 0.25s ease;
        }

        .role-btn-pengurus .role-icon-box {
            background: rgba(139, 92, 246, 0.15);
            color: #a78bfa;
        }

        .role-btn-mantri .role-icon-box {
            background: rgba(245, 158, 11, 0.15);
            color: #f59e0b;
        }

        .role-btn.active.role-btn-pengurus {
            border-color: #8b5cf6;
            background: rgba(139, 92, 246, 0.08);
            box-shadow: 0 4px 18px rgba(139, 92, 246, 0.2);
        }
        .role-btn.active.role-btn-pengurus .role-icon-box {
            background: #8b5cf6;
            color: #ffffff;
        }

        .role-btn.active.role-btn-mantri {
            border-color: #f59e0b;
            background: rgba(245, 158, 11, 0.08);
            box-shadow: 0 4px 18px rgba(245, 158, 11, 0.2);
        }
        .role-btn.active.role-btn-mantri .role-icon-box {
            background: #f59e0b;
            color: #ffffff;
        }

        .role-btn-info h4 {
            font-size: 0.95rem;
            font-weight: 700;
            margin-bottom: 2px;
            color: var(--text-heading);
        }

        .role-btn-info p {
            font-size: 0.75rem;
            color: var(--text-secondary);
            margin: 0;
            line-height: 1.3;
        }

        .role-check-indicator {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 0.9rem;
            opacity: 0;
            transform: scale(0.6);
            transition: all 0.25s ease;
        }

        .role-btn.active .role-check-indicator {
            opacity: 1;
            transform: scale(1);
        }

        .role-btn-pengurus .role-check-indicator { color: #8b5cf6; }
        .role-btn-mantri .role-check-indicator { color: #f59e0b; }

        /* Role Description Banner */
        .role-desc-banner {
            border-radius: 14px;
            padding: 0.9rem 1.15rem;
            margin-bottom: 1.75rem;
            font-size: 0.84rem;
            line-height: 1.45;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            border: 1px solid;
            transition: all 0.25s ease;
        }

        .banner-pengurus {
            background: rgba(139, 92, 246, 0.08);
            border-color: rgba(139, 92, 246, 0.3);
            color: #c4b5fd;
        }
        [data-theme="light"] .banner-pengurus {
            background: rgba(139, 92, 246, 0.08);
            border-color: rgba(139, 92, 246, 0.3);
            color: #5b21b6;
        }

        .banner-mantri {
            background: rgba(245, 158, 11, 0.08);
            border-color: rgba(245, 158, 11, 0.3);
            color: #fcd34d;
        }
        [data-theme="light"] .banner-mantri {
            background: rgba(245, 158, 11, 0.08);
            border-color: rgba(245, 158, 11, 0.3);
            color: #92400e;
        }

        /* Form Styles */
        .form-grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        /* ═══════════════════════════════════════════════════════════════════════
           Responsive Breakpoints: Desktop, Tablet & Mobile (Android / iOS)
           ═══════════════════════════════════════════════════════════════════════ */
        @media (max-width: 768px) {
            .petugas-container {
                max-width: 95%;
                margin-top: 2.5rem;
            }
        }

        @media (max-width: 640px) {
            body {
                padding: 1rem 0.75rem 2.5rem 0.75rem;
            }

            .auth-top-left,
            .auth-top-right {
                top: 12px !important;
            }
            .auth-top-left {
                left: 12px !important;
            }
            .auth-top-right {
                right: 12px !important;
            }

            .petugas-container {
                margin-top: 3.5rem !important;
                max-width: 100%;
            }

            .header-nav {
                margin-bottom: 1.25rem;
            }

            .brand-logo-img {
                max-height: 40px;
            }

            .header-login-link {
                padding: 5px 12px !important;
                font-size: 0.8rem !important;
            }

            .petugas-card {
                padding: 1.5rem 1.15rem;
                border-radius: 20px;
            }

            .secret-badge-pill {
                font-size: 0.7rem;
                padding: 0.28rem 0.75rem;
                letter-spacing: 0.04em;
            }

            .portal-title {
                font-size: 1.35rem;
                line-height: 1.3;
            }

            .portal-subtitle {
                font-size: 0.85rem;
                line-height: 1.45;
                margin-bottom: 1.25rem;
            }

            .role-switch-grid {
                grid-template-columns: 1fr;
                gap: 0.75rem;
                margin-bottom: 1.25rem;
            }

            .role-btn {
                padding: 0.85rem 0.75rem;
                border-radius: 14px;
                gap: 0.75rem;
            }

            .role-icon-box {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
                border-radius: 10px;
            }

            .role-btn-info h4 {
                font-size: 0.9rem;
            }

            .role-btn-info p {
                font-size: 0.74rem;
            }

            .role-desc-banner {
                padding: 0.8rem 0.95rem;
                font-size: 0.8rem;
                line-height: 1.45;
                margin-bottom: 1.25rem;
            }

            .secret-key-box {
                padding: 1rem;
                margin-bottom: 1.25rem;
                border-radius: 14px;
            }

            .secret-key-header {
                flex-wrap: wrap;
                gap: 0.35rem;
            }

            .secret-key-title {
                font-size: 0.82rem;
            }

            .secret-key-hint {
                font-size: 0.72rem;
            }

            .form-grid-2 {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .form-group {
                margin-bottom: 1rem;
            }

            .form-label {
                font-size: 0.82rem;
                margin-bottom: 0.35rem;
            }

            .form-input {
                font-size: 16px !important;
                min-height: 44px;
                padding: 0.75rem 0.9rem 0.75rem 2.5rem;
            }

            .input-icon {
                left: 12px;
                font-size: 1rem;
            }

            .password-toggle-btn {
                right: 8px;
                padding: 6px;
                font-size: 1.05rem;
            }

            .btn-submit-petugas {
                padding: 0.85rem;
                font-size: 0.95rem;
                min-height: 48px;
                border-radius: 12px;
            }

            .footer-links {
                margin-top: 1.25rem;
                padding-top: 1rem;
                font-size: 0.82rem;
            }
        }

        @media (max-width: 400px) {
            body {
                padding: 0.75rem 0.5rem 2rem 0.5rem;
            }

            .auth-top-left {
                left: 8px !important;
                top: 10px !important;
            }
            .auth-top-right {
                right: 8px !important;
                top: 10px !important;
            }

            .petugas-container {
                margin-top: 3.25rem !important;
            }

            .petugas-card {
                padding: 1.15rem 0.85rem;
                border-radius: 16px;
            }

            .portal-title {
                font-size: 1.2rem;
            }

            .portal-subtitle {
                font-size: 0.78rem;
            }

            .brand-logo-img {
                max-height: 36px;
            }

            .header-login-link {
                padding: 4px 10px !important;
                font-size: 0.75rem !important;
            }
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 0.45rem;
            color: var(--text-heading);
        }

        .form-label .req {
            color: #ef4444;
            margin-left: 2px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            font-size: 1.05rem;
            color: var(--text-muted);
            pointer-events: none;
            display: flex;
            align-items: center;
        }

        .form-input {
            width: 100%;
            padding: 0.78rem 1rem 0.78rem 2.6rem;
            background: var(--input-bg, #0f172a);
            border: 1.5px solid var(--input-border, rgba(148, 163, 184, 0.25));
            border-radius: 12px;
            color: var(--text-primary);
            font-size: 0.92rem;
            font-family: inherit;
            transition: all 0.2s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: #8b5cf6;
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.2);
            background: var(--bg-card);
        }

        .form-input.mantri-focus:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.2);
        }

        .password-toggle-btn {
            position: absolute;
            right: 12px;
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 4px;
            font-size: 1rem;
            display: flex;
            align-items: center;
            transition: color 0.2s ease;
        }

        .password-toggle-btn:hover {
            color: var(--text-primary);
        }

        /* Kode Akses Special Box */
        .secret-key-box {
            background: rgba(239, 68, 68, 0.05);
            border: 1px dashed rgba(239, 68, 68, 0.35);
            border-radius: 14px;
            padding: 1.15rem;
            margin-bottom: 1.5rem;
        }

        .secret-key-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .secret-key-title {
            font-size: 0.85rem;
            font-weight: 700;
            color: #ef4444;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .secret-key-hint {
            font-size: 0.74rem;
            color: var(--text-secondary);
            cursor: pointer;
            text-decoration: underline;
        }

        /* Alert / Errors */
        .alert-error-box {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: 12px;
            padding: 0.9rem 1.1rem;
            margin-bottom: 1.5rem;
            color: #fca5a5;
            font-size: 0.85rem;
        }
        [data-theme="light"] .alert-error-box {
            color: #b91c1c;
        }

        .alert-error-item {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            margin-bottom: 0.35rem;
            line-height: 1.4;
        }
        .alert-error-item:last-child {
            margin-bottom: 0;
        }

        /* Submit Button */
        .btn-submit-petugas {
            width: 100%;
            padding: 0.95rem;
            border-radius: 12px;
            border: none;
            font-family: 'Montserrat', sans-serif;
            font-size: 1rem;
            font-weight: 800;
            color: #ffffff;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.2);
        }

        .btn-pengurus-theme {
            background: linear-gradient(135deg, #8b5cf6, #7c3aed);
            box-shadow: 0 4px 18px rgba(139, 92, 246, 0.35);
        }
        .btn-pengurus-theme:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(139, 92, 246, 0.5);
        }

        .btn-mantri-theme {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            box-shadow: 0 4px 18px rgba(245, 158, 11, 0.35);
        }
        .btn-mantri-theme:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(245, 158, 11, 0.5);
        }

        .footer-links {
            text-align: center;
            margin-top: 1.75rem;
            padding-top: 1.25rem;
            border-top: 1px solid var(--border-color);
            font-size: 0.88rem;
            color: var(--text-secondary);
        }

        .footer-links a {
            color: var(--green-brand);
            font-weight: 700;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }

        /* ═══════════════════════════════════════════════════════════════════════
           High-Contrast Light Theme Overrides
           ═══════════════════════════════════════════════════════════════════════ */
        [data-theme="light"] .petugas-card {
            background: #ffffff !important;
            border-color: #cbd5e1 !important;
            box-shadow: 0 20px 45px -10px rgba(15, 23, 42, 0.1), 0 0 0 1px rgba(15, 23, 42, 0.05) !important;
        }

        [data-theme="light"] .portal-title {
            color: #0f172a !important;
            font-weight: 800 !important;
        }

        [data-theme="light"] .portal-subtitle {
            color: #475569 !important;
        }

        [data-theme="light"] .form-label {
            color: #0f172a !important;
            font-weight: 700 !important;
        }

        [data-theme="light"] .role-btn {
            background: #f8fafc !important;
            border-color: #cbd5e1 !important;
            color: #0f172a !important;
        }

        [data-theme="light"] .role-btn:hover {
            background: #ffffff !important;
            border-color: #94a3b8 !important;
        }

        [data-theme="light"] .role-btn-info h4 {
            color: #0f172a !important;
        }

        [data-theme="light"] .role-btn-info p {
            color: #64748b !important;
        }

        [data-theme="light"] .role-btn.active.role-btn-pengurus {
            background: #f5f3ff !important;
            border-color: #8b5cf6 !important;
            box-shadow: 0 4px 18px rgba(139, 92, 246, 0.18) !important;
        }

        [data-theme="light"] .role-btn.active.role-btn-mantri {
            background: #fffbeb !important;
            border-color: #f59e0b !important;
            box-shadow: 0 4px 18px rgba(245, 158, 11, 0.18) !important;
        }

        [data-theme="light"] .form-input {
            background-color: #f8fafc !important;
            color: #0f172a !important;
            border: 1.5px solid #94a3b8 !important;
            font-weight: 500 !important;
        }

        [data-theme="light"] .form-input:focus {
            background-color: #ffffff !important;
            color: #0f172a !important;
        }

        [data-theme="light"] .form-input::placeholder {
            color: #64748b !important;
            opacity: 0.9 !important;
        }

        [data-theme="light"] .secret-key-box {
            background: #fef2f2 !important;
            border-color: rgba(239, 68, 68, 0.4) !important;
        }

        [data-theme="light"] .secret-key-hint {
            color: #b91c1c !important;
        }

        [data-theme="light"] .footer-links {
            color: #475569 !important;
            border-top-color: #e2e8f0 !important;
        }

        [data-theme="light"] .footer-links a {
            color: #00A740 !important;
        }

        [data-theme="light"] .header-login-link {
            background: #ffffff !important;
            border-color: #cbd5e1 !important;
            color: #0f172a !important;
        }

        [data-theme="light"] .header-login-link:hover {
            border-color: #00A740 !important;
            color: #00A740 !important;
        }
    </style>
</head>
<body>
    <div class="auth-top-left" style="position: fixed; top: 20px; left: 24px; z-index: 100;">
        <a href="{{ route('beranda') }}" class="sipeter-back-btn" title="Kembali ke Beranda">
            <i class="bi bi-arrow-left"></i> Beranda
        </a>
    </div>

    <div class="auth-top-right" style="position: fixed; top: 20px; right: 24px; z-index: 100;">
        @include('partials.theme_toggle', ['id' => 'petugasThemeToggle'])
    </div>

    <div class="bg-gradient"></div>
    <div class="grid-pattern"></div>

    <div class="petugas-container" style="margin-top: 2rem;">
        {{-- Header Navigation --}}
        <div class="header-nav">
            <div class="header-brand">
                <a href="{{ route('beranda') }}" title="Kembali ke Beranda" style="display: flex; align-items: center; text-decoration: none;">
                    <img src="{{ asset('images/sipeter_logo.png') }}" class="brand-logo-img sipeter-brand-logo" alt="SIPETER Logo">
                </a>
            </div>
            <div>
                <a href="{{ route('login') }}" class="header-login-link" style="color: var(--text-secondary); text-decoration: none; font-size: 0.88rem; font-weight: 600; display: inline-flex; align-items: center; gap: 6px; padding: 6px 14px; border-radius: 10px; border: 1.5px solid var(--border-color); background: var(--bg-surface); transition: all 0.2s ease;">
                    <i class="bi bi-box-arrow-in-right"></i> Masuk Sistem
                </a>
            </div>
        </div>

        {{-- Main Card --}}
        <div class="petugas-card">
            <div class="secret-badge-pill">
                <i class="bi bi-shield-lock-fill"></i> Akses Terbatas Otoritas
            </div>

            <h1 class="portal-title">Pendaftaran Akun Petugas</h1>
            <p class="portal-subtitle">
                Portal pembuatan akun khusus aparatur Pengurus Kampung dan Mantri Hewan Sistem Informasi Penjualan Sapi Kampung Suka Maju.
            </p>

            @php
                $activeRole = old('role', $defaultRole ?? 'pengurus_kampung');
            @endphp

            {{-- Role Switcher Tabs --}}
            <label class="form-label" style="margin-bottom: 0.65rem;">Pilih Peran Tugas Petugas <span class="req">*</span></label>
            <div class="role-switch-grid">
                <button type="button" class="role-btn role-btn-pengurus {{ $activeRole === 'pengurus_kampung' ? 'active' : '' }}" onclick="switchPetugasRole('pengurus_kampung')">
                    <div class="role-icon-box">
                        <i class="bi bi-houses-fill"></i>
                    </div>
                    <div class="role-btn-info">
                        <h4>Pengurus Kampung</h4>
                        <p>Aparat Desa Suka Maju</p>
                    </div>
                    <div class="role-check-indicator">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </button>

                <button type="button" class="role-btn role-btn-mantri {{ $activeRole === 'mantri_hewan' ? 'active' : '' }}" onclick="switchPetugasRole('mantri_hewan')">
                    <div class="role-icon-box">
                        <i class="bi bi-heart-pulse-fill"></i>
                    </div>
                    <div class="role-btn-info">
                        <h4>Mantri Hewan</h4>
                        <p>Tenaga Medis & Dokter Hewan</p>
                    </div>
                    <div class="role-check-indicator">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </button>
            </div>

            {{-- Role Description Banner --}}
            <div id="banner-pengurus" class="role-desc-banner banner-pengurus" style="{{ $activeRole === 'pengurus_kampung' ? '' : 'display: none;' }}">
                <i class="bi bi-info-circle-fill" style="font-size: 1.15rem; flex-shrink: 0; margin-top: 1px;"></i>
                <div>
                    <strong>Tugas Pengurus Kampung:</strong> Memvalidasi dan menyetujui akun peternak, mengontrol katalog sapi wilayah, menerbitkan Surat Keterangan / Izin Jalan ternak, serta memantau rekapitulasi laporan triwulan.
                </div>
            </div>

            <div id="banner-mantri" class="role-desc-banner banner-mantri" style="{{ $activeRole === 'mantri_hewan' ? '' : 'display: none;' }}">
                <i class="bi bi-info-circle-fill" style="font-size: 1.15rem; flex-shrink: 0; margin-top: 1px;"></i>
                <div>
                    <strong>Tugas Mantri Hewan:</strong> Melakukan pemeriksaan fisik dan riwayat kesehatan sapi peternak, memberikan rekomendasi kelayakan jual, dan menerbitkan Surat Keterangan Kesehatan Hewan (SKKH).
                </div>
            </div>

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="alert-error-box">
                    @foreach ($errors->all() as $err)
                        <div class="alert-error-item">
                            <i class="bi bi-exclamation-triangle-fill" style="flex-shrink: 0; margin-top: 2px;"></i>
                            <span>{{ $err }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Registration Form --}}
            <form action="{{ route('petugas.register.process') }}" method="POST" id="form-petugas">
                @csrf
                <input type="hidden" name="role" id="role-field" value="{{ $activeRole }}">

                {{-- Special Secret Authorization Key Box --}}
                <div class="secret-key-box">
                    <div class="secret-key-header">
                        <span class="secret-key-title">
                            <i class="bi bi-key-fill"></i> Kode Otorisasi Internal <span style="color: #ef4444;">*</span>
                        </span>
                        <span class="secret-key-hint" onclick="fillDefaultKey()">
                            Gunakan Kunci Default
                        </span>
                    </div>
                    <div class="input-wrapper">
                        <span class="input-icon" style="color: #ef4444;"><i class="bi bi-lock-fill"></i></span>
                        <input
                            type="password"
                            name="kode_akses"
                            id="kode_akses"
                            class="form-input"
                            style="border-color: rgba(239, 68, 68, 0.4); padding-right: 2.6rem;"
                            placeholder="Masukkan kode otorisasi internal desa"
                            value="{{ old('kode_akses') }}"
                            required
                        >
                        <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('kode_akses', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div style="font-size: 0.74rem; color: var(--text-secondary); margin-top: 0.45rem;">
                        <i class="bi bi-shield-check"></i> Kunci pengaman untuk memastikan hanya pihak berwenang yang dapat membuat akun petugas. (Default: <code>SUKAMAJU2026</code>)
                    </div>
                </div>

                {{-- Row 1: Nama Lengkap & NIK --}}
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="name">
                            Nama Lengkap Petugas <span class="req">*</span>
                        </label>
                        <div class="input-wrapper">
                            <span class="input-icon"><i class="bi bi-person"></i></span>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-input"
                                placeholder="{{ $activeRole === 'pengurus_kampung' ? 'Misal: Pak Hasan Pengurus' : 'Misal: Drh. Siti Mantri' }}"
                                value="{{ old('name') }}"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="nik">
                            NIK (Nomor Induk Kependudukan)
                        </label>
                        <div class="input-wrapper">
                            <span class="input-icon"><i class="bi bi-card-text"></i></span>
                            <input
                                type="text"
                                name="nik"
                                id="nik"
                                class="form-input"
                                placeholder="16 digit NIK (opsional)"
                                value="{{ old('nik') }}"
                                maxlength="20"
                            >
                        </div>
                    </div>
                </div>

                {{-- Row 2: WhatsApp & Email --}}
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="no_telepon">
                            Nomor WhatsApp / HP Aktif <span class="req">*</span>
                        </label>
                        <div class="input-wrapper">
                            <span class="input-icon"><i class="bi bi-whatsapp"></i></span>
                            <input
                                type="tel"
                                name="no_telepon"
                                id="no_telepon"
                                class="form-input"
                                placeholder="08xxxxxxxxxx"
                                value="{{ old('no_telepon') }}"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">
                            Alamat Email Akun <span class="req">*</span>
                        </label>
                        <div class="input-wrapper">
                            <span class="input-icon"><i class="bi bi-envelope"></i></span>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-input"
                                placeholder="emailpetugas@gmail.com"
                                value="{{ old('email') }}"
                                required
                            >
                        </div>
                    </div>
                </div>

                {{-- Row 3: Alamat / Instansi --}}
                <div class="form-group">
                    <label class="form-label" for="alamat">
                        Alamat Kantor / Unit Kerja / Domisili
                    </label>
                    <div class="input-wrapper">
                        <span class="input-icon"><i class="bi bi-geo-alt"></i></span>
                        <input
                            type="text"
                            name="alamat"
                            id="alamat"
                            class="form-input"
                            placeholder="{{ $activeRole === 'pengurus_kampung' ? 'Contoh: Kantor Balai Desa Kampung Suka Maju, Merauke' : 'Contoh: Puskeswan Suka Maju, Merauke' }}"
                            value="{{ old('alamat') }}"
                        >
                    </div>
                </div>

                {{-- Row 4: Password & Konfirmasi --}}
                <div class="form-grid-2">
                    <div class="form-group">
                        <label class="form-label" for="password">
                            Kata Sandi <span class="req">*</span>
                        </label>
                        <div class="input-wrapper">
                            <span class="input-icon"><i class="bi bi-shield-lock"></i></span>
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-input"
                                placeholder="Minimal 6 karakter"
                                required
                            >
                            <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('password', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">
                            Konfirmasi Kata Sandi <span class="req">*</span>
                        </label>
                        <div class="input-wrapper">
                            <span class="input-icon"><i class="bi bi-shield-check"></i></span>
                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="form-input"
                                placeholder="Ulangi kata sandi"
                                required
                            >
                            <button type="button" class="password-toggle-btn" onclick="togglePasswordVisibility('password_confirmation', this)">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Submit Button --}}
                <div style="margin-top: 1.5rem;">
                    <button type="submit" id="btn-submit" class="btn-submit-petugas {{ $activeRole === 'pengurus_kampung' ? 'btn-pengurus-theme' : 'btn-mantri-theme' }}">
                        <i class="bi bi-person-plus-fill"></i>
                        <span id="btn-submit-text">
                            Daftarkan Akun {{ $activeRole === 'pengurus_kampung' ? 'Pengurus Kampung' : 'Mantri Hewan' }}
                        </span>
                    </button>
                </div>
            </form>

            <div class="footer-links">
                Sudah memiliki akun petugas terdaftar?
                <a href="{{ route('login') }}">Masuk ke Sistem &rarr;</a>
            </div>
        </div>
    </div>

    <script>
        function switchPetugasRole(role) {
            document.getElementById('role-field').value = role;

            const btnPengurus = document.querySelector('.role-btn-pengurus');
            const btnMantri = document.querySelector('.role-btn-mantri');
            const bannerPengurus = document.getElementById('banner-pengurus');
            const bannerMantri = document.getElementById('banner-mantri');
            const btnSubmit = document.getElementById('btn-submit');
            const btnSubmitText = document.getElementById('btn-submit-text');
            const nameInput = document.getElementById('name');
            const alamatInput = document.getElementById('alamat');

            if (role === 'pengurus_kampung') {
                btnPengurus.classList.add('active');
                btnMantri.classList.remove('active');
                bannerPengurus.style.display = 'flex';
                bannerMantri.style.display = 'none';

                btnSubmit.className = 'btn-submit-petugas btn-pengurus-theme';
                btnSubmitText.textContent = 'Daftarkan Akun Pengurus Kampung';

                if (!nameInput.value) {
                    nameInput.placeholder = 'Misal: Pak Hasan Pengurus';
                }
                if (!alamatInput.value) {
                    alamatInput.placeholder = 'Contoh: Kantor Balai Desa Kampung Suka Maju, Merauke';
                }
            } else {
                btnMantri.classList.add('active');
                btnPengurus.classList.remove('active');
                bannerMantri.style.display = 'flex';
                bannerPengurus.style.display = 'none';

                btnSubmit.className = 'btn-submit-petugas btn-mantri-theme';
                btnSubmitText.textContent = 'Daftarkan Akun Mantri Hewan';

                if (!nameInput.value) {
                    nameInput.placeholder = 'Misal: Drh. Siti Mantri';
                }
                if (!alamatInput.value) {
                    alamatInput.placeholder = 'Contoh: Puskeswan Suka Maju, Merauke';
                }
            }
        }

        function togglePasswordVisibility(fieldId, btn) {
            const input = document.getElementById(fieldId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }

        function fillDefaultKey() {
            const keyInput = document.getElementById('kode_akses');
            keyInput.value = 'SUKAMAJU2026';
            keyInput.focus();
        }
    </script>
</body>
</html>

