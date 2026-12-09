<x-site-layout :title="$article->title.' — SAEP Journal'" :description="$article->excerpt" :image="$article->image ?: 'images/above-the-clouds.jpg'">
    <div class="site-container article-page">
        @php($displayDate = $article->published_at ?? $article->updated_at)
        @if($previewMode ?? false)
            <div class="notice"><strong>Administrator preview</strong><p>This preview is private. <a href="{{ route('admin.articles.edit', $article) }}">Return to the editor</a></p></div>
        @endif
        <a class="text-link back-link" href="{{ route('home') }}#stories"><x-icon name="arrow-left" /> Back to the journal</a>
        <header class="article-header"><h1>{{ $article->title }}</h1><p class="article-deck">{{ $article->excerpt }}</p><div class="article-byline"><div class="author-mark" aria-hidden="true">SJ</div><div><strong>{{ $article->author_name }}</strong><div class="story-meta"><time datetime="{{ $displayDate->toDateString() }}">{{ $displayDate->format('F j, Y') }}</time></div></div></div></header>
        @if($article->image)<figure class="article-figure"><img src="{{ asset($article->image) }}" alt="{{ $article->image_alt }}" width="1400" height="850" fetchpriority="high"><figcaption>{{ $article->image_alt }}</figcaption></figure>@endif
        <div class="article-reading-layout">
            <aside class="article-rail"><span class="eyebrow">The SAEP Journal</span><p>Ideas worth<br>carrying forward.</p><button class="button button-outline copy-link" type="button" data-copy-link hidden><x-icon name="copy" /> Copy link</button><span class="copy-status" role="status" data-copy-status></span></aside>
            <div class="article-body">
                @if($article->is_demo)<div class="notice"><strong>Preview article</strong><p>This sample demonstrates the journal layout. It is not an official SAEP announcement or member contribution.</p></div>@endif
                @foreach(preg_split('/\R\s*\R/u', trim($article->content)) as $paragraph)
                    @if(str_starts_with($paragraph, '## '))<h2>{{ substr($paragraph, 3) }}</h2>@else<p>{{ $paragraph }}</p>@endif
                @endforeach
                <div class="article-end"><span class="status-dot"></span><span>End of story. Keep exploring.</span><a class="text-link" href="{{ route('home') }}#stories">All stories <x-icon name="arrow-right" /></a></div>
            </div>
        </div>
        @if($relatedArticles->isNotEmpty())<section class="related-section" aria-labelledby="related-title"><div class="section-heading"><div><span class="eyebrow">Keep your curiosity going</span><h2 id="related-title">On the same <em>wavelength.</em></h2></div></div><div class="related-grid">@foreach($relatedArticles as $related)<x-story-card :article="$related" />@endforeach</div></section>@endif
    </div>
</x-site-layout>
