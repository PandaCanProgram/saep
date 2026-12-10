<x-site-layout title="FAQs — SAEP" description="Frequently asked questions from SAEP-EMEA about the Aero Board Examination in the UAE.">
    <div class="site-container society-page faq-page">
        <header class="society-page-heading"><span class="eyebrow"><span class="status-dot"></span> FAQs</span><h1>Frequently asked <em>questions.</em></h1></header>
        <x-faq-list :items="config('society.faqs')" :include-travel="true" />
    </div>
</x-site-layout>
