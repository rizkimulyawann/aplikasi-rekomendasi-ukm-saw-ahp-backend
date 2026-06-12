<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'SPK UKM') }}</title>
    <style>
        :root {
            --bg: #070a12;
            --fg: rgba(255,255,255,0.92);
            --muted: rgba(255,255,255,0.62);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
            color: var(--fg);
            background: radial-gradient(1200px 700px at 20% 20%, rgba(99,102,241,0.18), transparent 60%),
                        radial-gradient(900px 600px at 80% 70%, rgba(14,165,233,0.14), transparent 55%),
                        radial-gradient(700px 500px at 55% 10%, rgba(236,72,153,0.10), transparent 60%),
                        var(--bg);
            overflow: hidden;
        }

        .orb {
            position: absolute;
            width: 520px;
            height: 520px;
            border-radius: 999px;
            filter: blur(42px);
            opacity: 0.45;
            animation: drift 10s ease-in-out infinite;
            background: radial-gradient(circle at 30% 30%, rgba(99,102,241,0.80), transparent 60%),
                        radial-gradient(circle at 70% 70%, rgba(14,165,233,0.75), transparent 58%),
                        radial-gradient(circle at 40% 80%, rgba(236,72,153,0.60), transparent 55%);
        }
        .orb:nth-child(1) { top: -160px; left: -140px; animation-duration: 13s; }
        .orb:nth-child(2) { bottom: -190px; right: -170px; animation-duration: 16s; animation-direction: reverse; opacity: 0.38; }

        @keyframes drift {
            0% { transform: translate3d(0,0,0) scale(1); }
            50% { transform: translate3d(40px, 22px, 0) scale(1.06); }
            100% { transform: translate3d(0,0,0) scale(1); }
        }

        .scan {
            position: absolute;
            inset: -40% -30%;
            background: repeating-linear-gradient(
                to bottom,
                rgba(255,255,255,0.06),
                rgba(255,255,255,0.06) 1px,
                transparent 1px,
                transparent 6px
            );
            opacity: 0.08;
            transform: rotate(-8deg);
            animation: scanMove 7s linear infinite;
            pointer-events: none;
        }
        @keyframes scanMove {
            from { transform: translateY(-12px) rotate(-8deg); }
            to { transform: translateY(12px) rotate(-8deg); }
        }

        .card {
            position: relative;
            width: min(720px, calc(100% - 40px));
            padding: 26px 26px 24px;
            border-radius: 18px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.10);
            box-shadow:
                0 0 0 1px rgba(255,255,255,0.03) inset,
                0 18px 60px rgba(0,0,0,0.45);
            backdrop-filter: blur(12px);
            transform: translateY(6px);
            animation: rise 700ms cubic-bezier(.2,.9,.2,1) forwards;
        }
        @keyframes rise {
            to { transform: translateY(0); }
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-radius: 999px;
            border: 1px solid rgba(255,255,255,0.14);
            background: rgba(0,0,0,0.18);
            color: rgba(255,255,255,0.86);
            font-size: 12px;
            letter-spacing: 0.18em;
            text-transform: uppercase;
        }
        .dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: rgba(34,197,94,0.95);
            box-shadow: 0 0 18px rgba(34,197,94,0.55);
            animation: pulse 1.6s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.9; }
            50% { transform: scale(1.35); opacity: 1; }
        }

        h1 {
            margin: 16px 0 8px;
            font-size: 22px;
            font-weight: 650;
            letter-spacing: -0.02em;
        }
        p {
            margin: 0;
            color: var(--muted);
            line-height: 1.55;
            font-size: 14px;
        }

        .footer {
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1px solid rgba(255,255,255,0.10);
            color: rgba(255,255,255,0.45);
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="orb"></div>
    <div class="orb"></div>
    <div class="scan"></div>

    <main class="card" role="main" aria-label="System notice">
        <div class="badge"><span class="dot"></span><span>Service Online</span></div>
        <h1>{{ config('app.name', 'SPK UKM') }}</h1>
        <p>Halaman ini bukan untuk akses umum.</p>
        <p class="footer">{{ now()->format('Y') }}</p>
    </main>
</body>
</html>
