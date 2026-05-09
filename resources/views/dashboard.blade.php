<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Support Tracker Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Space+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #f7f2ea;
            --ink: #1b1a17;
            --muted: #6b6b65;
            --card: #fffaf1;
            --border: #e6dccf;
            --accent: #e4572e;
            --accent-2: #1e6f5c;
            --shadow: 0 14px 40px rgba(26, 24, 20, 0.12);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Space Grotesk", "Segoe UI", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(1200px 600px at 10% -10%, rgba(228, 87, 46, 0.18), transparent 60%),
                radial-gradient(1000px 500px at 110% 10%, rgba(30, 111, 92, 0.18), transparent 60%),
                var(--bg);
        }

        .page {
            min-height: 100vh;
            padding: 32px 20px 64px;
        }

        .shell {
            max-width: 1100px;
            margin: 0 auto;
        }

        .topbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 28px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-mark {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--accent), #f1c27b);
            box-shadow: 0 10px 20px rgba(228, 87, 46, 0.25);
        }

        .brand h1 {
            font-family: "Fraunces", "Georgia", serif;
            font-size: 28px;
            margin: 0;
        }

        .welcome {
            margin: 4px 0 0;
            color: var(--muted);
            font-size: 14px;
        }

        .cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 18px;
            border-radius: 999px;
            background: var(--ink);
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            letter-spacing: 0.2px;
            box-shadow: 0 12px 24px rgba(27, 26, 23, 0.2);
        }

        .cta span {
            font-size: 18px;
        }

        .hero {
            background: linear-gradient(135deg, rgba(30, 111, 92, 0.12), rgba(228, 87, 46, 0.12));
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 24px;
            margin-bottom: 28px;
        }

        .hero h2 {
            font-family: "Fraunces", "Georgia", serif;
            font-size: 24px;
            margin: 0 0 8px;
        }

        .hero p {
            margin: 0;
            color: var(--muted);
        }

        .grid {
            display: grid;
            gap: 20px;
        }

        @media (min-width: 900px) {
            .grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 22px;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .card h3 {
            margin: 0;
            font-size: 20px;
        }

        .card p {
            margin: 0;
            color: var(--muted);
            line-height: 1.5;
        }

        .meta {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--muted);
            font-size: 13px;
        }

        .meta .dot {
            width: 6px;
            height: 6px;
            border-radius: 999px;
            background: var(--accent-2);
        }

        .updates {
            border-top: 1px dashed var(--border);
            padding-top: 14px;
        }

        .updates h4 {
            margin: 0 0 10px;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1.2px;
            color: var(--muted);
        }

        .update-item {
            display: grid;
            gap: 6px;
            padding: 10px 12px;
            background: #fffdf7;
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .update-head {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            font-size: 13px;
        }

        .status {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.6px;
        }

        .status.done {
            background: rgba(30, 111, 92, 0.12);
            color: var(--accent-2);
        }

        .status.pending {
            background: rgba(228, 87, 46, 0.12);
            color: var(--accent);
        }

        .update-remark {
            font-size: 14px;
            color: var(--ink);
        }

        .card-footer {
            margin-top: auto;
            display: flex;
            justify-content: flex-end;
        }

        .link-btn {
            padding: 10px 16px;
            border-radius: 999px;
            border: 1px solid var(--ink);
            color: var(--ink);
            text-decoration: none;
            font-weight: 600;
            background: transparent;
        }

        .empty {
            text-align: center;
            padding: 40px 24px;
            border-radius: 20px;
            border: 1px dashed var(--border);
            color: var(--muted);
            background: #fffdf7;
        }
    </style>
</head>
<body>

<div class="page">
    <div class="shell">
        <header class="topbar">
            <div class="brand">
                <div class="brand-mark"></div>
                <div>
                    <h1>Support Tracker</h1>
                    <p class="welcome">Welcome back, {{ auth()->user()->name }}</p>
                </div>
            </div>
            <a href="{{ route('activities.create') }}" class="cta">
                <span>+</span>
                Create Activity
            </a>
        </header>

        <section class="hero">
            <h2>Applications Support Dashboard</h2>
            <p>Track active work, share updates, and keep progress visible for everyone.</p>
        </section>

        <section class="grid">
            @forelse($activities as $activity)
                <article class="card">
                    <div>
                        <h3>{{ $activity->title }}</h3>
                        <p>{{ $activity->description }}</p>
                    </div>

                    <div class="meta">
                        <span class="dot"></span>
                        Created by {{ $activity->creator->name ?? 'Unknown' }}
                    </div>

                    <div class="updates">
                        <h4>Updates</h4>

                        @forelse($activity->updates as $update)
                            <div class="update-item">
                                <div class="update-head">
                                    <strong>{{ $update->user->name }}</strong>
                                    <span class="status {{ $update->status }}">
                                        {{ strtoupper($update->status) }}
                                    </span>
                                    <span>{{ $update->created_at->format('d M Y H:i') }}</span>
                                </div>
                                <div class="update-remark">{{ $update->remark }}</div>
                            </div>
                        @empty
                            <p class="empty">No updates yet.</p>
                        @endforelse
                    </div>

                    <div class="card-footer">
                        <a href="{{ route('activities.show', $activity->id) }}" class="link-btn">
                            Open Activity
                        </a>
                    </div>
                </article>
            @empty
                <div class="empty">No activities available.</div>
            @endforelse
        </section>
    </div>
</div>

<p>Welcome {{ auth()->user()->name }}</p>

<hr>

<a href="/dashboard" class="btn">Dashboard</a>

<a href="/activities" class="btn">Activities</a>

<a href="/activities/create" class="btn">Create Activity</a>

<a href="/reports" class="btn">Reports</a>

<form method="POST" action="{{ route('logout') }}" style="display:inline;">
    @csrf
    <button type="submit" class="btn">Logout</button>
</form>

<hr>

</body>
</html>