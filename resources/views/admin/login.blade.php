<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Host login · {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-login-page">
    <main class="login-card">
        <a class="admin-mark" href="{{ route('invitation') }}">I/A</a>
        <p class="eyebrow">Host access</p>
        <h1>Manage the night.</h1>
        <p>Sign in to update the invitation, guest list, RSVPs, and email reminders.</p>

        @if($errors->any())
            <div class="form-notice error" role="alert">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('admin.login.store') }}" method="post">
            @csrf
            <label>Email <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></label>
            <label>Password <input type="password" name="password" required autocomplete="current-password"></label>
            <label class="consent"><input type="checkbox" name="remember" value="1"><span>Keep me signed in</span></label>
            <button class="button button-dark" type="submit">Sign in</button>
        </form>

        @if(app()->isLocal())
            <div class="local-credentials"><strong>Local setup</strong><code>admin@invitation.test</code><code>ChangeMe123!</code></div>
        @endif
    </main>
</body>
</html>
