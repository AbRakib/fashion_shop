@extends('welcome')
@section('content')
<div class="legal-page container">
    <nav class="contact-breadcrumb" aria-label="Breadcrumb"><a href="{{ route('frontend.home') }}">Home</a><i class="fa-solid fa-chevron-right" aria-hidden="true"></i><span>Terms &amp; privacy</span></nav>

    <header class="legal-intro">
        <span class="contact-eyebrow">HERE FOR YOU</span>
        <h1>Terms &amp; privacy<span>.</span></h1>
        <p>Find information about shopping with us and how your information is handled.</p>
    </header>

    <div class="legal-layout">
        <aside class="legal-sidebar" aria-label="On this page">
            <span class="legal-sidebar-label">ON THIS PAGE</span>
            <nav>
                @foreach ($pages as $page)
                    <a href="#{{ $page->slug }}"><i class="fa-regular fa-file-lines" aria-hidden="true"></i> {{ $page->title }}</a>
                @endforeach
            </nav>
        </aside>

        <main class="legal-content">
            @foreach ($pages as $page)
                <section class="legal-section" id="{{ $page->slug }}">
                    <span class="legal-number">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }} / INFORMATION</span>
                    <h2>{{ $page->title }}</h2>
                    <p style="white-space: pre-line">{{ $page->description }}</p>
                </section>
            @endforeach
            <div class="legal-help"><div><span class="contact-eyebrow">NEED A HAND?</span><h2>We're here to help.</h2><p>Have a question about our policies or your order? Get in touch.</p></div><a class="contact-primary" href="{{ route('frontend.contact') }}">Contact us <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
        </main>
    </div>
</div>
@endsection
