<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101c2d">
    <meta name="description" content="Pantau ketersediaan tempat parkir IntelliGate secara langsung.">
    <title>IntelliGate — Smart Parking Experience</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #101c2d;
            --navy-soft: #172940;
            --navy-light: #22364d;
            --gold: #c9aa70;
            --gold-light: #e6d3a9;
            --ivory: #f7f5ef;
            --white: #fff;
            --text: #172438;
            --muted: #78818d;
            --line: #e9e5dc;
            --green: #258461;
            --amber: #b78638;
            --red: #bd5b5b;
            --shadow: 0 24px 70px rgba(16, 28, 45, .08);
        }

        * { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            margin: 0;
            background: var(--ivory);
            color: var(--text);
            font-family: 'DM Sans', Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }
        button { font: inherit; }

        .container {
            width: min(1180px, calc(100% - 64px));
            margin: auto;
        }

        /* NAVIGATION */

        .site-header {
            position: relative;
            z-index: 10;
            background: var(--navy);
            color: white;
            border-bottom: 1px solid rgba(255,255,255,.09);
        }

        .navbar {
            min-height: 84px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-mark {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(201,170,112,.65);
            border-radius: 13px;
            color: var(--gold-light);
            font-family: 'Manrope', sans-serif;
            font-size: 20px;
            font-weight: 800;
        }

        .brand-name {
            font-family: 'Manrope', sans-serif;
            font-size: 17px;
            font-weight: 800;
            letter-spacing: -.6px;
        }

        .brand-caption {
            margin-top: 3px;
            color: #9ca8b6;
            font-size: 9px;
            letter-spacing: 2px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 34px;
            color: #c2cad3;
            font-size: 12px;
        }

        .nav-links a {
            transition: color .2s;
        }

        .nav-links a:hover { color: var(--gold-light); }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #d8e0e7;
            font-size: 11px;
        }

        .live-indicator {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #5bd0a0;
            box-shadow: 0 0 0 5px rgba(91,208,160,.12);
        }

        /* HERO */

        .hero {
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(ellipse at 78% 45%, rgba(65,87,108,.28), transparent 38%),
                var(--navy);
            color: white;
            padding: 82px 0 125px;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 600px;
            height: 600px;
            right: -260px;
            top: -330px;
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 50%;
            box-shadow:
                0 0 0 65px rgba(255,255,255,.025),
                0 0 0 130px rgba(255,255,255,.02);
            pointer-events: none;
        }

        .hero-grid {
            position: relative;
            display: grid;
            grid-template-columns: 1.02fr .98fr;
            align-items: center;
            gap: 55px;
        }

        .eyebrow {
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--gold-light);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .eyebrow::before {
            content: "";
            width: 27px;
            height: 1px;
            background: var(--gold);
        }

        .hero h1 {
            margin: 25px 0 20px;
            max-width: 620px;
            font-family: 'Manrope', sans-serif;
            font-size: clamp(42px, 5.1vw, 66px);
            font-weight: 700;
            letter-spacing: -3.7px;
            line-height: 1.12;
        }

        .hero h1 span {
            color: var(--gold-light);
            font-weight: 500;
        }

        .hero-description {
            max-width: 480px;
            color: #b3bfcb;
            font-size: 14px;
            line-height: 1.9;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
            margin-top: 32px;
        }

        .button-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            min-height: 49px;
            padding: 0 22px;
            border: 1px solid var(--gold);
            border-radius: 7px;
            background: var(--gold);
            color: var(--navy);
            font-size: 12px;
            font-weight: 700;
            transition: .25s;
        }

        .button-primary:hover {
            background: var(--gold-light);
            transform: translateY(-2px);
        }

        .button-secondary {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            min-height: 49px;
            padding: 0 15px;
            color: #e0e5eb;
            font-size: 12px;
        }

        .button-secondary:hover { color: var(--gold-light); }

        .hero-footnote {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 38px;
            color: #8e9baa;
            font-size: 10px;
        }

        .hero-footnote span {
            color: var(--gold-light);
            font-size: 15px;
        }

        /* HERO VISUAL */

        .visual-wrap {
            position: relative;
            min-height: 390px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .visual-glow {
            position: absolute;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            background: rgba(201,170,112,.09);
            filter: blur(45px);
        }

        .parking-visual {
            position: relative;
            width: min(100%, 440px);
            padding: 25px;
            border: 1px solid rgba(255,255,255,.14);
            border-radius: 17px;
            background: linear-gradient(145deg, rgba(255,255,255,.105), rgba(255,255,255,.035));
            box-shadow: 0 35px 90px rgba(0,0,0,.2);
            backdrop-filter: blur(12px);
            transform: rotate(1deg);
            animation: floatCard 6s ease-in-out infinite;
        }

        @keyframes floatCard {
            0%, 100% { transform: translateY(0) rotate(1deg); }
            50% { transform: translateY(-9px) rotate(0deg); }
        }

        .visual-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,255,255,.12);
        }

        .visual-heading {
            font-family: 'Manrope', sans-serif;
            font-size: 12px;
            font-weight: 700;
        }

        .visual-subheading {
            margin-top: 5px;
            color: #98a6b5;
            font-size: 9px;
        }

        .visual-live {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #8fe0ba;
            font-size: 9px;
        }

        .visual-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 11px;
            padding: 21px 0;
        }

        .visual-slot {
            min-height: 100px;
            padding: 15px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 10px;
            background: rgba(8,19,32,.26);
        }

        .visual-slot-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #aab7c4;
            font-size: 9px;
        }

        .visual-slot-code {
            margin-top: 13px;
            color: white;
            font-family: 'Manrope', sans-serif;
            font-size: 25px;
            font-weight: 700;
        }

        .visual-slot-state {
            margin-top: 4px;
            color: #8fe0ba;
            font-size: 9px;
        }

        .visual-slot.is-reserved .visual-slot-state { color: #e4c17f; }
        .visual-slot.is-occupied .visual-slot-state { color: #ef9999; }

        .visual-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 17px;
            border-top: 1px solid rgba(255,255,255,.12);
            color: #9ba8b5;
            font-size: 9px;
        }

        .visual-bottom strong {
            color: var(--gold-light);
            font-size: 11px;
        }

        .floating-note {
            position: absolute;
            right: -12px;
            bottom: 25px;
            padding: 13px 16px;
            border: 1px solid rgba(201,170,112,.3);
            border-radius: 9px;
            background: #1b2d42;
            box-shadow: 0 15px 35px rgba(0,0,0,.2);
            color: #e8edf1;
            font-size: 10px;
        }

        .floating-note strong {
            display: block;
            margin-bottom: 4px;
            color: var(--gold-light);
            font-size: 14px;
        }

        /* CONTENT */

        .main-content {
            position: relative;
            z-index: 2;
            margin-top: -49px;
            padding-bottom: 85px;
        }

        .stats-panel {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 13px;
            background: white;
            box-shadow: var(--shadow);
        }

        .stat-item {
            position: relative;
            padding: 25px 28px;
        }

        .stat-item + .stat-item {
            border-left: 1px solid var(--line);
        }

        .stat-label {
            color: #89919b;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .stat-number {
            margin-top: 11px;
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: 36px;
            font-weight: 800;
            letter-spacing: -1.5px;
        }

        .stat-description {
            margin-top: 3px;
            color: #9ca3ab;
            font-size: 10px;
        }

        .stat-item.available .stat-number { color: var(--green); }
        .stat-item.reserved .stat-number { color: var(--amber); }
        .stat-item.occupied .stat-number { color: var(--red); }

        /* SECTION */

        .section-block { padding-top: 83px; }

        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 27px;
        }

        .section-kicker {
            color: #ad8950;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 2.5px;
        }

        .section-title {
            margin: 10px 0 0;
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: clamp(25px, 3vw, 34px);
            font-weight: 800;
            letter-spacing: -1.3px;
        }

        .section-description {
            margin: 9px 0 0;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .updated-label {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 13px;
            border: 1px solid var(--line);
            border-radius: 7px;
            background: rgba(255,255,255,.65);
            color: #7b8490;
            font-size: 10px;
            white-space: nowrap;
        }

        .updated-label::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--green);
        }

        /* PARKING SLOTS */

        .slots-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .slot-card {
            position: relative;
            overflow: hidden;
            min-height: 190px;
            padding: 22px;
            border: 1px solid var(--line);
            border-radius: 11px;
            background: white;
            transition: transform .25s, box-shadow .25s, border-color .25s;
        }

        .slot-card:hover {
            transform: translateY(-5px);
            border-color: #d8c49f;
            box-shadow: 0 17px 35px rgba(16,28,45,.07);
        }

        .slot-card::after {
            content: "";
            position: absolute;
            width: 100px;
            height: 100px;
            right: -48px;
            top: -48px;
            border: 1px solid currentColor;
            border-radius: 50%;
            opacity: .07;
            box-shadow: 0 0 0 15px currentColor;
        }

        .slot-card.available { color: var(--green); }
        .slot-card.reserved { color: var(--amber); }
        .slot-card.occupied { color: var(--red); }
        .slot-card.unknown { color: #78818d; }

        .slot-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .slot-caption {
            color: #9aa1a9;
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        .slot-symbol {
            display: grid;
            place-items: center;
            width: 34px;
            height: 34px;
            border: 1px solid currentColor;
            border-radius: 9px;
            font-size: 15px;
            opacity: .8;
        }

        .slot-code {
            margin-top: 20px;
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: 34px;
            font-weight: 800;
            letter-spacing: -1px;
        }

        .slot-status {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 12px;
            padding: 7px 10px;
            border-radius: 5px;
            background: currentColor;
            font-size: 9px;
            font-weight: 700;
        }

        .slot-status span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: currentColor;
            filter: brightness(.75);
        }

        .slot-status {
            background: color-mix(in srgb, currentColor 10%, white);
        }

        .slot-status span { background: currentColor; }

        .empty-state {
            grid-column: 1 / -1;
            padding: 45px 20px;
            border: 1px dashed #d8d3c8;
            border-radius: 11px;
            background: rgba(255,255,255,.6);
            color: var(--muted);
            text-align: center;
            font-size: 12px;
        }

        /* HOW IT WORKS */

        .info-section {
            display: grid;
            grid-template-columns: .9fr 1.1fr;
            gap: 65px;
            align-items: center;
            margin-top: 95px;
            padding: 48px;
            border: 1px solid #e7e1d5;
            border-radius: 14px;
            background: #efede6;
        }

        .info-heading h2 {
            margin: 13px 0;
            color: var(--navy);
            font-family: 'Manrope', sans-serif;
            font-size: 29px;
            line-height: 1.25;
            letter-spacing: -1.2px;
        }

        .info-heading p {
            color: #78818d;
            font-size: 12px;
            line-height: 1.9;
        }

        .info-steps {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }

        .info-step {
            min-height: 130px;
            padding: 20px;
            border: 1px solid #e4ded2;
            border-radius: 9px;
            background: rgba(255,255,255,.75);
        }

        .step-number {
            color: #b28d52;
            font-family: 'Manrope', sans-serif;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 1px;
        }

        .step-title {
            margin-top: 13px;
            color: var(--navy);
            font-size: 12px;
            font-weight: 700;
        }

        .step-description {
            margin-top: 7px;
            color: #89919b;
            font-size: 10px;
            line-height: 1.7;
        }

        /* FOOTER */

        .site-footer {
            background: var(--navy);
            color: white;
        }

        .footer-main {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
            padding: 38px 0;
        }

        .footer-brand {
            font-family: 'Manrope', sans-serif;
            font-size: 16px;
            font-weight: 800;
        }

        .footer-tagline {
            margin-top: 7px;
            color: #929eac;
            font-size: 10px;
        }

        .footer-right {
            color: #9ba7b5;
            font-size: 10px;
            text-align: right;
            line-height: 1.8;
        }

        .footer-bottom {
            padding: 17px 0;
            border-top: 1px solid rgba(255,255,255,.1);
            color: #778596;
            font-size: 9px;
        }

        /* ANIMATION */

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .hero-copy { animation: fadeUp .7s ease both; }
        .visual-wrap { animation: fadeUp .9s ease both; }
        .stat-item { animation: fadeUp .6s ease both; }

        /* RESPONSIVE */

        @media (max-width: 950px) {
            .hero-grid { gap: 25px; }
            .hero h1 { font-size: 48px; }
            .visual-wrap { min-height: 340px; }
            .parking-visual { padding: 19px; }
            .info-section { gap: 30px; padding: 32px; }
        }

        @media (max-width: 760px) {
            .container { width: min(100% - 38px, 560px); }

            .navbar { min-height: 72px; }
            .nav-links { display: none; }

            .hero { padding: 58px 0 90px; }
            .hero-grid { grid-template-columns: 1fr; gap: 28px; }
            .hero h1 { max-width: 540px; font-size: clamp(41px, 9vw, 58px); }
            .hero-description { font-size: 13px; }

            .visual-wrap { min-height: 340px; }
            .parking-visual { width: min(100%, 460px); }
            .floating-note { right: -4px; }

            .stats-panel { grid-template-columns: repeat(2, 1fr); }
            .stat-item { padding: 20px; }
            .stat-item:nth-child(3) { border-left: 0; border-top: 1px solid var(--line); }
            .stat-item:nth-child(4) { border-top: 1px solid var(--line); }

            .section-block { padding-top: 65px; }
            .slots-grid { grid-template-columns: repeat(2, 1fr); }

            .info-section { grid-template-columns: 1fr; margin-top: 65px; }
        }

        @media (max-width: 480px) {
            .container { width: calc(100% - 30px); }

            .brand-name { font-size: 15px; }
            .brand-caption { font-size: 8px; }
            .nav-right { font-size: 9px; }

            .hero { padding-top: 48px; }
            .hero h1 { font-size: 42px; letter-spacing: -2.5px; }
            .hero-description { font-size: 12px; }
            .hero-actions { gap: 5px; }
            .button-primary { min-height: 45px; padding: 0 15px; font-size: 11px; }
            .button-secondary { min-height: 45px; font-size: 11px; }

            .visual-wrap { min-height: 300px; }
            .parking-visual { padding: 15px; }
            .visual-slot { min-height: 88px; padding: 12px; }
            .visual-slot-code { font-size: 22px; }
            .floating-note { bottom: 7px; font-size: 9px; }

            .stat-item { padding: 17px; }
            .stat-number { font-size: 31px; }
            .stat-label { font-size: 8px; }

            .section-heading { align-items: start; flex-direction: column; }
            .section-title { font-size: 27px; }
            .updated-label { font-size: 9px; }

            .slots-grid { gap: 10px; }
            .slot-card { min-height: 170px; padding: 16px; }
            .slot-code { font-size: 29px; }

            .info-section { padding: 23px; }
            .info-heading h2 { font-size: 25px; }
            .info-steps { gap: 9px; }
            .info-step { min-height: 125px; padding: 14px; }

            .footer-main { align-items: start; flex-direction: column; gap: 20px; }
            .footer-right { text-align: left; }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>
<header class="site-header">
    <div class="container navbar">
        <a href="/" class="brand">
            <div class="brand-mark">P</div>
            <div>
                <div class="brand-name">IntelliGate</div>
                <div class="brand-caption">SMART PARKING SYSTEM</div>
            </div>
        </a>

        <nav class="nav-links">
            <a href="#home">Beranda</a>
            <a href="#availability">Ketersediaan</a>
            <a href="#how-it-works">Cara Kerja</a>
        </nav>

        <div class="nav-right">
            <span class="live-indicator"></span>
            <span>Live Parking Information</span>
        </div>
    </div>
</header>

<section class="hero" id="home">
    <div class="container hero-grid">
        <div class="hero-copy">
            <div class="eyebrow">A smarter way to park</div>

            <h1>
                Parkir lebih mudah.
                <span>Waktu lebih berharga.</span>
            </h1>

            <p class="hero-description">
                Temukan ketersediaan ruang parkir dengan lebih praktis.
                IntelliGate membantu memberikan informasi kondisi slot
                parkir secara langsung sebelum Anda memasuki area parkir.
            </p>

            <div class="hero-actions">
                <a href="#availability" class="button-primary">
                    Lihat Ketersediaan
                    <span aria-hidden="true">↗</span>
                </a>

                <a href="#how-it-works" class="button-secondary">
                    Pelajari sistem <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="hero-footnote">
                <span>✦</span>
                Informasi parkir terintegrasi dalam satu sistem.
            </div>
        </div>

        <div class="visual-wrap" aria-label="Ilustrasi ketersediaan slot parkir">
            <div class="visual-glow"></div>

            <div class="parking-visual">
                <div class="visual-top">
                    <div>
                        <div class="visual-heading">Parking Overview</div>
                        <div class="visual-subheading">SMART PARKING MONITOR</div>
                    </div>
                    <div class="visual-live">
                        <span class="live-indicator"></span>
                        LIVE STATUS
                    </div>
                </div>

                <div class="visual-grid">
                    <div class="visual-slot">
                        <div class="visual-slot-top"><span>SPACE 01</span><span>01</span></div>
                        <div class="visual-slot-code">A1</div>
                        <div class="visual-slot-state">● Available</div>
                    </div>

                    <div class="visual-slot is-occupied">
                        <div class="visual-slot-top"><span>SPACE 02</span><span>02</span></div>
                        <div class="visual-slot-code">A2</div>
                        <div class="visual-slot-state">● Occupied</div>
                    </div>

                    <div class="visual-slot is-reserved">
                        <div class="visual-slot-top"><span>SPACE 03</span><span>03</span></div>
                        <div class="visual-slot-code">A3</div>
                        <div class="visual-slot-state">● Reserved</div>
                    </div>

                    <div class="visual-slot">
                        <div class="visual-slot-top"><span>SPACE 04</span><span>04</span></div>
                        <div class="visual-slot-code">A4</div>
                        <div class="visual-slot-state">● Available</div>
                    </div>
                </div>

                <div class="visual-bottom">
                    <span>SMART PARKING SYSTEM</span>
                    <strong>4 Parking Spaces</strong>
                </div>
            </div>

            <div class="floating-note">
                <strong>Real-time</strong>
                Parking information
            </div>
        </div>
    </div>
</section>

<main class="container main-content">

    <section class="stats-panel" aria-label="Ringkasan kapasitas parkir">
        <article class="stat-item">
            <div class="stat-label">TOTAL KAPASITAS</div>
            <div class="stat-number" id="totalSlots">{{ $totalSlots }}</div>
            <div class="stat-description">Seluruh slot parkir</div>
        </article>

        <article class="stat-item available">
            <div class="stat-label">TERSEDIA</div>
            <div class="stat-number" id="availableSlots">{{ $availableSlots }}</div>
            <div class="stat-description">Siap digunakan</div>
        </article>

        <article class="stat-item reserved">
            <div class="stat-label">DIALOKASIKAN</div>
            <div class="stat-number" id="reservedSlots">{{ $reservedSlots }}</div>
            <div class="stat-description">Menunggu kendaraan</div>
        </article>

        <article class="stat-item occupied">
            <div class="stat-label">TERISI</div>
            <div class="stat-number" id="occupiedSlots">{{ $occupiedSlots }}</div>
            <div class="stat-description">Sedang digunakan</div>
        </article>
    </section>

    <section class="section-block" id="availability">
        <div class="section-heading">
            <div>
                <div class="section-kicker">PARKING AVAILABILITY</div>
                <h2 class="section-title">Temukan slot tersedia.</h2>
                <p class="section-description">
                    Pantau kondisi setiap ruang parkir melalui informasi status berikut.
                </p>
            </div>

            <div class="updated-label" id="lastUpdated">
                Memuat informasi...
            </div>
        </div>

        <div class="slots-grid" id="parkingSlots">
            @forelse($slots as $slot)
                @php
                    $status = strtolower($slot->status);
                    $labels = [
                        'available' => 'Tersedia',
                        'reserved' => 'Dialokasikan',
                        'occupied' => 'Terisi'
                    ];
                    $icons = [
                        'available' => '✓',
                        'reserved' => '◷',
                        'occupied' => '×'
                    ];
                    $label = $labels[$status] ?? 'Tidak diketahui';
                    $icon = $icons[$status] ?? '?';
                    $class = in_array($status, ['available', 'reserved', 'occupied'])
                        ? $status : 'unknown';
                @endphp

                <article class="slot-card {{ $class }}">
                    <div class="slot-card-top">
                        <div class="slot-caption">PARKING SPACE</div>
                        <div class="slot-symbol">{{ $icon }}</div>
                    </div>

                    <div class="slot-code">{{ $slot->slot_code }}</div>

                    <div class="slot-status">
                        <span></span>{{ $label }}
                    </div>
                </article>
            @empty
                <div class="empty-state">Belum ada data slot parkir.</div>
            @endforelse
        </div>
    </section>

        <section class="info-section" id="how-it-works">
        <div class="info-heading">
            <div class="section-kicker">SIMPLE PARKING EXPERIENCE</div>
            <h2>Mulai Parkir dengan Mudah</h2>
            <p>
                Nikmati proses parkir yang lebih praktis melalui dua pilihan akses.
                Ikuti langkah sederhana berikut untuk memulai perjalanan parkir Anda.
            </p>
        </div>

        <div class="info-steps">
            <article class="info-step">
                <div class="step-number">01 / ACCESS</div>
                <div class="step-title">Pilih Jalur Masuk</div>
                <div class="step-description">
                    Pengguna terdaftar cukup memindai kartu RFID.
                    Pengunjung tamu dapat menggunakan layanan Guest Parking.
                </div>
            </article>

            <article class="info-step">
                <div class="step-number">02 / SLOT</div>
                <div class="step-title">Dapatkan Slot Parkir</div>
                <div class="step-description">
                    Pengguna RFID memilih slot yang tersedia melalui layar.
                    Untuk tamu, sistem menentukan slot secara otomatis dan menyediakan tiket digital.
                </div>
            </article>

            <article class="info-step">
                <div class="step-number">03 / PARK</div>
                <div class="step-title">Masuk dan Parkir</div>
                <div class="step-description">
                    Setelah akses masuk diberikan, arahkan kendaraan ke slot yang ditentukan.
                    Sensor akan memperbarui status parkir secara otomatis.
                </div>
            </article>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="container footer-main">
        <div>
            <div class="footer-brand">IntelliGate.</div>
            <div class="footer-tagline">A smarter way to manage parking spaces.</div>
        </div>

        <div class="footer-right">
            SMART PARKING SYSTEM<br>
            Digital Parking Information Platform
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            © {{ date('Y') }} IntelliGate System. All rights reserved.
        </div>
    </div>
</footer>

<script>
const statusUrl = @json(route('parking.status'));

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    })[char]);
}

function renderSlots(slots) {
    const labels = {
        AVAILABLE: ['Tersedia', 'available', '✓'],
        RESERVED: ['Dialokasikan', 'reserved', '◷'],
        OCCUPIED: ['Terisi', 'occupied', '×']
    };

    const container = document.getElementById('parkingSlots');

    if (!slots.length) {
        container.innerHTML = '<div class="empty-state">Belum ada data slot parkir.</div>';
        return;
    }

    container.innerHTML = slots.map(slot => {
        const item = labels[slot.status] || ['Tidak diketahui', 'unknown', '?'];

        return `
            <article class="slot-card ${item[1]}">
                <div class="slot-card-top">
                    <div class="slot-caption">PARKING SPACE</div>
                    <div class="slot-symbol">${item[2]}</div>
                </div>
                <div class="slot-code">${escapeHtml(slot.slot_code)}</div>
                <div class="slot-status"><span></span>${item[0]}</div>
            </article>
        `;
    }).join('');
}

async function refreshParkingStatus() {
    try {
        const response = await fetch(statusUrl, {
            headers: { 'Accept': 'application/json' },
            cache: 'no-store'
        });

        if (!response.ok) {
            throw new Error('Gagal mengambil status parkir');
        }

        const data = await response.json();

        if (!data.success || !data.counts || !Array.isArray(data.slots)) {
            throw new Error('Format data parkir tidak valid');
        }

        document.getElementById('totalSlots').textContent = data.counts.total;
        document.getElementById('availableSlots').textContent = data.counts.available;
        document.getElementById('reservedSlots').textContent = data.counts.reserved;
        document.getElementById('occupiedSlots').textContent = data.counts.occupied;

        renderSlots(data.slots);

        document.getElementById('lastUpdated').textContent =
            'Diperbarui ' + new Date(data.updated_at).toLocaleTimeString('id-ID');

    } catch (error) {
        document.getElementById('lastUpdated').textContent =
            'Pembaruan tertunda';
    }
}

refreshParkingStatus();
setInterval(refreshParkingStatus, 10000);
</script>
</body>
</html>