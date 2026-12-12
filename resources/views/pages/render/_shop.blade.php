<div id="shopResultsMeta" class="d-none" data-from="{{ $products->firstItem() ?? 0 }}" data-to="{{ $products->lastItem() ?? 0 }}" data-total="{{ $products->total() ?? $products->count() }}"></div>
@forelse ($products as $product)
    @php
        $productUrl = route('frontend.details', $product->slug);
        $images = $product->productImages->take(2);
        $primaryImage = $images->first()?->show_image ?? asset('images/default.png');
        $hoverImage = $images->skip(1)->first()?->show_image ?? $primaryImage;
    @endphp
    <div class="col-6 col-md-4">
        <article class="home-product h-100">
            <div class="home-product-image"><a href="{{ $productUrl }}"><img src="{{ $primaryImage }}" data-hover-src="{{ $hoverImage }}" data-original-src="{{ $primaryImage }}" alt="{{ $product->name }}" class="hover-swap shop-product-image"></a><a class="home-heart" href="{{ route('frontend.wishlist') }}" aria-label="View wishlist"><i class="fa-regular fa-heart"></i></a></div>
            <div class="home-product-info"><a href="{{ $productUrl }}">{{ $product->name }}</a><strong>Tk {{ number_format($product->sell_price, 0) }}</strong><div class="home-product-bottom"><span class="home-swatches"><i></i><i></i><i></i></span><button type="button" onclick="addToCart({{ $product->id }})" aria-label="Add {{ $product->name }} to cart">+</button></div></div>
        </article>
    </div>
@empty
    <div class="col-12"><div class="border rounded-3 p-5 text-center text-muted">No products are available right now.</div></div>
@endforelse
<div class="col-12 d-flex justify-content-center mt-4">{{ $products->links('pagination::bootstrap-5') }}</div>
