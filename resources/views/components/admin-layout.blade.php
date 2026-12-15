@props(['title', 'section' => 'overview'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#1c3153">
    <title>{{ $title }} — SAEP Admin</title>
    <link rel="icon" href="{{ asset(config('society.assets.logo')) }}" type="image/jpeg">
    @fonts
    @vite(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="admin-body">
    <a class="skip-link" href="#admin-main">Skip to content</a>
    <div class="admin-shell">
        <aside class="admin-sidebar" id="admin-sidebar">
            <a class="admin-brand" href="{{ route('admin.dashboard') }}"><img src="{{ asset(config('society.assets.logo')) }}" width="48" height="48" alt=""><span>SAEP<strong>Publishing desk</strong></span></a>
            <span class="admin-nav-label">Workspace</span>
            <nav aria-label="Administration">
                <a href="{{ route('admin.dashboard') }}" @if($section === 'overview') aria-current="page" @endif><span aria-hidden="true">◫</span> Overview</a>
                @foreach(\App\Models\Article::CONTENT_TYPES as $key => $label)
                    <a href="{{ route('admin.articles.index', ['type' => $key]) }}" @if($section === $key) aria-current="page" @endif><span aria-hidden="true">▤</span> {{ $label }}</a>
                @endforeach
                <a href="{{ route('admin.officers.index') }}" @if($section === 'officers') aria-current="page" @endif><span aria-hidden="true">◎</span> Officers</a>
                <a href="{{ route('admin.sub-organizations.index') }}" @if($section === 'sub-organizations') aria-current="page" @endif><x-icon name="globe" /> Sub-organizations</a>
                <a href="{{ route('admin.member-sectors.index') }}" @if($section === 'member-statistics') aria-current="page" @endif><span aria-hidden="true">#</span> Member Statistics</a>
            </nav>
            <div class="admin-sidebar-bottom">
                <span class="admin-nav-label">Account</span>
                <nav aria-label="Account"><a href="{{ route('admin.password.edit') }}" @if($section === 'password') aria-current="page" @endif><span aria-hidden="true">⚿</span> Password</a><a href="{{ route('home') }}" target="_blank" rel="noopener"><x-icon name="arrow-up-right" /> View website<span class="sr-only"> (opens in a new tab)</span></a></nav>
                <div class="admin-user"><span class="admin-user-mark" aria-hidden="true">{{ mb_substr(auth()->user()->name, 0, 1) }}</span><div><strong>{{ auth()->user()->name }}</strong><span>{{ auth()->user()->email }}</span></div></div>
                <form action="{{ route('admin.logout') }}" method="POST">@csrf<button type="submit" class="admin-signout">Sign out <x-icon name="arrow-right" /></button></form>
            </div>
        </aside>
        <div class="admin-content">
            <header class="admin-topbar"><div><button type="button" class="icon-button admin-menu-toggle" data-admin-menu aria-controls="admin-sidebar" aria-expanded="true" hidden><x-icon name="menu" /><span class="sr-only">Toggle admin navigation</span></button><span>Society of Aerospace Engineers of the Philippines</span></div><span class="admin-workspace-tag"><span class="status-dot"></span> Admin workspace</span></header>
            <main id="admin-main" class="admin-main">
                @if(session('status'))<div class="admin-alert admin-alert-success" role="status">{{ session('status') }}</div>@endif
                {{ $slot }}
            </main>
            <footer class="admin-footer">SAEP · For the people behind flight.<span>All editor times are Philippine time (PHT).</span></footer>
        </div>
    </div>
    <dialog class="admin-dialog" data-delete-dialog aria-labelledby="delete-title" aria-describedby="delete-description">
        <span class="admin-dialog-symbol" aria-hidden="true">!</span><h2 id="delete-title">Delete this item?</h2><p id="delete-description">“<span data-delete-title></span>” will be permanently removed. This cannot be undone.</p>
        <div class="admin-dialog-actions"><button class="button button-outline" type="button" data-delete-cancel>Keep item</button><button class="button button-danger" type="button" data-delete-confirm>Delete item</button></div>
    </dialog>
</body>
</html>
