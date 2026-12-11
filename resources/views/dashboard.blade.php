<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Monitoring Suhu | Dashboard</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --blue: #2563eb;
            --blue-dark: #1d4ed8;
            --cyan: #38bdf8;
            --text: #172554;
            --muted: #64748b;
            --border: #dbeafe;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            color: var(--text);
            background:
                radial-gradient(
                    ellipse at top left,
                    rgba(96, 165, 250, 0.38),
                    transparent 45%
                ),
                radial-gradient(
                    ellipse at bottom right,
                    rgba(56, 189, 248, 0.25),
                    transparent 40%
                ),
                linear-gradient(
                    135deg,
                    #dbeafe 0%,
                    #f8fbff 35%,
                    #ffffff 60%,
                    #eaf4ff 100%
                );
            background-attachment: fixed;
        }

        .dashboard {
            max-width: 1600px;
            margin: auto;
            padding: 35px 45px;
        }

        /* HEADER */

        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 28px 32px;
            margin-bottom: 35px;
            border-radius: 24px;
            background: linear-gradient(
                120deg,
                #1d4ed8 0%,
                #2563eb 45%,
                #38bdf8 100%
            );
            border: 1px solid rgba(255,255,255,0.4);
            box-shadow:
                0 18px 40px rgba(37,99,235,0.22),
                inset 0 1px 0 rgba(255,255,255,0.25);
            color: white;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 17px;
        }

        .brand-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 18px;
            background: rgba(255,255,255,0.18);
            border: 1px solid rgba(255,255,255,0.25);
            font-size: 28px;
        }

        .brand h1 {
            font-size: 25px;
            font-weight: 800;
            letter-spacing: -0.8px;
        }

        .brand p {
            margin-top: 8px;
            color: rgba(255,255,255,0.8);
            font-size: 12px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;
        }

        .user-management-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            padding: 12px 16px;
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 30px;

            background: rgba(255, 255, 255, 0.18);
            color: #ffffff;

            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;

            transition: background 0.2s ease, transform 0.2s ease;
        }

        .user-management-btn:hover {
            background: rgba(255, 255, 255, 0.28);
            transform: translateY(-1px);
            color: #ffffff;
        }

        .user-management-btn:focus-visible {
            outline: 3px solid rgba(255, 255, 255, 0.55);
            outline-offset: 3px;
        }

        .logout-form {
            margin: 0;
        }

        .logout-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            padding: 10px 16px;
            border-radius: 25px;

            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.3);

            color: white;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;

            cursor: pointer;
            transition: 0.2s;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .system-status {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 18px;
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 30px;
            background: rgba(255,255,255,0.15);
            font-size: 12px;
            white-space: nowrap;
        }

        .system-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #fbbf24;
        }

        .system-status.online .system-dot {
            background: #86efac;
            box-shadow: 0 0 12px #86efac;
        }

        /* OVERVIEW */

        .overview {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 22px;
        }

        .overview-card {
            position: relative;
            overflow: hidden;
            padding: 10px;
            border: 1px solid rgba(255,255,255,0.9);
            border-radius: 22px;
            background: rgba(255,255,255,0.78);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            box-shadow: 0 10px 30px rgba(37,99,235,0.07);
        }

        .overview-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #2563eb, #38bdf8);
        }

        .overview-label {
            color: var(--muted);
            font-size: 12px;
            font-weight: 600;
        }

        .overview-value {
            margin-top: 13px;
            color: var(--blue-dark);
            font-size: 32px;
            font-weight: 800;
        }

        .overview-description {
            margin-top: 8px;
            color: #94a3b8;
            font-size: 11px;
        }

        /* EXPORT DATA */

        .overview-export-card {
            display: flex;
            flex-direction: column;
        }

        .export-description {
            line-height: 1.5;
            min-height: 30px;
        }

        .export-form {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 12px;
        }

        .export-date-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .export-date-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
            min-width: 0;
        }

        .export-date-field label {
            color: var(--muted);
            font-size: 10px;
            font-weight: 600;
        }

        .export-date-field input {
            width: 100%;
            min-width: 0;
            padding: 9px 10px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: rgba(255,255,255,0.9);
            color: var(--text);
            font-family: inherit;
            font-size: 11px;
            outline: none;
        }

        .export-date-field input:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.10);
        }

        .export-button {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 10px 14px;
            border: 0;
            border-radius: 11px;
            background: linear-gradient(120deg, #1d4ed8, #38bdf8);
            color: #fff;
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .export-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 18px rgba(37,99,235,0.20);
        }

        .export-button:focus-visible {
            outline: 3px solid rgba(56,189,248,0.35);
            outline-offset: 2px;
        }

        /* SECTION */

        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 24px;
        }

        .section-header h2 {
            color: #1e3a8a;
            font-size: 21px;
            font-weight: 800;
        }

        .section-header p {
            margin-top: 8px;
            color: var(--muted);
            font-size: 12px;
        }

        .update-label {
            padding: 10px 15px;
            border: 1px solid #dbeafe;
            border-radius: 12px;
            background: rgba(255,255,255,0.8);
            color: #64748b;
            font-size: 11px;
        }

        /* SENSOR GRID */

        .sensor-container {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 22px;
        }

        .sensor-card {
            position: relative;
            overflow: hidden;
            padding: 24px;
            border: 1px solid rgba(255,255,255,0.9);
            border-radius: 23px;
            background: rgba(255,255,255,0.82);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            box-shadow:
                0 10px 35px rgba(37,99,235,0.08),
                0 2px 8px rgba(30,64,175,0.04);
            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease,
                border-color 0.25s ease;
        }

        .sensor-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #2563eb, #38bdf8);
        }

        .sensor-card:hover {
            transform: translateY(-6px);
            border-color: #93c5fd;
            box-shadow: 0 20px 45px rgba(37,99,235,0.15);
        }

        .sensor-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .sensor-name {
            color: #1e3a8a;
            font-size: 14px;
            font-weight: 800;
        }

        .sensor-number {
            padding: 6px 9px;
            border-radius: 8px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 10px;
            font-weight: 700;
        }

        /* TEMPERATURE */

        .sensor-main {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .temperature-label {
            color: #94a3b8;
            font-size: 11px;
            font-weight: 600;
        }

        .temperature-value {
            margin-top: 9px;
            color: #1d4ed8;
            font-size: 36px;
            font-weight: 800;
            letter-spacing: -1.5px;
        }

        .temperature-unit {
            color: #38bdf8;
            font-size: 17px;
        }

        .temperature-icon {
            width: 52px;
            height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 17px;
            background: linear-gradient(135deg, #eff6ff, #dbeafe);
            color: #2563eb;
            font-size: 25px;
        }

        /* SENSOR DETAILS */

        .sensor-details {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
        }

        .detail-item {
            padding: 12px 9px;
            border: 1px solid #e8effa;
            border-radius: 13px;
            background: linear-gradient(145deg, #f8fbff, #eff6ff);
            min-width: 0;
        }

        .detail-label {
            color: #94a3b8;
            font-size: 10px;
            font-weight: 600;
        }

        .detail-value {
            margin-top: 8px;
            color: #334155;
            font-size: 13px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .detail-unit {
            color: #64748b;
            font-size: 10px;
            font-weight: 500;
        }

        /* SENSOR FOOTER */

        .sensor-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #e8effa;
        }

        .sensor-status {
            display: flex;
            align-items: center;
            gap: 7px;
            color: #94a3b8;
            font-size: 10px;
        }

        .sensor-status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #cbd5e1;
        }

        .sensor-status.online {
            color: #059669;
        }

        .sensor-status.online .sensor-status-dot {
            background: #10b981;
            box-shadow: 0 0 8px rgba(16,185,129,0.4);
        }

        .sensor-time {
            color: #94a3b8;
            font-size: 10px;
        }

        /* FOOTER */

        .footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-top: 40px;
            padding-top: 22px;
            border-top: 1px solid #dbeafe;
            color: #94a3b8;
            font-size: 11px;
        }

        .footer strong {
            color: #2563eb;
        }

        /* RESPONSIVE */

        @media (max-width: 1200px) {
            .sensor-container {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 850px) {
            .dashboard {
                padding: 25px;
            }

            .sensor-container {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .overview {
                gap: 12px;
            }

            .export-date-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 550px) {
            .dashboard {
                padding: 18px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .brand h1 {
                font-size: 21px;
            }

            .overview {
                grid-template-columns: 1fr;
            }

            .sensor-container {
                grid-template-columns: 1fr;
            }

            .section-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .footer {
                align-items: flex-start;
                flex-direction: column;
            }
        }

        /* SENSOR DETAIL MODAL */

        .sensor-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 9999;
            padding: 20px;
            background: rgba(15,23,42,0.55);
            backdrop-filter: blur(8px);
            align-items: center;
            justify-content: center;
        }

        .sensor-modal.active {
            display: flex;
        }

        .sensor-modal-content {
            width: 100%;
            max-width: 1000px;
            max-height: 90vh;
            overflow-y: auto;
            padding: 28px;
            border-radius: 24px;
            background: #ffffff;
            box-shadow: 0 25px 80px rgba(15,23,42,0.25);
        }

        .sensor-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .sensor-modal-header h2 {
            color: #1e3a8a;
            font-size: 24px;
            font-weight: 800;
        }

        .sensor-modal-header p {
            margin-top: 6px;
            color: #64748b;
            font-size: 13px;
        }

        .modal-close {
            width: 42px;
            height: 42px;
            border: none;
            border-radius: 12px;
            background: #eff6ff;
            color: #2563eb;
            font-size: 28px;
            cursor: pointer;
        }

        .modal-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .modal-summary-card {
            padding: 18px;
            border: 1px solid #dbeafe;
            border-radius: 16px;
            background: linear-gradient(135deg, #f8fbff, #eff6ff);
        }

        .modal-summary-card span {
            display: block;
            color: #64748b;
            font-size: 12px;
        }

        .modal-summary-card strong {
            display: block;
            margin-top: 10px;
            color: #1d4ed8;
            font-size: 20px;
        }

        .modal-report {
            margin-top: 28px;
        }

        .modal-report h3,
        .modal-chart h3 {
            margin-bottom: 15px;
            color: #1e3a8a;
            font-size: 17px;
        }

        .modal-report-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .modal-report-grid div {
            padding: 18px;
            border-radius: 15px;
            background: #f8fbff;
            border: 1px solid #e8effa;
        }

        .modal-report-grid span {
            display: block;
            color: #64748b;
            font-size: 12px;
        }

        .modal-report-grid strong {
            display: block;
            margin-top: 10px;
            color: #2563eb;
            font-size: 20px;
        }

        .modal-chart {
            margin-top: 28px;
            padding: 20px;
            border: 1px solid #e8effa;
            border-radius: 18px;
            background: #ffffff;
        }

        .modal-chart canvas {
            width: 100%;
            max-height: 280px;
        }

        .modal-chart {
            position: relative;
            min-height: 320px;
        }

        /* PENGATURAN THRESHOLD SENSOR - hanya Admin/Super Admin */
        .threshold-panel {
            margin-top: 24px;
            padding: 20px;
            border: 1px solid #dbeafe;
            border-radius: 18px;
            background: #f8fbff;
        }

        .threshold-panel h3 {
            margin: 0 0 8px;
            color: #1e3a8a;
            font-size: 17px;
        }

        .threshold-help {
            margin: 0 0 16px;
            color: #64748b;
            font-size: 13px;
        }

        .threshold-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
        }

        .threshold-field label {
            display: block;
            margin-bottom: 7px;
            color: #475569;
            font-size: 12px;
            font-weight: 600;
        }

        .threshold-field input {
            width: 100%;
            min-width: 0;
            padding: 10px 11px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: #fff;
            color: #0f172a;
            outline: none;
        }

        .threshold-field input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,.12);
        }

        .threshold-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 15px;
        }

        .threshold-save {
            border: 0;
            border-radius: 10px;
            padding: 11px 18px;
            background: linear-gradient(135deg, #2563eb, #38bdf8);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
        }

        .threshold-save:disabled {
            opacity: .6;
            cursor: wait;
        }

        .threshold-message {
            font-size: 13px;
            font-weight: 600;
        }

        .threshold-message.success { color: #15803d; }
        .threshold-message.error { color: #b91c1c; }

        @media (max-width: 760px) {
            .threshold-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }

        @media (max-width: 480px) {
            .threshold-grid { grid-template-columns: 1fr; }
        }

        .modal-last-update {
            margin-top: 20px;
            color: #64748b;
            font-size: 12px;
        }

        @media (max-width: 650px) {
            .sensor-modal-content {
                padding: 18px;
            }

            .modal-summary {
                grid-template-columns: repeat(2, 1fr);
            }

            .modal-report-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="dashboard">

    <!-- HEADER -->
    <header class="header">

        <div class="brand">
            <div class="brand-icon">🌡️</div>

            <div>
                <h1>MONITORING SUHU</h1>
                <p>IoT Environmental Monitoring System</p>
            </div>
        </div>

    <div class="header-actions">

        <a href="{{ route('power-meter.index') }}"
        class="user-management-btn">
            ⚡ Monitoring Power Meter
        </a>

        {{-- Tombol Manajemen User --}}
        @auth
            @if(auth()->user()->isSuperAdmin())
                <a href="{{ route('users.index') }}" class="user-management-btn">
                    ⚙ Manajemen User
                </a>
            @endif
        @endauth

        {{-- Tombol Login Admin / Logout --}}
        <div class="header-auth">
            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="auth-button">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="auth-button">
                    Login Admin
                </a>
            @endauth
        </div>

        {{-- Status koneksi --}}
        <div class="system-status" id="system-status">
            <span class="system-dot"></span>
            <span id="system-status-text">System Connected</span>
        </div>

    </div>

    </header>

    <!-- OVERVIEW -->
    <section class="overview">

        <div class="overview-card">
            <div class="overview-label">Total Sensor</div>

            <div class="overview-value" id="total-sensors">
                {{ $sensors->count() }}
            </div>

            <div class="overview-description">
                Sensor terdaftar
            </div>
        </div>

        <div class="overview-card">
            <div class="overview-label">Sensor Online</div>

            <div class="overview-value" id="online-sensors">
                0
            </div>

            <div class="overview-description">
                Sensor aktif menerima data
            </div>
        </div>

        <!-- EXPORT EXCEL -->
        <div class="overview-card overview-export-card">
            <div class="overview-label">Export Data Sensor</div>

            <div class="overview-description export-description">
                Unduh riwayat 10 sensor berdasarkan rentang tanggal.
            </div>

            <form action="{{ route('sensor.export') }}" method="GET" class="export-form">
                <div class="export-date-grid">
                    <div class="export-date-field">
                        <label for="start_date">Tanggal Mulai</label>
                        <input
                            type="date"
                            id="start_date"
                            name="start_date"
                            required
                        >
                    </div>

                    <div class="export-date-field">
                        <label for="end_date">Tanggal Akhir</label>
                        <input
                            type="date"
                            id="end_date"
                            name="end_date"
                            required
                        >
                    </div>
                </div>

                <button type="submit" class="export-button">
                    <span aria-hidden="true">↓</span>
                    Export Excel
                </button>
            </form>
        </div>

    </section>

    <!-- SENSOR SECTION -->
    <section>

        <div class="section-header">
            <div>
                <h2>Monitoring Sensor</h2>
                <p>Pemantauan suhu, kelembapan, dan tekanan secara real-time</p>
            </div>

            <div class="update-label">
                Refresh otomatis: 3 detik
            </div>
        </div>

        <div class="sensor-container">

            @foreach ($sensors as $sensor)

                <div
                    class="sensor-card"
                    id="sensor-card-{{ $sensor->id }}"
                    data-sensor-id="{{ $sensor->id }}"
                    style="cursor: pointer;"
                >

                    <!-- SENSOR HEADER -->
                    <div class="sensor-card-header">
                        <div class="sensor-name">
                            {{ $sensor->name ?? 'Sensor ' . $loop->iteration }}
                        </div>

                        <div class="sensor-number">
                            SENSOR {{ $loop->iteration }}
                        </div>
                    </div>

                    <!-- TEMPERATURE -->
                    <div class="sensor-main">
                        <div>
                            <div class="temperature-label">
                                Suhu
                            </div>

                            <div class="temperature-value">
                                <span id="temperature-{{ $sensor->id }}">--</span>
                                <span class="temperature-unit">°C</span>
                            </div>
                        </div>

                        <div class="temperature-icon">
                            🌡️
                        </div>
                    </div>

                    <!-- SENSOR DETAILS -->
                    <div class="sensor-details">

                        <div class="detail-item">
                            <div class="detail-label">
                                Kelembapan
                            </div>

                            <div class="detail-value">
                                <span id="humidity-{{ $sensor->id }}">--</span>
                                <span class="detail-unit">%</span>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">
                                Tekanan
                            </div>

                            <div class="detail-value">
                                <span id="pressure-{{ $sensor->id }}">--</span>
                                <span class="detail-unit">hPa</span>
                            </div>
                        </div>

                        <div class="detail-item">
                            <div class="detail-label">
                                Status
                            </div>

                            <div
                                class="detail-value"
                                id="reading-status-{{ $sensor->id }}"
                            >
                                --
                            </div>
                        </div>

                    </div>

                    <!-- SENSOR FOOTER -->
                    <div class="sensor-footer">

                        <div
                            class="sensor-status"
                            id="status-{{ $sensor->id }}"
                        >
                            <span class="sensor-status-dot"></span>

                            <span class="status-text">
                                Menunggu data
                            </span>
                        </div>

                        <div
                            class="sensor-time"
                            id="time-{{ $sensor->id }}"
                        >
                            --
                        </div>
                    </div>

                </div>

            @endforeach

        </div>

    </section>

    <!-- SENSOR DETAIL MODAL -->
    <div class="sensor-modal" id="sensor-modal">
        <div class="sensor-modal-content">

            <div class="sensor-modal-header">
                <div>
                    <h2 id="modal-sensor-name">Detail Sensor</h2>
                    <p id="modal-sensor-type">BME280</p>
                </div>

                <button
                    type="button"
                    class="modal-close"
                    id="modal-close"
                >
                    &times;
                </button>
            </div>

            <div class="modal-summary">

                <div class="modal-summary-card">
                    <span>Suhu Terbaru</span>
                    <strong id="modal-temperature">-- °C</strong>
                </div>

                <div class="modal-summary-card">
                    <span>Kelembapan</span>
                    <strong id="modal-humidity">-- %</strong>
                </div>

                <div class="modal-summary-card">
                    <span>Tekanan</span>
                    <strong id="modal-pressure">-- hPa</strong>
                </div>

            </div>

            <!-- LAPORAN SUHU -->
            <div class="modal-report">
                <h3>Laporan Suhu</h3>

                <div class="modal-report-grid">

                    <div>
                        <span>Suhu Minimum</span>
                        <strong id="modal-min-temperature">-- °C</strong>
                    </div>

                    <div>
                        <span>Suhu Maksimum</span>
                        <strong id="modal-max-temperature">-- °C</strong>
                    </div>

                    <div>
                        <span>Rata-rata Suhu</span>
                        <strong id="modal-average-temperature">-- °C</strong>
                    </div>

                </div>
            </div>

            <!-- GRAFIK SUHU DAN KELEMBAPAN DALAM SATU GRAFIK -->
            <div class="modal-chart">
                <h3>Grafik Suhu &amp; Kelembapan</h3>
                <canvas id="temperature-humidity-chart"></canvas>
            </div>

            <!-- GRAFIK TEKANAN -->
            <div class="modal-chart">
                <h3>Grafik Tekanan</h3>
                <canvas id="pressure-chart"></canvas>
            </div>

            {{-- Threshold hanya dapat diatur oleh akun Admin/Super Admin --}}
            @auth
                @if(auth()->user()->is_admin)
                    <section class="threshold-panel" id="threshold-panel">
                        <h3>Atur Batas Sensor</h3>
                        <p class="threshold-help">
                            Atur batas minimum dan maksimum suhu serta kelembapan untuk sensor yang sedang dibuka.
                        </p>

                        <form
                            id="threshold-form"
                            method="POST"
                            action=""
                        >
                            @csrf
                            @method('PUT')

                            <div class="threshold-grid">
                                <div class="threshold-field">
                                    <label for="threshold-min-temperature">Suhu Minimum (°C)</label>
                                    <input id="threshold-min-temperature" name="min_temperature"
                                            type="number" step="0.01" min="-50" max="100">
                                </div>

                                <div class="threshold-field">
                                    <label for="threshold-max-temperature">Suhu Maksimum (°C)</label>
                                    <input id="threshold-max-temperature" name="max_temperature"
                                            type="number" step="0.01" min="-50" max="100">
                                </div>

                                <div class="threshold-field">
                                    <label for="threshold-min-humidity">Kelembapan Minimum (%)</label>
                                    <input id="threshold-min-humidity" name="min_humidity"
                                            type="number" step="0.01" min="0" max="100">
                                </div>

                                <div class="threshold-field">
                                    <label for="threshold-max-humidity">Kelembapan Maksimum (%)</label>
                                    <input id="threshold-max-humidity" name="max_humidity"
                                           type="number" step="0.01" min="0" max="100">
                                </div>
                            </div>

                            <div class="threshold-actions">
                                <button class="threshold-save" id="threshold-save-button" type="submit">
                                    Simpan Pengaturan
                                </button>
                                <span class="threshold-message" id="threshold-message" role="status"></span>
                            </div>
                        </form>
                    </section>
                @endif
            @endauth

            <div class="modal-last-update">
                Pembacaan terakhir:
                <span id="modal-last-reading">--</span>
            </div>

        </div>
    </div>

    <!-- FOOTER -->
    <footer class="footer">
        <div>
            <strong>Monitoring Suhu</strong>
            &nbsp;|&nbsp; ESP32 IoT System
        </div>

        <div>
            Dashboard Real-Time
        </div>
    </footer>

</div>

<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
        
    const dashboardUrl = "{{ url('/dashboard-data') }}";
    const refreshInterval = 3000;

    // ==========================================
    // PLUGIN GARIS THRESHOLD TANPA MENGUBAH SKALA GRAFIK
    // ==========================================
    Chart.register({
        id: 'thresholdOverlay',
        afterDraw(chart) {
            const thresholds = chart.$thresholds;
            if (!thresholds || !chart.chartArea) return;

            const { ctx, chartArea } = chart;
            const items = [
                { value: thresholds.min_temperature, axis: 'y', label: 'Suhu Minimum', color: '#16a34a', unit: '°C' },
                { value: thresholds.max_temperature, axis: 'y', label: 'Suhu Maksimum', color: '#dc2626', unit: '°C' },
                { value: thresholds.min_humidity, axis: 'yHumidity', label: 'Kelembapan Minimum', color: '#16a34a', unit: '%' },
                { value: thresholds.max_humidity, axis: 'yHumidity', label: 'Kelembapan Maksimum', color: '#dc2626', unit: '%' }
            ];

            ctx.save();
            items.forEach(item => {
                if (item.value === null || item.value === undefined || item.value === '') return;

                const value = Number(item.value);
                const scale = chart.scales[item.axis];
                if (!Number.isFinite(value) || !scale) return;

                let y;
                let outside = false;
                if (value > scale.max) {
                    y = chartArea.top;
                    outside = true;
                } else if (value < scale.min) {
                    y = chartArea.bottom;
                    outside = true;
                } else {
                    y = scale.getPixelForValue(value);
                }

                ctx.beginPath();
                ctx.setLineDash([8, 5]);
                ctx.strokeStyle = item.color;
                ctx.lineWidth = 2;
                ctx.moveTo(chartArea.left, y);
                ctx.lineTo(chartArea.right, y);
                ctx.stroke();
                ctx.setLineDash([]);

                ctx.fillStyle = item.color;
                ctx.font = 'bold 10px Arial';
                ctx.textAlign = 'right';
                const labelY = Math.max(chartArea.top + 12, Math.min(chartArea.bottom - 5, y - 5));
                const label = `${item.label}: ${value} ${item.unit}${outside ? ' (di luar skala)' : ''}`;
                ctx.fillText(label, chartArea.right - 5, labelY);
            });
            ctx.restore();
        }
    });

    // ==========================================
    // DASHBOARD REALTIME
    // ==========================================

    function formatValue(value, decimals = 2) {
        if (value === null || value === undefined || value === '') {
            return '--';
        }

        const number = Number(value);

        if (!Number.isFinite(number)) {
            return '--';
        }

        return number.toFixed(decimals);
    }

    function setText(id, value) {
        const element = document.getElementById(id);

        if (element) {
            element.textContent = value;
        }
    }

    function setSensorStatus(sensorId, online, time = null) {
        const statusElement = document.getElementById(`status-${sensorId}`);

        if (!statusElement) return;

        const textElement = statusElement.querySelector('.status-text');

        if (online) {
            statusElement.classList.add('online');

            if (textElement) {
                textElement.textContent = 'Online';
            }
        } else {
            statusElement.classList.remove('online');

            if (textElement) {
                textElement.textContent = 'Menunggu data';
            }
        }

        if (time) {
            setText(`time-${sensorId}`, time);
        }
    }

    async function refreshDashboard() {
        try {
            const response = await fetch(dashboardUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                },
                cache: 'no-cache'
            });

            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            const result = await response.json();
            const sensors = result.data ?? result.sensors ?? [];

            let onlineCount = 0;

            sensors.forEach(sensor => {
                const sensorId = sensor.id;
                const reading = sensor.latest_reading ?? null;

                if (!reading) {
                    setSensorStatus(sensorId, false);
                    return;
                }

                const temperature = reading.temperature;
                const humidity = reading.humidity;
                const pressure = reading.pressure;

                const hasData =
                    temperature !== null &&
                    temperature !== undefined;

                if (hasData) {
                    onlineCount++;
                }

                setText(
                    `temperature-${sensorId}`,
                    formatValue(temperature)
                );

                setText(
                    `humidity-${sensorId}`,
                    formatValue(humidity)
                );

                setText(
                    `pressure-${sensorId}`,
                    formatValue(pressure)
                );

                setText(
                    `reading-status-${sensorId}`,
                    hasData ? 'Aktif' : '--'
                );

                const timestamp = reading.created_at;
                let formattedTime = '--';

                if (timestamp) {
                    const date = new Date(timestamp);

                    if (!isNaN(date.getTime())) {
                        formattedTime = date.toLocaleTimeString(
                            'id-ID',
                            {
                                hour: '2-digit',
                                minute: '2-digit',
                                second: '2-digit'
                            }
                        );
                    }
                }

                setSensorStatus(
                    sensorId,
                    hasData,
                    formattedTime
                );
            });

            setText('online-sensors', onlineCount);

            const systemStatus = document.getElementById('system-status');

            if (systemStatus) {
                systemStatus.classList.add('online');
            }

            setText('system-status-text', 'System Connected');

        } catch (error) {
            console.error('Gagal mengambil data dashboard:', error);

            const systemStatus = document.getElementById('system-status');

            if (systemStatus) {
                systemStatus.classList.remove('online');
            }

            setText('system-status-text', 'Connection Error');
        }
    }

// ==========================================
// SENSOR DETAIL MODAL & CHART
// ==========================================

const sensorModal = document.getElementById('sensor-modal');
const modalClose = document.getElementById('modal-close');

let temperatureHumidityChart = null;
let pressureChart = null;

let activeSensorId = null;
let detailRefreshTimer = null;
let detailRefreshInProgress = false;
let lastDetailReadingSignature = null;

function formatModalValue(value, unit) {
    if (value === null || value === undefined || value === '') {
        return '-- ' + unit;
    }

    const number = Number(value);

    if (!Number.isFinite(number)) {
        return '-- ' + unit;
    }

    return number.toFixed(2) + ' ' + unit;
}

// ==========================================
// MEMBUAT CHART
// ==========================================

function createSensorChart(
    canvasId,
    labels,
    datasets,
    useDualAxis = false
) {
    const canvas = document.getElementById(canvasId);

    if (!canvas) {
        console.error('Canvas tidak ditemukan:', canvasId);
        return null;
    }

    return new Chart(canvas, {
        type: 'line',

        data: {
            labels: labels,
            datasets: datasets
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                intersect: false,
                mode: 'index'
            },

            scales: {
                y: {
                    type: 'linear',
                    position: 'left',
                    beginAtZero: false,

                    ticks: {
                        stepSize: 1,
                        precision: 0,

                        callback: function(value) {
                            return Number.isInteger(Number(value))
                                ? Number(value)
                                : '';
                        }
                    },

                    title: {
                        display: true,
                        text: 'Suhu (°C)'
                    }
                },

                ...(useDualAxis ? {
                    yHumidity: {
                        type: 'linear',
                        position: 'right',
                        beginAtZero: false,

                        grid: {
                            drawOnChartArea: false
                        },

                        title: {
                            display: true,
                            text: 'Kelembapan (%)'
                        }
                    }
                } : {})
            }
        }
    });
}

// ==========================================
// THRESHOLD FORM
// ==========================================

const thresholdForm = document.getElementById('threshold-form');
const thresholdMessage = document.getElementById('threshold-message');
const thresholdSaveButton = document.getElementById('threshold-save-button');

function setThresholdMessage(message, type = '') {
    if (!thresholdMessage) return;

    thresholdMessage.textContent = message;

    thresholdMessage.className =
        'threshold-message' + (type ? ' ' + type : '');
}

function fillThresholdForm(sensor) {
    if (!thresholdForm || !sensor) return;

    thresholdForm.elements.min_temperature.value =
        sensor.min_temperature ?? '';

    thresholdForm.elements.max_temperature.value =
        sensor.max_temperature ?? '';

    thresholdForm.elements.min_humidity.value =
        sensor.min_humidity ?? '';

    thresholdForm.elements.max_humidity.value =
        sensor.max_humidity ?? '';

    setThresholdMessage('');
}

// ==========================================
// UPDATE GARIS THRESHOLD PADA GRAFIK
// ==========================================

function updateThresholdChart(thresholds) {
    if (!temperatureHumidityChart || !thresholds) return;

    // Threshold digambar sebagai overlay, bukan dataset.
    // Karena itu garis batas tidak mengubah skala sumbu grafik.
    temperatureHumidityChart.$thresholds = {
        min_temperature: thresholds.min_temperature ?? null,
        max_temperature: thresholds.max_temperature ?? null,
        min_humidity: thresholds.min_humidity ?? null,
        max_humidity: thresholds.max_humidity ?? null
    };

    temperatureHumidityChart.update('none');
}

// ==========================================
// SIMPAN PENGATURAN THRESHOLD
// ==========================================

if (thresholdForm) {
    thresholdForm.addEventListener('submit', async event => {
        event.preventDefault();

        if (!activeSensorId) {
            setThresholdMessage(
                'Sensor belum dipilih.',
                'error'
            );
            return;
        }

        const formData = new FormData(thresholdForm);

        const payload = {
            min_temperature:
                formData.get('min_temperature') || null,

            max_temperature:
                formData.get('max_temperature') || null,

            min_humidity:
                formData.get('min_humidity') || null,

            max_humidity:
                formData.get('max_humidity') || null
        };

        if (thresholdSaveButton) {
            thresholdSaveButton.disabled = true;
        }

        setThresholdMessage('Menyimpan pengaturan...');

        try {
            const thresholdUrlTemplate = @json(
                route('sensor.thresholds.update', [
                    'sensor' => '__SENSOR_ID__'
                ])
            );

            const thresholdUrl = thresholdUrlTemplate.replace(
                '__SENSOR_ID__',
                encodeURIComponent(activeSensorId)
            );

            const csrfInput = thresholdForm.querySelector(
                'input[name="_token"]'
            );

            if (!csrfInput) {
                throw new Error('Token CSRF tidak ditemukan.');
            }

            const response = await fetch(thresholdUrl, {
                method: 'PUT',

                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfInput.value
                },

                body: JSON.stringify(payload)
            });

            const result = await response.json().catch(() => ({}));

            if (!response.ok) {
                const validationMessage = result.errors
                    ? Object.values(result.errors).flat().join(' ')
                    : (
                        result.message ||
                        'Pengaturan gagal disimpan.'
                    );

                throw new Error(validationMessage);
            }

            // Ambil data threshold dari respons Laravel.
            // Mendukung respons dengan key data atau thresholds.
            const savedThresholds =
                result.thresholds ??
                result.data ??
                payload;

            // Perbarui garis threshold langsung tanpa mengubah skala grafik.
            updateThresholdChart(savedThresholds);

            // Perbarui nilai form agar sesuai data tersimpan.
            fillThresholdForm(savedThresholds);

            setThresholdMessage(
                result.message ||
                'Threshold berhasil disimpan.',
                'success'
            );

        } catch (error) {
            console.error(
                'Gagal menyimpan threshold:',
                error
            );

            setThresholdMessage(
                error.message ||
                'Gagal menyimpan threshold.',
                'error'
            );

        } finally {
            if (thresholdSaveButton) {
                thresholdSaveButton.disabled = false;
            }
        }
    });
}

// ==========================================
// BUKA DETAIL SENSOR
// ==========================================

async function openSensorDetail(sensorId) {
    stopDetailRealtime();
    activeSensorId = sensorId;

    if (sensorModal) {
        sensorModal.classList.add('active');
    }

    setText(
        'modal-sensor-name',
        'Memuat detail sensor...'
    );

    try {
        const response = await fetch(
            `${dashboardUrl}/${sensorId}/history`,
            {
                headers: {
                    'Accept': 'application/json'
                },
                cache: 'no-cache'
            }
        );

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const result = await response.json();

        const sensor = result.sensor;
        const readings = result.readings ?? [];

        // Isi form threshold berdasarkan sensor aktif.
        fillThresholdForm(sensor);

        setText('modal-sensor-name', sensor.name);
        setText('modal-sensor-type', sensor.sensor_type);

        setText(
            'modal-temperature',
            formatModalValue(sensor.temperature, '°C')
        );

        setText(
            'modal-humidity',
            formatModalValue(sensor.humidity, '%')
        );

        setText(
            'modal-pressure',
            formatModalValue(sensor.pressure, 'hPa')
        );

        // ==========================================
        // LAPORAN SUHU
        // ==========================================

        const temperatures = readings
            .map(item => item.temperature)
            .filter(value =>
                value !== null &&
                value !== undefined &&
                value !== ''
            )
            .map(Number)
            .filter(Number.isFinite);

        if (temperatures.length > 0) {
            const min = Math.min(...temperatures);
            const max = Math.max(...temperatures);

            const average = temperatures.reduce(
                (total, value) => total + value,
                0
            ) / temperatures.length;

            setText(
                'modal-min-temperature',
                formatModalValue(min, '°C')
            );

            setText(
                'modal-max-temperature',
                formatModalValue(max, '°C')
            );

            setText(
                'modal-average-temperature',
                formatModalValue(average, '°C')
            );
        } else {
            setText('modal-min-temperature', '-- °C');
            setText('modal-max-temperature', '-- °C');
            setText('modal-average-temperature', '-- °C');
        }

        // ==========================================
        // LABEL WAKTU GRAFIK
        // ==========================================

        const labels = readings.map(item => {
            if (!item.created_at) return '--';

            const date = new Date(item.created_at);

            if (isNaN(date.getTime())) {
                return '--';
            }

            return date.toLocaleTimeString('id-ID', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
        });

        const temperatureValues = readings.map(item =>
            item.temperature === null ||
            item.temperature === undefined
                ? null
                : Number(item.temperature)
        );

        const humidityValues = readings.map(item =>
            item.humidity === null ||
            item.humidity === undefined
                ? null
                : Number(item.humidity)
        );

        const pressureValues = readings.map(item =>
            item.pressure === null ||
            item.pressure === undefined
                ? null
                : Number(item.pressure)
        );

        // Hapus chart lama sebelum membuat chart baru.
        if (temperatureHumidityChart) {
            temperatureHumidityChart.destroy();
        }

        if (pressureChart) {
            pressureChart.destroy();
        }

        temperatureHumidityChart = createSensorChart(
            'temperature-humidity-chart',
            labels,
            [
                {
                    label: 'Suhu (°C)',
                    data: temperatureValues,
                    yAxisID: 'y',
                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37,99,235,0.10)',
                    borderWidth: 2,
                    tension: 0.35,
                    fill: false,
                    pointRadius: 2
                },
                {
                    label: 'Kelembapan (%)',
                    data: humidityValues,
                    yAxisID: 'yHumidity',
                    borderColor: '#06b6d4',
                    backgroundColor: 'rgba(6,182,212,0.10)',
                    borderWidth: 2,
                    tension: 0.35,
                    fill: false,
                    pointRadius: 2
                }
            ],
            true
        );

        // Tampilkan threshold sensor yang sedang dibuka.
        updateThresholdChart(sensor);

        // ==========================================
        // GRAFIK TEKANAN
        // ==========================================

        pressureChart = createSensorChart(
            'pressure-chart',
            labels,
            [
                {
                    label: 'Tekanan (hPa)',
                    data: pressureValues,

                    yAxisID: 'y',

                    borderColor: '#2563eb',
                    backgroundColor: 'rgba(37,99,235,0.12)',

                    borderWidth: 2,
                    tension: 0.35,
                    fill: true,
                    pointRadius: 2
                }
            ]
        );

        // ==========================================
        // PEMBACAAN TERAKHIR
        // ==========================================

        const lastReading = sensor.last_reading_at;

        setText(
            'modal-last-reading',
            lastReading
                ? new Date(lastReading).toLocaleString('id-ID')
                : '--'
        );

        // Simpan identitas titik terakhir dari riwayat agar tidak digandakan.
        if (readings.length > 0) {
            const lastReading = readings[readings.length - 1];
            lastDetailReadingSignature = JSON.stringify([
                lastReading.created_at ?? null,
                lastReading.temperature ?? null,
                lastReading.humidity ?? null,
                lastReading.pressure ?? null
            ]);
        } else {
            lastDetailReadingSignature = null;
        }

        // Mulai pembaruan grafik dan angka detail setiap 3 detik.
        startDetailRealtime(sensorId);

    } catch (error) {
        console.error(
            'Gagal mengambil detail sensor:',
            error
        );

        setText(
            'modal-sensor-name',
            'Gagal memuat detail sensor'
        );
    }
}

// ==========================================
// DETAIL SENSOR REALTIME
// ==========================================

function stopDetailRealtime() {
    if (detailRefreshTimer) {
        clearInterval(detailRefreshTimer);
        detailRefreshTimer = null;
    }

    detailRefreshInProgress = false;
    lastDetailReadingSignature = null;
}

function updateTemperatureReport(values) {
    const validValues = values
        .map(value => value === null || value === undefined || value === '' ? null : Number(value))
        .filter(value => value !== null && Number.isFinite(value));

    if (validValues.length === 0) return;

    const minimum = Math.min(...validValues);
    const maximum = Math.max(...validValues);
    const average = validValues.reduce((total, value) => total + value, 0) / validValues.length;

    setText('modal-min-temperature', formatModalValue(minimum, '°C'));
    setText('modal-max-temperature', formatModalValue(maximum, '°C'));
    setText('modal-average-temperature', formatModalValue(average, '°C'));
}

function appendDetailReading(reading) {
    if (!temperatureHumidityChart || !pressureChart || !reading) return;

    const temperature = reading.temperature === null || reading.temperature === undefined || reading.temperature === ''
        ? null : Number(reading.temperature);
    const humidity = reading.humidity === null || reading.humidity === undefined || reading.humidity === ''
        ? null : Number(reading.humidity);
    const pressure = reading.pressure === null || reading.pressure === undefined || reading.pressure === ''
        ? null : Number(reading.pressure);

    const date = reading.created_at ? new Date(reading.created_at) : new Date();
    const label = !isNaN(date.getTime())
        ? date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' })
        : new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });

    const maxPoints = 100;

    temperatureHumidityChart.data.labels.push(label);
    temperatureHumidityChart.data.datasets[0].data.push(Number.isFinite(temperature) ? temperature : null);
    temperatureHumidityChart.data.datasets[1].data.push(Number.isFinite(humidity) ? humidity : null);

    pressureChart.data.labels.push(label);
    pressureChart.data.datasets[0].data.push(Number.isFinite(pressure) ? pressure : null);

    while (temperatureHumidityChart.data.labels.length > maxPoints) {
        temperatureHumidityChart.data.labels.shift();
        temperatureHumidityChart.data.datasets.forEach(dataset => dataset.data.shift());
    }

    while (pressureChart.data.labels.length > maxPoints) {
        pressureChart.data.labels.shift();
        pressureChart.data.datasets.forEach(dataset => dataset.data.shift());
    }

    temperatureHumidityChart.update('none');
    pressureChart.update('none');

    updateTemperatureReport(temperatureHumidityChart.data.datasets[0].data);
}

async function refreshActiveSensorDetail() {
    if (!activeSensorId || !sensorModal || !sensorModal.classList.contains('active') || detailRefreshInProgress) {
        return;
    }

    detailRefreshInProgress = true;

    try {
        const response = await fetch(dashboardUrl, {
            method: 'GET',
            headers: { 'Accept': 'application/json' },
            cache: 'no-cache'
        });

        if (!response.ok) throw new Error(`HTTP ${response.status}`);

        const result = await response.json();
        const sensors = result.data ?? result.sensors ?? [];
        const currentSensor = sensors.find(sensor => String(sensor.id) === String(activeSensorId));

        if (!currentSensor || !currentSensor.latest_reading) return;

        const reading = currentSensor.latest_reading;

        // Perbarui angka terbaru pada bagian atas popup.
        setText('modal-temperature', formatModalValue(reading.temperature, '°C'));
        setText('modal-humidity', formatModalValue(reading.humidity, '%'));
        setText('modal-pressure', formatModalValue(reading.pressure, 'hPa'));

        const timestamp = reading.created_at ?? null;
        const signature = JSON.stringify([
            timestamp,
            reading.temperature ?? null,
            reading.humidity ?? null,
            reading.pressure ?? null
        ]);

        // Tambahkan titik hanya jika pembacaan berubah, agar tidak membuat titik duplikat.
        if (signature !== lastDetailReadingSignature) {
            appendDetailReading(reading);
            lastDetailReadingSignature = signature;
        }

        const date = timestamp ? new Date(timestamp) : null;
        setText(
            'modal-last-reading',
            date && !isNaN(date.getTime()) ? date.toLocaleString('id-ID') : '--'
        );

        // Threshold selalu diperbarui dari data server, bukan dari skala grafik.
        updateThresholdChart(currentSensor);

    } catch (error) {
        console.error('Gagal memperbarui detail sensor:', error);
    } finally {
        detailRefreshInProgress = false;
    }
}

function startDetailRealtime(sensorId) {
    if (detailRefreshTimer) {
        clearInterval(detailRefreshTimer);
        detailRefreshTimer = null;
    }

    activeSensorId = sensorId;

    // Signature pembacaan terakhir sudah diisi dari riwayat awal.
    // Jika belum ada riwayat, biarkan null agar pembacaan pertama ditambahkan.

    // Ambil data terbaru sekarang, lalu lanjutkan setiap 3 detik.
    refreshActiveSensorDetail();
    detailRefreshTimer = setInterval(refreshActiveSensorDetail, refreshInterval);
}

function closeSensorDetail() {
    if (sensorModal) sensorModal.classList.remove('active');
    stopDetailRealtime();
}

// ==========================================
// EVENT KLIK KARTU SENSOR
// ==========================================

document.querySelectorAll('.sensor-card').forEach(card => {
    card.addEventListener('click', () => {
        openSensorDetail(card.dataset.sensorId);
    });
});

// ==========================================
// TUTUP POPUP
// ==========================================

if (modalClose && sensorModal) {
    modalClose.addEventListener('click', closeSensorDetail);

    sensorModal.addEventListener('click', event => {
        if (event.target === sensorModal) {
            closeSensorDetail();
        }
    });
}

document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && sensorModal && sensorModal.classList.contains('active')) {
        closeSensorDetail();
    }
});

// ==========================================
// START DASHBOARD
// ==========================================

refreshDashboard();

setInterval(
    refreshDashboard,
    refreshInterval
);

</script>

<script>
    // Validasi rentang tanggal Export Excel
    const exportStartDate = document.getElementById('start_date');
    const exportEndDate = document.getElementById('end_date');

    if (exportStartDate && exportEndDate) {
        exportStartDate.addEventListener('change', () => {
            exportEndDate.min = exportStartDate.value;

            if (
                exportEndDate.value &&
                exportEndDate.value < exportStartDate.value
            ) {
                exportEndDate.value = exportStartDate.value;
            }
        });
    }
</script>

</body>
</html>