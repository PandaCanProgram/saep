<x-admin-layout title="Overview">
    <header class="admin-page-heading"><div><span class="eyebrow">Your publishing desk</span><h1>A little clarity.<br>A new <em>perspective.</em></h1><p>Keep the SAEP community informed and connected.</p></div><a class="button button-dark" href="{{ route('admin.articles.create') }}">Write a blog post <x-icon name="arrow-up-right" /></a></header>
    <div class="admin-stats">
        @foreach(['blogs' => ['Blog posts', route('admin.articles.index')], 'news' => ['News', route('admin.articles.index', ['type' => 'news'])], 'announcements' => ['Announcements', route('admin.articles.index', ['type' => 'announcements'])], 'events' => ['Events', route('admin.events.index')], 'officers' => ['Officers', route('admin.officers.index')]] as $key => [$label, $url])
            <a class="admin-stat" href="{{ $url }}"><span>{{ $label }} <x-icon name="arrow-up-right" /></span><strong>{{ $counts[$key] }}</strong><small>Manage {{ strtolower($label) }}</small></a>
        @endforeach
    </div>
    <div class="admin-dashboard-grid">
        <section class="admin-panel"><div class="admin-panel-heading"><h2>Recently edited</h2><span class="admin-badge">{{ $counts['drafts'] }} drafts</span></div>
            @forelse($recentArticles as $article)
                <a class="admin-recent" href="{{ route('admin.articles.edit', $article) }}"><div><span class="eyebrow">{{ \App\Models\Article::CONTENT_TYPES[$article->contentType()] }}</span><h3>{{ $article->title }}</h3><span>{{ $article->updated_at->timezone('Asia/Manila')->format('M j, Y · g:i A') }}</span></div><x-icon name="arrow-right" /></a>
            @empty
                <div class="admin-empty"><h3>Your next story starts here.</h3><p>Create a post to share it with the society.</p></div>
            @endforelse
        </section>
        <aside class="admin-panel admin-getting-started"><span class="eyebrow">Ready for takeoff</span><h2>One workspace.<br>Every society update.</h2><p>Save a draft while writing. Preview your work, then publish when it is ready.</p><a href="{{ route('admin.articles.create', ['type' => 'announcements']) }}">Post an announcement <x-icon name="arrow-up-right" /></a><a href="{{ route('admin.events.create') }}">Add an upcoming event <x-icon name="arrow-up-right" /></a><a href="{{ route('admin.officers.index') }}">Update the board roster <x-icon name="arrow-up-right" /></a></aside>
    </div>
</x-admin-layout>
