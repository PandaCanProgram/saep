<x-site-layout :title="$event->title.' — SAEP Events'" :description="$event->summary">
    <div class="site-container society-page">
        @if($previewMode ?? false)
            <div class="notice"><strong>Administrator preview</strong><p>This preview is private. <a href="{{ route('admin.events.edit', $event) }}">Return to the editor</a></p></div>
        @endif
        <a class="text-link back-link" href="{{ route('events.index') }}"><x-icon name="arrow-left" /> All events</a>
        <header class="society-page-heading event-detail-heading"><span class="eyebrow">{{ $event->format }}</span><h1>{{ $event->title }}</h1><p>{{ $event->summary }}</p></header>
        <div class="event-detail-grid">
            <div class="article-body">
                @if($event->is_demo)<div class="notice"><strong>Sample event</strong><p>The date, venue, and description illustrate the website layout. This is not a scheduled SAEP event and registration is not open.</p></div>@endif
                @foreach(preg_split('/\R\s*\R/u', trim($event->description)) as $paragraph)<p>{{ $paragraph }}</p>@endforeach
            </div>
            <aside class="event-facts"><span class="eyebrow">Event at a glance</span><dl><div><dt>Date</dt><dd><time datetime="{{ $event->starts_at->toIso8601String() }}">{{ $event->starts_at->timezone('Asia/Manila')->format('F j, Y') }}</time></dd></div><div><dt>Time</dt><dd>{{ $event->starts_at->timezone('Asia/Manila')->format('g:i A') }}@if($event->ends_at) – {{ $event->ends_at->timezone('Asia/Manila')->format('g:i A') }}@endif PHT</dd></div><div><dt>Location</dt><dd>{{ $event->location }}</dd></div><div><dt>Format</dt><dd>{{ $event->format }}</dd></div></dl><a class="button button-dark" href="{{ route('contact') }}">Ask the secretariat <x-icon name="arrow-up-right" /></a></aside>
        </div>
    </div>
</x-site-layout>
