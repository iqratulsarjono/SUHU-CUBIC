<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Monitoring Power Meter | CUBIC</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: Inter, sans-serif;
            color: #172554;
            background:
                radial-gradient(ellipse at top left, rgba(96,165,250,.3), transparent 45%),
                radial-gradient(ellipse at bottom right, rgba(56,189,248,.2), transparent 40%),
                linear-gradient(135deg,#dbeafe,#f8fbff,#fff,#eaf4ff);
            background-attachment: fixed;
        }

        .dashboard {
            max-width: 1600px;
            margin: auto;
            padding: 35px 45px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            padding: 27px 32px;
            margin-bottom: 25px;
            border-radius: 24px;
            color: white;
            background: linear-gradient(120deg,#1d4ed8,#2563eb,#38bdf8);
            box-shadow: 0 18px 40px rgba(37,99,235,.22);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .brand-icon {
            width: 55px;
            height: 55px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 16px;
            background: rgba(255,255,255,.18);
            font-size: 27px;
        }

        .brand h1 {
            font-size: 23px;
            font-weight: 800;
        }

        .brand p {
            margin-top: 7px;
            font-size: 12px;
            opacity: .8;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .nav-button {
            display: inline-flex;
            align-items: center;
            padding: 12px 16px;
            border-radius: 30px;
            background: rgba(255,255,255,.18);
            border: 1px solid rgba(255,255,255,.3);
            color: white;
            text-decoration: none;
            font-size: 12px;
            font-weight: 700;
            transition: .2s;
        }

        .nav-button:hover {
            background: rgba(255,255,255,.32);
        }

        .connection {
            display: flex;
            align-items: center;
            gap: 9px;
            width: fit-content;
            margin: 22px 0;
            padding: 12px 17px;
            border: 1px solid white;
            border-radius: 30px;
            background: white;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 5px 15px rgba(37,99,235,.06);
        }

        .dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #f59e0b;
        }

        .connection.online .dot {
            background: #10b981;
            box-shadow: 0 0 8px #10b981;
        }

        .connection.offline .dot {
            background: #ef4444;
        }

        .section-title {
            margin: 28px 0 17px;
            color: #1e3a8a;
            font-size: 21px;
            font-weight: 800;
        }

        .overview {
            display: grid;
            grid-template-columns: repeat(4,minmax(0,1fr));
            gap: 20px;
        }

        .card {
            position: relative;
            overflow: hidden;
            padding: 22px;
            border: 1px solid rgba(255,255,255,.95);
            border-radius: 21px;
            background: rgba(255,255,255,.85);
            box-shadow: 0 10px 30px rgba(37,99,235,.07);
            min-width: 0;
        }

        .card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg,#2563eb,#38bdf8);
        }

        .card-label {
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
        }

        .card-value {
            margin-top: 14px;
            color: #1d4ed8;
            font-size: 30px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .card-unit {
            color: #38bdf8;
            font-size: 13px;
        }

        .phase-grid {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 9px;
            margin-top: 17px;
        }

        .phase {
            min-width: 0;
            padding: 12px 9px;
            border: 1px solid #dbeafe;
            border-radius: 12px;
            background: linear-gradient(145deg,#f8fbff,#eff6ff);
        }

        .phase span {
            display: block;
            color: #64748b;
            font-size: 10px;
        }

        .phase strong {
            display: block;
            margin-top: 8px;
            color: #1d4ed8;
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .chart-grid {
            display: grid;
            grid-template-columns: repeat(2,minmax(0,1fr));
            gap: 20px;
        }

        .chart-card {
            position: relative;
            height: 360px;
            padding: 22px;
            border: 1px solid white;
            border-radius: 20px;
            background: rgba(255,255,255,.9);
            box-shadow: 0 10px 30px rgba(37,99,235,.07);
            min-width: 0;
        }

        .chart-card h3 {
            margin-bottom: 20px;
            color: #1e3a8a;
            font-size: 15px;
        }

        .chart-container {
            position: relative;
            height: 280px;
        }

        .device-grid {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 18px;
        }

        .device-value {
            margin-top: 12px;
            color: #1d4ed8;
            font-size: 17px;
            font-weight: 800;
            overflow-wrap: anywhere;
        }

        .footer {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 40px;
            padding-top: 22px;
            border-top: 1px solid #dbeafe;
            color: #94a3b8;
            font-size: 11px;
        }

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
        }

        .export-date-field label {
            font-size: 11px;
            font-weight: 600;
        }

        .export-date-field input {
            width: 100%;
            padding: 9px;
            border: 1px solid #dbeafe;
            border-radius: 10px;
        }

        .export-button {
            width: 100%;
            padding: 10px;
            border: 0;
            border-radius: 11px;
            background: linear-gradient(120deg, #1d4ed8, #38bdf8);
            color: white;
            font-weight: 700;
            cursor: pointer;
        }

        @media(max-width:1100px) {
            .overview { grid-template-columns: repeat(2,minmax(0,1fr)); }
        }

        @media(max-width:850px) {
            .dashboard { padding: 22px; }
            .chart-grid { grid-template-columns: 1fr; }
        }

        @media(max-width:550px) {
            .dashboard { padding: 15px; }
            .header { align-items: flex-start; flex-direction: column; }
            .overview,.device-grid { grid-template-columns: 1fr; }
            .footer { flex-direction: column; }
        }
    </style>
</head>

<body>

<div class="dashboard">

    <header class="header">

        <div class="brand">
            <div class="brand-icon">⚡</div>

            <div>
                <h1>MONITORING POWER METER</h1>
                <p>Schneider PowerLogic PM5330 | Electrical Monitoring System</p>
            </div>
        </div>

        <div class="header-actions">

            <a href="{{ url('/') }}" class="nav-button">
                🌡 Monitoring Suhu
            </a>

            <a href="{{ route('power-meter.index') }}" class="nav-button">
                ⚡ Power Meter
            </a>

            @auth
                <a href="{{ route('logout') }}"
                   class="nav-button"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    Logout
                </a>

                <form id="logout-form"
                      action="{{ route('logout') }}"
                      method="POST"
                      style="display:none">
                    @csrf
                </form>
            @else
                <a href="{{ route('login') }}" class="nav-button">
                    Login Admin
                </a>
            @endauth

        </div>

    </header>

    <div class="connection offline" id="connection-status">
        <span class="dot"></span>
        <span id="connection-text">Menunggu ESP32...</span>
    </div>

    <h2 class="section-title">Electrical Overview</h2>

    <div class="overview-card overview-export-card">
        <div class="overview-label">Export Power Meter</div>

        <div class="overview-description">
            Unduh riwayat pengukuran Power Meter berdasarkan rentang tanggal.
        </div>

        <form
            action="{{ route('power-meter.export') }}"
            method="GET"
            class="export-form"
        >
            <div class="export-date-grid">
                <div class="export-date-field">
                    <label for="power_start_date">Tanggal Mulai</label>
                    <input
                        type="date"
                        id="power_start_date"
                        name="start_date"
                        required
                    >
                </div>

                <div class="export-date-field">
                    <label for="power_end_date">Tanggal Akhir</label>
                    <input
                        type="date"
                        id="power_end_date"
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

    <section class="overview">

        <div class="card">
            <div class="card-label">Total Active Power</div>
            <div class="card-value">
                <span id="power-total">--</span>
                <span class="card-unit">kW</span>
            </div>
        </div>

        <div class="card">
            <div class="card-label">Voltage Average L-N</div>
            <div class="card-value">
                <span id="voltage-avg">--</span>
                <span class="card-unit">V</span>
            </div>
        </div>

        <div class="card">
            <div class="card-label">Current Average</div>
            <div class="card-value">
                <span id="current-avg">--</span>
                <span class="card-unit">A</span>
            </div>
        </div>

        <div class="card">
            <div class="card-label">Frequency</div>
            <div class="card-value">
                <span id="frequency">--</span>
                <span class="card-unit">Hz</span>
            </div>
        </div>

        <div class="card">
            <div class="card-label">Reactive Power</div>
            <div class="card-value">
                <span id="reactive-total">--</span>
                <span class="card-unit">kVAR</span>
            </div>
        </div>

        <div class="card">
            <div class="card-label">Apparent Power</div>
            <div class="card-value">
                <span id="apparent-total">--</span>
                <span class="card-unit">kVA</span>
            </div>
        </div>

        <div class="card">
            <div class="card-label">Power Factor</div>
            <div class="card-value" id="pf-total">--</div>
        </div>

        <div class="card">
            <div class="card-label">Energy Delivered</div>
            <div class="card-value">
                <span id="energy">--</span>
                <span class="card-unit">kWh</span>
            </div>
        </div>

    </section>

    <h2 class="section-title">Phase Monitoring</h2>

    <section class="overview">

        <div class="card">
            <div class="card-label">Voltage L-N</div>
            <div class="phase-grid">
                <div class="phase"><span>L1-N</span><strong id="va">--</strong></div>
                <div class="phase"><span>L2-N</span><strong id="vb">--</strong></div>
                <div class="phase"><span>L3-N</span><strong id="vc">--</strong></div>
            </div>
        </div>

        <div class="card">
            <div class="card-label">Voltage L-L</div>
            <div class="phase-grid">
                <div class="phase"><span>L1-L2</span><strong id="vab">--</strong></div>
                <div class="phase"><span>L2-L3</span><strong id="vbc">--</strong></div>
                <div class="phase"><span>L3-L1</span><strong id="vca">--</strong></div>
            </div>
        </div>

        <div class="card">
            <div class="card-label">Current</div>
            <div class="phase-grid">
                <div class="phase"><span>L1</span><strong id="ia">--</strong></div>
                <div class="phase"><span>L2</span><strong id="ib">--</strong></div>
                <div class="phase"><span>L3</span><strong id="ic">--</strong></div>
            </div>
        </div>

        <div class="card">
            <div class="card-label">Active Power</div>
            <div class="phase-grid">
                <div class="phase"><span>L1</span><strong id="pa">--</strong></div>
                <div class="phase"><span>L2</span><strong id="pb">--</strong></div>
                <div class="phase"><span>L3</span><strong id="pc">--</strong></div>
            </div>
        </div>

        <div class="card">
            <div class="card-label">Power Factor</div>
            <div class="phase-grid">
                <div class="phase"><span>L1</span><strong id="pfa">--</strong></div>
                <div class="phase"><span>L2</span><strong id="pfb">--</strong></div>
                <div class="phase"><span>L3</span><strong id="pfc">--</strong></div>
            </div>
        </div>

    </section>

    <h2 class="section-title">Grafik Monitoring</h2>

    <section class="chart-grid">

        <div class="chart-card">
            <h3>Active Power (kW)</h3>
            <div class="chart-container">
                <canvas id="power-chart"></canvas>
            </div>
        </div>

        <div class="chart-card">
            <h3>Voltage & Current</h3>
            <div class="chart-container">
                <canvas id="electrical-chart"></canvas>
            </div>
        </div>

        <div class="chart-card">
            <h3>Energy Delivered (kWh)</h3>
            <div class="chart-container">
                <canvas id="energy-chart"></canvas>
            </div>
        </div>

        <div class="chart-card">
            <h3>Power Factor</h3>
            <div class="chart-container">
                <canvas id="pf-chart"></canvas>
            </div>
        </div>

    </section>

    <h2 class="section-title">Device Information</h2>

    <section class="device-grid">

        <div class="card">
            <div class="card-label">ESP32 IP Address</div>
            <div class="device-value" id="device-ip">--</div>
        </div>

        <div class="card">
            <div class="card-label">ESP32 MAC Address</div>
            <div class="device-value" id="device-mac">--</div>
        </div>

        <div class="card">
            <div class="card-label">Last Update</div>
            <div class="device-value" id="last-update">--</div>
        </div>

    </section>

    <footer class="footer">
        <div><strong>Monitoring Power Meter</strong> | Schneider PM5330</div>
        <div>Dashboard Real-Time | Refresh 3 Detik</div>
    </footer>

</div>

<script>
const dataUrl = @json(route('power-meter.data'));

const charts = {};

function setText(id, value) {
    const el = document.getElementById(id);
    if (el) el.textContent = value ?? '--';
}

function formatValue(value, decimals = 2) {
    if (value === null || value === undefined || value === '') {
        return '--';
    }

    const number = Number(value);

    return Number.isFinite(number)
        ? number.toFixed(decimals)
        : '--';
}

function updateValue(id, value, decimals = 2) {
    setText(id, formatValue(value, decimals));
}

function makeChart(id, label, color, unit) {
    return new Chart(document.getElementById(id), {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label,
                data: [],
                borderColor: color,
                backgroundColor: color + '18',
                fill: true,
                borderWidth: 2,
                tension: 0.35,
                pointRadius: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: false,
            interaction: {
                intersect: false,
                mode: 'index'
            },
            scales: {
                y: {
                    title: {
                        display: true,
                        text: unit
                    }
                }
            }
        }
    });
}

charts.power = makeChart(
    'power-chart',
    'Active Power',
    '#2563eb',
    'kW'
);

charts.energy = makeChart(
    'energy-chart',
    'Energy Delivered',
    '#0d9488',
    'kWh'
);

charts.pf = makeChart(
    'pf-chart',
    'Power Factor',
    '#7c3aed',
    'Power Factor'
);

charts.electrical = new Chart(
    document.getElementById('electrical-chart'),
    {
        type: 'line',
        data: {
            labels: [],
            datasets: [
                {
                    label: 'Voltage L-N (V)',
                    data: [],
                    borderColor: '#2563eb',
                    tension: 0.35,
                    yAxisID: 'y'
                },
                {
                    label: 'Current (A)',
                    data: [],
                    borderColor: '#06b6d4',
                    tension: 0.35,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: false,
            interaction: {
                intersect: false,
                mode: 'index'
            },
            scales: {
                y: {
                    position: 'left',
                    title: {
                        display: true,
                        text: 'Voltage (V)'
                    }
                },
                y1: {
                    position: 'right',
                    grid: {
                        drawOnChartArea: false
                    },
                    title: {
                        display: true,
                        text: 'Current (A)'
                    }
                }
            }
        }
    }
);

function updateChart(chart, labels, values) {
    chart.data.labels = labels;
    chart.data.datasets.forEach((dataset, index) => {
        dataset.data = values[index];
    });
    chart.update('none');
}

async function refreshPowerMeter() {
    try {
        const response = await fetch(dataUrl, {
            headers: {
                Accept: 'application/json'
            },
            cache: 'no-cache'
        });

        if (!response.ok) {
            throw new Error('HTTP ' + response.status);
        }

        const result = await response.json();
        const d = result.latest;

        const status = document.getElementById('connection-status');

        if (result.online && d) {
            status.classList.add('online');
            status.classList.remove('offline');
            setText('connection-text', 'Power Meter Connected');
        } else {
            status.classList.remove('online');
            status.classList.add('offline');
            setText('connection-text', 'ESP32 Offline / Menunggu Data');
        }

        if (!d) return;

        // OVERVIEW
        updateValue('power-total', d.power_total, 3);
        updateValue('voltage-avg', d.voltage_ln_avg);
        updateValue('current-avg', d.current_avg);
        updateValue('frequency', d.frequency);
        updateValue('reactive-total', d.reactive_total, 3);
        updateValue('apparent-total', d.apparent_total, 3);
        updateValue('pf-total', d.pf_total, 3);
        updateValue('energy', d.energy_kwh, 3);

        // VOLTAGE
        updateValue('va', d.voltage_a);
        updateValue('vb', d.voltage_b);
        updateValue('vc', d.voltage_c);

        updateValue('vab', d.voltage_ab);
        updateValue('vbc', d.voltage_bc);
        updateValue('vca', d.voltage_ca);

        // CURRENT
        updateValue('ia', d.current_a);
        updateValue('ib', d.current_b);
        updateValue('ic', d.current_c);

        // ACTIVE POWER
        updateValue('pa', d.power_a, 3);
        updateValue('pb', d.power_b, 3);
        updateValue('pc', d.power_c, 3);

        // POWER FACTOR
        updateValue('pfa', d.pf_a, 3);
        updateValue('pfb', d.pf_b, 3);
        updateValue('pfc', d.pf_c, 3);

        // DEVICE
        setText('device-ip', d.device_ip);
        setText('device-mac', d.device_mac);

        setText(
            'last-update',
            new Date(
                d.received_at || d.created_at
            ).toLocaleString('id-ID')
        );

        // HISTORY
        const history = result.history ?? [];

        const labels = history.map(item => {
            const date = new Date(item.created_at);
            return date.toLocaleTimeString('id-ID');
        });

        updateChart(
            charts.power,
            labels,
            [history.map(item => item.power_total)]
        );

        updateChart(
            charts.energy,
            labels,
            [history.map(item => item.energy_kwh)]
        );

        updateChart(
            charts.pf,
            labels,
            [history.map(item => item.pf_total)]
        );

        updateChart(
            charts.electrical,
            labels,
            [
                history.map(item => item.voltage_ln_avg),
                history.map(item => item.current_avg)
            ]
        );

    } catch (error) {
        console.error('Power Meter API error:', error);

        const status = document.getElementById('connection-status');

        status.classList.remove('online');
        status.classList.add('offline');

        setText('connection-text', 'Backend Connection Error');
    }
}

refreshPowerMeter();

setInterval(refreshPowerMeter, 3000);
</script>

</body>
</html>
