<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KEDAI KARO</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            min-height: 100%;
        }

        body {
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #1b0b04 0%, #381a0b 35%, #593019 70%, #7c4d31 100%);
            color: #ffffff;
            overflow-x: hidden;
            position: relative;
        }

        @keyframes floatSlowA {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
            }
            50% {
                transform: translate3d(28px, -22px, 0) scale(1.06);
            }
        }

        @keyframes floatSlowB {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
            }
            50% {
                transform: translate3d(-26px, 24px, 0) scale(1.08);
            }
        }

        @keyframes floatSlowC {
            0%, 100% {
                transform: translate3d(0, 0, 0) scale(1);
            }
            50% {
                transform: translate3d(18px, 20px, 0) scale(1.05);
            }
        }

        @keyframes pulseHalo {
            0%, 100% {
                opacity: 0.55;
                transform: scale(1);
            }
            50% {
                opacity: 0.95;
                transform: scale(1.05);
            }
        }

        @keyframes pulseDot {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(74, 222, 128, 0.55);
            }
            70% {
                box-shadow: 0 0 0 7px rgba(74, 222, 128, 0);
            }
        }

        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes cardEntrance {
            from {
                opacity: 0;
                transform: translateY(24px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* ================= FULL-SCREEN ESPRESSO CANVAS ================= */
        .page-canvas {
            position: relative;
            width: 100%;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 28px 64px 26px;
            overflow: hidden;
            isolation: isolate;
        }

        /* Subtle dot-grid texture across full backdrop */
        .bg-grid {
            position: fixed;
            inset: 0;
            background-image: radial-gradient(rgba(255, 228, 200, 0.085) 1px, transparent 1px);
            background-size: 30px 30px;
            mask-image: radial-gradient(ellipse 90% 85% at 50% 48%, #000 30%, transparent 100%);
            -webkit-mask-image: radial-gradient(ellipse 90% 85% at 50% 48%, #000 30%, transparent 100%);
            pointer-events: none;
            z-index: 0;
        }

        /* Animated warm ambient light orbs */
        .ambient-orb {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        .orb-1 {
            width: 560px;
            height: 560px;
            top: -170px;
            left: -130px;
            background: radial-gradient(circle, rgba(245, 190, 130, 0.24) 0%, rgba(210, 134, 70, 0.08) 45%, rgba(0, 0, 0, 0) 72%);
            animation: floatSlowA 14s ease-in-out infinite;
        }

        .orb-2 {
            width: 620px;
            height: 620px;
            bottom: -210px;
            right: -120px;
            background: radial-gradient(circle, rgba(255, 222, 186, 0.19) 0%, rgba(168, 102, 54, 0.09) 46%, rgba(0, 0, 0, 0) 72%);
            animation: floatSlowB 16s ease-in-out infinite;
        }

        .orb-3 {
            width: 420px;
            height: 420px;
            top: 38%;
            left: 34%;
            background: radial-gradient(circle, rgba(243, 186, 125, 0.14) 0%, rgba(243, 186, 125, 0) 70%);
            animation: floatSlowC 12s ease-in-out infinite;
        }

        /* Subtle translucent curved architectural arcs */
        .bg-arcs {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 0;
        }

        /* ================= TOP & BOTTOM BARS ================= */
        .top-bar,
        .bottom-bar {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .brand-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 2.1px;
            text-transform: uppercase;
            color: #f4cc9f;
        }

        .top-status-group {
            display: inline-flex;
            align-items: center;
            gap: 18px;
            flex-wrap: wrap;
            font-size: 12px;
            color: rgba(255, 240, 226, 0.86);
        }

        .status-indicator {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #4ade80;
            animation: pulseDot 2.2s infinite;
        }

        .live-clock {
            font-variant-numeric: tabular-nums;
            padding-left: 16px;
            border-left: 1px solid rgba(255, 232, 210, 0.22);
            color: #f7dfc3;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        .bottom-bar {
            padding-top: 18px;
            border-top: 1px solid rgba(255, 232, 210, 0.14);
            font-size: 12px;
            letter-spacing: 0.3px;
            color: rgba(255, 234, 216, 0.66);
        }

        /* ================= TWO-COLUMN FULL-WIDTH STAGE ================= */
        .hero-grid {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 1440px;
            margin: 34px auto;
            display: grid;
            grid-template-columns: 1.22fr 0.78fr;
            align-items: center;
            gap: 64px;
        }

        /* LEFT: BORDERLESS BRAND SHOWCASE */
        .brand-column {
            animation: fadeSlideUp 0.6s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        .logo-stage {
            position: relative;
            width: 194px;
            height: 194px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-ring-outer {
            position: absolute;
            inset: -16px;
            border-radius: 50%;
            border: 1px solid rgba(245, 204, 156, 0.30);
            animation: pulseHalo 5s ease-in-out infinite;
        }

        .logo-ring-inner {
            position: absolute;
            inset: -7px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 232, 208, 0.24) 0%, rgba(255, 232, 208, 0.05) 70%);
        }

        .logo-medallion {
            position: relative;
            width: 176px;
            height: 176px;
            border-radius: 50%;
            background: #ffffff;
            padding: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow:
                0 22px 48px rgba(10, 3, 0, 0.50),
                0 0 0 1px rgba(255, 255, 255, 0.85);
            overflow: hidden;
        }

        .logo-medallion img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }

        .hero-heading {
            font-size: clamp(36px, 3.8vw, 52px);
            font-weight: 800;
            line-height: 1.12;
            letter-spacing: -0.9px;
            color: #ffffff;
            margin-bottom: 16px;
        }

        .hero-heading span {
            background: linear-gradient(90deg, #f8d4a7 0%, #e5a96b 100%);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }

        .hero-subtitle {
            font-size: 15.5px;
            line-height: 1.65;
            color: rgba(255, 240, 228, 0.84);
            max-width: 540px;
            margin-bottom: 26px;
        }

        .hero-divider {
            width: 56px;
            height: 3px;
            border-radius: 999px;
            background: linear-gradient(90deg, #f8d4a7 0%, rgba(248, 212, 167, 0.12) 100%);
            margin-bottom: 28px;
        }

        /* Borderless editorial feature list (TANPA KOTAK) */
        .feature-list {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 0;
            margin: 0;
            border: none;
            background: none;
            box-shadow: none;
        }

        .feature-icon {
            width: 24px;
            height: 24px;
            margin-top: 2px;
            flex-shrink: 0;
            color: #f3c89b;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .feature-copy {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .feature-title {
            font-size: 15px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 0.1px;
        }

        .feature-desc {
            font-size: 13.5px;
            line-height: 1.48;
            color: rgba(255, 236, 220, 0.72);
        }

        /* ================= RIGHT: FLOATING LOGIN CARD ================= */
        .login-card {
            position: relative;
            width: 100%;
            max-width: 460px;
            margin-left: auto;
            background: linear-gradient(180deg, #ffffff 0%, #fdf7f2 100%);
            color: #42230f;
            border-radius: 26px;
            padding: 44px 42px 36px;
            border: 1px solid rgba(255, 236, 218, 0.85);
            box-shadow:
                0 32px 70px rgba(10, 3, 0, 0.50),
                0 0 0 8px rgba(255, 224, 194, 0.08);
            overflow: hidden;
            animation: cardEntrance 0.68s 0.08s cubic-bezier(0.22, 1, 0.36, 1) both;
        }

        /* Warm espresso-to-gold top accent strip */
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #42230f 0%, #8f5732 45%, #e5a96b 100%);
        }

        .card-header {
            margin-bottom: 28px;
        }

        .eyebrow {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 999px;
            background: #fff0eb;
            border: 1px solid #efd2c6;
            color: #76513b;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 1.3px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .card-header h1 {
            font-size: 27px;
            font-weight: 800;
            color: #2f1708;
            letter-spacing: -0.4px;
            line-height: 1.22;
            margin-bottom: 8px;
        }

        .card-header p {
            font-size: 13.5px;
            line-height: 1.55;
            color: #7b6659;
        }

        /* Alerts */
        .alert-box {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 13px;
            line-height: 1.45;
            margin-bottom: 20px;
        }

        .alert-box svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            margin-top: 1px;
        }

        .alert-error {
            background: #fff2f2;
            border: 1px solid #f6c9cd;
            color: #b52633;
        }

        .alert-success {
            background: #eefaf2;
            border: 1px solid #bce4c9;
            color: #1f6f41;
        }

        /* Inputs */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-size: 12.5px;
            font-weight: 700;
            color: #42230f;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            width: 18px;
            height: 18px;
            color: #9c8477;
            pointer-events: none;
            z-index: 2;
            transition: color 0.18s ease;
        }

        .input-wrapper input {
            width: 100%;
            height: 50px;
            padding: 0 15px 0 46px;
            border: 1.5px solid #e2d4cc;
            border-radius: 13px;
            background: #fffdfb;
            color: #2f1708;
            font-size: 14.5px;
            font-family: inherit;
            outline: none;
            box-shadow: 0 2px 6px rgba(66, 35, 15, 0.04);
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        }

        .input-wrapper input::placeholder {
            color: #b19f94;
        }

        /* Fix harsh browser blue autofill */
        .input-wrapper input:-webkit-autofill,
        .input-wrapper input:-webkit-autofill:hover,
        .input-wrapper input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 1000px #fffdfb inset !important;
            -webkit-text-fill-color: #2f1708 !important;
            caret-color: #2f1708;
            transition: background-color 9999s ease-in-out 0s;
        }

        .input-wrapper input.has-toggle {
            padding-right: 48px;
        }

        .input-wrapper input:hover {
            border-color: #c8b2a5;
        }

        .input-wrapper input:focus {
            border-color: #76513b;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(118, 81, 59, 0.14);
        }

        .input-wrapper:focus-within .input-icon {
            color: #76513b;
        }

        .input-wrapper input.is-invalid {
            border-color: #c62828;
            background: #fff9f9;
        }

        .input-wrapper input.is-invalid:focus {
            box-shadow: 0 0 0 4px rgba(198, 40, 40, 0.12);
        }

        .password-toggle {
            position: absolute;
            right: 10px;
            z-index: 2;
            width: 34px;
            height: 34px;
            border: none;
            border-radius: 9px;
            background: transparent;
            color: #8f786a;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .password-toggle:hover {
            background: #f5ebe5;
            color: #42230f;
        }

        .password-toggle svg {
            width: 18px;
            height: 18px;
        }

        .field-error {
            display: block;
            margin-top: 6px;
            color: #c62828;
            font-size: 12px;
            font-weight: 600;
        }

        /* Dimensional Submit CTA */
        .login-button {
            position: relative;
            overflow: hidden;
            width: 100%;
            height: 50px;
            margin-top: 6px;
            border: none;
            border-radius: 13px;
            background: linear-gradient(135deg, #68381b 0%, #42230f 55%, #2f1607 100%);
            color: #ffffff;
            font-size: 15px;
            font-weight: 700;
            font-family: inherit;
            letter-spacing: 0.2px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            box-shadow:
                0 12px 26px rgba(66, 35, 15, 0.30),
                inset 0 1px 0 rgba(255, 255, 255, 0.22);
            transition: transform 0.16s ease, box-shadow 0.16s ease, filter 0.16s ease;
        }

        .login-button::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(110deg, transparent 0%, rgba(255, 255, 255, 0.20) 50%, transparent 100%);
            transition: left 0.55s ease;
        }

        .login-button:hover:not(:disabled)::after {
            left: 140%;
        }

        .login-button:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow:
                0 16px 32px rgba(66, 35, 15, 0.36),
                inset 0 1px 0 rgba(255, 255, 255, 0.26);
            filter: brightness(1.06);
        }

        .login-button:active:not(:disabled) {
            transform: translateY(0);
            box-shadow: 0 7px 16px rgba(66, 35, 15, 0.24);
        }

        .login-button:disabled {
            opacity: 0.8;
            cursor: not-allowed;
        }

        .btn-arrow {
            width: 17px;
            height: 17px;
            transition: transform 0.18s ease;
        }

        .login-button:hover:not(:disabled) .btn-arrow {
            transform: translateX(3px);
        }

        .btn-spinner {
            display: none;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.35);
            border-top-color: #ffffff;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
        }

        .login-button.is-loading .btn-spinner {
            display: inline-block;
        }

        .login-button.is-loading .btn-arrow {
            display: none;
        }

        .card-footer {
            margin-top: 24px;
            padding-top: 18px;
            border-top: 1px solid #eadfd8;
            text-align: center;
        }

        .helper-text {
            font-size: 12.2px;
            line-height: 1.55;
            color: #7d685b;
        }

        .helper-text strong {
            color: #42230f;
        }

        /* ================= RESPONSIVE ================= */
        @media (max-width: 960px) {
            .page-canvas {
                padding: 22px 18px 20px;
            }

            .hero-grid {
                grid-template-columns: 1fr;
                max-width: 480px;
                gap: 32px;
                margin: 26px auto;
            }

            .brand-column {
                text-align: center;
            }

            .logo-stage {
                margin: 0 auto 20px;
                width: 136px;
                height: 136px;
            }

            .logo-medallion {
                width: 124px;
                height: 124px;
                padding: 12px;
            }

            .hero-divider {
                margin: 0 auto 24px;
            }

            .hero-heading {
                font-size: 28px;
            }

            .hero-subtitle {
                font-size: 13.8px;
                margin: 0 auto 24px;
            }

            .feature-list {
                text-align: left;
                gap: 14px;
            }

            .login-card {
                margin: 0 auto;
                padding: 32px 24px 26px;
                border-radius: 22px;
            }

            .live-clock {
                border-left: none;
                padding-left: 0;
            }

            .bottom-bar {
                justify-content: center;
                text-align: center;
            }
        }
    </style>
</head>
<body>

    <!-- Full-screen ambient espresso backdrop layers -->
    <div class="bg-grid" aria-hidden="true"></div>
    <div class="ambient-orb orb-1" aria-hidden="true"></div>
    <div class="ambient-orb orb-2" aria-hidden="true"></div>
    <div class="ambient-orb orb-3" aria-hidden="true"></div>

    <svg class="bg-arcs" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <circle cx="1280" cy="140" r="340" fill="none" stroke="rgba(248, 212, 167, 0.08)" stroke-width="1.2"/>
        <circle cx="1280" cy="140" r="460" fill="none" stroke="rgba(248, 212, 167, 0.05)" stroke-width="1"/>
        <path d="M -80 760 Q 420 580 760 760 T 1520 680" fill="none" stroke="rgba(248, 212, 167, 0.075)" stroke-width="1.2"/>
        <path d="M -60 830 Q 460 660 820 820 T 1540 760" fill="none" stroke="rgba(248, 212, 167, 0.05)" stroke-width="1"/>
    </svg>

    <div class="page-canvas">

        <!-- TOP BAR -->
        <header class="top-bar">
            <span class="brand-eyebrow">☕ KEDAI KARO NEW &bull; POS &amp; MANAJEMEN</span>

            <div class="top-status-group">
                <span class="status-indicator">
                    <span class="status-dot" aria-hidden="true"></span>
                    Sistem Operasional Aktif
                </span>
                <span class="live-clock" id="loginLiveClock">{{ now()->timezone('Asia/Jakarta')->format('H:i:s') }} WIB</span>
            </div>
        </header>

        <!-- FULL-WIDTH TWO-COLUMN STAGE -->
        <div class="hero-grid">

            <!-- LEFT: BORDERLESS BRAND SHOWCASE -->
            <section class="brand-column">
                <div class="logo-stage">
                    <div class="logo-ring-outer" aria-hidden="true"></div>
                    <div class="logo-ring-inner" aria-hidden="true"></div>
                    <div class="logo-medallion">
                        <img
                            src="{{ asset('images/logo kedai karo.png') }}"
                            alt="Logo KEDAI KARO"
                        >
                    </div>
                </div>

                <h2 class="hero-heading">
                    Kelola Kedai Lebih <span>Cepat &amp; Terukur</span>
                </h2>
                <p class="hero-subtitle">
                    Kelola pesanan meja, transaksi kasir, stok bahan, dan laporan penjualan dalam satu sistem terpadu untuk Owner dan Kasir.
                </p>

                <div class="hero-divider" aria-hidden="true"></div>

                <!-- Borderless editorial feature list (tanpa kotak) -->
                <div class="feature-list">
                    <div class="feature-item">
                        <span class="feature-icon" aria-hidden="true">
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="5" width="20" height="14" rx="2"/>
                                <line x1="2" y1="10" x2="22" y2="10"/>
                            </svg>
                        </span>
                        <div class="feature-copy">
                            <span class="feature-title">Transaksi Cepat &amp; QRIS</span>
                            <span class="feature-desc">Pembayaran tunai maupun barcode QRIS otomatis tercatat tanpa antre lama.</span>
                        </div>
                    </div>

                    <div class="feature-item">
                        <span class="feature-icon" aria-hidden="true">
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 3v18h18"/>
                                <path d="M18 17V9"/>
                                <path d="M13 17V5"/>
                                <path d="M8 17v-3"/>
                            </svg>
                        </span>
                        <div class="feature-copy">
                            <span class="feature-title">Stok &amp; Laporan Real-Time</span>
                            <span class="feature-desc">Pantau peringatan stok menipis dan prediksi kebutuhan bahan secara instan.</span>
                        </div>
                    </div>

                    <div class="feature-item">
                        <span class="feature-icon" aria-hidden="true">
                            <svg width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                        </span>
                        <div class="feature-copy">
                            <span class="feature-title">Portal Aman Owner &amp; Kasir</span>
                            <span class="feature-desc">Akses terpisah sesuai peran dengan pencatatan shift buka &amp; closing kasir.</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- RIGHT: FLOATING ELEVATED LOGIN CARD -->
            <main class="login-card">
                <div class="card-header">
                    <span class="eyebrow">Portal Staff</span>
                    <h1>Selamat Datang Kembali</h1>
                    <p>Masuk menggunakan akun Owner atau Kasir untuk mulai bekerja.</p>
                </div>

                @if (session('success') || session('status'))
                    <div class="alert-box alert-success" role="status">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <span>{{ session('success') ?? session('status') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert-box alert-error" role="alert">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST" id="loginForm">
                    @csrf

                    <div class="form-group">
                        <label for="email">Email</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="2" y="4" width="20" height="16" rx="2"/>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                            </svg>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="@error('email') is-invalid @enderror"
                                placeholder="nama@kedaikaro.com"
                                autocomplete="username"
                                required
                                autofocus
                            >
                        </div>
                        @error('email')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="input-wrapper">
                            <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="has-toggle @error('password') is-invalid @enderror"
                                placeholder="Masukkan password Anda"
                                autocomplete="current-password"
                                required
                            >
                            <button
                                type="button"
                                class="password-toggle"
                                id="togglePasswordBtn"
                                aria-label="Tampilkan password"
                                title="Tampilkan / sembunyikan password"
                            >
                                <svg id="eyeOpenIcon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg id="eyeClosedIcon" style="display:none;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                                    <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                                    <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                                    <line x1="2" y1="2" x2="22" y2="22"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <button type="submit" class="login-button" id="loginSubmitBtn">
                        <span class="btn-spinner" aria-hidden="true"></span>
                        <span id="loginBtnText">Sign In</span>
                        <svg class="btn-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="5" y1="12" x2="19" y2="12"/>
                            <polyline points="12 5 19 12 12 19"/>
                        </svg>
                    </button>
                </form>

                <div class="card-footer">
                    <p class="helper-text">
                        Lupa password? Hubungi <strong>Owner Kedai Karo</strong> untuk reset akun.
                    </p>
                </div>
            </main>

        </div>

        <!-- BOTTOM BAR -->
        <footer class="bottom-bar">
            <span>Portal Operasional Internal &bull; Owner &amp; Kasir</span>
            <span>&copy; {{ date('Y') }} Kedai Karo New</span>
        </footer>

    </div>

    <script>
        (function () {
            // Password show/hide toggle
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const passwordInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeOpenIcon');
            const eyeClosed = document.getElementById('eyeClosedIcon');

            if (toggleBtn && passwordInput && eyeOpen && eyeClosed) {
                toggleBtn.addEventListener('click', function () {
                    const isHidden = passwordInput.type === 'password';
                    passwordInput.type = isHidden ? 'text' : 'password';
                    eyeOpen.style.display = isHidden ? 'none' : 'block';
                    eyeClosed.style.display = isHidden ? 'block' : 'none';
                    toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
                });
            }

            // Loading state on submit
            const loginForm = document.getElementById('loginForm');
            const submitBtn = document.getElementById('loginSubmitBtn');
            const btnText = document.getElementById('loginBtnText');

            if (loginForm && submitBtn && btnText) {
                loginForm.addEventListener('submit', function () {
                    if (loginForm.checkValidity()) {
                        submitBtn.disabled = true;
                        submitBtn.classList.add('is-loading');
                        btnText.textContent = 'Memproses...';
                    }
                });
            }

            // Live WIB clock in top bar
            const clockEl = document.getElementById('loginLiveClock');
            if (clockEl) {
                const updateClock = function () {
                    try {
                        const now = new Date();
                        const formatted = now.toLocaleTimeString('id-ID', {
                            timeZone: 'Asia/Jakarta',
                            hour: '2-digit',
                            minute: '2-digit',
                            second: '2-digit',
                            hour12: false
                        }).replace(/\./g, ':');
                        clockEl.textContent = formatted + ' WIB';
                    } catch (e) {
                        // fallback leaves server-rendered time intact
                    }
                };
                updateClock();
                setInterval(updateClock, 1000);
            }
        })();
    </script>

</body>
</html>
