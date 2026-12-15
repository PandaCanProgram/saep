<x-admin-layout title="Overview">
    <header class="admin-page-heading"><div><span class="eyebrow">Your publishing desk</span><h1>Keep the society<br><em>connected.</em></h1><p>Publish society updates and keep the board roster current.</p></div><a class="button button-dark" href="{{ route('admin.articles.create', ['type' => 'news']) }}">Add news <x-icon name="arrow-up-right" /></a></header>
    <div class="admin-stats admin-stats-two">
        @foreach(['news' => ['News', route('admin.articles.index', ['type' => 'news'])], 'drafts' => ['Draft updates', route('admin.articles.index', ['type' => 'news'])]] as $key => [$label, $url])
            <a class="admin-stat" href="{{ $url }}"><span>{{ $label }} <x-icon name="arrow-up-right" /></span><strong>{{ $counts[$key] }}</strong><small>{{ $key === 'drafts' ? 'Unpublished news' : 'Manage '.strtolower($label) }}</small></a>
        @endforeach
    </div>
    <div class="admin-dashboard-grid">
        <section class="admin-panel"><div class="admin-panel-heading"><h2>Recently edited</h2><span class="admin-badge">{{ $counts['drafts'] }} drafts</span></div>
            @forelse($recentArticles as $article)
                <a class="admin-recent" href="{{ route('admin.articles.edit', $article) }}"><div><span class="eyebrow">{{ \App\Models\Article::CONTENT_TYPES[$article->contentType()] }}</span><h3>{{ $article->title }}</h3><span>{{ $article->updated_at->timezone('Asia/Manila')->format('M j, Y · g:i A') }}</span></div><x-icon name="arrow-right" /></a>
            @empty
                <div class="admin-empty"><h3>Your next update starts here.</h3><p>Add news to share with the society.</p></div>
            @endforelse
        </section>
        <aside class="admin-panel admin-getting-started"><span class="eyebrow">Ready for takeoff</span><h2>One workspace.<br>Every society update.</h2><p>Save a draft, preview your update, and publish when it is ready.</p><a href="{{ route('admin.articles.create', ['type' => 'news']) }}">Share society news <x-icon name="arrow-up-right" /></a><a href="{{ route('admin.officers.index') }}">Update the About Us officers <x-icon name="arrow-up-right" /></a><a href="{{ route('admin.member-sectors.index') }}">Update member statistics <x-icon name="arrow-up-right" /></a><a href="{{ route('admin.sub-organizations.index') }}">Update sub-organizations <x-icon name="arrow-up-right" /></a></aside>
    </div>
</x-admin-layout>
