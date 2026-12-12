@extends('layouts.app')

@section('title', 'Support — ShopKite')
@section('meta_description', 'Get help with the ShopKite Merchant app. Contact ShopKite support by WhatsApp, phone or email, or find answers in the FAQs.')

@section('extra_css')
<link rel="stylesheet" href="{{ asset('css/agent.css') }}?v={{ filemtime(public_path('css/agent.css')) }}">
<link rel="stylesheet" href="{{ asset('css/support.css') }}?v={{ filemtime(public_path('css/support.css')) }}">
@endsection

@section('content')
<main class="agent-content-area support-page">

    <div class="generic-banner" style="margin-bottom: 40px;">
        <div class="generic-banner-text">
            <span>ShopKite</span>
            <span class="generic-banner-text-bold">Support</span>
        </div>
        <img src="{{ asset('img/generic-banner@2x.png') }}" alt="ShopKite Support">
    </div>

    <div class="agent-writeup">
        <p class="agent-hero-subtitle">We’re here to help you get the most out of the ShopKite Merchant app. Talk to our team, or find step-by-step answers in our FAQs.</p>
    </div>

    <!-- Contact -->
    <section class="support-section" aria-labelledby="support-contact">
        <h2 class="support-title" id="support-contact">Contact us</h2>
        <div class="support-cards">
            <a class="support-card" href="https://wa.me/2349062000393" target="_blank" rel="noopener noreferrer">
                <span class="support-card-icon"><img src="{{ asset('img/whatsapp-icon.png') }}" alt=""></span>
                <span class="support-card-label">WhatsApp</span>
                <span class="support-card-value">+234 906 2000 393</span>
                <span class="support-card-note">The quickest way to reach us</span>
            </a>
            <a class="support-card" href="tel:+2349062000393">
                <span class="support-card-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>
                </span>
                <span class="support-card-label">Phone</span>
                <span class="support-card-value">+234 906 2000 393</span>
                <span class="support-card-note">Call us to talk it through</span>
            </a>
            <a class="support-card" href="mailto:hello@shopkite.com.ng">
                <span class="support-card-icon">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><polyline points="3 7 12 13 21 7"/></svg>
                </span>
                <span class="support-card-label">Email</span>
                <span class="support-card-value">hello@shopkite.com.ng</span>
                <span class="support-card-note">For anything that needs detail or attachments</span>
            </a>
        </div>
        <p class="support-hours"><strong>Support hours:</strong> Mondays to Fridays, 9AM – 5PM, and Saturdays, 10AM – 2PM (West Africa Time). Messages sent outside these hours are answered the next working day.</p>
        <div class="support-human">
            <p>Prefer to pick how you reach us, or message us on social media?</p>
            <button type="button" class="agent-btn-primary" onclick="openPopupSupport()">Get help from a human</button>
        </div>
    </section>

    <!-- Help topics -->
    <section class="support-section" aria-labelledby="support-topics">
        <h2 class="support-title" id="support-topics">Popular help topics</h2>
        <p class="support-lead">Step-by-step guides, most with a short walkthrough of the app.</p>
        <div class="support-topics">
            <a class="support-topic" href="{{ route('faq') }}#gs-signup">Signing up</a>
            <a class="support-topic" href="{{ route('faq') }}#gs-signin">Signing in</a>
            <a class="support-topic" href="{{ route('faq') }}#extra-pin">Resetting your PIN</a>
            <a class="support-topic" href="{{ route('faq') }}#code-not-received">I didn’t get my code</a>
            <a class="support-topic" href="{{ route('faq') }}#sale-make">Making a sale</a>
            <a class="support-topic" href="{{ route('faq') }}#prod-add">Adding products</a>
            <a class="support-topic" href="{{ route('faq') }}#print-bluetooth">Printing receipts</a>
            <a class="support-topic" href="{{ route('faq') }}#store-subscription">Your subscription</a>
            <a class="support-topic" href="{{ route('faq') }}#store-staff">Staff and permissions</a>
            <a class="support-topic" href="{{ route('faq') }}#rep-what">Business Report</a>
        </div>
        <a class="agent-btn-secondary support-all" href="{{ route('faq') }}">Browse all FAQs</a>
    </section>

    <!-- Account and privacy -->
    <section class="support-section" aria-labelledby="support-account">
        <h2 class="support-title" id="support-account">Your account and data</h2>
        <ul class="support-list">
            <li><a href="{{ route('faq') }}#gen-delete-account">How to delete your ShopKite account</a>, from <strong>Menu → General → App Settings</strong> in the app.</li>
            <li><a href="{{ route('privacy') }}">Privacy Policy</a>: what we collect and how we protect it.</li>
            <li><a href="{{ route('faq') }}#extra-update">Keeping the app up to date</a>: ShopKite Merchant is available for Android and iOS (iPhone &amp; iPad).</li>
        </ul>
    </section>

</main>
@endsection
