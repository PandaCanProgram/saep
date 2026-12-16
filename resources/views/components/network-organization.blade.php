@props(['organization', 'chapter' => false])
@if($chapter)<h4>{{ $organization->name }}</h4>@else<h3>{{ $organization->name }}</h3>@endif
<p class="network-description">{{ $organization->description }}</p>
<dl class="network-contacts">
    @if($organization->location)<div><dt>Location</dt><dd>{{ $organization->location }}</dd></div>@endif
    @if($organization->leadership_name)<div><dt>{{ $organization->leadership_label ?: 'Leadership' }}</dt><dd>{{ $organization->leadership_name }}</dd></div>@endif
    @if($organization->contact_person)<div><dt>{{ $organization->contact_label ?: 'Contact person' }}</dt><dd>{{ $organization->contact_person }}</dd></div>@endif
    @if($organization->email)<div><dt>Email</dt><dd><a href="mailto:{{ $organization->email }}">{{ $organization->email }}</a></dd></div>@endif
    @if($organization->phone)<div><dt>Phone</dt><dd><a href="tel:{{ $organization->phoneNumber() }}">{{ $organization->phone }}</a></dd></div>@endif
    @if($organization->address)<div><dt>Address</dt><dd>{{ $organization->address }}</dd></div>@endif
    @if($organization->website || $organization->social_links)
        <div><dt>Website / social pages</dt><dd>
            @if($organization->website)<div><a href="{{ $organization->website }}" target="_blank" rel="noopener noreferrer">Visit organization <x-icon name="arrow-up-right" /><span class="sr-only"> (opens in a new tab)</span></a></div>@endif
            @foreach($organization->social_links ?? [] as $label => $url)<div><a href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $label }} <x-icon name="arrow-up-right" /><span class="sr-only"> (opens in a new tab)</span></a></div>@endforeach
        </dd></div>
    @endif
</dl>

@if($organization->officers->isNotEmpty())
    <div class="network-officers" role="group" aria-label="{{ $organization->name }} officers">
        <p class="network-officers-heading">Officers</p>
        <ul class="network-officer-grid">
            @foreach($organization->officers as $officer)
                <li class="network-officer"><x-officer-avatar :officer="$officer" :silhouette="true" /><div><strong>{{ $officer->name }}</strong><span>{{ $officer->role }}</span>@if($officer->termLabel())<small>{{ $officer->termLabel() }}</small>@endif</div></li>
            @endforeach
        </ul>
    </div>
@endif
