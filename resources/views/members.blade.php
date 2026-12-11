<x-site-layout title="Members — SAEP" description="Active SAEP members by work sector, maintained by the Society of Aerospace Engineers of the Philippines.">
    <div class="site-container society-page members-page">
        <a class="text-link back-link" href="{{ route('home') }}"><x-icon name="arrow-left" /> Back to home</a>
        <header class="society-page-heading"><span class="eyebrow"><span class="status-dot"></span> Our membership</span><h1>One society.<br>Many <em>fields.</em></h1><p>Active SAEP members across the sectors where they work.</p></header>
        <div class="members-summary"><div><span class="eyebrow">Total active members</span><strong>{{ number_format($totalActiveMembers) }}</strong></div><p>Counts by work sector, maintained by the SAEP Secretariat.</p></div>
        @if($totalActiveMembers === 0)<p class="members-pending">Membership figures will be updated soon.</p>@endif
        <section aria-labelledby="member-sectors-title"><h2 id="member-sectors-title" class="members-sector-heading">Members by work sector</h2>
            <dl class="member-sector-grid">
                @forelse($sectors as $sector)
                    <div class="member-sector-card"><dt>{{ $sector->name }}</dt><dd><strong>{{ number_format($sector->active_count) }}</strong><span>{{ \Illuminate\Support\Str::plural('active member', $sector->active_count) }}</span></dd></div>
                @empty
                    <div class="inline-empty"><p>Work sector statistics will appear here once they are available.</p></div>
                @endforelse
            </dl>
        </section>
    </div>
    <x-membership-callout />
</x-site-layout>
