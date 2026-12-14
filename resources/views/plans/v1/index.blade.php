<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Plans</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", system-ui, sans-serif;
            color: #0f172a;
            background:
                radial-gradient(900px 480px at 50% -10%, rgba(148, 163, 184, 0.28), transparent 60%),
                #0f172a;
        }

        .plans-screen {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 48px 20px 36px;
        }

        .plans-head {
            width: min(1040px, 100%);
            text-align: center;
            margin-bottom: 28px;
        }

        .plans-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: #e2e8f0;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .plans-mark {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.14);
        }

        .plans-head h1 {
            margin: 16px 0 6px;
            color: #fff;
            font-size: 32px;
            font-weight: 600;
        }

        .plans-head p {
            margin: 0 auto;
            max-width: 460px;
            color: #94a3b8;
            font-size: 15px;
        }

        .plans-grid {
            width: min(1040px, 100%);
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 18px;
            align-items: stretch;
        }

        .plan-card {
            position: relative;
            display: flex;
            flex-direction: column;
            background: #fff;
            border-radius: 20px;
            padding: 28px 24px 24px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28);
        }

        .plan-card h2 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }

        .plan-card .summary {
            min-height: 44px;
            margin: 8px 0 18px;
            color: #64748b;
            font-size: 14px;
        }

        .plan-price {
            display: flex;
            align-items: baseline;
            gap: 6px;
            margin: 0;
        }

        .plan-price b {
            font-size: 40px;
            line-height: 1;
            font-weight: 600;
            letter-spacing: -0.03em;
        }

        .plan-price span,
        .plan-bill {
            color: #64748b;
            font-size: 14px;
        }

        .plan-bill {
            margin: 6px 0 18px;
        }

        .plan-card form {
            margin: 0;
        }

        .plan-btn {
            display: block;
            width: 100%;
            height: 46px;
            border: 0;
            border-radius: 12px;
            background: #0f172a;
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            line-height: 46px;
            cursor: pointer;
        }

        .plan-btn:hover {
            background: #1e293b;
            color: #fff;
        }

        .plan-card ul {
            list-style: none;
            margin: 20px 0 0;
            padding: 18px 0 0;
            border-top: 1px solid #e2e8f0;
            display: grid;
            gap: 10px;
        }

        .plan-card li {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            font-size: 14px;
            color: #334155;
        }

        .plan-card li i {
            margin-top: 3px;
            color: #0f172a;
        }

        .plan-card.featured {
            background: #fff;
            border: 2px solid #fff;
            box-shadow: 0 0 0 1px rgba(255, 255, 255, 0.35), 0 24px 60px rgba(15, 23, 42, 0.28);
        }

        .plan-tag {
            position: absolute;
            top: 16px;
            right: 16px;
            padding: 4px 10px;
            border-radius: 999px;
            background: #0f172a;
            color: #fff;
            font-size: 12px;
            font-weight: 600;
        }

        .plans-empty {
            width: min(480px, 100%);
            background: #fff;
            border-radius: 20px;
            padding: 40px 24px;
            text-align: center;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28);
        }

        .plans-empty h2 {
            margin: 12px 0 6px;
            font-size: 18px;
        }

        .plans-empty p {
            margin: 0;
            color: #64748b;
        }

        .plans-actions {
            margin-top: 22px;
        }

        .plans-link {
            border: 0;
            background: transparent;
            color: #e2e8f0;
            font-size: 14px;
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 3px;
            cursor: pointer;
        }

        .plans-year {
            margin-top: 28px;
            color: #64748b;
            font-size: 12px;
        }
    </style>
</head>

<body>
    @php
        $featuredId = $plans->count() > 1 ? optional($plans->sortByDesc('price')->first())->id : null;
    @endphp

    <main class="plans-screen">
        <header class="plans-head">
            <div class="plans-brand">
                <span class="plans-mark"><i class="fa-solid fa-building"></i></span>
                <span>Workspace</span>
            </div>
            <h1>Choose a plan</h1>
            <p>Subscribe once, then create workspaces and start working. Plans are billed monthly.</p>
        </header>

        @if($plans->isEmpty())
            <section class="plans-empty">
                <i class="fa-solid fa-layer-group"></i>
                <h2>No plans yet</h2>
                <p>Plans are not available right now.</p>
            </section>
        @else
            <div class="plans-grid">
                @foreach($plans as $plan)
                    @php
                        $featured = $plan->id === $featuredId;
                        $features = preg_split('/\r\n|\r|\n/', trim((string) $plan->instructions));
                        $features = array_values(array_filter(array_map(function ($line) {
                            return trim(ltrim(trim($line), "-•*"));
                        }, $features ?: [])));
                    @endphp
                    <section class="plan-card {{ $featured ? 'featured' : '' }}">
                        @if($featured)
                            <span class="plan-tag">Most popular</span>
                        @endif
                        <h2>{{ $plan->title }}</h2>
                        <p class="summary">{{ $plan->description }}</p>
                        <p class="plan-price">
                            <b>${{ number_format($plan->price, 0) }}</b>
                            <span>/month</span>
                        </p>
                        <p class="plan-bill">Billed monthly</p>

                        @auth
                            <form action="{{ route('purchase.plan') }}" method="post">
                                @csrf
                                <input type="hidden" name="plan_id" value="{{ $plan->id }}">
                                <button type="submit" class="plan-btn">Choose {{ $plan->title }}</button>
                            </form>
                        @else
                            <a class="plan-btn" href="{{ route('login') }}">Choose {{ $plan->title }}</a>
                        @endauth

                        @if(count($features))
                            <ul>
                                @foreach($features as $feature)
                                    <li>
                                        <i class="fa-solid fa-check"></i>
                                        <span>{{ $feature }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </section>
                @endforeach
            </div>
        @endif

        <div class="plans-actions">
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="plans-link">Sign out</button>
                </form>
            @else
                <a class="plans-link" href="{{ route('login') }}">Sign in</a>
            @endauth
        </div>
        <p class="plans-year">&copy; <span id="plansYear"></span></p>
    </main>
    <script>
        document.getElementById('plansYear').textContent = new Date().getFullYear();
    </script>
</body>

</html>
