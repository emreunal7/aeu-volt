<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AEU-VOLT — EV Şarj İstasyonu Konsolu')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@500;600;700&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --canvas: #f6f7f9;
            --surface: #ffffff;
            --ink: #141923;
            --muted: #5a6577;
            --border: #dde2e8;
            --border-soft: #edf0f4;
            --accent: #1b4d3e;
            --accent-hover: #13382d;
            --accent-tint: #eef5f2;
            --danger: #991b1b;
            --danger-bg: #fef2f2;
            --danger-border: #fecaca;
            --ok: #166534;
            --ok-bg: #f0fdf4;
            --ok-border: #bbf7d0;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--canvas);
            color: var(--ink);
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            font-size: 14px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        h1, h2, h3 {
            font-family: 'DM Sans', 'Segoe UI', system-ui, sans-serif;
            letter-spacing: -0.02em;
            margin: 0;
            color: var(--ink);
        }

        .num { font-variant-numeric: tabular-nums; white-space: nowrap; }

        /* Üst menü */
        .site-header {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .header-inner {
            max-width: 1180px;
            margin: 0 auto;
            padding: 0 24px;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            display: flex;
            align-items: baseline;
            gap: 12px;
            text-decoration: none;
            color: var(--ink);
        }

        .brand-mark {
            font-family: 'DM Sans', sans-serif;
            font-size: 17px;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: var(--accent);
        }

        .brand-sep {
            color: var(--border);
            font-weight: 400;
        }

        .brand-desc {
            font-size: 13px;
            color: var(--muted);
            font-weight: 500;
        }

        .main-nav {
            display: flex;
            align-items: center;
            gap: 6px;
            height: 100%;
        }

        .main-nav a {
            text-decoration: none;
            color: var(--muted);
            font-size: 13.5px;
            font-weight: 500;
            padding: 0 12px;
            height: 100%;
            display: inline-flex;
            align-items: center;
            border-bottom: 2px solid transparent;
            transition: color 0.15s ease, border-color 0.15s ease;
        }

        .main-nav a:hover {
            color: var(--ink);
        }

        .main-nav a.is-active {
            color: var(--accent);
            font-weight: 600;
            border-bottom-color: var(--accent);
        }

        .page-wrap {
            max-width: 1180px;
            margin: 0 auto;
            padding: 28px 24px 48px;
        }

        /* Bildirim kutuları */
        .notice {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 13.5px;
            border: 1px solid;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .notice-close {
            background: transparent;
            border: none;
            color: inherit;
            opacity: 0.65;
            font-size: 18px;
            line-height: 1;
            padding: 2px 6px;
            cursor: pointer;
            border-radius: 4px;
            flex-shrink: 0;
        }

        .notice-close:hover {
            opacity: 1;
            background: rgba(0, 0, 0, 0.05);
        }

        .notice-ok {
            background: var(--ok-bg);
            border-color: var(--ok-border);
            color: var(--ok);
        }

        .notice-err {
            background: var(--danger-bg);
            border-color: var(--danger-border);
            color: var(--danger);
        }

        /* Özet istatistik şeridi */
        .ledger-strip {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            margin-bottom: 24px;
        }

        .ledger-item {
            padding: 16px 20px;
            border-right: 1px solid var(--border-soft);
        }

        .ledger-item:last-child { border-right: none; }

        .ledger-label {
            font-size: 12px;
            color: var(--muted);
            font-weight: 500;
            margin-bottom: 4px;
        }

        .ledger-value {
            font-family: 'DM Sans', sans-serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--ink);
        }

        .ledger-unit {
            font-size: 13px;
            font-weight: 500;
            color: var(--muted);
            margin-left: 3px;
        }

        /* Kart ve panel düzeni */
        .split-main {
            display: grid;
            grid-template-columns: 1.45fr 1fr;
            gap: 22px;
            margin-bottom: 22px;
            align-items: start;
        }

        .split-equal {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
            margin-bottom: 22px;
            align-items: start;
        }

        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            overflow: hidden;
        }

        .panel-head {
            padding: 15px 20px;
            border-bottom: 1px solid var(--border-soft);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .panel-title {
            font-size: 15px;
            font-weight: 600;
        }

        .panel-tag {
            font-family: 'JetBrains Mono', Consolas, monospace;
            font-size: 11px;
            font-weight: 500;
            color: var(--muted);
            background: var(--canvas);
            border: 1px solid var(--border);
            padding: 2px 8px;
            border-radius: 4px;
        }

        .panel-body {
            padding: 18px 20px;
        }

        /* Tablolar */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .data-table th {
            text-align: left;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.04em;
            padding: 10px 16px;
            background: #fafbfc;
            border-bottom: 1px solid var(--border);
        }

        .data-table td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-soft);
            vertical-align: middle;
        }

        .data-table tbody tr:last-child td { border-bottom: none; }
        .data-table tbody tr:hover { background: #fafbfc; }

        /* Plaka kutusu */
        .plate {
            display: inline-flex;
            align-items: center;
            font-family: 'JetBrains Mono', Consolas, monospace;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--ink);
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-left: 4px solid #1d4ed8;
            border-radius: 3px;
            padding: 2px 7px;
            letter-spacing: 0.03em;
            white-space: nowrap;
        }

        .channel-pill {
            display: inline-block;
            font-size: 11.5px;
            font-weight: 500;
            color: var(--ink);
            background: var(--canvas);
            border: 1px solid var(--border);
            padding: 2px 8px;
            border-radius: 4px;
            white-space: nowrap;
        }

        .balance-ok { font-weight: 600; color: var(--ink); }
        .balance-low { font-weight: 600; color: var(--danger); }

        /* Form elemanları */
        .field { margin-bottom: 14px; }
        .field-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .field label {
            display: block;
            font-size: 12.5px;
            font-weight: 500;
            color: var(--ink);
            margin-bottom: 5px;
        }

        .field input,
        .field select {
            width: 100%;
            height: 38px;
            padding: 0 11px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-family: inherit;
            font-size: 13.5px;
            color: var(--ink);
            background: #ffffff;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }

        .field input:focus,
        .field select:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(27, 77, 62, 0.12);
        }

        .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            padding: 0 18px;
            background: var(--accent);
            color: #ffffff;
            border: 1px solid var(--accent);
            border-radius: 6px;
            font-family: inherit;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .btn-primary:hover { background: var(--accent-hover); }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 30px;
            padding: 0 10px;
            background: var(--surface);
            color: var(--ink);
            border: 1px solid var(--border);
            border-radius: 5px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease;
        }

        .btn-secondary:hover {
            background: var(--canvas);
            border-color: #b8c2ce;
        }

        .topup-form {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .topup-form input {
            width: 64px;
            height: 30px;
            padding: 0 7px;
            border: 1px solid var(--border);
            border-radius: 5px;
            font-size: 12.5px;
            font-family: inherit;
            color: var(--ink);
        }

        .row-actions {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-wrap: nowrap;
        }

        .btn-danger-ghost {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 30px;
            padding: 0 9px;
            background: transparent;
            color: var(--muted);
            border: 1px solid var(--border);
            border-radius: 5px;
            font-family: inherit;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: color 0.15s ease, border-color 0.15s ease, background 0.15s ease;
        }

        .btn-danger-ghost:hover {
            color: var(--danger);
            border-color: var(--danger-border);
            background: var(--danger-bg);
        }

        .preview-strip {
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            margin: 2px 0 14px;
            background: var(--accent-tint);
            border: 1px solid #c7dfd5;
            border-radius: 6px;
            font-size: 12.5px;
        }

        .preview-strip.is-low {
            background: var(--danger-bg);
            border-color: var(--danger-border);
        }

        .preview-col {
            display: flex;
            flex-direction: column;
            gap: 1px;
        }

        .preview-col.center {
            text-align: center;
            padding: 0 10px;
            border-left: 1px solid rgba(27, 77, 62, 0.16);
            border-right: 1px solid rgba(27, 77, 62, 0.16);
        }

        .preview-strip.is-low .preview-col.center {
            border-color: rgba(153, 27, 27, 0.16);
        }

        .preview-col.right {
            text-align: right;
        }

        .preview-label {
            font-size: 11px;
            color: var(--muted);
            font-weight: 500;
        }

        .preview-val {
            font-weight: 700;
            font-size: 13.5px;
            color: var(--accent);
        }

        .preview-strip.is-low .preview-val {
            color: var(--danger);
        }

        /* Tarife seçim kartları */
        .tariff-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 8px;
        }

        .field label.tariff-card,
        .tariff-card {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 3px;
            margin-bottom: 0;
            padding: 9px 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
            background: var(--surface);
            cursor: pointer;
            transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
        }

        .tariff-card:hover {
            border-color: #b8c2ce;
            background: #fafbfc;
        }

        .tariff-card input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .tariff-card.is-selected {
            border-color: var(--accent);
            background: var(--accent-tint);
            box-shadow: inset 0 0 0 1px var(--accent);
        }

        .tariff-name {
            font-size: 12px;
            font-weight: 600;
            color: var(--ink);
            line-height: 1.25;
        }

        .tariff-rate {
            font-family: 'JetBrains Mono', Consolas, monospace;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--accent);
        }

        .tariff-sub {
            font-size: 10.5px;
            color: var(--muted);
        }

        /* Hızlı kWh butonları */
        .kwh-presets {
            display: flex;
            gap: 6px;
            margin-top: 6px;
        }

        .kwh-chip {
            flex: 1;
            height: 25px;
            padding: 0 6px;
            background: var(--canvas);
            color: var(--muted);
            border: 1px solid var(--border);
            border-radius: 4px;
            font-family: 'JetBrains Mono', Consolas, monospace;
            font-size: 11px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.12s ease;
        }

        .kwh-chip:hover {
            color: var(--ink);
            border-color: #b8c2ce;
        }

        .kwh-chip.is-active {
            background: var(--accent);
            color: #ffffff;
            border-color: var(--accent);
        }

        /* Arama kutusu */
        .panel-tools {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-input {
            height: 30px;
            width: 210px;
            padding: 0 10px;
            border: 1px solid var(--border);
            border-radius: 5px;
            font-family: inherit;
            font-size: 12.5px;
            color: var(--ink);
            background: var(--canvas);
            transition: border-color 0.15s ease, background 0.15s ease;
        }

        .search-input:focus {
            outline: none;
            background: var(--surface);
            border-color: var(--accent);
        }

        .time-meta {
            font-family: 'JetBrains Mono', Consolas, monospace;
            font-size: 11px;
            color: var(--muted);
            margin-top: 3px;
        }

        .details-box {
            border-top: 1px solid var(--border-soft);
            padding: 14px 20px;
            background: #fafbfc;
        }

        .details-box summary {
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            color: var(--accent);
            list-style: none;
        }

        .details-box summary::-webkit-details-marker { display: none; }

        .code-block {
            margin: 12px 0;
            padding: 12px 14px;
            background: #fafbfc;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-family: 'JetBrains Mono', Consolas, monospace;
            font-size: 12px;
            line-height: 1.55;
            color: var(--ink);
            overflow-x: auto;
            white-space: pre;
        }

        .result-box {
            padding: 12px 14px;
            border-radius: 6px;
            font-size: 13px;
            border: 1px solid;
        }

        .result-plain {
            background: #fafbfc;
            border-color: var(--border);
        }

        .result-accent {
            background: var(--accent-tint);
            border-color: #c7dfd5;
        }

        .site-footer {
            max-width: 1180px;
            margin: 0 auto;
            padding: 18px 24px 32px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            font-size: 12.5px;
            color: var(--muted);
        }

        @media (max-width: 920px) {
            .ledger-strip { grid-template-columns: repeat(2, 1fr); }
            .ledger-item { border-bottom: 1px solid var(--border-soft); }
            .split-main, .split-equal { grid-template-columns: 1fr; }
            .brand-desc, .brand-sep { display: none; }
            .search-input { width: 150px; }
        }
    </style>
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="{{ route('sarj.index') }}" class="brand">
                <span class="brand-mark">AEU-VOLT</span>
                <span class="brand-sep">/</span>
                <span class="brand-desc">EV Şarj İstasyonu Yönetim Konsolu</span>
            </a>
            <nav class="main-nav">
                <a href="{{ route('sarj.index') }}" class="{{ request()->routeIs('sarj.index') ? 'is-active' : '' }}">Şarj Paneli</a>
                <a href="{{ route('karsilastirma.index') }}" class="{{ request()->routeIs('karsilastirma.index') ? 'is-active' : '' }}">Kod Karşılaştırması</a>
            </nav>
        </div>
    </header>

    <main class="page-wrap">
        @if(session('basari'))
            <div class="notice notice-ok">
                <span>{{ session('basari') }}</span>
                <button type="button" class="notice-close" onclick="this.parentElement.remove()" aria-label="Bildirimi kapat">&times;</button>
            </div>
        @endif

        @if(session('hata'))
            <div class="notice notice-err">
                <span>{{ session('hata') }}</span>
                <button type="button" class="notice-close" onclick="this.parentElement.remove()" aria-label="Bildirimi kapat">&times;</button>
            </div>
        @endif

        @if($errors->any())
            <div class="notice notice-err">
                <div>
                    @foreach($errors->all() as $err)
                        <div>{{ $err }}</div>
                    @endforeach
                </div>
                <button type="button" class="notice-close" onclick="this.parentElement.remove()" aria-label="Hatayı kapat">&times;</button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <span>Ali Emre Ünal (2500006284) — İstanbul Kültür Üniversitesi, Bilgisayar Programcılığı</span>
        <span>Laravel 13 • Strategy • Factory Method • Observer • Repository</span>
    </footer>

    @if(session('basari') || session('hata'))
    <script>
        (function () {
            try {
                var AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                var ctx = new AudioCtx();
                if (ctx.state === 'suspended') { ctx.resume(); }

                function playTone(freq, startOffset, duration, gainPeak) {
                    var osc = ctx.createOscillator();
                    var gain = ctx.createGain();
                    osc.type = 'sine';
                    osc.frequency.setValueAtTime(freq, ctx.currentTime + startOffset);
                    gain.gain.setValueAtTime(0.0001, ctx.currentTime + startOffset);
                    gain.gain.exponentialRampToValueAtTime(gainPeak, ctx.currentTime + startOffset + 0.02);
                    gain.gain.exponentialRampToValueAtTime(0.0001, ctx.currentTime + startOffset + duration);
                    osc.connect(gain);
                    gain.connect(ctx.destination);
                    osc.start(ctx.currentTime + startOffset);
                    osc.stop(ctx.currentTime + startOffset + duration + 0.02);
                }

                @if(session('basari'))
                    playTone(659.25, 0.00, 0.16, 0.07);
                    playTone(880.00, 0.12, 0.28, 0.08);
                @elseif(session('hata'))
                    playTone(220.00, 0.00, 0.22, 0.07);
                @endif
            } catch (e) {}
        })();
    </script>
    @endif
</body>
</html>
