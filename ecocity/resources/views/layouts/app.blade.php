<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EcoCity')</title>
    <style>
        :root {
            --bg-main: #090e1a;
            --bg-surface: #11192e;
            --bg-elevated: #18233f;
            --border-subtle: rgba(148, 163, 184, 0.16);
            --border-strong: rgba(34, 211, 238, 0.35);
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --accent: #22d3ee;
            --accent-2: #818cf8;
            --accent-warm: #f59e0b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background:
                radial-gradient(circle at 12% 8%, rgba(34, 211, 238, 0.14), transparent 38%),
                radial-gradient(circle at 88% 12%, rgba(129, 140, 248, 0.14), transparent 40%),
                radial-gradient(circle at 50% 95%, rgba(245, 158, 11, 0.08), transparent 45%),
                var(--bg-main);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a {
            color: var(--accent);
            text-decoration: none;
            transition: color 0.15s ease, opacity 0.15s ease;
        }

        a:hover {
            color: #67e8f9;
        }

        .container {
            width: 100%;
            max-width: 1160px;
            margin: 0 auto;
            padding: 0 22px;
        }

        /* Шапка */
        .site-header {
            position: sticky;
            top: 0;
            z-index: 30;
            background: rgba(9, 14, 26, 0.82);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border-subtle);
        }

        .site-header__inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            min-height: 68px;
            flex-wrap: wrap;
        }

        .brand {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--text-primary);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .brand::before {
            content: "";
            width: 11px;
            height: 11px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent-warm));
            box-shadow: 0 0 14px rgba(34, 211, 238, 0.65);
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .nav-links a {
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 0.92rem;
            padding: 8px 13px;
            border-radius: 10px;
        }

        .nav-links a:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.06);
        }

        .nav-links a.nav-cta {
            color: #07111b;
            background: linear-gradient(135deg, var(--accent) 0%, #38bdf8 100%);
            box-shadow: 0 6px 18px rgba(34, 211, 238, 0.24);
        }

        .nav-links a.nav-cta:hover {
            color: #07111b;
            filter: brightness(1.06);
        }

        /* Заголовочные блоки */
        .page-hero {
            padding: 46px 0 34px;
            border-bottom: 1px solid var(--border-subtle);
            background: linear-gradient(180deg, rgba(24, 35, 63, 0.55) 0%, rgba(9, 14, 26, 0) 100%);
        }

        .page-hero h1 {
            margin: 8px 0 10px;
            font-size: clamp(1.8rem, 3.6vw, 2.65rem);
            font-weight: 800;
            letter-spacing: -0.025em;
            line-height: 1.15;
        }

        .page-hero p {
            margin: 0;
            color: var(--text-secondary);
            max-width: 680px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--accent-warm);
            background: rgba(245, 158, 11, 0.12);
            border: 1px solid rgba(245, 158, 11, 0.28);
            padding: 5px 11px;
            border-radius: 999px;
        }

        /* Секции, сетки и карточки */
        main {
            flex: 1;
        }

        .section {
            padding: 40px 0 56px;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
            align-items: center;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        @media (max-width: 860px) {
            .grid-2,
            .grid-3 {
                grid-template-columns: 1fr;
            }
        }

        .card,
        .team-form-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            padding: 24px;
            box-shadow: 0 18px 40px rgba(2, 6, 23, 0.45);
        }

        .card--interactive {
            transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
        }

        .card--interactive:hover {
            transform: translateY(-3px);
            border-color: var(--border-strong);
            box-shadow: 0 22px 48px rgba(2, 6, 23, 0.65);
        }

        /* Кнопки и поля */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 19px;
            border-radius: 11px;
            border: none;
            background: linear-gradient(135deg, var(--accent) 0%, #0284c7 100%);
            color: #061018;
            font-weight: 700;
            font-size: 0.94rem;
            cursor: pointer;
            transition: transform 0.15s ease, filter 0.15s ease, box-shadow 0.15s ease;
        }

        .btn:hover {
            color: #061018;
            transform: translateY(-1px);
            filter: brightness(1.06);
            box-shadow: 0 10px 24px rgba(34, 211, 238, 0.25);
        }

        .btn-amber {
            background: linear-gradient(135deg, var(--accent-warm) 0%, #ea580c 100%);
            color: #090d16;
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.24);
        }

        .btn-amber:hover {
            color: #090d16;
            box-shadow: 0 10px 24px rgba(245, 158, 11, 0.35);
        }

        .btn-outline {
            background: rgba(255, 255, 255, 0.02);
            color: var(--text-primary);
            border: 1px solid rgba(148, 163, 184, 0.28);
        }

        .btn-outline:hover {
            color: var(--text-primary);
            background: var(--bg-elevated);
            border-color: rgba(148, 163, 184, 0.45);
        }

        input[type="text"],
        input[type="number"],
        input[type="email"],
        input[type="password"],
        textarea,
        select {
            width: 100%;
            padding: 11px 14px;
            border-radius: 11px;
            border: 1px solid rgba(148, 163, 184, 0.28);
            background: var(--bg-elevated);
            color: var(--text-primary);
            font-size: 0.95rem;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(34, 211, 238, 0.18);
        }

        /* Подвал */
        .site-footer {
            background: #060913;
            border-top: 1px solid var(--border-subtle);
            padding: 26px 0;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .site-footer__inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
    </style>
    @stack('styles')
</head>
<body>
    <header class="site-header">
        <div class="container site-header__inner">
            <a href="/" class="brand">EcoCity</a>
            <nav class="nav-links">
                <a href="/">Главная</a>
                <a href="/teams">Команды</a>
                <a href="/teams/new" class="nav-cta">+ Создать команду</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container site-footer__inner">
            <span>EcoCity — платформа городских инициатив</span>
            <span>Астана, ул. Кенесары, 40, офис 12</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>