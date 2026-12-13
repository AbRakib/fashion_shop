@php
    $productUrl = route('frontend.details', $product->slug);
    $salePrice = (float) $product->sell_price;
    // The product service stores base_price as cost; restore the selling price before discount.
    $discountAmount = max(0, (float) $product->discount_amount);
    $originalPrice = $salePrice + $discountAmount;
    $hasDiscount = $discountAmount > 0;
    $discount = $hasDiscount && $originalPrice > 0 ? round($discountAmount / $originalPrice * 100) : 0;
    $variation = $product->variations->first();
    $needsOptions = $product->type == \App\Models\Products\Product::VARIATION_TYPE_VARIANT;
@endphp
<article class="store-product-card">
    <a class="store-product-image" href="{{ $productUrl }}">
        <img src="{{ $product->productImages->first()?->show_image ?? asset('images/default.png') }}" alt="{{ $product->name }}" loading="lazy">
        @if($hasDiscount && $discount > 0)<span class="store-product-discount">-{{ $discount }}%</span>@endif
    </a>
    <div class="store-product-info">
        <h3><a href="{{ $productUrl }}">{{ $product->name }}</a></h3>
        <div class="store-product-price">@if($hasDiscount)<del>৳{{ number_format($originalPrice, 0) }}</del>@endif <strong>৳{{ number_format($salePrice, 0) }}</strong></div>
        @if($needsOptions || !$variation)
            <a class="store-product-action" href="{{ $productUrl }}"><i class="fa-solid fa-cart-shopping" aria-hidden="true"></i> {{ $needsOptions ? 'Select Options' : 'View Product' }}</a>
        @else
            <button class="store-product-action" type="button" onclick="addToCart({{ $variation->id }}, 1, this)"><i class="fa-solid fa-cart-shopping" aria-hidden="true"></i> Add to Cart</button>
        @endif
    </div>
</article>
