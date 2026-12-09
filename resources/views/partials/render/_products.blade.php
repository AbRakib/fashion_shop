@foreach ($products as $product)
    @php
        $images = $product->productImages->take(2);
        $first = $images->first();
        $second = $images->skip(1)->first();

        $src = $first?->show_image ?? asset('images/default.png');
        $hoverSrc = $second?->show_image ?? $src;
        $basePrice = (float) ($product?->base_price ?? 0);
        $sellPrice = (float) ($product?->sell_price ?? 0);
        $discountPercent = ($basePrice > $sellPrice && $basePrice > 0)
            ? round((($basePrice - $sellPrice) / $basePrice) * 100)
            : (int) ($product?->discount_value ?? 0);
    @endphp

    <div class="col-6 col-md-4 col-lg-3 col-xl-2">
        <div class="product-showcase-card h-100">
            <a href="{{ route('frontend.details', $product?->slug) }}" class="product-showcase-media">
                <img src="{{ $src }}"
                    data-hover="{{ $hoverSrc }}"
                    data-original="{{ $src }}"
                    alt="{{ $product?->name }}"
                    class="img-fluid w-100 product-showcase-image hover-swap"
                    onmouseover="this.src = this.dataset.hover"
                    onmouseout="this.src = this.dataset.original">
            </a>

            <div class="product-showcase-body">
                <h3 class="product-showcase-title">
                    <a href="{{ route('frontend.details', $product?->slug) }}"
                        class="text-decoration-none text-dark line-clamp-2">
                        {{ $product?->name }}
                    </a>
                </h3>

                <div class="product-showcase-pricing">
                    <span class="product-showcase-price">Tk{{ number_format($sellPrice, 0) }}</span>

                    @if ($discountPercent > 0)
                        <span class="product-showcase-discount">-{{ $discountPercent }}%</span>
                    @endif
                </div>

                @if ($basePrice > $sellPrice)
                    <div class="product-showcase-base-price">Tk{{ number_format($basePrice, 0) }}</div>
                @endif

                <a href="{{ route('frontend.details', $product?->slug) }}"
                    class="product-showcase-link stretched-link"
                    aria-label="{{ $product?->name }}"></a>
            </div>
        </div>
    </div>
@endforeach
