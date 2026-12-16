@props(['officer', 'silhouette' => false])
<div {{ $attributes->class(['officer-portrait']) }}>
    @if($officer->image)
        <img class="officer-photo" src="{{ asset($officer->image) }}" alt="{{ $officer->name }}" width="240" height="240" loading="lazy">
    @elseif($silhouette)
        <span class="officer-placeholder" role="img" aria-label="No profile photo for {{ $officer->name }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4" /><path d="M4 23v-3a8 8 0 0 1 16 0v3Z" /></svg></span>
    @elseif($officer->portrait_left && $officer->portrait_top)
        <img class="officer-poster-crop" src="{{ asset(config('society.assets.board')) }}" alt="{{ $officer->name }}" style="--portrait-left: {{ $officer->portrait_left }}; --portrait-top: {{ $officer->portrait_top }}" loading="lazy">
    @else
        <span class="officer-initials" aria-label="{{ $officer->name }}">{{ $officer->initials() }}</span>
    @endif
</div>
