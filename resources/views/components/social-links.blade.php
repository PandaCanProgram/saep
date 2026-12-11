<nav {{ $attributes->merge(['class' => 'social-rail', 'aria-label' => 'SAEP social media']) }}>
    @foreach(config('society.social_links') as $social)
        <a class="social-rail-link social-rail-{{ $social['platform'] }}" href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['label'] }} (opens in a new tab)">
            <img src="{{ asset($social['icon']) }}" alt="" width="20" height="20" aria-hidden="true">
            <span class="social-rail-tooltip" aria-hidden="true">{{ $social['tooltip'] }}</span>
        </a>
    @endforeach
</nav>
