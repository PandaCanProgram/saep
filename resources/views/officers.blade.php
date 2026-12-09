<x-site-layout title="Officers — SAEP Board of Directors" description="Meet the Board of Directors of the Society of Aerospace Engineers of the Philippines.">
    <div class="site-container society-page">
        <header class="society-page-heading officers-heading">
            <div><span class="eyebrow"><span class="status-dot"></span> The people behind the society</span><h1>Our <em>officers.</em></h1><p>Society of Aerospace Engineers of the Philippines<br>Board of Directors @if($selectedTerm) · {{ $selectedTerm->termLabel() }} @endif</p></div>
            @if($selectedTerm)<span class="term-badge">{{ $selectedTerm->termLabel() }} TERM</span>@endif
        </header>
        @if($terms->count() > 1)
            <nav class="officer-terms" aria-label="Board terms">
                @foreach($terms as $term)
                    <a class="button {{ $selectedTerm->termKey() === $term->termKey() ? 'button-dark' : 'button-outline' }}" href="{{ route('officers', ['term' => $term->termKey()]) }}" @if($selectedTerm->termKey() === $term->termKey()) aria-current="page" @endif>{{ $term->termLabel() }}</a>
                @endforeach
            </nav>
        @endif
        <div class="officers-grid">
            @forelse($officers as $officer)
                <article class="officer-card"><div class="officer-card-background"><x-officer-avatar :officer="$officer" /></div><div class="officer-card-copy"><span class="officer-role">{{ $officer->role }}</span><h2>{{ $officer->name }}</h2><span class="officer-term">Board of Directors · {{ $officer->termLabel() }}</span></div></article>
            @empty
                <div class="inline-empty"><p>The society’s board roster will appear here.</p></div>
            @endforelse
        </div>
        @if($selectedTerm?->termKey() === '2024-2025')
            <div class="roster-source"><span>Roster shown for the {{ $selectedTerm->termLabel() }} term.</span><a class="text-link" href="{{ asset(config('society.assets.board')) }}" target="_blank" rel="noopener">View original board roster <x-icon name="arrow-up-right" /><span class="sr-only"> (opens in a new tab)</span></a></div>
        @endif
    </div>
    <x-membership-callout />
</x-site-layout>
