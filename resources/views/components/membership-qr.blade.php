<div {{ $attributes->merge(['class' => 'membership-qr-card']) }}>
    <div class="qr-image-surface"><img src="{{ asset(config('society.assets.qr')) }}" alt="Membership application QR code. An application link is also available below." width="300" height="300" loading="lazy"></div>
    <span class="eyebrow">Scan. Connect. Take part.</span>
    <p>Scan to apply for SAEP membership.</p>
    <a class="text-link" href="{{ config('society.membership_url') }}" target="_blank" rel="noopener noreferrer">Open application form <x-icon name="arrow-up-right" /><span class="sr-only"> (opens in a new tab)</span></a>
</div>
