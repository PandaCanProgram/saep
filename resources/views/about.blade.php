<x-site-layout title="About Us — SAEP" description="Get to know the Society of Aerospace Engineers of the Philippines and meet its Board of Directors.">
    <div class="site-container society-page society-about-page">
        <header class="society-page-heading about-page-heading"><div><span class="eyebrow"><span class="status-dot"></span> About the society</span><h1>A shared passion.<br>An open <em>horizon.</em></h1><p>{{ config('society.name') }}.<br>A community connected by the possibilities of flight.</p></div><a class="text-link" href="#officers">Meet our officers <x-icon name="arrow-right" /></a></header>

        <figure class="society-about-image society-about-artwork"><img src="{{ asset('images/saep-front.jpg') }}?v=a743e5d8b5b1" alt="SAEP Board of Directors 2025-2027 with officer portraits and aviation imagery" width="1600" height="800" fetchpriority="high"><figcaption>People. Ideas. A shared direction.</figcaption></figure>

        <section class="society-profile" aria-labelledby="society-profile-title"><div><span class="eyebrow">Who we are</span><h2 id="society-profile-title">A community with<br>a shared <em>outlook.</em></h2></div><div><p class="society-profile-lead">{{ config('society.profile.summary') }}</p><p>{{ config('society.profile.introduction') }}</p><a class="profile-source" href="{{ config('society.profile.history_source') }}">Source: SAEP history <x-icon name="arrow-up-right" /></a><a class="text-link" href="{{ route('contact') }}">Connect with the secretariat <x-icon name="arrow-up-right" /></a></div></section>

        <div class="society-values researched-values">
            <section><span class="eyebrow">01 / Our mission</span><h2>Our mission</h2><div class="society-statement"><p>{{ config('society.profile.mission') }}</p><ul>@foreach(config('society.profile.mission_points') as $point)<li>{{ $point }}</li>@endforeach</ul></div></section>
            <section><span class="eyebrow">02 / Our vision</span><h2>Our vision</h2><div class="society-statement">@foreach(config('society.profile.vision') as $paragraph)<p>{{ $paragraph }}</p>@endforeach</div></section>
        </div>

        <x-officer-board :officers="$officers" :terms="$terms" :selected-term="$selectedTerm" />

        <section id="network" class="society-network" aria-labelledby="network-title">
            <div class="section-heading"><div><span class="eyebrow">Across the SAEP community</span><h2 id="network-title">Our <em>network.</em></h2><p>Organizations, school communities, and the student federation.</p></div></div>
            <p class="network-introduction">Explore available organization profiles and contact details.</p>
            <div class="network-grid">
                @foreach($organizations as $organization)
                    <article class="network-card">
                        <div class="network-card-top"><span class="eyebrow">{{ $organization->type }}</span><span class="network-number" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span></div>
                        <x-network-organization :organization="$organization" />
                    </article>
                @endforeach
                @if($schoolOrganizations->isNotEmpty())
                    <article class="network-card network-card-school-group">
                        <div class="network-card-top"><span class="eyebrow">School organizations</span><span class="network-number" aria-hidden="true">{{ str_pad($organizations->count() + 1, 2, '0', STR_PAD_LEFT) }}</span></div>
                        <h3>School-Based Organizations</h3>
                        <p class="network-description">Explore our school communities and their available contact details.</p>
                        <div class="network-chapter-grid">
                            @foreach($schoolOrganizations as $organization)
                                <section class="network-chapter"><x-network-organization :organization="$organization" :chapter="true" /></section>
                            @endforeach
                        </div>
                    </article>
                @endif
                @if($organizations->isEmpty() && $schoolOrganizations->isEmpty())<p class="network-description">Organization profiles will appear here.</p>@endif
            </div>
        </section>
    </div>
    <x-membership-callout />
</x-site-layout>
