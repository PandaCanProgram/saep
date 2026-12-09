@props([
    'title' => 'SAEP — Society of Aerospace Engineers of the Philippines',
    'description' => 'The home of SAEP stories, news, events, officers, and membership. Connecting the Philippine aerospace engineering community.',
    'image' => 'images/above-the-clouds.jpg',
])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1c3153">
    <meta name="description" content="{{ $description }}">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:type" content="{{ request()->routeIs('articles.show') ? 'article' : 'website' }}">
    <meta property="og:image" content="{{ asset($image) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" href="{{ asset(config('society.assets.logo')) }}" type="image/jpeg">
    <title>{{ $title }}</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <div class="utility-bar"><div class="site-container flex items-center justify-between gap-4"><span>Advancing aerospace. Connecting engineers.</span><span class="utility-location"><x-icon name="globe" /> Philippines · Since 1950</span></div></div>
    <header class="site-header">
        <div class="site-container header-inner">
            <a href="{{ route('home') }}" aria-label="SAEP home"><x-society-brand /></a>
            <button class="icon-button mobile-menu" type="button" data-menu-toggle aria-controls="main-navigation" aria-expanded="true" aria-label="Toggle navigation" hidden><x-icon name="menu" /></button>
            <nav id="main-navigation" class="main-navigation" aria-label="Main navigation">
                <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
                <a href="{{ route('home') }}#stories">Blog</a>
                <a href="{{ route('news.index') }}" @if(request()->routeIs('news.*')) aria-current="page" @endif>News</a>
                <a href="{{ route('events.index') }}" @if(request()->routeIs('events.*')) aria-current="page" @endif>Events</a>
                <a href="{{ route('officers') }}" @if(request()->routeIs('officers')) aria-current="page" @endif>Officers</a>
                <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Contact</a>
                <a class="search-toggle" href="#journal-search" data-search-toggle aria-controls="search-panel" aria-expanded="true" aria-label="Search stories"><x-icon name="search" /></a>
                <a class="button button-yellow header-cta" href="{{ route('membership') }}">Membership <x-icon name="arrow-up-right" /></a>
            </nav>
        </div>
        <div id="search-panel" class="search-panel" data-search-panel>
            <form action="{{ route('home') }}#stories" method="GET" role="search" class="site-container search-form">
                <label for="journal-search" class="sr-only">Search stories by title, excerpt, or author</label>
                <x-icon name="search" />
                <input id="journal-search" name="q" type="search" value="{{ is_string(request('q')) ? request('q') : '' }}" maxlength="120" placeholder="Search the SAEP journal…">
                <button class="button button-dark" type="submit">Search <x-icon name="arrow-right" /></button>
            </form>
        </div>
    </header>
    <main id="main-content">{{ $slot }}</main>
    <footer class="site-footer">
        <div class="site-container footer-top">
            <div class="footer-identity"><a href="{{ route('home') }}"><x-society-brand /></a><p>Connecting the people and ideas<br>behind Philippine aerospace.</p></div>
            <div class="footer-links">
                <div><span class="eyebrow">Explore</span><a href="{{ route('home') }}#stories">Blog & insights</a><a href="{{ route('news.index') }}">News & announcements</a><a href="{{ route('events.index') }}">Events</a></div>
                <div><span class="eyebrow">The society</span><a href="{{ route('about') }}">About SAEP</a><a href="{{ route('officers') }}">Officers</a><a href="{{ route('membership') }}">Membership</a></div>
                <div><span class="eyebrow">Get in touch</span><a href="{{ route('contact') }}">Contact the secretariat</a><a href="mailto:{{ config('society.email') }}">{{ config('society.email') }}</a><a href="{{ route('membership') }}#membership-qr">Scan to apply</a></div>
            </div>
        </div>
        <div class="site-container footer-bottom"><span>© {{ date('Y') }} Society of Aerospace Engineers of the Philippines.</span><span>For the people behind flight. <a href="#main-content">Back to top ↑</a></span></div>
    </footer>
</body>
</html>
