<x-site-layout title="Events — SAEP" description="Explore society gatherings, technical conversations, and learning events from SAEP.">
    <div class="site-container society-page">
        <header class="society-page-heading"><span class="eyebrow"><span class="status-dot"></span> Meet. Learn. Move forward.</span><h1>Make room for<br>your next <em>connection.</em></h1><p>Forums, conversations, and shared learning. Find out what is happening in the SAEP community.</p></header>
        <nav class="topic-tabs" aria-label="Event period"><a href="{{ route('events.index') }}" @if($period === 'upcoming') aria-current="true" @endif>Upcoming & ongoing</a><a href="{{ route('events.index', ['view' => 'past']) }}" @if($period === 'past') aria-current="true" @endif>Past events</a></nav>
        @if($errors->any())<div class="notice notice-error" role="alert">{{ $errors->first() }}</div>@endif
        <section aria-labelledby="event-grid-title"><h2 class="sr-only" id="event-grid-title">{{ $period === 'past' ? 'Past events' : 'Upcoming and ongoing events' }}</h2><div class="events-grid">
            @forelse($events as $event)<x-event-card :event="$event" />@empty<div class="empty-state"><span class="eyebrow">Keep in touch</span><h3>{{ $period === 'past' ? 'No past events to show.' : 'More connections on the horizon.' }}</h3><p>{{ $period === 'past' ? 'Past society events will appear here.' : 'Upcoming events will be announced here. Check the news page for society updates.' }}</p><a class="button button-dark" href="{{ route('news.index') }}">See society updates <x-icon name="arrow-right" /></a></div>@endforelse
        </div></section>
        @if($events->hasPages())<div class="page-pagination">{{ $events->links() }}</div>@endif
    </div>
    <x-membership-callout />
</x-site-layout>
