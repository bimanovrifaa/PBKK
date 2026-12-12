<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $message }} | Laravel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f6f5f1;
            --surface: #ffffff;
            --border: #e4e1d9;
            --ink: #1c1917;
            --muted: #57534e;
            --accent: #9f2419;
            --accent-hover: #7f1d1d;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100dvh;
            padding: clamp(2rem, 8vw, 6rem);
            background: var(--bg);
            color: var(--ink);
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            display: flex;
            align-items: center;
        }
        main {
            max-width: 720px;
            width: 100%;
        }
        .meta {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-size: 0.8125rem;
            color: var(--muted);
            margin-bottom: 1rem;
        }
        h1 {
            margin: 0 0 1.25rem;
            font-size: clamp(2.5rem, 8vw, 5.25rem);
            line-height: 1.02;
            letter-spacing: -0.04em;
            font-weight: 700;
        }
        p {
            margin: 0 0 2rem;
            color: var(--muted);
            max-width: 58ch;
            line-height: 1.6;
        }
        nav {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
        }
        a {
            display: inline-flex;
            align-items: center;
            padding: 0.6rem 1.1rem;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 140ms cubic-bezier(0.23, 1, 0.32, 1), transform 60ms ease-out;
        }
        a:focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }
        a:active {
            transform: scale(0.97);
        }
        .btn-primary {
            background: var(--accent);
            color: #ffffff;
            border: 1px solid var(--accent);
        }
        .btn-primary:hover {
            background: var(--accent-hover);
        }
        .btn-secondary {
            background: var(--surface);
            color: var(--ink);
            border: 1px solid var(--border);
        }
        .btn-secondary:hover {
            background: #efede7;
        }
    </style>
</head>
<body>
    <main>
        <div class="meta">PBKK D · Week 13 · Laravel Blade View</div>
        <h1 lang="en">{{ $message }}</h1>
        <p>Halaman ini dirender melalui <code>HelloController::show()</code> menggunakan template Blade <code>site.halo-juga</code> dengan escaping otomatis dan named routes.</p>
        <nav aria-label="Halaman latihan">
            <a href="{{ route('hello') }}" class="btn-primary">Versi teks (/hello)</a>
            <a href="{{ route('welcome') }}" class="btn-secondary">Beranda Laravel</a>
        </nav>
    </main>
</body>
</html>
