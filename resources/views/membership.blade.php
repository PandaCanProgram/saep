<x-site-layout title="Membership — Join the SAEP Community" description="Apply for membership in the Society of Aerospace Engineers of the Philippines using the society's membership application QR code.">
    <div class="site-container society-page">
        <div class="membership-page-grid">
            <div><header class="society-page-heading"><span class="eyebrow"><span class="status-dot"></span> Be part of the conversation</span><h1>Your community.<br>Your <em>next horizon.</em></h1><p>Connect with the Society of Aerospace Engineers of the Philippines. Start your membership application through the society’s application form.</p></header>
                <ol class="membership-steps"><li><span>01</span><div><h2>Open the application.</h2><p>Scan the QR with your phone or use the application link on this page.</p></div></li><li><span>02</span><div><h2>Complete your details.</h2><p>Follow the instructions and membership requirements in the official form.</p></div></li><li><span>03</span><div><h2>Connect with the secretariat.</h2><p>For membership questions or assistance, the SAEP Secretariat is your point of contact.</p></div></li></ol>
                <a class="text-link" href="{{ route('contact') }}">Need help with membership? <x-icon name="arrow-right" /></a>
            </div>
            <div class="membership-application" id="membership-qr"><span class="eyebrow">SAEP Membership Application</span><x-membership-qr /><p class="membership-source-note">Application link from the QR supplied on the SAEP board poster. The form opens outside this website.</p></div>
        </div>
    </div>
</x-site-layout>
