@props(['items', 'includeTravel' => false])
<div {{ $attributes->class(['faq-list']) }}>
    @foreach($items as $faq)
        <article class="faq-item">
            <h3><span class="faq-number" aria-hidden="true">{{ $loop->iteration }}.</span><span>{{ $faq['question'] }}</span></h3>
            <p class="faq-answer"><strong>ANSWER: </strong>{{ $faq['answer'] }}</p>
        </article>
    @endforeach
</div>
@if($includeTravel)
    <div class="faq-poster-details">
        <h3>OTHER IMPORTANT DETAILS:</h3>
        <ol>
            @foreach(config('society.faq_guide.travel_notes') as $note)
                <li><p>{{ $note }}</p>@if($loop->first)<p class="faq-documents-intro">PLEASE ADVISE THE ASPIRANT TO PREPARE FOR THE FOLLOWING:</p><ol class="faq-documents">@foreach(config('society.faq_guide.documents') as $document)<li>{{ $document }}</li>@endforeach</ol>@endif</li>
            @endforeach
        </ol>
    </div>
@endif
