@php
    $user = auth()->user();
    $workspace = session()->get('workspace');
    $bgColor = $user->bg_color;
    $useSolidBg = is_string($bgColor) && preg_match('/^#[0-9A-Fa-f]{6}$/', $bgColor);
    $hasPhoto = $user->profile_image && $user->profile_image !== 'default.svg';
    $parts = preg_split('/\s+/', trim($user->name));
    $initials = count($parts) > 1
    ? strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1))
    : strtoupper(substr($user->name, 0, 2));
    $colors = ['#0d6efd', '#6610f2', '#6f42c1', '#d63384', '#dc3545', '#fd7e14', '#198754', '#20c997', '#0aa2c0'];
    $initialColor = $colors[abs(crc32($user->name)) % count($colors)];
    $lockFailed = empty($lockEmbedded) && $errors->any();
    @endphp
    <style>
        #appLock,
        #appLock * {
            box-sizing: border-box;
        }

        #appLock ::selection {
            background: rgba(15, 23, 42, 0.18);
            color: #0f172a;
        }

        #appLock {
            position: fixed;
            inset: 0;
            z-index: 100000;
            margin: 0;
            min-height: 100vh;
            font-family: "Segoe UI", system-ui, sans-serif;
            color: #0f172a;
            background: #0b1220;
            overflow: hidden;
        }

        #appLock.is-parked {
            transform: translateY(-105%);
            pointer-events: none;
        }

        #appLock.is-shown {
            transform: translateY(0);
        }

        #appLock.is-sliding {
            transition: transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .lock-bg {
            position: fixed;
            inset: 0;
            background: #080b14 center / cover no-repeat;
            z-index: 0;
        }

        .lock-veil {
            position: fixed;
            inset: 0;
            z-index: 2;
            pointer-events: none;
            backdrop-filter: blur(10px) saturate(1.35);
            -webkit-backdrop-filter: blur(48px) saturate(1.35);
        }

        .lock-screen {
            position: relative;
            z-index: 3;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }

        .lock-clock {
            text-align: center;
            color: #1e293b;
            margin-bottom: 28px;
        }

        .lock-clock strong {
            display: block;
            font-size: 42px;
            font-weight: 600;
            letter-spacing: -0.03em;
            line-height: 1;
            font-variant-numeric: tabular-nums;
        }

        .lock-clock span {
            display: block;
            margin-top: 8px;
            font-size: 14px;
            color: #334155;
        }

        .lock-cover {
            position: fixed;
            inset: 0;
            z-index: 6;
            transform: translateY(0);
            transition: transform 0.78s cubic-bezier(0.76, 0, 0.18, 1);
        }

        .lock-cover.is-away {
            transform: translateY(-105%);
            pointer-events: none;
        }

        .lock-cover.is-instant {
            transition: none;
        }

        .lock-wallpaper {
            position: absolute;
            inset: 0;
            background: #080b14 center / cover no-repeat;
        }

        .lock-bottom-blur,
        .lock-bottom-shade {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 240px;
            z-index: 1;
            pointer-events: none;
        }

        .lock-bottom-blur {
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            -webkit-mask-image: linear-gradient(to bottom, transparent 0%, #000 100%);
            mask-image: linear-gradient(to bottom, transparent 0%, #000 100%);
        }

        .lock-bottom-shade {
            background: linear-gradient(to bottom, rgba(8, 11, 20, 0) 0%, rgba(8, 11, 20, 0.78) 100%);
        }

        .lock-screen.is-open .lock-card,
        .lock-screen.is-open .lock-card input {
            cursor: auto;
        }

        .lock-screen.is-open .lock-card button {
            cursor: pointer;
        }

        .lock-corner {
            position: absolute;
            left: 28px;
            bottom: 28px;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            text-align: left;
            color: #fff;
            pointer-events: none;
            text-shadow: 0 0 20px #00eaff, 0 8px 28px rgba(15, 23, 42, 0.45);
        }

        .lock-corner strong {
            display: block;
            font-size: clamp(46px, 8vw, 76px);
            font-weight: 500;
            letter-spacing: -0.045em;
            line-height: 0.95;
            font-variant-numeric: tabular-nums;
        }

        .lock-corner span {
            display: block;
            margin-top: 10px;
            font-size: 18px;
            font-weight: 500;
        }

        .lock-hint {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 36px;
            margin: 0;
            text-align: center;
            color: rgba(255, 255, 255, 0.88);
            font-size: 13px;
            letter-spacing: 0.04em;
            text-shadow: 0 4px 16px rgba(15, 23, 42, 0.4);
        }

        .lock-card {
            position: relative;
            z-index: 1;
            width:300px;
            transform: scale(0);
            opacity: 0;
            transition: transform 1s cubic-bezier(0.22, 1, 0.36, 1) 0.12s, opacity 0.45s ease 0.12s;
            background: rgba(255, 255, 255, 0.58);
            border: 1px solid rgba(255, 255, 255, 0.62);
            border-radius: 20px;
            padding: 32px 28px 24px;
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, 0.72),
                0 28px 60px rgba(15, 23, 42, 0.32);
            backdrop-filter: blur(22px) saturate(1.45);
            -webkit-backdrop-filter: blur(22px) saturate(1.45);
        }

        .lock-screen.is-open .lock-card {
            transform: scale(1);
            opacity: 1;
        }

        .lock-screen.is-instant .lock-card {
            transition: none;
        }

        .lock-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            display: block;
            margin: 0 auto 14px;
            border: 5px solid #fff;
            box-shadow: 2px 3px 15px 5px rgb(112, 112, 112)
        }

        .lock-initials {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 26px;
            font-weight: 600;
            background: {{ $initialColor }};
        }

        .lock-card h1 {
            text-align: center;
            font-size: 14px;
            font-weight: 600;
        }

        .lock-workspace {
            margin: 6px 0 0;
            text-align: center;
            color: #334155;
            font-size: 13px;
        }

        .lock-note {
            margin: 5px 0 5px;
            text-align: center;
            color: #1e293b;
            font-size: 12px;
        }

        .lock-field {
            position: relative;
        }

        .lock-field i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #334155;
        }

        .lock-field input {
            width: 100%;
            height: 30px;
            border: 1px solid rgba(255, 255, 255, 0.7);
            border-radius: 5px;
            padding: 0 46px;
            font-size: 15px;
            outline: none;
            color: #0f172a;
            caret-color: #0f172a;
            background: rgba(255, 255, 255, 0.55);
        }

        .lock-field input::placeholder {
            color: #334155;
        }

        .lock-field input:focus {
            border-color: rgba(255, 255, 255, 0.95);
            background: rgba(255, 255, 255, 0.78);
            box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.28);
        }

        .lock-field input.is-invalid {
            border-color: #dc3545;
            background: #fff;
        }

        .lock-toggle {
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            border: 0;
            border-radius: 8px;
            background: transparent;
            color: #64748b;
            z-index: 1;
        }

        .lock-toggle i {
            position: static;
            left: auto;
            top: auto;
            transform: none;
        }

        .lock-error {
            display: block;
            margin-top: 8px;
            color: #dc3545;
            font-size: 13px;
            font-weight: 600;
        }

        .lock-submit {
            display: block;
            width: 30%;
            height: 30px;
            margin: 14px auto 0;
            border: 0;
            border-radius: 5px;
            background: #0f172a;
            color: #fff;
            font-weight: 600;
            letter-spacing: 0.01em;
        }

        .lock-submit:hover {
            background: #1e293b;
        }

        .lock-submit.is-shaking {
            animation: lock-shake 0.55s cubic-bezier(0.36, 0.07, 0.19, 0.97) both;
        }

        @keyframes lock-shake {
            0%,
            100% {
                transform: translateX(0);
            }

            15% {
                transform: translateX(-7px);
            }

            30% {
                transform: translateX(6px);
            }

            45% {
                transform: translateX(-4px);
            }

            60% {
                transform: translateX(3px);
            }

            75% {
                transform: translateX(-2px);
            }

            90% {
                transform: translateX(1px);
            }
        }

        .lock-switch {
            text-align: center;
        }

        .lock-switch button {
            border: 0;
            background: transparent;
            color: #334155;
            font-size: 10px;
            padding: 0;
        }

        .lock-switch button span {
            color: #0f172a;
            font-weight: 600;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .lock-year {
            margin-top: 22px;
            color: #64748b;
            font-size: 12px;
        }
        
    </style>
<div id="appLock" class="{{ !empty($lockEmbedded) ? 'is-parked' : '' }}">
    <div class="lock-bg" @if($useSolidBg) style="background: {{ $bgColor }};" @else style="background-image: url('{{ asset('web/uploads/bg_images/' . ($user->bg_image ?: 'default.png')) }}')" @endif></div>
    <div class="lock-veil"></div>
    <div class="lock-cover {{ $lockFailed ? 'is-away is-instant' : '' }}" id="lockCover">
        <div class="lock-wallpaper" @if($useSolidBg) style="background: {{ $bgColor }};" @else style="background-image: url('{{ asset('web/uploads/bg_images/' . ($user->bg_image ?: 'default.png')) }}')" @endif></div>
        <div class="lock-bottom-blur"></div>
        <div class="lock-bottom-shade"></div>
        <div class="lock-corner">
            <strong id="lockTime">--:--</strong>
            <span id="lockDate"></span>
        </div>
    </div>
    <main class="lock-screen {{ $lockFailed ? 'is-open is-instant' : '' }}">
        <section class="lock-card">
            @if($hasPhoto)
            <img class="lock-avatar" src="{{ asset('web/uploads/profile_image/' . $user->profile_image) }}" alt="{{ $user->name }}">
            @else
            <div class="lock-avatar lock-initials">{{ $initials ?: '?' }}</div>
            @endif
            <h1>{{ $user->name }}</h1>
            <form action="{{ route('user.unlock') }}" method="post">
                @csrf
                <label class="visually-hidden" for="userpassword">Password</label>
                <div class="lock-field">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" id="userpassword" placeholder="Password or PIN"
                        class="{{ $lockFailed ? 'is-invalid' : '' }}" autocomplete="current-password">
                    <button type="button" class="lock-toggle" id="togglePassword" aria-label="Show password">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
               
                <button class="lock-submit {{ $lockFailed ? 'is-shaking' : '' }}" type="submit">Unlock</button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="lock-switch">
                @csrf
                <button type="submit">Not you? <span>Sign out</span></button>
            </form>
        </section>

    </main>

    <script>
        const unlockButton = document.querySelector('.lock-submit');

        function shakeUnlock() {
            unlockButton.classList.remove('is-shaking');
            void unlockButton.offsetWidth;
            unlockButton.classList.add('is-shaking');
        }

        let lockRequest = null;

        unlockButton.closest('form').addEventListener('submit', function (event) {
            if (document.getElementById('userpassword').value.trim() === '') {
                event.preventDefault();
                shakeUnlock();
                return;
            }
            if (!lockRequest) {
                return;
            }
            event.preventDefault();
            const form = this;
            const pending = lockRequest;
            lockRequest = null;
            pending.finally(function () {
                form.submit();
            });
        });

        function paintClock() {
            const time = document.getElementById('lockTime');
            const date = document.getElementById('lockDate');
            if (!time || !date) {
                return;
            }
            const now = new Date();
            time.textContent = now.toLocaleTimeString([], {
                hour: 'numeric',
                minute: '2-digit'
            });
            date.textContent = now.toLocaleDateString([], {
                weekday: 'long',
                month: 'long',
                day: 'numeric'
            });
        }

        const lockCover = document.getElementById('lockCover');
        const lockScreen = document.querySelector('.lock-screen');
        const passwordInput = document.getElementById('userpassword');

        function openLock() {
            if (lockCover.classList.contains('is-away')) {
                return;
            }
            lockCover.classList.remove('is-instant');
            lockScreen.classList.remove('is-instant');
            lockCover.classList.add('is-away');
            lockScreen.classList.add('is-open');
            window.setTimeout(function () {
                passwordInput.focus();
            }, 420);
        }

        function closeLock() {
            if (!lockCover.classList.contains('is-away')) {
                return;
            }
            lockCover.classList.remove('is-instant');
            lockScreen.classList.remove('is-instant');
            void lockCover.offsetWidth;
            lockCover.classList.remove('is-away');
            lockScreen.classList.remove('is-open');
            passwordInput.blur();
        }

        lockCover.addEventListener('click', openLock);

        lockScreen.addEventListener('click', function (event) {
            if (event.target.closest('.lock-card')) {
                return;
            }
            closeLock();
        });

        if (lockScreen.classList.contains('is-open')) {
            passwordInput.focus();
        }

        paintClock();
        setInterval(paintClock, 1000);

        const runtimeLock = document.getElementById('appLock');
        const lockSessionUrl = "{{ route('user.lock') }}";

        function showRuntimeLock() {
            if (!runtimeLock || !runtimeLock.classList.contains('is-parked')) {
                return;
            }
            document.body.style.overflow = 'hidden';
            const layout = document.getElementById('layout-wrapper');
            if (layout) {
                layout.setAttribute('inert', '');
            }
            paintClock();
            runtimeLock.classList.add('is-sliding');
            void runtimeLock.offsetWidth;
            runtimeLock.classList.add('is-shown');
            runtimeLock.classList.remove('is-parked');
        }

        function lockSession(attempt) {
            const token = document.querySelector('meta[name="csrf-token"]');
            if (!token) {
                return Promise.resolve();
            }
            return fetch(lockSessionUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token.content
                },
                body: JSON.stringify({ return_to: window.location.href })
            }).then(function (response) {
                if (!response.ok) {
                    throw new Error();
                }
            }).catch(function () {
                if (attempt >= 3) {
                    return;
                }
                return new Promise(function (resolve) {
                    window.setTimeout(function () {
                        resolve(lockSession(attempt + 1));
                    }, 1200);
                });
            });
        }

        document.addEventListener('click', function (event) {
            const link = event.target.closest('.js-lock-screen');
            if (!link) {
                return;
            }
            event.preventDefault();
            showRuntimeLock();
            if (!lockRequest) {
                lockRequest = lockSession(1);
            }
        });

        document.getElementById('togglePassword').addEventListener('click', function() {
            const input = document.getElementById('userpassword');
            const icon = this.querySelector('i');
            const showing = input.type === 'text';
            input.type = showing ? 'password' : 'text';
            icon.className = showing ? 'fa-solid fa-eye' : 'fa-solid fa-eye-slash';
            this.setAttribute('aria-label', showing ? 'Show password' : 'Hide password');
        });
    </script>
</div>