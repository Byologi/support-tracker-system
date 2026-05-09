<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Space+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --bg: #f2f3f7;
                --ink: #121521;
                --muted: #5b6273;
                --card: #ffffff;
                --border: #e3e6ef;
                --accent: #2f5bea;
                --shadow: 0 18px 40px rgba(18, 21, 33, 0.12);
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                font-family: "Space Grotesk", "Segoe UI", sans-serif;
                color: var(--ink);
                background:
                    radial-gradient(1200px 600px at 10% -10%, rgba(47, 91, 234, 0.18), transparent 60%),
                    radial-gradient(1000px 500px at 110% 10%, rgba(34, 160, 107, 0.14), transparent 60%),
                    var(--bg);
            }

            .guest-shell {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                padding: 32px 20px 64px;
            }

            .guest-card {
                width: min(100%, 420px);
                background: var(--card);
                border: 1px solid var(--border);
                border-radius: 20px;
                padding: 28px;
                box-shadow: var(--shadow);
            }

            .guest-logo {
                width: 54px;
                height: 54px;
                border-radius: 16px;
                background: linear-gradient(135deg, var(--accent), #86b4ff);
                box-shadow: 0 12px 24px rgba(47, 91, 234, 0.2);
                margin-bottom: 16px;
            }

            .guest-title {
                font-family: "Fraunces", "Georgia", serif;
                font-size: 22px;
                margin: 0 0 18px;
                text-align: center;
            }

            .guest-card label {
                display: block;
                font-size: 12px;
                text-transform: uppercase;
                letter-spacing: 1px;
                color: var(--muted);
                margin-bottom: 6px;
            }

            .guest-card input,
            .guest-card textarea,
            .guest-card select {
                width: 100%;
                padding: 12px 14px;
                border-radius: 12px;
                border: 1px solid var(--border);
                background: #f8f9fd;
                font-family: inherit;
                font-size: 14px;
                margin-bottom: 14px;
            }

            .guest-card button,
            .guest-card [type="submit"] {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                padding: 10px 16px;
                border-radius: 999px;
                background: var(--ink);
                color: #fff;
                font-weight: 600;
                border: none;
                cursor: pointer;
                width: 100%;
            }

            .guest-card a {
                color: var(--accent);
                font-weight: 600;
                text-decoration: none;
            }
        </style>
    </head>
    <body>
        <div class="guest-shell">
            <a href="/" class="guest-logo" aria-label="Support Tracker home"></a>
            <h1 class="guest-title">Support Tracker</h1>

            <div class="guest-card">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
