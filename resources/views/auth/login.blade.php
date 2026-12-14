@php($brand = \App\Models\SystemSetting::branding())
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · {{ $brand['mess_name'] }}</title>
    <link rel="icon" href="{{ $brand['favicon_url'] }}">
    <link rel="stylesheet" href="{{ asset('css/elegant-demo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth-compact.css') }}">
</head>
<body class="auth-page">
    <main class="auth-shell">
        <section class="auth-art" aria-label="MessMate welcome">
            <div class="art-orb orb-one"></div><div class="art-orb orb-two"></div>
            <div class="art-copy"><h1>Hey<br>Welcome<br>Back</h1></div>
        </section>
        <section class="auth-content">
            <div class="auth-card">
                <div class="auth-mark"><img src="{{ $brand['logo_url'] }}" alt="{{ $brand['mess_name'] }}"><span>{{ $brand['mess_name'] }}</span></div>
                <h2>Login</h2>

                @if (session('success'))<div class="auth-success" role="status">{{ session('success') }}</div>@endif
                @if ($errors->any())<div class="auth-error" role="alert">{{ $errors->first() }}</div>@endif

                <form method="POST" action="{{ route('login.store') }}" class="auth-form">
                    @csrf
                    <label for="login">Username or email</label>
                    <input id="login" name="login" type="text" value="{{ old('login') }}" placeholder="e.g. admin or admin@mess.local" autocomplete="username" required autofocus>
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" required>
                    <label class="remember"><input type="checkbox" name="remember" value="1"> <span>Remember me</span></label>
                    <button class="auth-submit" type="submit">Sign in <span>→</span></button>
                </form>
            </div>
        </section>
    </main>
</body>
</html>
