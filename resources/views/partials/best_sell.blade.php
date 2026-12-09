<section class="py-5" id="bestSell">
    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <p class="h5">Best Selling Products</p>
            <a href="{{ route('frontend.shop') }}" class="btn btn-sm btn-outline-secondary">
                View All
            </a>
        </div>
        <div class="row g-4">
            @foreach ($bestSellers as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="product-card border rounded p-2 h-100">

                        <div class="position-relative overflow-hidden mb-3">
                            <a href="{{ route('frontend.details', $product->slug) }}">
                                @php
                                    // grab up to two images
                                    $images = $product->productImages->take(2);
                                    $first = $images->first();
                                    $second = $images->skip(1)->first();

                                    // fall-backs
                                    $src = $first?->show_image ?? asset('images/default.png');
                                    $hoverSrc = $second?->show_image ?? $src;
                                @endphp

                                <img src="{{ $src }}" data-hover="{{ $hoverSrc }}"
                                    data-original="{{ $src }}" alt="{{ $product->name }}"
                                    class="img-fluid w-100 product-image hover-swap"
                                    onmouseover="this.src = this.dataset.hover"
                                    onmouseout="this.src = this.dataset.original">
                            </a>
                        </div>

                        <h6 class="fw-medium mb-1 product-title">
                            <a href="{{ route('frontend.details', $product->slug) }}"
                                class="text-dark text-decoration-none line-clamp-2">
                                {{ $product->name }}
                            </a>
                        </h6>

                        <p class="text-muted mb-2">
                            {{ $product->category->name }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold">
                                {{ number_format($product->sell_price, 0) }} TK
                                <small class="text-warning fw-light">
                                    {{ number_format($product->discount_value, 0) }}% OFF
                                </small>
                            </span>

                            <a href="{{ route('frontend.details', $product->slug) }}" class="btn btn-dark btn-sm">
                                <span class="d-md-none">
                                    <i class="fa-solid fa-cart-arrow-down"></i>
                                </span>
                                <span class="d-none d-md-inline">
                                    Buy Now
                                </span>
                            </a>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
