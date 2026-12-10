@props(['officers', 'terms', 'selectedTerm'])
<section id="officers" class="about-officers" aria-labelledby="officers-title">
    <header class="section-heading officers-heading"><div><span class="eyebrow">The people behind the society</span><h2 id="officers-title">Our <em>officers.</em></h2><p>Board of Directors @if($selectedTerm) · {{ $selectedTerm->termLabel() }} @endif</p></div>@if($selectedTerm)<span class="term-badge">{{ $selectedTerm->termLabel() }} TERM</span>@endif</header>
    @if($terms->count() > 1)
        <nav class="officer-terms" aria-label="Board terms">
            @foreach($terms as $term)
                <a class="button {{ $selectedTerm->termKey() === $term->termKey() ? 'button-dark' : 'button-outline' }}" href="{{ route('about', ['term' => $term->termKey()]) }}#officers" @if($selectedTerm->termKey() === $term->termKey()) aria-current="page" @endif>{{ $term->termLabel() }}</a>
            @endforeach
        </nav>
    @endif
    <div class="officers-grid">
        @forelse($officers as $officer)
            <article class="officer-card"><div class="officer-card-background"><x-officer-avatar :officer="$officer" /></div><div class="officer-card-copy"><span class="officer-role">{{ $officer->role }}</span><h3>{{ $officer->name }}</h3><span class="officer-term">Board of Directors · {{ $officer->termLabel() }}</span></div></article>
        @empty
            <div class="inline-empty"><p>The society’s board roster will appear here.</p></div>
        @endforelse
    </div>
</section>
