@extends('welcome')
@section('css')
<link rel="stylesheet" href="{{ asset('frontend/shop-home.css') }}">
@endsection
@section('content')
<div class="shop-home">
    <section class="shop-hero">
        <div class="shop-hero-copy">
            <span class="shop-badge">New Collection</span>
            <h1>Shop the Latest<br>Trends</h1>
            <p>Discover top-quality products at great prices.<br>Find something you love for every day.</p>
            <a class="shop-cta" href="{{ route('frontend.shop') }}">Shop Now <span>→</span></a>
        </div>
    </section>
    <div class="shop-benefits">
        <div><i class="fa-solid fa-truck-fast"></i><span><strong>Convenient Delivery</strong><small>Delivered to your door</small></span></div>
        <div><i class="fa-solid fa-shield-halved"></i><span><strong>Secure Payment</strong><small>Shop with confidence</small></span></div>
        <div><i class="fa-solid fa-rotate"></i><span><strong>Easy Shopping</strong><small>Made simple for you</small></span></div>
        <div><i class="fa-solid fa-headset"></i><span><strong>Customer Support</strong><small>Here to help you</small></span></div>
    </div>
    <section class="shop-section" id="shop-categories">
        <div class="shop-section-heading"><h2>Shop by Category</h2><a href="{{ route('frontend.shop') }}">View All <span>→</span></a></div>
        <div class="shop-categories">
            @forelse ($global_categories->take(6) as $category)
                <a class="shop-category" href="{{ route('frontend.shop', ['category_id' => $category->id]) }}">
                    @if ($category->image)<img src="{{ $category->show_image }}" alt="{{ $category->name }}" loading="lazy">@else<i class="fa-solid fa-layer-group" aria-hidden="true"></i>@endif
                    <span>{{ $category->name }}</span>
                </a>
            @empty
                <p>Categories are coming soon.</p>
            @endforelse
        </div>
    </section>
    <section class="shop-section shop-featured">
        <div class="shop-section-heading"><h2>Featured Products</h2><a href="{{ route('frontend.shop') }}">View All <span>→</span></a></div>
        <div class="shop-products">
            @forelse ($featured as $product)
                <article class="shop-product">
                    <a class="shop-product-image" href="{{ route('frontend.details', $product->slug) }}">
                        <img src="{{ $product->productImages->first()?->show_image ?? asset('images/default.png') }}" alt="{{ $product->name }}" loading="lazy">
                        @if ($product->discount_value > 0 && $product->discount_type == 0)<span class="shop-discount">-{{ number_format($product->discount_value, 0) }}%</span>@endif
                    </a>
                    <div class="shop-product-info"><h3><a href="{{ route('frontend.details', $product->slug) }}">{{ $product->name }}</a></h3><strong>{{ number_format($product->sell_price, 0) }} TK</strong>
                    @if ($product->base_price > $product->sell_price)<del>{{ number_format($product->base_price, 0) }} TK</del>@endif</div>
                </article>
            @empty
                <p>Products are coming soon.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
