@php
    $editing = $memberSector->exists;
    $value = fn (string $key, mixed $default = '') => is_scalar(old($key, $default)) ? old($key, $default) : '';
@endphp
<x-admin-layout :title="$editing ? 'Edit work sector' : 'New work sector'" section="member-statistics">
    <a class="text-link admin-back" href="{{ route('admin.member-sectors.index') }}"><x-icon name="arrow-left" /> Member Statistics</a>
    <header class="admin-page-heading"><div><span class="eyebrow">Active membership</span><h1>{{ $editing ? 'Edit' : 'New' }} work sector<em>.</em></h1><p>Keep the sector name and number of active members up to date.</p></div><a class="button button-outline" href="{{ route('members') }}" target="_blank" rel="noopener">View public statistics <x-icon name="arrow-up-right" /><span class="sr-only"> (opens in a new tab)</span></a></header>
    <x-admin-errors />
    <form action="{{ $editing ? route('admin.member-sectors.update', $memberSector) : route('admin.member-sectors.store') }}" method="POST" class="admin-editor">
        @csrf
        @if($editing) @method('PUT') @endif
        <div class="admin-editor-main"><section class="admin-panel admin-form"><h2>Work sector details</h2>
            <div class="form-field"><label for="name">Work sector <span>*</span></label><input id="name" name="name" value="{{ $value('name', $memberSector->name) }}" required maxlength="150" placeholder="e.g. Airline, Academe, Regulatory" @error('name') aria-invalid="true" @enderror></div>
            <div class="form-field"><label for="active_count">Active members <span>*</span></label><input id="active_count" name="active_count" type="number" inputmode="numeric" value="{{ $value('active_count', $memberSector->active_count) }}" min="0" max="1000000000" step="1" required @error('active_count') aria-invalid="true" @enderror><small>Enter the number of active members working in this sector.</small></div>
        </section></div>
        <aside class="admin-editor-side"><section class="admin-panel admin-form"><h2>Display settings</h2><div class="form-field"><label for="sort_order">Display order <span>*</span></label><input id="sort_order" name="sort_order" type="number" value="{{ $value('sort_order', $memberSector->sort_order) }}" min="0" max="999" step="1" required @error('sort_order') aria-invalid="true" @enderror><small>Lower numbers appear first on the public Members page.</small></div><p class="admin-help">Your changes appear on the website as soon as you save.</p><button class="button button-dark" type="submit">{{ $editing ? 'Save changes' : 'Add work sector' }} <x-icon name="arrow-right" /></button></section></aside>
    </form>
</x-admin-layout>
