@props([
    'title' => 'SAEP — Society of Aerospace Engineers of the Philippines',
    'description' => 'Meet SAEP, read society news, explore frequently asked questions, and connect with the Philippine aerospace engineering community.',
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
<body class="has-social-rail">
    <a class="skip-link" href="#main-content">Skip to content</a>
    <div class="utility-bar"><div class="site-container flex items-center justify-between gap-4"><span>Advancing aerospace. Connecting engineers.</span><span class="utility-location"><x-icon name="globe" /> Philippines · Since 1950</span></div></div>
    <header class="site-header">
        <div class="site-container header-inner">
            <a href="{{ route('home') }}" aria-label="SAEP home"><x-society-brand /></a>
            <button class="icon-button mobile-menu" type="button" data-menu-toggle aria-controls="main-navigation" aria-expanded="true" aria-label="Toggle navigation" hidden><x-icon name="menu" /></button>
            <nav id="main-navigation" class="main-navigation" aria-label="Main navigation">
                <a href="{{ route('home') }}#home" data-section-link="home" @if(request()->routeIs('home')) aria-current="location" @endif>Home</a>
                <a href="{{ route('about') }}" data-section-link="about" @if(request()->routeIs('about')) aria-current="page" @endif>About Us</a>
                <a href="{{ route('home') }}#news" data-section-link="news" @if(request()->routeIs('news.*', 'articles.*')) aria-current="page" @endif>News</a>
                <a href="{{ route('members') }}" @if(request()->routeIs('members')) aria-current="page" @endif>Members</a>
                <a href="{{ route('home') }}#faqs" data-section-link="faqs" @if(request()->routeIs('faqs')) aria-current="page" @endif>FAQs</a>
                <a href="{{ route('home') }}#contacts" data-section-link="contacts" @if(request()->routeIs('contact')) aria-current="page" @endif>Contacts</a>
                <a class="button button-dark header-cta" href="{{ route('membership') }}" @if(request()->routeIs('membership')) aria-current="page" @endif>Membership <x-icon name="arrow-up-right" /></a>
            </nav>
        </div>
    </header>
    <x-social-links />
    <main id="main-content">{{ $slot }}</main>
    <footer class="site-footer">
        <div class="site-container footer-top">
            <div class="footer-identity"><a href="{{ route('home') }}"><x-society-brand /></a><p>Connecting the people and ideas<br>behind Philippine aerospace.</p></div>
            <div class="footer-links">
                <div><span class="eyebrow">Explore</span><a href="{{ route('home') }}">Home</a><a href="{{ route('news.index') }}">News</a><a href="{{ route('members') }}">Members</a><a href="{{ route('faqs') }}">FAQs</a></div>
                <div><span class="eyebrow">The society</span><a href="{{ route('about') }}">About Us</a><a href="{{ route('about') }}#officers">Our officers</a><a href="{{ route('about') }}#network">Our network</a><a href="{{ route('membership') }}">Membership</a></div>
                <div><span class="eyebrow">Get in touch</span><a href="{{ route('contact') }}">Contact the secretariat</a><a href="mailto:{{ config('society.email') }}">{{ config('society.email') }}</a><a href="{{ route('membership') }}#membership-qr">Scan to apply</a></div>
            </div>
        </div>
        <div class="site-container footer-bottom"><span>© {{ date('Y') }} Society of Aerospace Engineers of the Philippines.</span><span>For the people behind flight. <a href="#main-content">Back to top ↑</a></span></div>
    </footer>
</body>
</html>
