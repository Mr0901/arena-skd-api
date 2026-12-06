<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — Arena SKD</title>
    <style>
        :root {
            --navy: #0F172A;
            --korpri: #1D4ED8;
            --korpri-dark: #1E3A8A;
            --gold: #F59E0B;
            --bg: #F8FAFC;
            --card: #FFFFFF;
            --text: #0F172A;
            --muted: #475569;
            --border: #E2E8F0;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.68;
        }
        .hero {
            background: linear-gradient(135deg, var(--navy) 0%, var(--korpri-dark) 100%);
            color: #FFFFFF;
            padding: 36px 20px 54px;
            border-bottom: 4px solid var(--gold);
        }
        .container {
            max-width: 820px;
            margin: 0 auto;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 14px;
        }
        .brand-bar {
            width: 4px;
            height: 28px;
            border-radius: 99px;
            background: var(--gold);
        }
        .brand-title {
            font-weight: 900;
            font-size: 17px;
            letter-spacing: 1.2px;
        }
        .brand-sub {
            display: block;
            font-size: 10px;
            font-weight: 800;
            color: var(--gold);
            letter-spacing: 1.4px;
        }
        h1 {
            margin: 0 0 6px;
            font-size: 28px;
            font-weight: 900;
        }
        .updated {
            margin: 0;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.78);
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 28px;
            margin: -28px auto 32px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.06);
        }
        h2 {
            color: var(--korpri);
            font-size: 18px;
            margin: 24px 0 8px;
        }
        h2:first-child { margin-top: 0; }
        p, li {
            color: var(--muted);
            font-size: 15px;
        }
        ul {
            padding-left: 20px;
            margin: 8px 0 14px;
        }
        .callout {
            background: #FEF3C7;
            border: 1px solid rgba(245, 158, 11, 0.55);
            border-radius: 12px;
            padding: 14px 16px;
            margin: 16px 0;
            color: #78350F;
            font-size: 14px;
        }
        .footer-links {
            display: flex;
            flex-wrap: wrap;
            gap: 16px;
            margin-top: 28px;
            padding-top: 18px;
            border-top: 1px solid var(--border);
            font-size: 13.5px;
        }
        a {
            color: var(--korpri);
            font-weight: 700;
            text-decoration: none;
        }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <header class="hero">
        <div class="container">
            <div class="brand">
                <div class="brand-bar"></div>
                <div>
                    <span class="brand-title">ARENA SKD</span>
                    <span class="brand-sub">CAT CPNS SIMULATOR</span>
                </div>
            </div>
            <h1>@yield('heading')</h1>
            <p class="updated">@yield('subheading')</p>
        </div>
    </header>

    <main class="container">
        <article class="card">
            @yield('content')

            <nav class="footer-links" aria-label="Tautan Dokumen Hukum">
                <a href="{{ route('legal.privacy') }}">Kebijakan Privasi</a>
                <a href="{{ route('legal.terms') }}">Ketentuan Layanan</a>
                <a href="{{ route('admin.login') }}">Panel Admin Arena SKD</a>
            </nav>
        </article>
    </main>
</body>
</html>
