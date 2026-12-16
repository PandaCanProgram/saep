@php
    $editing = $article->exists;
    $kind = 'news item';
    $value = fn (string $key, mixed $default = '') => is_scalar(old($key, $default)) ? old($key, $default) : '';
@endphp
<x-admin-layout :title="($editing ? 'Edit ' : 'New ').$kind" :section="$type">
    <a class="text-link admin-back" href="{{ route('admin.articles.index', ['type' => $type]) }}"><x-icon name="arrow-left" /> {{ \App\Models\Article::CONTENT_TYPES[$type] }}</a>
    <header class="admin-page-heading"><div><span class="eyebrow">{{ $editing ? 'Refine your story' : 'A new perspective' }}</span><h1>{{ $editing ? 'Edit' : 'New' }} {{ $kind }}<em>.</em></h1><p>Write, preview, and share with the SAEP community.</p></div>@if($editing)<a class="button button-outline" href="{{ route('admin.articles.preview', $article) }}" target="_blank" rel="noopener">Preview saved post <x-icon name="arrow-up-right" /><span class="sr-only"> (opens in a new tab)</span></a>@endif</header>
    <x-admin-errors />
    @if($article->is_demo)<div class="admin-alert">This is sample content. Saving it will mark it as a society post. Update the text before publishing.</div>@endif
    <form action="{{ $editing ? route('admin.articles.update', $article) : route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="admin-editor" data-editor-form>
        @csrf
        @if($editing) @method('PUT') @endif
        <input type="hidden" name="type" value="{{ $type }}">
        <div class="admin-editor-main">
            <section class="admin-panel admin-form"><h2>The update</h2>
                <div class="form-field"><label for="title">Title <span>*</span></label><input id="title" name="title" value="{{ $value('title', $article->title) }}" required maxlength="200" @error('title') aria-invalid="true" @enderror></div>
                <div class="form-field"><label for="excerpt">Short introduction <span>*</span></label><textarea id="excerpt" name="excerpt" rows="3" class="admin-excerpt" required maxlength="1000" aria-describedby="excerpt-help" @error('excerpt') aria-invalid="true" @enderror>{{ $value('excerpt', $article->excerpt) }}</textarea><small id="excerpt-help">A short summary shown on story cards and in search results.</small></div>
                <div class="form-field"><label for="content">Main content <span>*</span></label><div class="admin-writing-tools"><button type="button" class="admin-text-button" data-insert-heading="content" hidden>Add section heading</button><span>Separate paragraphs with a blank line.</span></div><textarea id="content" name="content" rows="20" class="admin-writing-area" required maxlength="100000" aria-describedby="content-help" @error('content') aria-invalid="true" @enderror>{{ $value('content', $article->content) }}</textarea><small id="content-help">Start a paragraph with ## to make it a section heading. Text is published as written; HTML is not supported.</small></div>
            </section>
            <section class="admin-panel admin-form" data-image-field><div><h2>Cover image</h2><p class="admin-help">JPG, PNG, or WebP · Up to 4 MB · Maximum 6,000 pixels per side.</p></div>
                <img class="admin-cover-preview" data-image-preview @if($article->image) src="{{ asset($article->image) }}" @else hidden @endif alt="Current cover image">
                <div class="form-field"><label for="image">{{ $article->image ? 'Replace cover image' : 'Upload cover image' }}</label><input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" data-image-input @error('image') aria-invalid="true" @enderror></div>
                <div class="form-field"><label for="image_alt">Image description</label><input id="image_alt" name="image_alt" value="{{ $value('image_alt', $article->image_alt) }}" maxlength="255"><small>Describe what the photo shows for readers using assistive technology.</small></div>
                @if($article->image)<label class="admin-checkbox"><input type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))> Remove the existing cover image</label>@endif
            </section>
        </div>
        <aside class="admin-editor-side">
            <section class="admin-panel admin-form"><h2>Publishing</h2>
                <div class="form-field"><label for="status">Status</label><select id="status" name="status"><option value="draft" @selected(old('status', $article->published_at ? 'published' : 'draft') === 'draft')>Draft — keep private</option><option value="published" @selected(old('status', $article->published_at ? 'published' : 'draft') === 'published')>Published</option></select></div>
                <div class="form-field"><label for="sort_order">Display order</label><input type="number" id="sort_order" name="sort_order" value="{{ $value('sort_order', $article->sort_order ?? 0) }}" min="0" max="999" step="1" required aria-describedby="sort-order-help" @error('sort_order') aria-invalid="true" @enderror><small id="sort-order-help">Lower numbers appear first, starting at 0. Choosing an occupied number swaps the two news items. New posts use the next available number by default.</small></div>
                <input type="hidden" name="is_featured" value="0">
                <button class="button button-dark" type="submit">{{ $editing ? 'Save changes' : 'Create post' }} <x-icon name="arrow-right" /></button><p class="admin-help">Published posts appear as soon as you save. Drafts stay private.</p>
            </section>
        </aside>
    </form>
</x-admin-layout>
