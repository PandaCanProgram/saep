<x-site-layout>
    <div class="site-container">
        <section id="home" data-home-section tabindex="-1" class="society-hero" aria-labelledby="home-title">
            <div class="society-hero-copy">
                <span class="eyebrow"><span class="status-dot"></span> Welcome to SAEP</span>
                <h1 id="home-title">Connecting people.<br>Advancing <em>aerospace.</em></h1>
                <p>The Society of Aerospace Engineers of the Philippines. A place to discover our society, keep up with its news, and stay connected.</p>
                <div class="society-hero-actions"><a class="button button-dark" href="{{ route('about') }}">Get to know us <x-icon name="arrow-up-right" /></a><a class="text-link" href="{{ route('news.index') }}">Latest news <x-icon name="arrow-right" /></a></div>
                <div class="society-hero-signature"><span>Philippine perspectives.</span><span>A shared aerospace outlook.</span></div>
            </div>
            <figure class="society-hero-image society-hero-artwork"><img src="{{ asset('images/saep-front.jpg') }}?v=a743e5d8b5b1" alt="SAEP Board of Directors 2025-2027 with officer portraits and aviation imagery" width="1600" height="800" fetchpriority="high"><figcaption><span class="status-dot"></span> For the people behind flight.</figcaption></figure>
        </section>

        <section id="about" data-home-section tabindex="-1" class="home-about-preview" aria-labelledby="home-about-title">
            <div class="home-about-mark"><img src="{{ asset(config('society.assets.logo')) }}" width="190" height="190" alt="SAEP official emblem" loading="lazy"><span>One society.<br>Shared possibilities.</span></div>
            <div class="home-about-copy"><span class="eyebrow">About Us</span><h2 id="home-about-title">A shared passion.<br>A wider <em>horizon.</em></h2><p>{{ config('society.profile.summary') }}</p><a class="text-link" href="{{ route('about') }}">More about SAEP <x-icon name="arrow-up-right" /></a></div>
            <div class="home-mission-vision">
                <section><h3>Our mission</h3><div class="society-statement"><p>{{ config('society.profile.mission') }}</p><ul>@foreach(config('society.profile.mission_points') as $point)<li>{{ $point }}</li>@endforeach</ul></div></section>
                <section><h3>Our vision</h3><div class="society-statement">@foreach(config('society.profile.vision') as $paragraph)<p>{{ $paragraph }}</p>@endforeach</div></section>
            </div>
        </section>

        <section class="home-network-preview" aria-labelledby="home-network-title">
            <div class="section-heading"><div><span class="eyebrow">Across the SAEP community</span><h2 id="home-network-title">Our <em>network.</em></h2></div><a class="button button-outline" href="{{ route('about') }}#network">More about our network <x-icon name="arrow-up-right" /></a></div>
            <div class="network-grid">
                @foreach($networkPreview as $organization)
                    <article class="network-card network-preview-card"><span class="eyebrow">{{ $organization['type'] }}</span><h3>{{ $organization['name'] }}</h3><p class="network-preview-description">{{ $organization['description'] }}</p></article>
                @endforeach
            </div>
            <p class="network-preview-note">Explore available organization profiles and contact details.</p>
        </section>

        <section id="news" data-home-section tabindex="-1" class="home-news-section society-home-news" aria-labelledby="home-news-title">
            <div class="section-heading"><div><span class="eyebrow">From the society</span><h2 id="home-news-title">Latest <em>news.</em></h2></div><a class="text-link" href="{{ route('news.index') }}">All news <x-icon name="arrow-right" /></a></div>
            <div class="related-grid">
                @forelse($news as $article)
                    <x-story-card :article="$article" />
                @empty
                    <div class="inline-empty"><p>Society news will appear here.</p><a class="text-link" href="{{ route('news.index') }}">Visit the newsroom <x-icon name="arrow-right" /></a></div>
                @endforelse
            </div>
        </section>

        <section id="faqs" data-home-section tabindex="-1" class="home-faq-section" aria-labelledby="home-faq-title">
            <div class="home-section-intro"><span class="eyebrow">FAQs</span><h2 id="home-faq-title">Frequently asked <em>questions.</em></h2></div>
            <x-faq-list :items="config('society.faqs')" :include-travel="true" />
        </section>

        <section id="contacts" data-home-section tabindex="-1" class="home-contact-section" aria-labelledby="home-contact-title">
            <div class="home-section-intro"><span class="eyebrow">Contacts</span><h2 id="home-contact-title">Let’s stay <em>connected.</em></h2><p>Have a question about the society, membership, or the information in our guide? Get in touch with the SAEP Secretariat.</p><a class="text-link" href="{{ route('contact') }}">Send an inquiry <x-icon name="arrow-up-right" /></a></div>
            <dl class="home-contact-details"><div><dt>Email us</dt><dd><a href="mailto:{{ config('society.email') }}">{{ config('society.email') }}</a></dd></div><div><dt>Give us a call</dt><dd>@foreach(config('society.phones') as $phone)<a href="tel:{{ $phone['number'] }}">{{ $phone['label'] }}</a>@endforeach</dd></div><div><dt>Secretariat address</dt><dd>{{ config('society.address') }}</dd></div></dl>
        </section>
    </div>
    <x-membership-callout />
</x-site-layout>
