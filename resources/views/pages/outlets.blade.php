@extends('welcome')

@section('title', 'Our Outlets')
@section('content')
@include('partials.storefront-breadcrumb', ['items' => [['label' => 'Our outlets']]])
<main class="outlets-page container">
    <div class="outlets-intro">
        <span>FIND US NEAR YOU</span>
        <h1>Our Outlets</h1>
        <p>Find a store near you and plan your visit.</p>
    </div>
    <div class="outlets-grid">
        @forelse ($outlets as $outlet)
            <article class="outlet-card">
                <div class="outlet-card-header">
                    <span class="outlet-card-icon"><i class="fa-solid fa-store" aria-hidden="true"></i></span>
                    <div>
                        <h2>{{ $outlet->name }}</h2>
                        <p class="outlet-card-address"><i class="fa-solid fa-location-dot" aria-hidden="true"></i> {{ $outlet->address }}</p>
                    </div>
                </div>
                <div class="outlet-card-details">
                    <p><i class="fa-solid fa-phone" aria-hidden="true"></i><span>Phone: {{ $outlet->phone }}</span></p>
                    <p><i class="fa-regular fa-clock" aria-hidden="true"></i><span>Shopping hours: {{ $outlet->shopping_hours }}</span></p>
                    <p><i class="fa-regular fa-calendar" aria-hidden="true"></i><span>Weekly closed day: {{ $outlet->weekly_closed_day }}</span></p>
                </div>
                <div class="outlet-card-footer">
                    <a href="{{ $outlet->map_link }}" target="_blank" rel="noopener noreferrer">View on map <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
                    <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                </div>
            </article>
        @empty
            <p>No outlets are currently available.</p>
        @endforelse
    </div>
</main>
@endsection
