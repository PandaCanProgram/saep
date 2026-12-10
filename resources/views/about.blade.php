<x-site-layout title="About Us — SAEP" description="Get to know the Society of Aerospace Engineers of the Philippines and meet its Board of Directors.">
    <div class="site-container society-page society-about-page">
        <header class="society-page-heading about-page-heading"><div><span class="eyebrow"><span class="status-dot"></span> About the society</span><h1>A shared passion.<br>An open <em>horizon.</em></h1><p>{{ config('society.name') }}.<br>A community connected by the possibilities of flight.</p></div><a class="text-link" href="#officers">Meet our officers <x-icon name="arrow-right" /></a></header>

        <figure class="society-about-image society-about-artwork"><img src="{{ asset('images/saep-front.jpg') }}" alt="SAEP emblem beside the SAEP wordmark featuring an aircraft and silhouettes of people" width="994" height="500" fetchpriority="high"><figcaption>People. Ideas. A shared direction.</figcaption></figure>

        <section class="society-profile" aria-labelledby="society-profile-title"><div><span class="eyebrow">Who we are</span><h2 id="society-profile-title">A community with<br>a shared <em>outlook.</em></h2></div><div><p class="society-profile-lead">{{ config('society.profile.summary') }}</p><p>{{ config('society.profile.introduction') }}</p><a class="profile-source" href="{{ config('society.profile.history_source') }}">Source: SAEP history <x-icon name="arrow-up-right" /></a><a class="text-link" href="{{ route('contact') }}">Connect with the secretariat <x-icon name="arrow-up-right" /></a></div></section>

        <div class="society-values researched-values">
            <section><span class="eyebrow">01 / Our mission</span><h2>Our mission</h2><div class="society-statement"><p>{{ config('society.profile.mission') }}</p><ul>@foreach(config('society.profile.mission_points') as $point)<li>{{ $point }}</li>@endforeach</ul></div></section>
            <section><span class="eyebrow">02 / Our vision</span><h2>Our vision</h2><div class="society-statement">@foreach(config('society.profile.vision') as $paragraph)<p>{{ $paragraph }}</p>@endforeach</div></section>
        </div>

        <x-officer-board :officers="$officers" :terms="$terms" :selected-term="$selectedTerm" />
    </div>
    <x-membership-callout />
</x-site-layout>
