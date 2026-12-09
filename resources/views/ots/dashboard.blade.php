<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>IntelliGate | OTS</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])


    <style>
        :root {
            --navy: #19283e;
            --gold: #b49360;
            --paper: #f6f4ef;
            --green: #438365;
            --red: #b86b68;
            --amber: #ad8549;
            --white: #fffefa;
            --border: #eae6dd;
            --muted: #85878b;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--paper);
            color: var(--navy);
            font-family: "Segoe UI", Arial, sans-serif;
        }

        button { font: inherit; }

        .app {
            width: 100%;
            max-width: 1180px;
            margin: auto;
            padding: 26px;
        }

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
        }

        .brand-mark {
            width: 48px;
            height: 48px;
            display: grid;
            place-items: center;
            border-radius: 15px;
            background: var(--navy);
            color: white;
            font-size: 23px;
        }

        .brand-name {
            font-size: 17px;
            font-weight: 900;
            letter-spacing: -.04em;
        }

        .eyebrow {
            color: var(--gold);
            font-size: 9px;
            font-weight: 900;
            letter-spacing: .18em;
        }

        .system-info {
            text-align: right;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .1em;
        }

        .live-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            margin-right: 6px;
            border-radius: 50%;
            background: var(--green);
        }

        .clock {
            margin-top: 6px;
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: .04em;
        }

        .hero {
            padding: 35px 0 25px;
        }

        .hero h1 {
            margin: 10px 0;
            font-size: clamp(32px, 5vw, 48px);
            line-height: 1.05;
            letter-spacing: -.06em;
            font-weight: 900;
        }

        .hero h1 span { color: var(--gold); }

        .muted {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 13px;
            margin-bottom: 24px;
        }

        .stat {
            padding: 17px;
            border: 1px solid var(--border);
            border-radius: 17px;
            background: var(--white);
        }

        .stat-label {
            color: var(--muted);
            font-size: 9px;
            font-weight: 900;
            letter-spacing: .12em;
        }

        .stat-number {
            margin-top: 8px;
            font-size: 30px;
            font-weight: 900;
            letter-spacing: -.05em;
        }

        .section-heading {
            margin: 28px 0 13px;
        }

        .section-heading h2 {
            margin: 0 0 5px;
            font-size: 17px;
            font-weight: 900;
            letter-spacing: -.03em;
        }

        .parking-map-wrap {
            width: 100%;
            overflow: hidden;
            border: 1px solid var(--border);
            border-radius: 20px;
            background: #2c4c1e;
        }

        .parking-map {
            position: relative;
            width: 100%;
            height: auto;
            aspect-ratio: 1200 / 900;
            display: block;
            flex: 0 0 auto;
        }

        .parking-map-art {
            position: absolute;
            inset: 0;
            display: block;
            width: 100%;
            height: 100%;
            object-fit: fill;
            pointer-events: none;
        }

        .map-slot {
            position: absolute;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 7px;
            padding: 8px 3px;
            overflow: hidden;
            border: 2px solid rgba(67, 131, 101, .8);
            border-radius: 7px;
            background: rgba(67, 131, 101, .12);
            color: #fff;
            cursor: not-allowed;
            appearance: none;
            -webkit-tap-highlight-color: transparent;
            transition: background .18s ease, border-color .18s ease;
        }

        .map-slot.available {
            border-color: rgba(67, 131, 101, .9);
            background: rgba(67, 131, 101, .10);
            cursor: not-allowed;
        }

        .map-slot.selectable {
            cursor: pointer;
        }

        .map-slot.selectable:hover,
        .map-slot.selectable:focus-visible {
            outline: none;
            border-color: #8fe0b1;
            background: rgba(67, 131, 101, .3);
        }

        .map-slot.selected {
            border: 4px solid #52a7ff;
            background: rgba(45, 130, 235, .35);
            box-shadow: inset 0 0 0 2px rgba(255,255,255,.45);
        }

        .map-slot.reserved {
            border-color: #e7b84d;
            background: rgba(231, 184, 77, .30);
            cursor: not-allowed;
        }

        .map-slot.occupied {
            border-color: #d77872;
            background: rgba(190, 70, 65, .20);
            cursor: not-allowed;
        }

        .map-slot-label,
        .map-slot-status {
            position: relative;
            z-index: 3;
            color: #fff;
            font-weight: 900;
            text-align: center;
            text-shadow: 0 1px 4px rgba(0,0,0,.9);
            pointer-events: none;
        }

        .map-slot-label {
            font-size: clamp(11px, 1.7vw, 21px);
            letter-spacing: .02em;
        }

        .map-slot-status {
            font-size: clamp(7px, .85vw, 10px);
            letter-spacing: .04em;
        }

        .slot-car {
            position: absolute;
            z-index: 1;
            inset: 5% 5%;
            width: 90%;
            height: 90%;
            object-fit: contain;
            pointer-events: none;
        }

        .slot-car[hidden] { display: none; }

        .parking-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 18px;
            margin-top: 13px;
            color: var(--muted);
            font-size: 10px;
            font-weight: 800;
        }

        .legend-item { display: inline-flex; align-items: center; gap: 7px; }
        .legend-dot { width: 9px; height: 9px; border-radius: 50%; }
        .legend-dot.available { background: var(--green); }
        .legend-dot.selected { background: #3989df; }
        .legend-dot.reserved { background: #e7b84d; }
        .legend-dot.occupied { background: var(--red); }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
            margin-top: 25px;
        }

        .panel {
            padding: 22px;
            border: 1px solid var(--border);
            border-radius: 20px;
            background: var(--white);
        }

        .panel-title {
            margin: 0 0 6px;
            font-size: 17px;
            font-weight: 900;
            letter-spacing: -.03em;
        }

        .instruction {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px;
            margin-top: 18px;
            border: 1px solid #e9e5dc;
            border-radius: 16px;
            background: #fffefa;
        }

        .instruction-icon {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 14px;
            background: #f3ecdf;
            color: var(--gold);
            font-size: 20px;
        }

        .instruction strong {
            display: block;
            margin-bottom: 4px;
            font-size: 12px;
        }

        .member-panel {
            display: none;
            margin-top: 16px;
            padding: 17px;
            border: 1px solid var(--border);
            border-radius: 16px;
            background: #fffefa;
        }

        .member-panel.active { display: block; }

        .member-name {
            margin: 7px 0;
            font-size: 23px;
            font-weight: 900;
            letter-spacing: -.04em;
        }

        .member-meta {
            color: var(--muted);
            font-size: 11px;
            line-height: 1.9;
        }

        .member-selection-info {
            margin-top: 13px;
            padding: 12px 14px;
            border: 1px solid #dce8f5;
            border-radius: 12px;
            background: #f1f6fc;
            color: var(--navy);
            font-size: 12px;
            line-height: 1.7;
        }

        .member-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-top: 13px;
        }

        .action-button {
            min-height: 43px;
            padding: 10px 16px;
            border: 0;
            border-radius: 12px;
            background: var(--navy);
            color: white;
            cursor: pointer;
            font-size: 11px;
            font-weight: 800;
        }

        .action-button.secondary {
            border: 1px solid var(--border);
            background: white;
            color: var(--navy);
        }

        .action-button:disabled {
            opacity: .5;
            cursor: wait;
        }

        .member-message {
            display: none;
            margin-top: 12px;
            padding: 11px;
            border-radius: 10px;
            background: #f8eeee;
            color: var(--red);
            font-size: 11px;
            line-height: 1.6;
        }

        .member-message.active { display: block; }

        .footer {
            padding: 28px 0 10px;
            color: var(--muted);
            text-align: center;
            font-size: 9px;
            font-weight: 800;
            letter-spacing: .14em;
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 50;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: rgba(17, 27, 43, .78);
            backdrop-filter: blur(8px);
        }

        .modal.active { display: flex; }

        .ticket {
            width: 100%;
            max-width: 390px;
            max-height: 92vh;
            overflow-y: auto;
            padding: 25px 21px;
            border-radius: 24px;
            background: var(--white);
            text-align: center;
        }

        .qr-frame {
            width: 248px;
            height: 248px;
            max-width: 100%;
            margin: 20px auto;
            padding: 12px;
            display: grid;
            place-items: center;
            border: 1px solid #eee8dc;
            border-radius: 17px;
            background: white;
        }

        @media (max-width: 760px) {
            .app { padding: 18px; }
            .stats { grid-template-columns: repeat(2, 1fr); }
            .service-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 400px) {
            .system-info { font-size: 8px; }
            .brand-name { font-size: 14px; }
            .parking-map-wrap { border-radius: 12px; }
            .map-slot { border-width: 1px; border-radius: 4px; gap: 3px; padding: 3px 1px; }
            .map-slot.selected { border-width: 2px; }
        }


        /* =========================================
        OTS TOUCHSCREEN - MOBILE PORTRAIT
        ========================================= */

        @media (max-width: 760px) and (orientation: portrait) {
            html,
            body {
                width: 100%;
                height: 100%;
                min-height: 0;
                overflow: hidden;
                overscroll-behavior: none;
            }

            .app {
                width: 100%;
                max-width: none;
                height: 100vh;
                height: 100dvh;
                min-height: 0;
                padding: 10px;
                margin: 0;
                display: flex;
                flex-direction: column;
                gap: 8px;
                overflow: hidden;
            }

            /* HEADER */
            .header {
                flex: 0 0 auto;
                padding: 0 0 8px;
                gap: 8px;
            }

            .brand {
                gap: 8px;
            }

            .brand-mark {
                width: 36px;
                height: 36px;
                border-radius: 10px;
                font-size: 18px;
            }

            .brand-name {
                font-size: 13px;
            }

            .eyebrow {
                font-size: 8px;
            }

            .system-info {
                font-size: 8px;
            }

            .clock {
                margin-top: 3px;
                font-size: 11px;
            }

            /* HERO DISEMBUNYIKAN */
            .hero {
                display: none;
            }

            /* STATISTIK */
            .stats {
                flex: 0 0 auto;
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 5px;
                margin: 0;
            }

            .stat {
                min-width: 0;
                padding: 7px 4px;
                border-radius: 10px;
                text-align: center;
            }

            .stat-label {
                font-size: 7px;
                letter-spacing: 0;
                white-space: nowrap;
            }

            .stat-number {
                margin-top: 3px;
                font-size: 21px;
            }

            /* DENAH PARKIR */
            .parking-section {
                flex: 0 0 auto;
                min-height: 0;
                display: flex;
                flex-direction: column;
            }

            .section-heading {
                flex: 0 0 auto;
                margin: 2px 0 6px;
            }

            .section-heading h2 {
                font-size: 14px;
                margin-bottom: 2px;
            }

            .section-heading .muted {
                font-size: 9px;
                line-height: 1.3;
            }

            .parking-map-wrap {
                flex: 0 0 auto;
                width: 100%;
                min-height: 0;
                overflow: hidden;
                display: block;
                border-radius: 12px;
            }

            .parking-map {
                position: relative;
                width: 100%;
                height: auto;
                aspect-ratio: 1200 / 900;
                display: block;
                flex: 0 0 auto;
            }

            .parking-map-art {
                position: absolute;
                inset: 0;
                display: block;
                width: 100%;
                height: 100%;
                object-fit: fill;
                pointer-events: none;
            }

            .map-slot {
                gap: 3px;
                padding: 3px 1px;
                border-width: 1px;
                border-radius: 4px;
            }

            .map-slot.selected {
                border-width: 3px;
            }

            .map-slot-label {
                font-size: clamp(10px, 3vw, 16px);
            }

            .map-slot-status {
                font-size: clamp(6px, 1.7vw, 9px);
            }

            .parking-legend {
                flex: 0 0 auto;
                justify-content: center;
                gap: 5px 12px;
                margin-top: 6px;
                font-size: 8px;
            }

            .legend-dot {
                width: 7px;
                height: 7px;
            }

            /* PANEL LAYANAN */
            .service-grid {
                flex: 0 0 auto;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 7px;
                margin: 0;
            }

            .panel {
                min-width: 0;
                padding: 9px;
                border-radius: 12px;
                overflow: hidden;
            }

            .panel-title {
                margin-bottom: 3px;
                font-size: 13px;
            }

            .panel > .muted {
                font-size: 9px;
                line-height: 1.4;
                margin: 3px 0;
            }

            .instruction {
                gap: 7px;
                padding: 7px;
                margin-top: 7px;
                border-radius: 9px;
            }

            .instruction-icon {
                width: 29px;
                height: 29px;
                border-radius: 8px;
                font-size: 14px;
            }

            .instruction strong {
                margin-bottom: 2px;
                font-size: 9px;
            }

            .instruction .muted {
                font-size: 8px;
                line-height: 1.3;
            }

            .member-panel {
                margin-top: 7px;
                padding: 7px;
                border-radius: 9px;
            }

            .member-name {
                margin: 3px 0;
                font-size: 15px;
            }

            .member-meta {
                font-size: 8px;
                line-height: 1.5;
            }

            .member-selection-info {
                margin-top: 5px;
                padding: 6px;
                font-size: 8px;
                line-height: 1.4;
            }

            .member-actions {
                gap: 5px;
                margin-top: 6px;
            }

            .action-button {
                min-height: 34px;
                padding: 7px 9px;
                border-radius: 8px;
                font-size: 9px;
            }

            .member-message {
                margin-top: 5px;
                padding: 6px;
                font-size: 8px;
            }

            .member-success {
                margin-top: 7px;
                padding: 7px;
            }

            /* FOOTER TIDAK DIPERLUKAN DI TOUCHSCREEN */
            .footer {
                display: none;
            }
        }

        /* HP DENGAN TINGGI LAYAR PENDEK */
        @media (max-width: 760px) and (orientation: portrait) and (max-height: 740px) {
            .app {
                padding: 7px;
                gap: 5px;
            }

            .header {
                padding-bottom: 5px;
            }

            .stat {
                padding: 5px 3px;
            }

            .stat-number {
                font-size: 18px;
            }

            .panel {
                padding: 7px;
            }

            .parking-legend {
                margin-top: 4px;
            }
        }

            /* MOBILE: AKTIFKAN VERTICAL SCROLL */
    @media (max-width: 760px) and (orientation: portrait) {

        html,
        body {
            width: 100%;
            height: auto;
            min-height: 100%;
            overflow-x: hidden;
            overflow-y: auto;
            overscroll-behavior-y: auto;
        }

        .app {
            width: 100%;
            height: auto;
            min-height: 100dvh;
            overflow: visible;
            display: flex;
            flex-direction: column;
        }

        .parking-section {
            flex: 0 0 auto;
            min-height: auto;
        }

        .parking-map-wrap {
            flex: 0 0 auto;
            width: 100%;
            overflow: hidden;
        }

        .parking-map {
            position: relative;
            width: 100%;
            height: auto;
            aspect-ratio: 1200 / 900;
            display: block;
        }

        .parking-map-art {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: fill;
        }

        .service-grid {
            flex: 0 0 auto;
        }
    }

        /* GUEST PARKING */
    .guest-message {
        display: none;
        margin-top: 10px;
        padding: 10px;
        border-radius: 10px;
        background: #faf3e5;
        color: #76551d;
        font-size: 11px;
        line-height: 1.5;
    }

    .guest-message.active {
        display: block;
    }

    .guest-modal {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 16px;
        background: rgba(12, 18, 29, .78);
        overflow-y: auto;
    }

    .guest-modal.active {
        display: flex;
    }

    .guest-ticket-card {
        width: 100%;
        max-width: 390px;
        max-height: 95%;
        overflow-y: auto;
        padding: 24px;
        border-radius: 20px;
        background: #fff;
        text-align: center;
        box-shadow: 0 20px 60px rgba(0,0,0,.25);
    }

    .guest-qr-frame {
        width: 248px;
        max-width: 100%;
        min-height: 248px;
        margin: 18px auto;
        padding: 12px;
        display: grid;
        place-items: center;
        border: 1px solid #eee8dc;
        border-radius: 14px;
        background: #fff;
    }

    #guestQr img,
    #guestQr canvas {
        display: block;
        max-width: 100%;
        height: auto;
        margin: auto;
    }

    .guest-ticket-status {
        margin-top: 12px;
        padding: 10px;
        border-radius: 10px;
        background: #f7f5ef;
        color: #665638;
        font-size: 11px;
        line-height: 1.5;
    }

/* IntelliGate-ENTRY-EXIT-PANELS */
.service-flow-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-top: 18px;
}

.service-flow-card {
    min-width: 0;
    padding: 15px;
    border: 1px solid var(--border);
    border-radius: 14px;
    background: #faf9f6;
    display: flex;
    flex-direction: column;
    gap: 9px;
}

.service-flow-icon {
    width: 34px;
    height: 34px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    background: #19283e;
    color: #e6c88f;
    font-size: 21px;
    font-weight: 800;
}

.service-flow-card strong {
    display: block;
    color: var(--navy);
    font-size: 13px;
    margin-bottom: 5px;
}

.service-flow-card span {
    display: block;
    color: #747b85;
    font-size: 11px;
    line-height: 1.5;
}

.service-flow-card small {
    color: #9a7944;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: .6px;
    margin-top: auto;
}

.scanner-test-label {
    margin-top: 18px;
    color: #9a7944;
    font-size: 10px;
    font-weight: 900;
    letter-spacing: 1px;
}

.scanner-test-description {
    margin-top: 5px;
    font-size: 11px;
    line-height: 1.5;
}

@media (max-width: 600px) {
    .service-flow-grid {
        gap: 7px;
        margin-top: 10px;
    }

    .service-flow-card {
        padding: 9px;
        gap: 6px;
    }

    .service-flow-icon {
        width: 27px;
        height: 27px;
        font-size: 17px;
    }

    .service-flow-card strong {
        font-size: 10px;
    }

    .service-flow-card span {
        font-size: 8px;
    }

    .service-flow-card small {
        font-size: 7px;
    }

    .scanner-test-label {
        margin-top: 10px;
        font-size: 8px;
    }

    .scanner-test-description {
        font-size: 8px;
    }
}
/* TOUCHSCREEN INSTRUCTION */
.instruction > div:last-child {
    flex: 1;
    min-width: 0;
}

.instruction strong {
    white-space: nowrap;
}

.instruction .muted {
    display: block;
    line-height: 1.4;
}

@media (max-width: 600px) {
    .instruction {
        flex-direction: row;
        align-items: center;
        gap: 10px;
        padding: 10px;
    }

    .instruction strong {
        font-size: 10px;
    }

    .instruction .muted {
        font-size: 9px;
    }
}
</style>
</head>

<body>

<div
    class="app"
    id="parkingApp"
    data-rfid-url="{{ route('ots.rfid-event') }}"
    data-select-url="{{ route('ots.select-slot') }}" data-guest-url="{{ route('ots.guest-ticket.create') }}" data-guest-event-url="{{ route('ots.guest-entry-event') }}"
>
    <header class="header">
        <div class="brand">
            <div class="brand-mark">&#x2311;</div>
            <div>
                <div class="brand-name">IntelliGate</div>
                <div class="eyebrow">OPERATIONAL TOUCHSCREEN</div>
            </div>
        </div>

        <div class="system-info">
            <div><span class="live-dot"></span>SYSTEM ONLINE</div>
            <div class="clock" id="clock">--:--:--</div>
        </div>
    </header>

    <section class="hero">
        <div class="eyebrow">WELCOME TO IntelliGate</div>
        <h1>Your Space.<br><span>Your Comfort.</span></h1>
        <p class="muted">
            Silakan gunakan layar ini untuk memulai proses parkir.
            Pilih layanan sesuai jenis pengunjung.
        </p>
    </section>

    <section class="stats">
        <div class="stat">
            <div class="stat-label">TOTAL PARKING SLOTS</div>
            <div class="stat-number" id="totalCount">{{ $totalSlots }}</div>
        </div>
        <div class="stat">
            <div class="stat-label">AVAILABLE NOW</div>
            <div class="stat-number" id="availableCount">{{ $availableSlots }}</div>
        </div>
        <div class="stat">
            <div class="stat-label">RESERVED</div>
            <div class="stat-number" id="reservedCount">{{ $reservedSlots }}</div>
        </div>
        <div class="stat">
            <div class="stat-label">OCCUPIED</div>
            <div class="stat-number" id="occupiedCount">{{ $occupiedSlots }}</div>
        </div>
    </section>

    <section class="parking-section">
        <div class="section-heading">
            <h2>Denah Parkir</h2>
            <div class="muted">
                Sentuh slot hijau setelah kartu RFID berhasil divalidasi.
            </div>
        </div>

        @php
            // Urutan: left, top, width, height
            $slotPositions = [
                'A1' => ['15%', '35%', '18%', '36%'],
                'A2' => ['32.5%', '35%', '18%', '36%'],
                'A3' => ['50%', '35%', '18%', '36%'],
                'A4' => ['67.5%', '35%', '18%', '36%'],
            ];
        @endphp

        <div class="parking-map-wrap">
            <div class="parking-map" id="parkingMap">
                <img
                    src="{{ asset('images/parking-map.svg') }}"
                    class="parking-map-art"
                    alt="Denah area parkir IntelliGate"
                >

                @foreach ($slots as $slot)
                    @php
                        $position = $slotPositions[$slot->slot_code] ?? ['0%', '0%', '0%', '0%'];
                        $status = strtolower($slot->status);
                    @endphp

                    <button
                        type="button"
                        class="map-slot {{ $status }}"
                        id="slot-{{ $slot->slot_code }}"
                        data-slot="{{ $slot->slot_code }}"
                        data-status="{{ $slot->status }}"
                        aria-label="Slot {{ $slot->slot_code }}: {{ $slot->status }}"
                        style="
                            left: {{ $position[0] }};
                            top: {{ $position[1] }};
                            width: {{ $position[2] }};
                            height: {{ $position[3] }};
                        "
                        disabled
                    >
                        <span class="map-slot-label">{{ $slot->slot_code }}</span>
                        <span class="map-slot-status">{{ $slot->status }}</span>
                        <img
                            src="{{ asset('images/car-top.svg') }}"
                            class="slot-car"
                            alt=""
                            @if ($slot->status !== 'OCCUPIED') hidden @endif
                        >
                    </button>
                @endforeach
            </div>
        </div>

        <div class="parking-legend" aria-label="Keterangan status slot">
            <span class="legend-item"><span class="legend-dot available"></span>Available</span>
            <span class="legend-item"><span class="legend-dot selected"></span>Dipilih</span>
            <span class="legend-item"><span class="legend-dot reserved"></span>Reserved</span>
            <span class="legend-item"><span class="legend-dot occupied"></span>Occupied</span>
        </div>
    </section>

    <!-- IntelliGate-ENTRY-EXIT-PANELS -->
<section class="service-grid">

    <!-- MEMBER PARKING -->
    <div class="panel member-service-panel">
        <div class="eyebrow">REGISTERED MEMBER</div>
        <h2 class="panel-title">Member Parking</h2>
        <p class="muted">Gunakan kartu RFID untuk layanan parkir.</p>


        <div class="instruction" id="rfidWaiting">
    <div class="instruction-icon">&#x25A3;</div>
    <div>
        <strong>Menunggu RFID</strong>
        <span class="muted">Tempelkan kartu RFID.</span>
    </div>
</div>
<div class="member-success" id="memberSuccess">
    <p class="muted" id="memberSuccessMessage">Member yang telah terdaftar dapat menggunakan kartu RFID untuk mengakses layanan parkir.</p>
</div>



        <div class="member-panel" id="memberPanel">
            <div class="eyebrow">RFID VERIFIED</div>
            <div class="member-name" id="memberName">--</div>

            <div class="member-meta">
                ID Anggota: <strong id="memberCode">--</strong><br>
                Nomor Kendaraan: <strong id="memberPlate">--</strong>
            </div>

            <div class="member-selection-info" id="memberSelectionInfo">
                Sentuh salah satu slot berwarna hijau pada denah.
                Slot yang dipilih akan ditandai biru.
            </div>

            <div class="member-message" id="memberMessage"></div>

            <div class="member-actions">
                <button type="button" class="action-button" id="confirmMemberSlot" disabled>
                    Konfirmasi Slot
                </button>
                <button type="button" class="action-button secondary" id="cancelMember">
                    Batalkan
                </button>
            </div>
        </div>

        
    </div>

    <!-- GUEST PARKING -->
    <div class="panel guest-panel">
        <div class="eyebrow">GUEST PARKING</div>
        <h2 class="panel-title">Parkir Pengunjung</h2>
        <p class="muted">Layanan parkir menggunakan tiket digital dan QR.</p>


        <div class="instruction">
            <div class="instruction-icon">&#x25A3;</div>
            <div>
                <strong>Menunggu Tombol</strong>
                <span class="muted">Tekan tombol pada perangkat.</span>
            </div>
        </div>

        <div id="guestMessage" class="guest-message" role="status"></div>

        <!-- Disembunyikan sementara, tetapi dipertahankan
             agar JavaScript pembuatan tiket lama tidak rusak. -->
        <button type="button" class="action-button"
                id="createGuestTicket" hidden>
            Ambil Tiket Parkir
        </button>

        <div class="scanner-test-label">
            UJI KAMERA
        </div>
        <p class="muted scanner-test-description">
            Pengujian scanner QR.
        </p>
    </div>

</section><footer class="footer">
        IntelliGate &nbsp;&#183;&nbsp; SECURE. SIMPLE. SEAMLESS.
    </footer>
</div>

<div class="guest-modal" id="guestModal">
    <div class="guest-ticket-card">
        <div class="eyebrow">IntelliGate DIGITAL TICKET</div>
        <h2 class="panel-title" style="margin-top:10px">Your Parking Ticket</h2>
        <p class="muted">Pindai QR Code ini menggunakan HP Anda.</p>

        <div class="guest-qr-frame">
            <div id="guestQr"></div>
        </div>

        <div class="muted">PARKING SLOT</div>
        <div id="guestSlot"
             style="font-size:38px;font-weight:900;letter-spacing:-.05em">--</div>

        <div class="muted" style="margin-top:8px">
            Kode sesi: <strong id="guestSession">--</strong>
        </div>

        <div class="guest-ticket-status" id="guestDeviceStatus">
            Menunggu informasi perangkat...
        </div>

        <button type="button" class="action-button"
                style="width:100%;margin-top:18px"
                onclick="closeGuestModal()">
            Tutup
        </button>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    const app = document.getElementById('parkingApp');

    const rfidUrl = app.dataset.rfidUrl;
    const selectUrl = app.dataset.selectUrl;

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    let lastRfidEventId = null;
    let activeRfidEventId = null;
    let rfidPolling = false;

    // JAM DIGITAL
    function updateClock() {
        document.getElementById('clock').textContent =
            new Date().toLocaleTimeString('id-ID', {
                hour12: false
            });
    }

    updateClock();
    setInterval(updateClock, 1000);

    // STATUS DAN PEMILIHAN SLOT MEMBER
    let selectedMemberSlot = null;
    let selectingMemberSlot = false;
    let pendingMemberEntrySlot = null;

    function showRfidMessage(message) {
        const box = document.getElementById('memberMessage');
        box.textContent = message;
        box.classList.add('active');
        document.getElementById('memberPanel').classList.add('active');
    }

    function clearSelectedMapSlot() {
        document.querySelectorAll('.map-slot').forEach(slot => {
            slot.classList.remove('selected', 'selectable');
            slot.disabled = true;
        });
        selectedMemberSlot = null;
        document.getElementById('confirmMemberSlot').disabled = true;
        document.getElementById('memberSelectionInfo').textContent =
            'Sentuh salah satu slot berwarna hijau pada denah. Slot yang dipilih akan ditandai biru.';
    }

    function hideMemberPanel() {
        document.getElementById('memberSuccessMessage').textContent = 'Member yang telah terdaftar dapat menggunakan kartu RFID untuk mengakses layanan parkir.';
        document.getElementById('memberPanel').classList.remove('active');
        document.getElementById('rfidWaiting').style.display = 'flex';
        document.getElementById('memberMessage').classList.remove('active');
        selectingMemberSlot = false;
        clearSelectedMapSlot();
    }

    function enableAvailableMapSlots() {
        document.querySelectorAll('.map-slot').forEach(slot => {
            const available = slot.dataset.status === 'AVAILABLE';
            const sensorOccupied = slot.dataset.sensorOccupied === 'true';
            const canSelect = selectingMemberSlot && available && !sensorOccupied;

            slot.disabled = !canSelect;
            slot.classList.toggle('selectable', canSelect);
        });
    }

    // POLLING RFID
    async function pollRfid() {
        if (rfidPolling) return;
        rfidPolling = true;

        try {
            const response = await fetch(rfidUrl, {
                headers: { 'Accept': 'application/json' },
                cache: 'no-store'
            });

            if (!response.ok) {
                throw new Error('HTTP ' + response.status);
            }

            const data = await response.json();
            const event = data.event;

            if (!event || event.id === lastRfidEventId) return;

            lastRfidEventId = event.id;

            if (!event.valid) {
                const messages = {
                    CARD_NOT_REGISTERED: 'Kartu RFID belum terdaftar.',
                    CARD_INACTIVE: 'Kartu atau keanggotaan tidak aktif.',
                    ACTIVE_SESSION: 'Anda masih memiliki sesi parkir aktif.'
                };

                showRfidMessage(
                    messages[event.reason] || 'Kartu RFID tidak dapat digunakan.'
                );

                return;
            }

            activeRfidEventId = event.id;

            const member = event.member || {};

            document.getElementById('memberSuccessMessage').textContent =
                'Berhasil! Silakan masuk sesuai slot yang dipilih.';

            
            document.getElementById('memberPanel').classList.add('active');
            selectingMemberSlot = true;
            clearSelectedMapSlot();
            enableAvailableMapSlots();

            document.getElementById('memberName').textContent =
                member.name || '--';

            document.getElementById('memberCode').textContent =
                member.member_code || '--';

            document.getElementById('memberPlate').textContent =
                member.vehicle_plate || '--';

            document.getElementById('memberMessage').classList.remove('active');

        } catch (error) {
            console.error('RFID polling error:', error);
        } finally {
            rfidPolling = false;
        }
    }

    // SENTUH SLOT PADA DENAH UNTUK MEMILIH
    document.querySelectorAll('.map-slot').forEach(button => {
        button.addEventListener('click', function () {
            if (!activeRfidEventId || !selectingMemberSlot || this.disabled) return;

            document.querySelectorAll('.map-slot').forEach(slot => {
                slot.classList.remove('selected');
            });

            selectedMemberSlot = this.dataset.slot;
            this.classList.add('selected');

            document.getElementById('memberSelectionInfo').textContent =
                'Slot ' + selectedMemberSlot + ' dipilih. Tekan Konfirmasi Slot untuk melanjutkan.';

            document.getElementById('confirmMemberSlot').disabled = false;
        });
    });

    // KONFIRMASI SLOT MEMBER KE SERVER
    document.getElementById('confirmMemberSlot').addEventListener('click', async function () {
        if (!activeRfidEventId || !selectedMemberSlot) {
            showRfidMessage('Pilih slot yang tersedia terlebih dahulu.');
            return;
        }

        const slotCode = selectedMemberSlot;
        const confirmButton = this;
        confirmButton.disabled = true;
        confirmButton.textContent = 'Memproses...';

        try {
            const response = await fetch(selectUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    event_id: activeRfidEventId,
                    slot_code: slotCode
                })
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Gagal memilih slot parkir.');
            }

            selectingMemberSlot = false;
            activeRfidEventId = null;
            pendingMemberEntrySlot = slotCode;

            document.getElementById('memberPanel').classList.remove('active');

            document.getElementById('memberSuccess').classList.add('active');

            await pollSlotStatus();

        } catch (error) {
            showRfidMessage(error.message);
            selectingMemberSlot = true;
            await pollSlotStatus();
            enableAvailableMapSlots();
        } finally {
            confirmButton.textContent = 'Konfirmasi Slot';
            confirmButton.disabled = !selectedMemberSlot;
        }
    });

    // BATALKAN PROSES PEMILIHAN
    document.getElementById('cancelMember').addEventListener('click', function () {
        activeRfidEventId = null;
        hideMemberPanel();
    });

    // UPDATE TAMPILAN SLOT PADA DENAH
    function updateSlotDisplay(slotCode, status, sensorOccupied = false) {
        const slot = document.getElementById('slot-' + slotCode);
        if (!slot) return;

        slot.classList.remove('available', 'reserved', 'occupied');
        slot.classList.add(status.toLowerCase());
        slot.dataset.status = status;
        slot.dataset.sensorOccupied = sensorOccupied ? 'true' : 'false';
        slot.setAttribute('aria-label', 'Slot ' + slotCode + ': ' + status);

        const label = slot.querySelector('.map-slot-status');
        if (label) label.textContent = status;

        const car = slot.querySelector('.slot-car');
        if (car) car.hidden = status !== 'OCCUPIED';

        const available = status === 'AVAILABLE' && !sensorOccupied;
        const canSelect = selectingMemberSlot && available;

        slot.disabled = !canSelect;
        slot.classList.toggle('selectable', canSelect);

        if (selectedMemberSlot === slotCode && !available) {
            slot.classList.remove('selected');
            selectedMemberSlot = null;
            document.getElementById('confirmMemberSlot').disabled = true;
            document.getElementById('memberSelectionInfo').textContent =
                'Slot tersebut sudah tidak tersedia. Silakan pilih slot lain.';
        }
    }

        // UPDATE SEMUA STATUS SLOT DARI SERVER
        async function pollSlotStatus() {
            try {
                const response = await fetch(
                    @json(route('ots.slots-status')),
                    {
                        headers: { 'Accept': 'application/json' },
                        cache: 'no-store'
                    }
                );

                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }

                const data = await response.json();

                if (!data.success) return;

                data.slots.forEach(slot => {
                    updateSlotDisplay(
                        slot.slot_code,
                        slot.status,
                        Boolean(slot.sensor_occupied)
                    );
                });

            // OTOMATIS SELESAIKAN PROSES MASUK MEMBER
            if (pendingMemberEntrySlot) {
                const enteredSlot = data.slots.find(
                    slot => slot.slot_code === pendingMemberEntrySlot
                );

                if (
                    enteredSlot &&
                    enteredSlot.status === 'OCCUPIED' &&
                    Boolean(enteredSlot.sensor_occupied)
                ) {
                    pendingMemberEntrySlot = null;

                    document.getElementById('memberSuccessMessage').textContent =
                        'Member yang telah terdaftar dapat menggunakan kartu RFID untuk mengakses layanan parkir.';

                    
                    document.getElementById('memberPanel').classList.remove('active');
                    document.getElementById('memberMessage').classList.remove('active');

                    document.getElementById('rfidWaiting').style.display = 'flex';

                    selectedMemberSlot = null;
                    selectingMemberSlot = false;
                    activeRfidEventId = null;

                    clearSelectedMapSlot();
                }
            }

                if (selectingMemberSlot) {
                    enableAvailableMapSlots();
                }

                document.getElementById('totalCount').textContent =
                    data.counts.total;

                document.getElementById('availableCount').textContent =
                    data.counts.available;

                document.getElementById('reservedCount').textContent =
                    data.counts.reserved;

                document.getElementById('occupiedCount').textContent =
                    data.counts.occupied;

            } catch (error) {
                console.error('Slot status polling error:', error);
            }
        }

    // MULAI POLLING
    pollRfid();
    pollSlotStatus();

    setInterval(pollRfid, 1500);
    setInterval(pollSlotStatus, 1000);

    // GUEST PARKING - PEMBUATAN TIKET
    const guestUrl = app.dataset.guestUrl;
    const guestButton = document.getElementById('createGuestTicket');
    const guestMessage = document.getElementById('guestMessage');

    function showGuestMessage(message) {
        guestMessage.textContent = message;
        guestMessage.classList.add('active');
    }

    function showGuestModal({ slotCode, sessionCode, ticketUrl, deviceRecent }) {
        document.getElementById('guestSlot').textContent = slotCode || '--';
        document.getElementById('guestSession').textContent = sessionCode || '--';

        const qrContainer = document.getElementById('guestQr');
        qrContainer.innerHTML = '';

        if (typeof QRCode !== 'undefined' && ticketUrl) {
            new QRCode(qrContainer, {
                text: ticketUrl,
                width: 220,
                height: 220,
                correctLevel: QRCode.CorrectLevel.H
            });
        } else {
            qrContainer.textContent =
                'QR tidak dapat dibuat. Periksa koneksi internet.';
        }

        const deviceStatus = document.getElementById('guestDeviceStatus');

        deviceStatus.textContent = deviceRecent
            ? 'ESP32 terdeteksi baru-baru ini. Perintah membuka gerbang masuk antrean dan menunggu konfirmasi perangkat.'
            : 'PERINGATAN: ESP32 belum mengirim heartbeat terbaru. Tiket berhasil dibuat, tetapi pembukaan gerbang belum terkonfirmasi.';

        document.getElementById('guestModal').classList.add('active');
    }

    function closeGuestModal() {
        document.getElementById('guestModal').classList.remove('active');
    }

    guestButton.addEventListener('click', async function () {
        if (guestButton.disabled) return;

        guestButton.disabled = true;
        guestButton.textContent = 'Memproses tiket...';
        guestMessage.classList.remove('active');

        try {
            const response = await fetch(guestUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                credentials: 'same-origin',
                body: JSON.stringify({})
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                throw new Error(data.message || 'Gagal membuat tiket parkir.');
            }

            showGuestModal({
                slotCode: data.slot_code,
                sessionCode: data.session_code,
                ticketUrl: data.ticket_url,
                deviceRecent: data.device_recent === true
            });

            pollSlotStatus();

        } catch (error) {
            showGuestMessage(
                error.message || 'Terjadi kesalahan saat membuat tiket.'
            );
        } finally {
            guestButton.disabled = false;
            guestButton.textContent = 'Ambil Tiket Parkir';
        }
    });

    // OTOMATIS MENDETEKSI TOMBOL FISIK GUEST ENTRY
    const guestEventUrl = app.dataset.guestEventUrl;
    let guestEventPolling = false;

    async function pollGuestEntryEvent() {
        if (guestEventPolling) return;

        guestEventPolling = true;

        try {
            const response = await fetch(guestEventUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                },
                credentials: 'same-origin',
                cache: 'no-store'
            });

            const data = await response.json();

            if (!response.ok || !data.success) {
                if (data.message) showGuestMessage(data.message);
                return;
            }

            if (!data.event) return;

            showGuestModal({
                slotCode: data.event.slot_code,
                sessionCode: data.event.session_code,
                ticketUrl: data.event.ticket_url,
                deviceRecent: data.event.device_recent === true
            });

            guestMessage.classList.remove('active');
            pollSlotStatus();

        } catch (error) {
            console.error('Guest Entry event polling error:', error);
        } finally {
            guestEventPolling = false;
        }
    }

    pollGuestEntryEvent();
    setInterval(pollGuestEntryEvent, 1500);
</script>

<!-- IntelliGate-GUEST-EXIT-SCANNER -->
<style>
    #guestExitScannerButton {
        width: 100%;
        margin-top: 12px;
        padding: 14px 18px;
        border: 1px solid rgba(212,175,100,.45);
        border-radius: 12px;
        background: #17243b;
        color: #f5e8c8;
        font-weight: 700;
        cursor: pointer;
        transition: .2s ease;
    }

    #guestExitScannerButton:hover {
        background: #263957;
        transform: translateY(-1px);
    }

    #guestExitScanner {
        position: fixed;
        inset: 0;
        z-index: 99999;
        display: none;
        flex-direction: column;
        background: #0b1425;
        color: #f8f5ed;
        padding: 22px;
        overflow-y: auto;
    }

    #guestExitScanner.active {
        display: flex;
    }

    .guest-exit-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 24px;
    }

    .guest-exit-header h2 {
        margin: 0;
        font-size: 22px;
    }

    /* GUEST-EXIT-SIMPLE-UI */
    #guestExitClose,
    .guest-exit-tag {
        display: none;
    }

    .guest-exit-header {
        margin-bottom: 14px;
    }

    .guest-exit-description {
        margin-bottom: 12px;
        font-size: 14px;
    }
    #guestExitClose {
        border: 1px solid rgba(255,255,255,.2);
        background: transparent;
        color: white;
        border-radius: 10px;
        padding: 10px 15px;
        cursor: pointer;
    }

    .guest-exit-content {
        width: 100%;
        max-width: 560px;
        margin: auto;
    }

    .guest-exit-description {
        color: #aebbd0;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    #guestExitReader {
        width: 100%;
        overflow: hidden;
        border: 1px solid rgba(212,175,100,.4);
        border-radius: 18px;
        background: #111d31;
    }

    #guestExitReader video {
        object-fit: cover;
    }

    #guestExitStatus {
        margin-top: 18px;
        padding: 16px;
        border: 1px solid rgba(255,255,255,.12);
        border-radius: 12px;
        background: rgba(255,255,255,.05);
        color: #dce4f0;
        line-height: 1.6;
        overflow-wrap: anywhere;
    }

    #guestExitStop {
        width: 100%;
        margin-top: 16px;
        padding: 14px;
        border: 0;
        border-radius: 12px;
        background: #b58b4b;
        color: #101a2b;
        font-weight: 800;
        cursor: pointer;
    }

    .guest-exit-tag {
        display: inline-block;
        margin-top: 8px;
        padding: 5px 10px;
        border-radius: 20px;
        background: rgba(212,175,100,.14);
        color: #e7c98e;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: 1px;
    }

    @media (max-width: 600px) {
        #guestExitScanner {
            padding: 16px;
        }

        .guest-exit-header h2 {
            font-size: 18px;
        }
    }

/* TOUCHSCREEN INSTRUCTION */
.instruction > div:last-child {
    flex: 1;
    min-width: 0;
}

.instruction strong {
    white-space: nowrap;
}

.instruction .muted {
    display: block;
    line-height: 1.4;
}

@media (max-width: 600px) {
    .instruction {
        flex-direction: row;
        align-items: center;
        gap: 10px;
        padding: 10px;
    }

    .instruction strong {
        font-size: 10px;
    }

    .instruction .muted {
        font-size: 9px;
    }
}
</style>

<div id="guestExitScanner" aria-hidden="true">
    <div class="guest-exit-header">
        <div>
            <h2>Guest Exit Scanner</h2>
            
        </div>
        <button type="button" id="guestExitClose">Tutup</button>
    </div>

    <div class="guest-exit-content">
        <p class="guest-exit-description">
            Arahkan kamera belakang perangkat OTS ke QR Code tiket
            parkir yang ditampilkan pada HP pengunjung.
        </p>

        <div id="guestExitReader"></div>

        <div id="guestExitStatus" role="status">
            Kamera belum diaktifkan.
        </div>

        <button type="button" id="guestExitStop">
            Hentikan Kamera
        </button>
    </div>
</div>

<script>
(function () {
    const guestButton = document.getElementById('createGuestTicket');

    if (!guestButton) {
        console.error('Guest ticket button tidak ditemukan.');
        return;
    }

    const scannerOverlay = document.getElementById('guestExitScanner');
    const scannerStatus = document.getElementById('guestExitStatus');
    const closeButton = document.getElementById('guestExitClose');
    const stopButton = document.getElementById('guestExitStop');

    // Tombol sementara untuk pengujian frontend.
    const scanButton = document.createElement('button');
    scanButton.type = 'button';
    scanButton.id = 'guestExitScannerButton';
    scanButton.textContent = 'Uji Scanner QR';
        const scannerDescription = document.querySelector('.scanner-test-description');

    if (scannerDescription) {
        scannerDescription.insertAdjacentElement('afterend', scanButton);
    } else {
            const scannerDescription = document.querySelector('.scanner-test-description');

    if (scannerDescription) {
        scannerDescription.insertAdjacentElement('afterend', scanButton);
    } else {
        guestButton.insertAdjacentElement('afterend', scanButton);
    }
    }

    let scanner = null;
    let scannerRunning = false;
    let starting = false;

    function setStatus(message) {
        scannerStatus.textContent = message;
    }

    function loadQrLibrary() {
        if (window.Html5Qrcode) {
            return Promise.resolve();
        }

        if (window.guestQrLibraryPromise) {
            return window.guestQrLibraryPromise;
        }

        window.guestQrLibraryPromise = new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = 'https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js';
            script.onload = resolve;
            script.onerror = () => reject(
                new Error('Library QR scanner gagal dimuat.')
            );
            document.head.appendChild(script);
        });

        return window.guestQrLibraryPromise;
    }

    async function stopScanner() {
        if (scanner && scannerRunning) {
            try {
                await scanner.stop();
            } catch (error) {
                console.warn('Scanner stop:', error);
            }
        }

        scannerRunning = false;

        if (scanner) {
            try {
                scanner.clear();
            } catch (error) {
                console.warn('Scanner clear:', error);
            }
        }

        scanner = null;
    }

    async function closeScanner() {
        await stopScanner();
        scannerOverlay.classList.remove('active');
        scannerOverlay.setAttribute('aria-hidden', 'true');
    }

    async function openScanner() {
        if (starting) return;

        starting = true;
        scannerOverlay.classList.add('active');
        scannerOverlay.setAttribute('aria-hidden', 'false');
        setStatus('Memuat kamera dan QR scanner...');

        try {
            if (!window.isSecureContext) {
                throw new Error(
                    'Kamera membutuhkan HTTPS atau localhost. Buka OTS melalui Cloudflare Tunnel.'
                );
            }

            if (!navigator.mediaDevices ||
                !navigator.mediaDevices.getUserMedia) {
                throw new Error(
                    'Browser tidak mendukung akses kamera.'
                );
            }

            await loadQrLibrary();

            scanner = new Html5Qrcode('guestExitReader');

            await scanner.start(
                { facingMode: 'user' },
                {
                    fps: 10,
                    qrbox: function (width, height) {
                        const size = Math.floor(Math.min(width, height) * 0.72);
                        return { width: size, height: size };
                    },
                    aspectRatio: 1
                },
                async function (decodedText) {
                    if (!scannerRunning) return;

                    await stopScanner();

                    let result = decodedText;

                    try {
                        const parsedUrl = new URL(decodedText);
                        const segments = parsedUrl.pathname
                            .split('/')
                            .filter(Boolean);
                        const token = segments[segments.length - 1];

                        if (token) {
                            result = 'Token tiket terdeteksi: ' +
                                token.slice(0, 8) + '••••••••';
                        }
                    } catch (error) {
                        result = 'Isi QR terbaca, tetapi bukan URL tiket yang dikenali.';
                    }

                    setStatus(
                        'QR BERHASIL DIBACA\n\n' +
                        result +
                        '\n\nValidasi server belum terhubung. ' +
                        'Tiket belum dinyatakan valid dan gerbang belum dibuka.'
                    );
                },
                function () {
                    // Kesalahan pembacaan per frame diabaikan.
                }
            );

            scannerRunning = true;
            setStatus('Kamera aktif. Arahkan ke QR Code tiket pengunjung.');
        } catch (error) {
            console.error(error);
            setStatus('Tidak dapat mengaktifkan scanner: ' + error.message);
            await stopScanner();
        } finally {
            starting = false;
        }
    }

    scanButton.addEventListener('click', openScanner);
    closeButton.addEventListener('click', closeScanner);
    stopButton.addEventListener('click', closeScanner);

    document.addEventListener('visibilitychange', function () {
        if (document.hidden && scannerRunning) {
            stopScanner();
            setStatus('Kamera dihentikan karena halaman tidak aktif.');
        }
    });
})();
</script>
</body>
</html>
