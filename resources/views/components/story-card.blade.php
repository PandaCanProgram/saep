@props(['article'])
<article {{ $attributes->merge(['class' => 'story-card']) }}>
    <a class="story-image" href="{{ route('articles.show', $article) }}" tabindex="-1" aria-hidden="true">
        <img src="{{ asset($article->image ?: 'images/above-the-clouds.jpg') }}" alt="" width="800" height="540" loading="lazy" decoding="async">
        <span class="image-arrow"><x-icon name="arrow-up-right" /></span>
    </a>
    <div class="story-card-content">
        @if($article->is_demo)
            <div class="story-kicker"><span>Sample article</span></div>
        @endif
        <h3><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h3>
        <p>{{ $article->excerpt }}</p>
        <div class="story-meta"><span>{{ $article->is_demo ? 'Sample editorial' : $article->author_name }}</span><span aria-hidden="true">·</span><time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->format('M j, Y') }}</time></div>
    </div>
</article>
