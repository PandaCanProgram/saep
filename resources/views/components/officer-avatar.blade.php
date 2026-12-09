@props(['officer'])
<div {{ $attributes->class(['officer-portrait']) }}>
    @if($officer->image)
        <img class="officer-photo" src="{{ asset($officer->image) }}" alt="{{ $officer->name }}" width="240" height="240" loading="lazy">
    @elseif($officer->portrait_left && $officer->portrait_top)
        <img class="officer-poster-crop" src="{{ asset(config('society.assets.board')) }}" alt="{{ $officer->name }}" style="--portrait-left: {{ $officer->portrait_left }}; --portrait-top: {{ $officer->portrait_top }}" loading="lazy">
    @else
        <span class="officer-initials" aria-label="{{ $officer->name }}">{{ $officer->initials() }}</span>
    @endif
</div>
