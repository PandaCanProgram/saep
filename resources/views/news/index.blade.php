<x-site-layout title="News — SAEP" description="Society news and updates from the Society of Aerospace Engineers of the Philippines.">
    <div class="site-container society-page">
        <a class="text-link back-link" href="{{ route('home') }}#news"><x-icon name="arrow-left" /> Back to home</a>
        <header class="society-page-heading"><span class="eyebrow"><span class="status-dot"></span> Stay in the loop</span><h1>Society <em>news.</em></h1><p>Updates, notices, and stories from across the society.</p></header>
        @if($errors->any())<div class="notice notice-error" role="alert">{{ $errors->first() }}</div>@endif
        <section aria-labelledby="news-grid-title"><h2 id="news-grid-title" class="sr-only">Latest society updates</h2><div class="related-grid news-grid">
            @forelse($articles as $article)<x-story-card :article="$article" />@empty<div class="empty-state"><span class="eyebrow">From the society</span><h3>No updates just yet.</h3><p>New society news will appear here.</p><a class="text-link" href="{{ route('home') }}">Back to home <x-icon name="arrow-right" /></a></div>@endforelse
        </div></section>
        @if($articles->hasPages())<div class="page-pagination">{{ $articles->links() }}</div>@endif
    </div>
</x-site-layout>
