@php
    $editing = $event->exists;
    $value = fn (string $key, mixed $default = '') => is_scalar(old($key, $default)) ? old($key, $default) : '';
@endphp
<x-admin-layout :title="$editing ? 'Edit event' : 'New event'" section="events">
    <a class="text-link admin-back" href="{{ route('admin.events.index') }}"><x-icon name="arrow-left" /> Events</a>
    <header class="admin-page-heading"><div><span class="eyebrow">On the horizon</span><h1>{{ $editing ? 'Edit' : 'New' }} event<em>.</em></h1><p>Give members everything they need to plan ahead.</p></div>@if($editing)<a class="button button-outline" href="{{ route('admin.events.preview', $event) }}" target="_blank" rel="noopener">Preview saved event <x-icon name="arrow-up-right" /><span class="sr-only"> (opens in a new tab)</span></a>@endif</header>
    <x-admin-errors />
    @if($event->is_demo)<div class="admin-alert">This is a sample event. Replace the example details before publishing. Saving marks it as a society event.</div>@endif
    <form action="{{ $editing ? route('admin.events.update', $event) : route('admin.events.store') }}" method="POST" class="admin-editor">
        @csrf
        @if($editing) @method('PUT') @endif
        <div class="admin-editor-main"><section class="admin-panel admin-form"><h2>Event details</h2>
            <div class="form-field"><label for="title">Event title <span>*</span></label><input id="title" name="title" value="{{ $value('title', $event->title) }}" required maxlength="200" data-slug-source @error('title') aria-invalid="true" @enderror></div>
            <div class="form-field"><label for="summary">Short introduction <span>*</span></label><textarea id="summary" name="summary" class="admin-excerpt" required maxlength="1000" rows="3" @error('summary') aria-invalid="true" @enderror>{{ $value('summary', $event->summary) }}</textarea></div>
            <div class="form-field"><label for="description">Full description <span>*</span></label><textarea id="description" name="description" required rows="14" maxlength="100000" @error('description') aria-invalid="true" @enderror>{{ $value('description', $event->description) }}</textarea><small>Separate paragraphs with a blank line. Include the agenda and registration instructions.</small></div>
        </section><section class="admin-panel admin-form"><h2>Where & when</h2><p class="admin-help">Enter all dates and times in Philippine time (PHT).</p>
            <div class="form-row"><div class="form-field"><label for="starts_at">Starts <span>*</span></label><input type="datetime-local" id="starts_at" name="starts_at" value="{{ $value('starts_at', $event->starts_at?->timezone('Asia/Manila')->format('Y-m-d\TH:i')) }}" required @error('starts_at') aria-invalid="true" @enderror></div><div class="form-field"><label for="ends_at">Ends</label><input type="datetime-local" id="ends_at" name="ends_at" value="{{ $value('ends_at', $event->ends_at?->timezone('Asia/Manila')->format('Y-m-d\TH:i')) }}" @error('ends_at') aria-invalid="true" @enderror></div></div>
            <div class="form-row"><div class="form-field"><label for="format">Format <span>*</span></label><input id="format" name="format" value="{{ $value('format', $event->format) }}" placeholder="e.g. Seminar, Conference, Online" maxlength="100" required @error('format') aria-invalid="true" @enderror></div><div class="form-field"><label for="location">Venue / location <span>*</span></label><input id="location" name="location" value="{{ $value('location', $event->location) }}" maxlength="255" required @error('location') aria-invalid="true" @enderror></div></div>
        </section></div>
        <aside class="admin-editor-side"><section class="admin-panel admin-form"><h2>Publishing</h2>
            <div class="form-field"><label for="status">Status</label><select id="status" name="status"><option value="draft" @selected(old('status', $event->published_at ? 'published' : 'draft') === 'draft')>Draft — keep private</option><option value="published" @selected(old('status', $event->published_at ? 'published' : 'draft') === 'published')>Published</option></select></div>
            <div class="form-field"><label for="published_at">Publication date (PHT)</label><input type="datetime-local" id="published_at" name="published_at" value="{{ $value('published_at', $event->published_at?->timezone('Asia/Manila')->format('Y-m-d\TH:i')) }}" @error('published_at') aria-invalid="true" @enderror><small>Leave blank to publish now, or use a future date to schedule. This is separate from the event date.</small></div>
            <button class="button button-dark" type="submit">{{ $editing ? 'Save changes' : 'Create event' }} <x-icon name="arrow-right" /></button>
        </section><section class="admin-panel admin-form"><h2>Page address</h2><div class="form-field"><label for="slug">URL name</label><input id="slug" name="slug" value="{{ $value('slug', $event->slug) }}" maxlength="220" pattern="[a-z0-9]+(-[a-z0-9]+)*" data-slug-input @error('slug') aria-invalid="true" @enderror><small>Created from the title when blank. Changing this changes the public link.</small></div></section></aside>
    </form>
</x-admin-layout>
