<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create account</title>
    <link href="{{ asset('web/assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @include('auth.partials.screen-style')
    <style>
        .otp-boxes {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin: 8px 0 14px;
        }

        .otp-boxes input {
            width: 46px;
            height: 54px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background: #f8fafc;
            text-align: center;
            font-size: 22px;
            font-weight: 600;
            outline: none;
        }

        .otp-boxes input:focus {
            border-color: #94a3b8;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(148, 163, 184, 0.18);
        }

        .otp-timer {
            margin: 0 0 16px;
            text-align: center;
            color: #64748b;
            font-size: 14px;
        }

        .otp-timer strong {
            color: #0f172a;
            font-variant-numeric: tabular-nums;
        }

        .auth-card {
            position: relative;
        }

        .auth-submit:disabled {
            opacity: 0.55;
            cursor: not-allowed;
        }

        .auth-busy {
            position: absolute;
            inset: 0;
            z-index: 5;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(4px);
        }

        .auth-busy[hidden] {
            display: none;
        }

        .auth-busy i {
            font-size: 28px;
            color: #0f172a;
        }

        .auth-busy span {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
        }
    </style>
</head>

<body>
    <main class="auth-screen">
        <section class="auth-card">
            <div class="auth-brand">
                <span class="auth-mark"><i class="fa-solid fa-building"></i></span>
                <span>Workspace</span>
            </div>
            <h1 id="registerTitle">Create account</h1>
            <p class="auth-lead" id="registerLead">Set up your account to get started.</p>

            <form id="registerForm" method="POST" action="{{ route('register') }}">
                @csrf
                <div class="auth-group">
                    <label class="auth-label" for="name">Name</label>
                    <div class="auth-field">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                            autocomplete="name" class="@error('name') is-invalid @enderror" placeholder="Your name">
                    </div>
                    @error('name')
                        <small class="auth-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="auth-group">
                    <label class="auth-label" for="email">Email</label>
                    <div class="auth-field">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                            autocomplete="username" class="@error('email') is-invalid @enderror" placeholder="name@company.com">
                    </div>
                    @error('email')
                        <small class="auth-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="auth-group">
                    <label class="auth-label" for="password">Password</label>
                    <div class="auth-field has-toggle">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" id="password" required autocomplete="new-password"
                            class="@error('password') is-invalid @enderror" placeholder="Password">
                        <button type="button" class="auth-toggle" data-target="password" aria-label="Show password">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <small class="auth-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="auth-group">
                    <label class="auth-label" for="password_confirmation">Confirm password</label>
                    <div class="auth-field has-toggle">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                            autocomplete="new-password" placeholder="Confirm password">
                        <button type="button" class="auth-toggle" data-target="password_confirmation" aria-label="Show password">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                </div>

                <small class="auth-error" id="registerFormError"></small>
                <button type="submit" class="auth-submit" id="registerSubmit">Create account</button>
            </form>

            <form id="otpForm" hidden>
                <p class="auth-lead" style="margin-top:0;">We sent a 6-digit code to <strong id="otpEmail"></strong></p>
                <div class="otp-boxes" id="otpBoxes">
                    <input class="otp-digit" inputmode="numeric" maxlength="1" autocomplete="one-time-code" aria-label="Digit 1">
                    <input class="otp-digit" inputmode="numeric" maxlength="1" aria-label="Digit 2">
                    <input class="otp-digit" inputmode="numeric" maxlength="1" aria-label="Digit 3">
                    <input class="otp-digit" inputmode="numeric" maxlength="1" aria-label="Digit 4">
                    <input class="otp-digit" inputmode="numeric" maxlength="1" aria-label="Digit 5">
                    <input class="otp-digit" inputmode="numeric" maxlength="1" aria-label="Digit 6">
                </div>
                <p class="otp-timer">Code expires in <strong id="otpTimer">1:00</strong></p>
                <small class="auth-error" id="otpError"></small>
                <button type="submit" class="auth-submit" id="otpContinue">Continue</button>
            </form>

            <p class="auth-switch">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>

            <div class="auth-busy" id="authBusy" hidden>
                <i class="fa-solid fa-spinner fa-spin"></i>
                <span id="authBusyText">Please wait</span>
            </div>
        </section>
        <p class="auth-year">&copy; <span id="authYear"></span></p>
    </main>
    @include('auth.partials.screen-script')
    <script>
        (function () {
            const registerForm = document.getElementById('registerForm');
            const otpForm = document.getElementById('otpForm');
            const digits = Array.from(document.querySelectorAll('.otp-digit'));
            const timerLabel = document.getElementById('otpTimer');
            const busy = document.getElementById('authBusy');
            const busyText = document.getElementById('authBusyText');
            let countdown = null;

            function showBusy(message) {
                busyText.textContent = message;
                busy.hidden = false;
            }

            function hideBusy() {
                busy.hidden = true;
            }

            function token() {
                return registerForm.querySelector('input[name="_token"]').value;
            }

            function clearFieldErrors() {
                registerForm.querySelectorAll('.auth-error').forEach(function (node) {
                    if (node.id !== 'registerFormError') {
                        node.textContent = '';
                    }
                });
                document.getElementById('registerFormError').textContent = '';
            }

            function showFieldErrors(errors) {
                Object.keys(errors || {}).forEach(function (name) {
                    const input = registerForm.querySelector('[name="' + name + '"]');
                    if (!input) {
                        return;
                    }
                    const group = input.closest('.auth-group');
                    let note = group.querySelector('.auth-error');
                    if (!note) {
                        note = document.createElement('small');
                        note.className = 'auth-error';
                        group.appendChild(note);
                    }
                    note.textContent = errors[name][0];
                });
            }

            function paintTimer(seconds) {
                const minutes = Math.floor(seconds / 60);
                const rest = String(seconds % 60).padStart(2, '0');
                timerLabel.textContent = minutes + ':' + rest;
            }

            function startTimer(seconds) {
                let left = seconds;
                paintTimer(left);
                countdown = setInterval(function () {
                    left -= 1;
                    if (left <= 0) {
                        clearInterval(countdown);
                        window.location.reload();
                        return;
                    }
                    paintTimer(left);
                }, 1000);
            }

            function codeValue() {
                return digits.map(function (input) {
                    return input.value;
                }).join('');
            }

            digits.forEach(function (input, index) {
                input.addEventListener('input', function () {
                    input.value = input.value.replace(/\D/g, '').slice(0, 1);
                    if (input.value && digits[index + 1]) {
                        digits[index + 1].focus();
                    }
                });
                input.addEventListener('keydown', function (event) {
                    if (event.key === 'Backspace' && !input.value && digits[index - 1]) {
                        digits[index - 1].focus();
                    }
                });
                input.addEventListener('paste', function (event) {
                    const pasted = (event.clipboardData.getData('text') || '').replace(/\D/g, '').slice(0, 6);
                    if (!pasted) {
                        return;
                    }
                    event.preventDefault();
                    pasted.split('').forEach(function (character, offset) {
                        if (digits[offset]) {
                            digits[offset].value = character;
                        }
                    });
                    digits[Math.min(pasted.length, digits.length) - 1].focus();
                });
            });

            registerForm.addEventListener('submit', function (event) {
                event.preventDefault();
                clearFieldErrors();
                const button = document.getElementById('registerSubmit');
                button.disabled = true;
                showBusy('Sending code...');

                fetch(registerForm.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token(),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new FormData(registerForm)
                })
                    .then(function (response) {
                        return response.json().then(function (payload) {
                            return { ok: response.ok, status: response.status, payload: payload };
                        });
                    })
                    .then(function (result) {
                        if (result.status === 422) {
                            showFieldErrors(result.payload.errors || {});
                            if (!result.payload.errors) {
                                document.getElementById('registerFormError').textContent = result.payload.message || 'Check the form and try again.';
                            }
                            hideBusy();
                            button.disabled = false;
                            return;
                        }
                        if (!result.ok) {
                            document.getElementById('registerFormError').textContent = result.payload.message || 'Could not send the code.';
                            hideBusy();
                            button.disabled = false;
                            return;
                        }
                        document.getElementById('registerTitle').textContent = 'Enter the code';
                        document.getElementById('registerLead').hidden = true;
                        document.getElementById('otpEmail').textContent = result.payload.email;
                        registerForm.hidden = true;
                        otpForm.hidden = false;
                        hideBusy();
                        digits[0].focus();
                        startTimer(result.payload.seconds || 60);
                    })
                    .catch(function () {
                        document.getElementById('registerFormError').textContent = 'Could not send the code.';
                        hideBusy();
                        button.disabled = false;
                    });
            });

            otpForm.addEventListener('submit', function (event) {
                event.preventDefault();
                const error = document.getElementById('otpError');
                error.textContent = '';
                const code = codeValue();
                if (code.length !== 6) {
                    error.textContent = 'Enter the 6-digit code.';
                    return;
                }
                const button = document.getElementById('otpContinue');
                button.disabled = true;
                showBusy('Checking code...');

                fetch("{{ route('register.otp') }}", {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': token(),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ otp: code })
                })
                    .then(function (response) {
                        return response.json().then(function (payload) {
                            return { ok: response.ok, payload: payload };
                        });
                    })
                    .then(function (result) {
                        if (!result.ok) {
                            error.textContent = result.payload.message || 'That code is not correct.';
                            hideBusy();
                            button.disabled = false;
                            return;
                        }
                        clearInterval(countdown);
                        window.location.href = result.payload.redirect;
                    })
                    .catch(function () {
                        error.textContent = 'Could not continue. Try again.';
                        hideBusy();
                        button.disabled = false;
                    });
            });
        })();
    </script>
</body>

</html>
