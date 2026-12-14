<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>POS System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", system-ui, sans-serif;
            color: #e8eef7;
            background:
                radial-gradient(900px 420px at 80% -10%, rgba(4, 162, 179, 0.28), transparent 55%),
                radial-gradient(700px 380px at -10% 20%, rgba(99, 102, 241, 0.16), transparent 50%),
                #070b14;
        }

        a { color: inherit; }

        .nav {
            position: sticky;
            top: 0;
            z-index: 5;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px 7vw;
            background: #0c1220;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(16px);
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-weight: 600;
            letter-spacing: 0.04em;
        }

        .mark {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            background: linear-gradient(160deg, #22d3ee, #04a2b3);
            box-shadow: 0 0 0 6px rgba(4, 162, 179, 0.15);
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 999px;
            padding: 10px 16px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border: 1px solid transparent;
        }

        .btn-ghost {
            color: #e8eef7;
            background: #151d2e;
            border-color: rgba(255, 255, 255, 0.12);
        }

        .btn-solid {
            color: #042026;
            background: #e8eef7;
        }

        .btn-solid:hover { background: #fff; }
        .btn-ghost:hover { background: rgba(255, 255, 255, 0.12); }

        .wrap {
            width: min(1120px, 86vw);
            margin: 0 auto;
        }

        .hero {
            position: relative;
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 40px;
            align-items: center;
            padding: 72px 0 40px;
        }

        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.035) 1px, transparent 1px);
            background-size: 36px 36px;
            mask-image: radial-gradient(circle at 30% 40%, #000 20%, transparent 75%);
            pointer-events: none;
        }

        .kicker {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #99f6e4;
            background: #0c2430;
            border: 1px solid rgba(34, 211, 238, 0.28);
        }

        h1 {
            position: relative;
            margin: 0;
            font-size: clamp(40px, 6vw, 68px);
            line-height: 0.98;
            letter-spacing: -0.045em;
            font-weight: 600;
        }

        .lead {
            position: relative;
            max-width: 480px;
            margin: 18px 0 0;
            color: #94a3b8;
            font-size: 17px;
            line-height: 1.6;
        }

        .hero-actions {
            position: relative;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 28px;
        }

        .panel {
            position: relative;
            border-radius: 24px;
            padding: 18px;
            background: #10182a;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.35);
        }

        .panel-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            color: #94a3b8;
            font-size: 12px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .live {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 0 5px rgba(34, 197, 94, 0.16);
        }

        .metric {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
        }

        .metric strong {
            display: block;
            margin-top: 4px;
            font-size: 22px;
            letter-spacing: -0.04em;
        }

        .metric span,
        .bar-label {
            color: #94a3b8;
            font-size: 13px;
        }

        .bars {
            display: flex;
            align-items: flex-end;
            gap: 8px;
            height: 92px;
            margin-top: 8px;
        }

        .bars i {
            display: block;
            width: 100%;
            border-radius: 8px 8px 3px 3px;
            background: linear-gradient(180deg, #67e8f9, #04a2b3);
            opacity: 0.85;
        }

        .section {
            padding: 28px 0 10px;
        }

        .section h2 {
            margin: 0 0 8px;
            font-size: 28px;
            letter-spacing: -0.03em;
        }

        .section > .wrap > p,
        .copy p {
            margin: 0;
            color: #94a3b8;
            line-height: 1.6;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-top: 22px;
        }

        .card {
            min-height: 180px;
            padding: 18px;
            border-radius: 18px;
            background: #10182a;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .card i {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 18px;
            color: #042026;
            background: #67e8f9;
        }

        .card h3 {
            margin: 0 0 8px;
            font-size: 16px;
        }

        .card p {
            margin: 0;
            color: #94a3b8;
            font-size: 14px;
            line-height: 1.5;
        }

        .split {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
            margin-top: 22px;
        }

        .copy, .mission {
            border-radius: 22px;
            padding: 24px;
            background: #10182a;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .mission + .mission { margin-top: 14px; }

        .mission h3 { margin: 0 0 8px; }

        .cta {
            margin: 36px auto 20px;
            padding: 32px;
            border-radius: 24px;
            text-align: center;
            background:
                radial-gradient(500px 180px at 50% 0%, rgba(34, 211, 238, 0.22), transparent 70%),
                #10182a;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .cta h2 { margin: 0 0 8px; }
        .cta p { margin: 0 auto 18px; max-width: 460px; color: #94a3b8; }

        footer {
            padding: 22px 7vw 32px;
            text-align: center;
            color: #64748b;
            font-size: 13px;
        }

        .cursor-glow {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .cursor-glow span {
            position: absolute;
            left: 0;
            top: 0;
            border-radius: 50%;
            transform: translate3d(-400px, -400px, 0);
            will-change: transform;
        }

        .cursor-glow span:nth-child(1) {
            width: 340px;
            height: 340px;
            margin: -170px 0 0 -170px;
            background: radial-gradient(circle, rgba(4, 162, 179, 0.42), rgba(4, 162, 179, 0.05) 42%, transparent 68%);
            filter: blur(6px);
        }

        .cursor-glow span:nth-child(2) {
            width: 180px;
            height: 180px;
            margin: -90px 0 0 -90px;
            background: radial-gradient(circle, rgba(103, 232, 249, 0.38), rgba(4, 162, 179, 0.06) 46%, transparent 70%);
            filter: blur(2px);
        }

        .page {
            position: relative;
            z-index: 1;
            isolation: isolate;
        }

        @media (max-width: 900px) {
            .hero, .split, .grid { grid-template-columns: 1fr; }
            .nav { padding: 16px 20px; }
            .wrap { width: min(1120px, calc(100% - 40px)); }
            .hero { padding-top: 42px; }
        }

        @media (prefers-reduced-motion: reduce) {
            .cursor-glow { display: none; }
        }
    </style>
</head>
<body>
    <div class="cursor-glow" aria-hidden="true">
        <span></span>
        <span></span>
    </div>
    <div class="page">
    <nav class="nav">
        <a class="brand" href="{{ route('index') }}">
            <span class="mark"><i class="fa-solid fa-cube"></i></span>
            POS System
        </a>
        <div class="nav-actions">
            @auth
                <a class="btn btn-solid" href="{{ route('dashboard') }}">Open dashboard</a>
            @else
                <a class="btn btn-ghost" href="{{ route('login') }}">Login</a>
                <a class="btn btn-solid" href="{{ route('register') }}">Sign up</a>
            @endauth
        </div>
    </nav>

    <header class="wrap hero">
        <div>
            <div class="kicker"><span class="live"></span> Workspace operating system</div>
            <h1>Run the business from one clear screen.</h1>
            <p class="lead">Sales, inventory, workspaces, and the people in them. Built for teams that want the day to stay visible.</p>
            <div class="hero-actions">
                @auth
                    <a class="btn btn-solid" href="{{ route('dashboard') }}">Continue</a>
                    <a class="btn btn-ghost" href="{{ route('plans.index') }}">View plans</a>
                @else
                    <a class="btn btn-solid" href="{{ route('register') }}">Get started</a>
                    <a class="btn btn-ghost" href="{{ route('login') }}">Login</a>
                @endauth
            </div>
        </div>

        <aside class="panel">
            <div class="panel-top">
                <span>Today</span>
                <span class="live"></span>
            </div>
            <div class="bars" aria-hidden="true">
                <i style="height: 42%"></i>
                <i style="height: 68%"></i>
                <i style="height: 54%"></i>
                <i style="height: 86%"></i>
                <i style="height: 63%"></i>
                <i style="height: 74%"></i>
                <i style="height: 48%"></i>
            </div>
            <div class="metric">
                <div>
                    <span>Workspaces</span>
                    <strong>Teams</strong>
                </div>
                <div>
                    <span>Floor</span>
                    <strong>Sales</strong>
                </div>
                <div>
                    <span>Stock</span>
                    <strong>Live</strong>
                </div>
            </div>
        </aside>
    </header>

    <section class="section">
        <div class="wrap">
            <h2>What you work with</h2>
            <p>The same tools stay together after you sign in.</p>
            <div class="grid">
                <article class="card">
                    <i class="fa-solid fa-building"></i>
                    <h3>Workspaces</h3>
                    <p>Each company has its own people, roles, and profile.</p>
                </article>
                <article class="card">
                    <i class="fa-solid fa-cash-register"></i>
                    <h3>Sales</h3>
                    <p>Follow transactions without leaving the workspace.</p>
                </article>
                <article class="card">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    <h3>Inventory</h3>
                    <p>Keep stock visible for the team that needs it.</p>
                </article>
                <article class="card">
                    <i class="fa-solid fa-table-columns"></i>
                    <h3>Boards</h3>
                    <p>Tickets and sprints sit beside the daily work.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="wrap split">
            <div class="copy">
                <h2>About</h2>
                <p>The system is built for a shop or a larger team. Owners, HR, accountants, and inventory managers each see the workspace they belong to, with the address, people, and work in one place.</p>
            </div>
            <div>
                <article class="mission">
                    <h3>Mission</h3>
                    <p>Give a business a simple place to run sales, stock, and the team.</p>
                </article>
                <article class="mission">
                    <h3>Vision</h3>
                    <p>A workspace that stays clear as the company grows.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="wrap cta">
        <h2>Open your workspace</h2>
        <p>Create an account, pick a plan, and start with the company you already run.</p>
        @auth
            <a class="btn btn-solid" href="{{ route('dashboard') }}">Go to dashboard</a>
        @else
            <a class="btn btn-solid" href="{{ route('register') }}">Create account</a>
        @endauth
    </section>

    <footer>© {{ date('Y') }} POS System</footer>
    </div>
    <script>
        (function () {
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            const dots = document.querySelectorAll('.cursor-glow span');
            const points = [
                { x: window.innerWidth * 0.72, y: 160 },
                { x: window.innerWidth * 0.72, y: 160 }
            ];
            const ease = [0.045, 0.1];
            let target = null;

            document.addEventListener('pointermove', function (event) {
                if (event.pointerType === 'touch') {
                    return;
                }
                target = { x: event.clientX, y: event.clientY };
            });

            function frame() {
                if (target) {
                    points.forEach(function (point, index) {
                        const dest = index === points.length - 1 ? target : points[index + 1];
                        point.x += (dest.x - point.x) * ease[index];
                        point.y += (dest.y - point.y) * ease[index];
                        dots[index].style.transform = 'translate3d(' + point.x + 'px,' + point.y + 'px,0)';
                    });
                }
                requestAnimationFrame(frame);
            }

            requestAnimationFrame(frame);
        })();
    </script>
</body>
</html>
