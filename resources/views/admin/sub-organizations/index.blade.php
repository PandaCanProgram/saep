<x-admin-layout title="Sub-organizations" section="sub-organizations">
    <header class="admin-page-heading"><div><span class="eyebrow">Across the SAEP community</span><h1>Sub-organizations<em>.</em></h1><p>Manage organization profiles, school chapters, and their contact details.</p></div><a class="button button-dark" href="{{ route('admin.sub-organizations.create') }}">Add organization <x-icon name="arrow-up-right" /></a></header>
    <section class="admin-panel admin-list-panel">
        <div class="admin-list-toolbar"><span>{{ $organizations->total() }} {{ \Illuminate\Support\Str::plural('organization', $organizations->total()) }}</span><a class="text-link" href="{{ route('about') }}#network" target="_blank" rel="noopener">View public network <x-icon name="arrow-up-right" /><span class="sr-only"> (opens in a new tab)</span></a></div>
        <div class="admin-table-scroll"><table class="admin-table"><thead><tr><th scope="col">Organization</th><th scope="col">Type</th><th scope="col">Visibility</th><th scope="col">Order</th><th scope="col" class="admin-actions-heading">Actions</th></tr></thead><tbody>
            @forelse($organizations as $organization)
                <tr><td><a class="admin-table-title" href="{{ route('admin.sub-organizations.edit', $organization) }}">{{ $organization->name }}</a></td><td>{{ $organization->type }}</td><td>{{ $organization->is_visible ? 'Visible' : 'Hidden' }}</td><td>{{ $organization->sort_order }}</td><td><div class="admin-row-actions"><a href="{{ route('admin.sub-organizations.officers.index', $organization) }}">Officers ({{ $organization->officers_count }})<span class="sr-only"> for {{ $organization->name }}</span></a><a href="{{ route('admin.sub-organizations.edit', $organization) }}">Edit<span class="sr-only"> {{ $organization->name }}</span></a><form action="{{ route('admin.sub-organizations.destroy', $organization) }}" method="POST" data-delete-form data-item-title="{{ $organization->name }}">@csrf @method('DELETE')<button class="admin-delete" type="submit">Delete<span class="sr-only"> {{ $organization->name }}</span></button></form></div></td></tr>
            @empty
                <tr><td colspan="5"><div class="admin-empty"><h2>Add your first organization.</h2><p>Share its profile and available contact details with the SAEP community.</p></div></td></tr>
            @endforelse
        </tbody></table></div>
        @if($organizations->hasPages())<div class="admin-pagination">{{ $organizations->links() }}</div>@endif
    </section>
    <p class="admin-help admin-list-note">Visible organizations appear on Home and About Us. Hidden profiles remain available for editing here.</p>
</x-admin-layout>
