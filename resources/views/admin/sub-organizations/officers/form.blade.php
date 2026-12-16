@php
    $editing = $officer->exists;
    $value = fn (string $key, mixed $default = '') => is_scalar(old($key, $default)) ? old($key, $default) : '';
@endphp
<x-admin-layout :title="$editing ? 'Edit organization officer' : 'New organization officer'" section="sub-organizations">
    <a class="text-link admin-back" href="{{ route('admin.sub-organizations.officers.index', $subOrganization) }}"><x-icon name="arrow-left" /> {{ $subOrganization->name }} officers</a>
    <header class="admin-page-heading"><div><span class="eyebrow">{{ $subOrganization->name }}</span><h1>{{ $editing ? 'Edit' : 'New' }} officer<em>.</em></h1><p>Add the people representing this organization. You can upload their photos later.</p></div><a class="button button-outline" href="{{ route('about') }}#network" target="_blank" rel="noopener">View public network <x-icon name="arrow-up-right" /><span class="sr-only"> (opens in a new tab)</span></a></header>
    <x-admin-errors />
    <form action="{{ $editing ? route('admin.sub-organizations.officers.update', [$subOrganization, $officer]) : route('admin.sub-organizations.officers.store', $subOrganization) }}" method="POST" enctype="multipart/form-data" class="admin-editor">
        @csrf
        @if($editing) @method('PUT') @endif
        <div class="admin-editor-main"><section class="admin-panel admin-form"><h2>Officer profile</h2>
            <div class="form-field"><label for="name">Full name <span>*</span></label><input id="name" name="name" value="{{ $value('name', $officer->name) }}" required maxlength="200" @error('name') aria-invalid="true" @enderror></div>
            <div class="form-field"><label for="role">Position <span>*</span></label><input id="role" name="role" value="{{ $value('role', $officer->role) }}" required maxlength="150" placeholder="e.g. President, Secretary, Governor" @error('role') aria-invalid="true" @enderror></div>
            <div class="form-row"><div class="form-field"><label for="term_start">Term starts</label><input type="number" id="term_start" name="term_start" value="{{ $value('term_start', $officer->term_start) }}" min="1950" max="2100" step="1" @error('term_start') aria-invalid="true" @enderror></div><div class="form-field"><label for="term_end">Term ends</label><input type="number" id="term_end" name="term_end" value="{{ $value('term_end', $officer->term_end) }}" min="1950" max="2100" step="1" @error('term_end') aria-invalid="true" @enderror></div></div><p class="admin-help">The term is optional. Enter both years or leave both blank.</p>
        </section><section class="admin-panel admin-form" data-image-field><h2>Profile photo</h2><p class="admin-help">Optional. JPG, PNG, or WebP, up to 4 MB and 6,000 pixels per side.</p>
            <div class="admin-officer-preview"><x-officer-avatar :officer="$officer" :silhouette="true" data-current-avatar /><img class="admin-uploaded-portrait" data-image-preview hidden alt="New officer photo preview"></div>
            <div class="form-field"><label for="image">{{ $officer->image ? 'Replace photo' : 'Upload photo' }}</label><input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" data-image-input @error('image') aria-invalid="true" @enderror><small>Leave blank to keep the current photo or default silhouette.</small></div>
            @if($officer->image)<label class="admin-checkbox"><input type="checkbox" name="remove_image" value="1" @checked(old('remove_image'))> Remove the current photo and use the default silhouette</label>@endif
        </section></div>
        <aside class="admin-editor-side"><section class="admin-panel admin-form"><h2>Display settings</h2>
            <input type="hidden" name="is_visible" value="0"><label class="admin-checkbox"><input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $officer->is_visible))> Show on the public website</label><p class="admin-help">The organization must also be visible for its officers to appear.</p>
            <div class="form-field"><label for="sort_order">Display order <span>*</span></label><input type="number" id="sort_order" name="sort_order" value="{{ $value('sort_order', $officer->sort_order) }}" min="0" max="999" step="1" required @error('sort_order') aria-invalid="true" @enderror><small>Lower numbers appear first within this organization.</small></div>
            <button class="button button-dark" type="submit">{{ $editing ? 'Save changes' : 'Add officer' }} <x-icon name="arrow-right" /></button>
        </section></aside>
    </form>
</x-admin-layout>
