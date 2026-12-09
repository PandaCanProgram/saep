<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex, nofollow"><title>Sign in — SAEP Admin</title><link rel="icon" href="{{ asset(config('society.assets.logo')) }}" type="image/jpeg">
    @fonts
    @vite(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="admin-body admin-login-page">
    <main class="admin-login-shell">
        <section class="admin-login-story"><a class="admin-brand" href="{{ route('home') }}"><img src="{{ asset(config('society.assets.logo')) }}" width="64" height="64" alt="SAEP logo"><span>SAEP<strong>Society of Aerospace Engineers<br>of the Philippines</strong></span></a><div><span class="eyebrow">The publishing desk</span><h1>Every story<br>takes <em>flight.</em></h1><p>A home for the voices, ideas, and milestones of our aerospace community.</p></div><span class="admin-login-foot">Connecting engineers. Since 1950.</span></section>
        <section class="admin-login-form"><a class="text-link" href="{{ route('home') }}"><x-icon name="arrow-left" /> Back to website</a><div><span class="eyebrow">Welcome back</span><h2>Sign in to SAEP.</h2><p>Manage the journal, society updates, and your board roster.</p><x-admin-errors />
            <form action="{{ route('admin.login.store') }}" method="POST" class="admin-form">
                @csrf
                <div class="form-field"><label for="email">Email address</label><input type="email" id="email" name="email" value="{{ is_string(old('email')) ? old('email') : '' }}" required maxlength="254" autocomplete="username" autofocus @error('email') aria-invalid="true" @enderror></div>
                <div class="form-field"><label for="password">Password</label><div class="admin-password-input"><input type="password" id="password" name="password" required maxlength="1024" autocomplete="current-password" @error('password') aria-invalid="true" @enderror><button type="button" data-password-toggle="password" aria-pressed="false" hidden>Show</button></div></div>
                <button type="submit" class="button button-dark">Sign in <x-icon name="arrow-right" /></button>
            </form><p class="admin-login-help">Need access or a password reset? Contact your website administrator.</p>
        </div><span class="admin-login-foot">Authorized society editors only.</span></section>
    </main>
</body>
</html>
