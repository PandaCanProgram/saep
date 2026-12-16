@php
    $editing = $subOrganization->exists;
    $value = fn (string $key, mixed $default = '') => is_scalar(old($key, $default)) ? old($key, $default) : '';
@endphp
<x-admin-layout :title="$editing ? 'Edit organization' : 'New organization'" section="sub-organizations">
    <a class="text-link admin-back" href="{{ route('admin.sub-organizations.index') }}"><x-icon name="arrow-left" /> Sub-organizations</a>
    <header class="admin-page-heading"><div><span class="eyebrow">Our network</span><h1>{{ $editing ? 'Edit' : 'New' }} organization<em>.</em></h1><p>Update the profile and available contacts. Leave optional details blank to hide them.</p></div><a class="button button-outline" href="{{ route('about') }}#network" target="_blank" rel="noopener">View public network <x-icon name="arrow-up-right" /><span class="sr-only"> (opens in a new tab)</span></a></header>
    <x-admin-errors />
    <form action="{{ $editing ? route('admin.sub-organizations.update', $subOrganization) : route('admin.sub-organizations.store') }}" method="POST" class="admin-editor">
        @csrf
        @if($editing) @method('PUT') @endif
        <div class="admin-editor-main">
            <section class="admin-panel admin-form"><h2>Organization profile</h2>
                <div class="form-field"><label for="name">Organization name <span>*</span></label><input id="name" name="name" value="{{ $value('name', $subOrganization->name) }}" required maxlength="255" @error('name') aria-invalid="true" @enderror></div>
                <div class="form-field"><label for="type">Organization type <span>*</span></label><select id="type" name="type" required @error('type') aria-invalid="true" @enderror>@foreach(\App\Models\SubOrganization::TYPES as $type)<option value="{{ $type }}" @selected($value('type', $subOrganization->type) === $type)>{{ $type }}</option>@endforeach</select><small>School organizations appear together on the About Us page.</small></div>
                <div class="form-field"><label for="preview_description">Homepage description</label><textarea id="preview_description" name="preview_description" rows="3" maxlength="500" @error('preview_description') aria-invalid="true" @enderror>{{ $value('preview_description', $subOrganization->preview_description) }}</textarea><small>A short introduction for the homepage. Leave blank to use the full description.</small></div>
                <div class="form-field"><label for="description">Full description <span>*</span></label><textarea id="description" name="description" rows="5" required maxlength="5000" @error('description') aria-invalid="true" @enderror>{{ $value('description', $subOrganization->description) }}</textarea><small>Shown on About Us. Text is displayed as written; HTML is not supported.</small></div>
            </section>
            <section class="admin-panel admin-form"><h2>Leadership and contacts</h2>
                @foreach(['leadership_label' => ['Leadership title', 150], 'leadership_name' => ['Leader name', 255], 'contact_label' => ['Contact role or label', 150], 'contact_person' => ['Contact person', 255], 'email' => ['Email', 254], 'phone' => ['Phone (display)', 60], 'phone_number' => ['Dialing number', 25], 'location' => ['Location', 255]] as $field => [$label, $limit])
                    <div class="form-field"><label for="{{ $field }}">{{ $label }}</label><input id="{{ $field }}" name="{{ $field }}" type="{{ $field === 'email' ? 'email' : (in_array($field, ['phone', 'phone_number']) ? 'tel' : 'text') }}" value="{{ $value($field, $subOrganization->{$field}) }}" maxlength="{{ $limit }}" @error($field) aria-invalid="true" @enderror>@if($field === 'phone_number')<small>Optional international number for the call link, e.g. +639457785796. Leave blank to use the displayed phone number.</small>@endif</div>
                @endforeach
                <div class="form-field"><label for="address">Address</label><textarea id="address" name="address" rows="3" maxlength="1000" @error('address') aria-invalid="true" @enderror>{{ $value('address', $subOrganization->address) }}</textarea></div>
            </section>
            <section class="admin-panel admin-form"><h2>Website and social pages</h2><p class="admin-help">Enter complete links starting with https:// or http://. Empty links are hidden.</p>
                <div class="form-field"><label for="website">Website</label><input id="website" name="website" type="url" value="{{ $value('website', $subOrganization->website) }}" maxlength="2048" placeholder="https://" @error('website') aria-invalid="true" @enderror></div>
                @foreach(\App\Models\SubOrganization::SOCIAL_PLATFORMS as $platform)
                    <div class="form-field"><label for="social-{{ $platform }}">{{ $platform }}</label><input id="social-{{ $platform }}" name="social_links[{{ $platform }}]" type="url" value="{{ $value('social_links.'.$platform, $subOrganization->social_links[$platform] ?? '') }}" maxlength="2048" placeholder="https://" @error('social_links.'.$platform) aria-invalid="true" @enderror></div>
                @endforeach
            </section>
        </div>
        <aside class="admin-editor-side"><section class="admin-panel admin-form"><h2>Display settings</h2>
            <div class="form-field"><label for="sort_order">Display order <span>*</span></label><input id="sort_order" name="sort_order" type="number" value="{{ $value('sort_order', $subOrganization->sort_order) }}" min="0" max="999" step="1" required @error('sort_order') aria-invalid="true" @enderror><small>Lower numbers appear first. School organizations stay grouped on About Us.</small></div>
            <input type="hidden" name="is_visible" value="0"><label class="admin-checkbox"><input type="checkbox" name="is_visible" value="1" @checked((bool) $value('is_visible', $subOrganization->is_visible))> Show on the website</label>
            <p class="admin-help">Saved changes appear on Home and About Us immediately when this organization is visible.</p><button class="button button-dark" type="submit">{{ $editing ? 'Save changes' : 'Add organization' }} <x-icon name="arrow-right" /></button>
        </section>
        @if($editing)<section class="admin-panel admin-form"><h2>Organization officers</h2><p class="admin-help">Add and update this organization's officers. Profile photos are optional.</p><a class="button button-outline" href="{{ route('admin.sub-organizations.officers.index', $subOrganization) }}">Manage officers <x-icon name="arrow-right" /></a></section>@endif
        </aside>
    </form>
</x-admin-layout>
