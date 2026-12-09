<x-site-layout>
    <div class="site-container">
        <section class="journal-intro" aria-labelledby="journal-title">
            <div>
                <div class="eyebrow intro-eyebrow"><span class="status-dot"></span> Society of Aerospace Engineers of the Philippines @if($hasDemoArticles)<span class="preview-tag">Preview · Sample editorial content</span>@endif</div>
                <h1 id="journal-title">Connecting people.<br>Advancing <em>aerospace.</em></h1>
            </div>
            <div class="intro-description"><p>Stories, shared knowledge, and new connections.<br>Your home in the Philippine aerospace community.</p><a class="text-link" href="{{ route('membership') }}">Be part of SAEP <x-icon name="arrow-right" /></a></div>
        </section>

        <nav class="society-shortcuts" aria-label="Explore SAEP"><a href="#stories">The journal <x-icon name="arrow-up-right" /></a><a href="{{ route('news.index') }}">News & announcements <x-icon name="arrow-up-right" /></a><a href="{{ route('events.index') }}">Events & learning <x-icon name="arrow-up-right" /></a><a href="{{ route('officers') }}">Meet our officers <x-icon name="arrow-up-right" /></a></nav>

        @if($featured)
            <section class="featured-story" aria-labelledby="featured-title">
                <a class="featured-image" href="{{ route('articles.show', $featured) }}" tabindex="-1" aria-hidden="true">
                    <img src="{{ asset($featured->image ?: 'images/above-the-clouds.jpg') }}" alt="" width="1200" height="900" fetchpriority="high">
                    <span class="featured-image-label"><span class="status-dot"></span> A perspective worth sharing</span>
                    <span class="image-coordinate" aria-hidden="true">A HIGHER PERSPECTIVE / 01</span>
                </a>
                <div class="featured-copy">
                    <div class="featured-topline"><span class="eyebrow">In focus</span><span class="issue-number" aria-hidden="true">01 /</span></div>
                    <h2 id="featured-title"><a href="{{ route('articles.show', $featured) }}">{{ $featured->title }}</a></h2>
                    <p>{{ $featured->excerpt }}</p>
                    <div class="featured-bottom"><div class="story-meta"><time datetime="{{ $featured->published_at->toDateString() }}">{{ $featured->published_at->format('F j, Y') }}</time></div><a class="round-link" href="{{ route('articles.show', $featured) }}" aria-label="Read {{ $featured->title }}"><x-icon name="arrow-up-right" /></a></div>
                </div>
            </section>
        @endif

        <section id="stories" class="stories-section" aria-labelledby="stories-title">
            <div class="section-heading"><div><span class="eyebrow">From our community</span><h2 id="stories-title">Stories & <em>insights.</em></h2></div><span class="section-note">Fresh perspectives. Shared knowledge.</span></div>
            @if($errors->any())
                <div class="notice notice-error" role="alert">{{ $errors->first() }} <a href="{{ route('home') }}#stories">Show all stories</a></div>
            @endif
            @if($isFiltered)
                <div class="results-summary">
                    <p>
                        {{ $articles->total() }} {{ Str::plural('story', $articles->total()) }}
                        @if($search !== '')
                            matching <strong>“{{ $search }}”</strong>
                        @endif
                    </p>
                    <a class="text-link" href="{{ route('home') }}#stories">Show all stories <x-icon name="close" /></a>
                </div>
            @endif
            <div class="journal-grid">
                <div>
                    <div class="story-grid">
                        @forelse($articles as $article)
                            <x-story-card :article="$article" />
                        @empty
                            <div class="empty-state"><span class="eyebrow">Room for a new perspective</span><h3>{{ $isFiltered ? 'No stories found.' : 'The next story starts here.' }}</h3><p>{{ $isFiltered ? 'Try another search phrase or browse all stories.' : 'Our journal is getting ready. Come back soon for stories from the aerospace community.' }}</p>@if($isFiltered)<a class="button button-dark" href="{{ route('home') }}#stories">Explore all stories <x-icon name="arrow-right" /></a>@endif</div>
                        @endforelse
                    </div>
                    @if($articles->hasPages())
                        <nav class="pagination" aria-label="Story pages"><span>Page {{ $articles->currentPage() }} of {{ $articles->lastPage() }}</span><div>@if($articles->previousPageUrl())<a class="button button-outline" href="{{ $articles->previousPageUrl() }}#stories"><x-icon name="arrow-left" /> Previous</a>@endif @if($articles->nextPageUrl())<a class="button button-dark" href="{{ $articles->nextPageUrl() }}#stories">Next stories <x-icon name="arrow-right" /></a>@endif</div></nav>
                    @endif
                </div>
                <aside class="journal-sidebar" aria-label="More from the journal">
                    <div class="sidebar-heading"><span class="eyebrow">On our radar</span><span class="radar-dot" aria-hidden="true"></span></div>
                    @forelse($latestStories as $story)
                        <article class="radar-story"><span class="radar-number" aria-hidden="true">0{{ $loop->iteration }}</span><div><h3><a href="{{ route('articles.show', $story) }}">{{ $story->title }}</a></h3></div></article>
                    @empty
                        <p class="sidebar-empty">New perspectives will appear here.</p>
                    @endforelse
                    <div class="society-note"><span class="eyebrow">One community. Many horizons.</span><span class="note-symbol" aria-hidden="true">↗</span><h3>Built on curiosity.<br>Connected by flight.</h3><p>Get to know the community behind the journal.</p><a class="text-link" href="{{ route('about') }}">About SAEP <x-icon name="arrow-right" /></a></div>
                </aside>
            </div>
        </section>

        <section class="home-news-section" aria-labelledby="home-news-title">
            <div class="section-heading"><div><span class="eyebrow">From the society</span><h2 id="home-news-title">News & <em>announcements.</em></h2></div><a class="text-link" href="{{ route('news.index') }}">All updates <x-icon name="arrow-right" /></a></div>
            <div class="related-grid">
                @forelse($news as $article)<x-story-card :article="$article" />@empty<div class="inline-empty"><p>Society news and announcements will appear here.</p><a class="text-link" href="{{ route('news.index') }}">Visit the newsroom <x-icon name="arrow-right" /></a></div>@endforelse
            </div>
        </section>
        <section class="home-events-section" aria-labelledby="home-events-title">
            <div class="section-heading"><div><span class="eyebrow">Learn. Meet. Connect.</span><h2 id="home-events-title">On the <em>horizon.</em></h2></div><a class="text-link" href="{{ route('events.index') }}">Explore events <x-icon name="arrow-right" /></a></div>
            <div class="events-grid">
                @forelse($events as $event)<x-event-card :event="$event" />@empty<div class="inline-empty"><p>More opportunities to connect are on the way. Upcoming events will be listed here.</p></div>@endforelse
            </div>
        </section>
        @if($boardTerm)
            <section class="home-leadership" aria-labelledby="leadership-title">
                <div><span class="eyebrow">Our community, represented.</span><h2 id="leadership-title">Meet the people<br>behind <em>the society.</em></h2><p>Get to know the SAEP Board of Directors for the {{ $boardTerm->termLabel() }} term.</p><a class="button button-dark" href="{{ route('officers') }}">Meet our officers <x-icon name="arrow-up-right" /></a></div>
                <div class="board-preview">
                    @foreach($boardPreview as $officer)
                        <a href="{{ route('officers') }}" class="board-preview-person"><x-officer-avatar :officer="$officer" /><strong>{{ $officer->name }}</strong><span>{{ $officer->role }}</span></a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    <x-membership-callout />
</x-site-layout>
