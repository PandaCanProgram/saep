<x-admin-layout title="Member Statistics" section="member-statistics">
    <header class="admin-page-heading"><div><span class="eyebrow">The society in numbers</span><h1>Member statistics<em>.</em></h1><p>Maintain active-member counts by work sector. Total active members: <strong>{{ number_format($totalActiveMembers) }}</strong>.</p></div><a class="button button-dark" href="{{ route('admin.member-sectors.create') }}">Add work sector <x-icon name="arrow-up-right" /></a></header>
    <section class="admin-panel admin-list-panel">
        <div class="admin-list-toolbar"><span>{{ $sectors->total() }} {{ \Illuminate\Support\Str::plural('work sector', $sectors->total()) }}</span><a class="text-link" href="{{ route('members') }}" target="_blank" rel="noopener">View public statistics <x-icon name="arrow-up-right" /><span class="sr-only"> (opens in a new tab)</span></a></div>
        <div class="admin-table-scroll"><table class="admin-table"><thead><tr><th scope="col">Work sector</th><th scope="col">Active members</th><th scope="col">Display order</th><th scope="col" class="admin-actions-heading">Actions</th></tr></thead><tbody>
            @forelse($sectors as $sector)
                <tr><td><a class="admin-table-title" href="{{ route('admin.member-sectors.edit', $sector) }}">{{ $sector->name }}</a></td><td>{{ number_format($sector->active_count) }}</td><td>{{ $sector->sort_order }}</td><td><div class="admin-row-actions"><a href="{{ route('admin.member-sectors.edit', $sector) }}">Edit<span class="sr-only"> {{ $sector->name }}</span></a><form action="{{ route('admin.member-sectors.destroy', $sector) }}" method="POST" data-delete-form data-item-title="{{ $sector->name }}">@csrf @method('DELETE')<button class="admin-delete" type="submit">Delete<span class="sr-only"> {{ $sector->name }}</span></button></form></div></td></tr>
            @empty
                <tr><td colspan="4"><div class="admin-empty"><h2>Add your first work sector.</h2><p>Create a sector and enter its number of active members.</p></div></td></tr>
            @endforelse
        </tbody></table></div>
        @if($sectors->hasPages())<div class="admin-pagination">{{ $sectors->links() }}</div>@endif
    </section>
    <p class="admin-help admin-list-note">Saved changes appear immediately on the public Members page. The total is calculated automatically from all sectors.</p>
</x-admin-layout>
