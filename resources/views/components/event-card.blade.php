@props(['event'])
<article {{ $attributes->merge(['class' => 'event-card']) }}>
    <div class="event-card-top"><span class="event-format">{{ $event->format }}</span>@if($event->is_demo)<span class="sample-label">Sample event</span>@endif</div>
    <div class="event-date"><strong>{{ $event->starts_at->timezone('Asia/Manila')->format('d') }}</strong><span>{{ $event->starts_at->timezone('Asia/Manila')->format('M Y') }}</span></div>
    <h3><a href="{{ route('events.show', $event) }}">{{ $event->title }}</a></h3>
    <p>{{ $event->summary }}</p>
    <div class="event-location"><x-icon name="globe" /> {{ $event->location }}</div>
    <a class="text-link" href="{{ route('events.show', $event) }}">View event <x-icon name="arrow-right" /></a>
</article>
