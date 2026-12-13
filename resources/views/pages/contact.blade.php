@extends('welcome')
@section('content')
<div class="contact-page container">
    <nav class="contact-breadcrumb" aria-label="Breadcrumb"><a href="{{ route('frontend.home') }}">Home</a><i class="fa-solid fa-chevron-right" aria-hidden="true"></i><span>Contact us</span></nav>
    <div class="contact-intro"><span class="contact-eyebrow">WE'RE HERE TO HELP</span><h1>Let’s get in touch<span>.</span></h1><p>Have a question about an order or need a little help? We’d love to hear from you.</p></div>
    <div class="contact-layout">
        <section class="contact-details" aria-labelledby="contact-details-heading">
            <div><span class="contact-eyebrow">CONTACT INFORMATION</span><h2 id="contact-details-heading">We’re just a message away.</h2><p>Choose the way that works best for you and get in touch with our team.</p></div>
            <div class="contact-methods">
                @if($global_company?->email)<a class="contact-method" href="mailto:{{ $global_company->email }}"><span class="contact-icon"><i class="fa-regular fa-envelope"></i></span><span><strong>Email us</strong><small>{{ $global_company->email }}</small></span><i class="fa-solid fa-arrow-right contact-arrow"></i></a>@endif
                @if($global_company?->phone)<a class="contact-method" href="tel:{{ preg_replace('/[^0-9+]/', '', $global_company->phone) }}"><span class="contact-icon"><i class="fa-solid fa-phone"></i></span><span><strong>Call us</strong><small>{{ $global_company->phone }}</small></span><i class="fa-solid fa-arrow-right contact-arrow"></i></a>@endif
                @if($global_company?->address)<a class="contact-method" href="https://www.google.com/maps/search/{{ urlencode($global_company->address) }}" target="_blank" rel="noopener noreferrer"><span class="contact-icon"><i class="fa-solid fa-location-dot"></i></span><span><strong>Visit us</strong><small>{{ $global_company->address }}</small></span><i class="fa-solid fa-arrow-up-right-from-square contact-arrow"></i></a>@endif
            </div>
        </section>
        <section class="contact-message" aria-labelledby="contact-message-heading">
            <span class="contact-message-icon"><i class="fa-regular fa-comments"></i></span><h2 id="contact-message-heading">How can we help?</h2><p>Whether it’s a question about a product, delivery, or an existing order, our team is here for you.</p>
            @if($global_company?->email)<a class="contact-primary" href="mailto:{{ $global_company->email }}?subject={{ rawurlencode('Contact inquiry') }}">Send us an email <i class="fa-solid fa-arrow-right"></i></a>@endif
            @if($global_company?->phone)<a class="contact-secondary" href="tel:{{ preg_replace('/[^0-9+]/', '', $global_company->phone) }}"><i class="fa-solid fa-phone"></i> Give us a call</a>@endif
            <div class="contact-note"><i class="fa-regular fa-heart"></i><span>Thank you for choosing {{ $global_company?->name ?: 'our store' }}. We look forward to hearing from you.</span></div>
        </section>
    </div>
    @if($global_company?->address && trim($global_company->address))
        <section class="contact-map" aria-label="Our location">
            <iframe
                title="Map of {{ $global_company->address }}"
                src="https://maps.google.com/maps?q={{ urlencode($global_company->address) }}&amp;output=embed"
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin"
                allowfullscreen></iframe>
        </section>
    @endif
</div>
@endsection
