<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in</title>
    <link href="{{ asset('web/assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    @include('auth.partials.screen-style')
</head>

<body>
    <main class="auth-screen">
        <section class="auth-card">
            <div class="auth-brand">
                <span class="auth-mark"><i class="fa-solid fa-building"></i></span>
                <span>Workspace</span>
            </div>
            <h1>Sign in</h1>
            <p class="auth-lead">Use your account to continue.</p>

            @if (session('status'))
                <div class="auth-status">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="auth-group">
                    <label class="auth-label" for="email">Email</label>
                    <div class="auth-field">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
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
                        <input type="password" name="password" id="password" required autocomplete="current-password"
                            class="@error('password') is-invalid @enderror" placeholder="Password or PIN">
                        <button type="button" class="auth-toggle" data-target="password" aria-label="Show password">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <small class="auth-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="auth-row">
                    <label for="remember_me">
                        <input type="checkbox" name="remember" id="remember_me" value="1">
                        Remember me
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Forgot password?</a>
                    @endif
                </div>

                <button type="submit" class="auth-submit">Sign in</button>
            </form>

            <p class="auth-switch">Need an account? <a href="{{ route('register') }}">Create one</a></p>
        </section>
        <p class="auth-year">&copy; <span id="authYear"></span></p>
    </main>
    @include('auth.partials.screen-script')
</body>

</html>
