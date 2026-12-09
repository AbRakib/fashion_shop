<div id="shopResultsMeta" class="d-none" data-from="{{ $products->firstItem() ?? 0 }}"
    data-to="{{ $products->lastItem() ?? 0 }}" data-total="{{ $products->total() ?? $products->count() }}"></div>

@php
    $defaultImage = asset('images/default.png');
@endphp

@forelse ($products as $product)
    @php
        $productUrl = route('frontend.details', $product->slug);
        $images = $product->productImages->take(2);
        $primaryImage = $images->first()?->show_image ?? $defaultImage;
        $hoverImage = $images->skip(1)->first()?->show_image ?? $primaryImage;
    @endphp

    <div class="col-6 col-md-4 col-xl-3">
        <div class="card h-100 border-0 shadow-sm">
            <div class="overflow-hidden position-relative">
                <a href="{{ $productUrl }}">
                    <img src="{{ $primaryImage }}" data-hover-src="{{ $hoverImage }}"
                        data-original-src="{{ $primaryImage }}" alt="{{ $product->name }}"
                        class="card-img-top img-fluid hover-swap shop-product-image">
                </a>
            </div>

            <div class="card-body p-3">
                <h6 class="card-title mb-1">
                    <a href="{{ $productUrl }}" class="text-decoration-none text-dark line-clamp-2">
                        {{ $product->name }}
                    </a>
                </h6>
                <p class="text-muted mb-2">{{ $product->category?->name ?? 'Uncategorized' }}</p>
                <div class="d-flex justify-content-between align-items-center gap-2">
                    <span class="fw-bold">
                        {{ number_format($product->sell_price, 0) }} TK
                        @if ($product->discount_value > 0)
                            <small class="text-warning fw-light">
                                {{ number_format($product->discount_value, 0) }}% OFF
                            </small>
                        @endif
                    </span>
                    <a href="{{ $productUrl }}" class="btn btn-dark btn-sm">
                        <span class="d-block d-md-none"><i class="fa-solid fa-cart-arrow-down"></i></span>
                        <span class="d-none d-md-block">Buy Now</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="col-12">
        <div class="border rounded-3 p-5 text-center text-muted">
            No products are available right now.
        </div>
    </div>
@endforelse

<div class="d-flex justify-content-center mt-4">
    {{ $products->links('pagination::bootstrap-5') }}
</div>
