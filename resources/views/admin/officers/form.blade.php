@php
    $editing = $officer->exists;
    $value = fn (string $key, mixed $default = '') => is_scalar(old($key, $default)) ? old($key, $default) : '';
@endphp
<x-admin-layout :title="$editing ? 'Edit officer' : 'New officer'" section="officers">
    <a class="text-link admin-back" href="{{ route('admin.officers.index') }}"><x-icon name="arrow-left" /> Officers</a>
    <header class="admin-page-heading"><div><span class="eyebrow">Board of Directors</span><h1>{{ $editing ? 'Edit' : 'New' }} officer<em>.</em></h1><p>Put a face to the people representing the society.</p></div><a class="button button-outline" href="{{ route('about') }}#officers" target="_blank" rel="noopener">View About Us officers <x-icon name="arrow-up-right" /><span class="sr-only"> (opens in a new tab)</span></a></header>
    <x-admin-errors />
    <form action="{{ $editing ? route('admin.officers.update', $officer) : route('admin.officers.store') }}" method="POST" enctype="multipart/form-data" class="admin-editor">
        @csrf
        @if($editing) @method('PUT') @endif
        <div class="admin-editor-main"><section class="admin-panel admin-form"><h2>Officer profile</h2>
            <div class="form-field"><label for="name">Full name <span>*</span></label><input id="name" name="name" value="{{ $value('name', $officer->name) }}" required maxlength="200" placeholder="Include professional titles, if applicable" @error('name') aria-invalid="true" @enderror></div>
            <div class="form-field"><label for="role">Position <span>*</span></label><input id="role" name="role" value="{{ $value('role', $officer->role) }}" required maxlength="150" placeholder="e.g. President, Secretary, Director" @error('role') aria-invalid="true" @enderror></div>
            <div class="form-row"><div class="form-field"><label for="term_start">Term starts <span>*</span></label><input type="number" id="term_start" name="term_start" value="{{ $value('term_start', $officer->term_start) }}" min="1950" max="2100" step="1" required @error('term_start') aria-invalid="true" @enderror></div><div class="form-field"><label for="term_end">Term ends <span>*</span></label><input type="number" id="term_end" name="term_end" value="{{ $value('term_end', $officer->term_end) }}" min="1950" max="2100" step="1" required @error('term_end') aria-invalid="true" @enderror></div></div>
        </section><section class="admin-panel admin-form" data-image-field><h2>Profile photo</h2><p class="admin-help">Use a clear portrait with the face near the center. JPG, PNG, or WebP · Up to 4 MB · Maximum 6,000 pixels per side.</p>
            <div class="admin-officer-preview"><x-officer-avatar :officer="$officer" data-current-avatar /><img class="admin-uploaded-portrait" data-image-preview hidden alt="New officer photo preview"></div>
            <div class="form-field"><label for="image">{{ $officer->image || $officer->portrait_left ? 'Replace photo' : 'Upload photo' }}</label><input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" data-image-input @error('image') aria-invalid="true" @enderror><small>A new upload replaces the current portrait when you save.</small></div>
            @if($officer->image || $officer->portrait_left)<label class="admin-checkbox"><input type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))> Remove the current photo and use initials</label>@endif
        </section></div>
        <aside class="admin-editor-side"><section class="admin-panel admin-form"><h2>Display settings</h2>
            <input type="hidden" name="is_visible" value="0"><label class="admin-checkbox"><input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $officer->is_visible))> Show on the public website</label><p class="admin-help">Hide a profile while preparing it for publication.</p>
            <div class="form-field"><label for="sort_order">Display order</label><input type="number" id="sort_order" name="sort_order" value="{{ $value('sort_order', $officer->sort_order) }}" min="0" max="999" step="1" required @error('sort_order') aria-invalid="true" @enderror><small>Lower numbers appear first within the same term. Use 0 for the first officer, 1 for the next, and so on.</small></div>
            <button class="button button-dark" type="submit">{{ $editing ? 'Save changes' : 'Add officer' }} <x-icon name="arrow-right" /></button>
        </section></aside>
    </form>
</x-admin-layout>
