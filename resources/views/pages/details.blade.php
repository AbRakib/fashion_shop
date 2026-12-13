@extends('welcome')
@section('content')
    @php
        $productVariations = $product->variations ?? collect();
        $hasVariations = $productVariations->count() > 0;
        $defaultVariation = $productVariations->first();
        $preselectedVariation = $productVariations->count() === 1 ? $defaultVariation : null;
        $variationOptions = [];
        $variationMap = [];
        $valueToVariations = [];

        foreach ($productVariations as $variation) {
            $attributes = [];

            foreach ($variation->details as $detail) {
                $template = $detail->variationTemplate;
                $value = $detail->variationTemplateValue;

                if (! $template || ! $value) {
                    continue;
                }

                $attributeName = $template->name;
                $valueName = $value->name;

                $attributes[$attributeName] = $valueName;

                $variationOptions[$attributeName][$valueName]['variation_ids'] =
                    $variationOptions[$attributeName][$valueName]['variation_ids'] ?? [];
                $variationOptions[$attributeName][$valueName]['variation_ids'][] = $variation->id;

                $mapKey = $attributeName . '::' . $valueName;
                $valueToVariations[$mapKey] = $valueToVariations[$mapKey] ?? [];
                $valueToVariations[$mapKey][] = $variation->id;
            }

            $variationMap[$variation->id] = [
                'id' => $variation->id,
                'price' => (float) $variation->sell_price,
                'base_price' => (float) $variation->base_price,
                'discount_type' => (int) $variation->discount_type,
                'discount_value' => (float) $variation->discount_value,
                'discount_amount' => (float) $variation->discount_amount,
                'sku' => $variation->sku,
                'stock' => (int) $variation->available_qty,
                'alert_qty' => (int) $variation->alert_qty,
                'attributes' => $attributes,
            ];
        }

        foreach ($variationOptions as $attributeName => $values) {
            foreach ($values as $valueName => $option) {
                $variationOptions[$attributeName][$valueName]['variation_ids'] = array_values(array_unique($option['variation_ids']));
            }
        }

        foreach ($valueToVariations as $mapKey => $variationIds) {
            $valueToVariations[$mapKey] = array_values(array_unique($variationIds));
        }

        $baseProductData = [
            'price' => (float) ($defaultVariation->sell_price ?? $product->sell_price),
            'base_price' => (float) ($defaultVariation->base_price ?? $product->base_price),
            'discount_type' => (int) ($defaultVariation->discount_type ?? $product->discount_type),
            'discount_value' => (float) ($defaultVariation->discount_value ?? $product->discount_value),
            'discount_amount' => (float) ($defaultVariation->discount_amount ?? $product->discount_amount),
        ];

        $facebookPixelProduct = [
            'content_name' => $product->name,
            'content_category' => $product->category->name ?? null,
            'content_ids' => [(string) ($preselectedVariation->id ?? $defaultVariation->id ?? $product->id)],
            'content_type' => 'product',
            'value' => (float) ($preselectedVariation->sell_price ?? $defaultVariation->sell_price ?? $product->sell_price ?? 0),
            'currency' => 'BDT',
        ];
    @endphp

    <!-- Breadcrumb -->
    <section class="py-2 bg-light product-details-breadcrumb-wrap">
        <div class="container">
            <nav class="product-details-breadcrumb mb-0" aria-label="breadcrumb">
                <a class="product-details-breadcrumb-link" href="{{ route('frontend.home') }}">Home</a>
                <span class="product-details-breadcrumb-separator">/</span>
                <a class="product-details-breadcrumb-link" href="{{ route('frontend.shop') }}">Shop</a>
                <span class="product-details-breadcrumb-separator">/</span>
                <span class="product-details-breadcrumb-current">{{ $product->name }}</span>
            </nav>
        </div>
    </section>

    <!-- Product Section -->
    <section class="py-3">
        <div class="container">
            <div class="row g-4 g-lg-5 align-items-start">

                <!-- Product Images -->
                <div class="col-lg-6">
                    <div class="row g-3 product-gallery-row">
                        <!-- Thumbnails -->
                        <div class="col-12 col-md-2 order-2 order-md-1">
                            <div class="product-thumbnail-strip d-flex flex-md-column gap-2">
                            @if ($product->productImages && count($product->productImages) > 0)
                                @foreach ($product->productImages as $index => $image)
                                    <div class="thumbnail border rounded cursor-pointer flex-shrink-0 {{ $index == 0 ? 'border-dark active' : 'border-light' }}"
                                        onclick="changeMainImage('{{ $image->show_image }}', this)">
                                        <img src="{{ $image->show_image }}" alt="{{ $product->name }}" class="img-fluid">
                                    </div>
                                @endforeach
                            @else
                                <div class="thumbnail border border-dark rounded">
                                    <img src="https://placehold.co/400x400?text=No+Image" alt="{{ $product->name }}"
                                        class="img-fluid">
                                </div>
                            @endif
                            </div>
                        </div>

                        <!-- Main Image -->
                        <div class="col order-1 order-md-2">
                            <div class="border rounded overflow-hidden product-main-image-frame">
                                @if ($product->productImages && count($product->productImages) > 0)
                                    <img src="{{ $product->productImages[0]->show_image }}" alt="{{ $product->name }}"
                                        class="img-fluid w-100 product-main-image" id="main-image">
                                @else
                                    <img src="https://placehold.co/800x800?text=No+Image" alt="{{ $product->name }}"
                                        class="img-fluid w-100 product-main-image" id="main-image">
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Details -->
                <div class="col-lg-6">
                    <div class="product-details-panel position-lg-sticky" style="top: 80px;">
                        <span class="product-meta-chip">
                            @if ($product->category)
                                {{ $product->category->name }}
                            @endif
                        </span>
                        <h1 class="product-details-title">{{ $product->name }}</h1>
                        <span class="product-details-sku">SKU: {{ $product->sku }}</span>
                        <input type="hidden" id="selected-variation-id" value="{{ $preselectedVariation->id ?? '' }}">
                        <input type="hidden" id="selected-variation-price-value"
                            value="{{ $preselectedVariation->sell_price ?? $product->sell_price }}">
                        <input type="hidden" id="selected-variation-sku-value"
                            value="{{ $preselectedVariation->sku ?? $product->sku }}">

                        <!-- Price -->
                        <div class="mb-3 product-price-block">
                            <span class="h4 fw-bold" id="display-price">{{ number_format($product->sell_price, 2) }}
                                TK</span>
                            @if ($product->base_price > $product->sell_price)
                                <span class="text-muted text-decoration-line-through ms-2"
                                    id="display-base-price">{{ number_format($product->base_price, 2) }} TK</span>
                                <span class="badge bg-danger ms-2" id="display-discount">
                                    @if ($product->discount_type == 0)
                                        {{ number_format($product->discount_value, 0) }}% OFF
                                    @else
                                        Save {{ number_format($product->discount_amount, 2) }} TK
                                    @endif
                                </span>
                            @endif
                        </div>

                        <p class="text-muted mb-4 product-short-description">{{ $product->short_description }}</p>

                        @if ($hasVariations && count($variationOptions) > 0)
                            <div class="product-variation-section mb-4">
                                @foreach ($variationOptions as $attributeName => $values)
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                            <span class="product-variation-label">{{ $attributeName }}</span>
                                        </div>
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach ($values as $valueName => $option)
                                                <button type="button"
                                                    class="btn btn-outline-secondary variation-option"
                                                    data-attribute="{{ $attributeName }}"
                                                    data-value="{{ $valueName }}"
                                                    data-variation-ids='@json($option['variation_ids'])'
                                                    onclick='selectVariationOption(this, @json($attributeName), @json($valueName), @json($option["variation_ids"]))'>
                                                    {{ $valueName }}
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach

                                <div class="product-variation-summary hidden" id="selected-variation-info">
                                    <div class="product-variation-summary-title">Selected variation</div>
                                    <div class="product-variation-summary-meta">
                                        <span id="selected-attributes"></span>
                                        <span id="selected-variation-sku"></span>
                                    </div>
                                    <div class="product-variation-summary-price">
                                        <span class="fw-semibold" id="selected-variation-price"></span>
                                        <span class="text-muted text-decoration-line-through"
                                            id="selected-variation-base-price"></span>
                                        <span class="badge bg-danger" id="selected-variation-discount"></span>
                                    </div>
                                    <div class="product-variation-summary-stock" id="selected-variation-stock"></div>
                                </div>
                            </div>
                        @endif

                        <!-- Quantity and Buttons -->
                        <div class="product-purchase-actions d-flex flex-column gap-3 mb-4">
                            <div class="input-group product-quantity-group">
                                <button class="btn btn-outline-secondary" onclick="updateQuantity('decrease')"><i
                                        class="fas fa-minus"></i></button>
                                <span class="input-group-text" id="quantity-display">1</span>
                                <button class="btn btn-outline-secondary" onclick="updateQuantity('increase')"><i
                                        class="fas fa-plus"></i></button>
                            </div>
                            <div class="product-action-buttons d-grid gap-2">
                                <button class="btn btn-dark flex-grow-1" id="add-to-cart-btn"
                                    onclick="addToCartFromDetails()"
                                    {{ $product->available_qty <= 0 ? 'disabled' : '' }}>
                                    <i class="fas fa-shopping-bag me-1"></i>
                                    @if ($product->available_qty <= 0)
                                        Out of Stock
                                    @else
                                        Add to Cart
                                    @endif
                                </button>
                                <button class="btn btn-dark flex-grow-1" id="buy-now-btn"
                                    onclick="buyNowFromDetails()"
                                    {{ $product->available_qty <= 0 ? 'disabled' : '' }}>
                                    <i class="fas fa-bolt me-1"></i> Buy Now
                                </button>
                            </div>
                        </div>

                        @if ($product->available_qty > 0 && $product->available_qty <= $product->alert_qty)
                            <div class="alert alert-warning py-2">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                Only {{ $product->available_qty }} items left in stock!
                            </div>
                        @endif

                        <!-- Wishlist & Share -->
                        <div class="product-secondary-actions d-grid gap-2">
                            <button class="btn btn-outline-secondary" onclick="addToWishlist({{ $product->id }})">
                                <i class="far fa-heart me-1"></i> 
                                Add Wishlist
                            </button>
                            <button class="btn btn-outline-secondary" onclick="shareProduct()">
                                <i class="fas fa-share-alt me-1"></i> 
                                Share
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Tabs -->
    <section class="py-5 bg-light product-details-tabs-section">
        <div class="container">
            <ul class="nav nav-tabs mb-4" id="productTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="description-tab" data-bs-toggle="tab" data-bs-target="#description"
                        type="button">Description</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="shipping-tab" data-bs-toggle="tab" data-bs-target="#shipping"
                        type="button">Shipping & Delivery</button>
                </li>
            </ul>
            <div class="tab-content">
                <div class="tab-pane fade show active" id="description">
                    <h5>Product Description</h5>
                    {!! $product->description !!}
                </div>
                <div class="tab-pane fade" id="shipping">
                    <h5>Shipping & Delivery</h5>
                    {!! $global_shipping_delivery->details ?? '' !!}
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center mb-4">You May Also Like</h2>
            <div class="row g-3">
                @include('partials.render._products', ['products' => $products])
            </div>
        </div>
    </section>

@endsection

@section('css')
    <style>
        .product-details-breadcrumb-wrap {
            border-bottom: 1px solid rgba(15, 23, 42, 0.08);
        }

        .product-details-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 4px;
            font-size: 0.82rem;
            line-height: 1.35;
        }

        .product-details-breadcrumb-link {
            color: #6b7280;
            text-decoration: none;
        }

        .product-details-breadcrumb-link:hover {
            color: #111827;
        }

        .product-details-breadcrumb-separator {
            color: #9ca3af;
            flex: 0 0 auto;
        }

        .product-details-breadcrumb-current {
            color: #111827;
            min-width: 0;
            overflow-wrap: anywhere;
        }

        .product-meta-chip {
            display: inline-flex;
            align-items: center;
            padding: 0.35rem 0.8rem;
            margin-bottom: 0.9rem;
            border: 1px solid rgba(17, 24, 39, 0.08);
            border-radius: 999px;
            background: #f8fafc;
            color: #6b7280;
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .product-details-title {
            margin: 0 0 0.65rem;
            color: #111827;
            font-size: clamp(1.7rem, 2.6vw, 2.35rem);
            font-weight: 600;
            line-height: 1.15;
            letter-spacing: -0.03em;
            text-wrap: balance;
            font-size: 25px;
        }

        .product-details-sku {
            display: inline-block;
            margin-bottom: 1rem;
            color: #6b7280;
            font-size: 0.85rem;
            font-weight: 500;
            letter-spacing: 0.03em;
        }

        .product-short-description {
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 4;
            line-clamp: 4;
            overflow: hidden;
        }

        .hidden {
            display: none !important;
        }

        .product-main-image-frame {
            background: #f8fafc;
        }

        .product-main-image {
            aspect-ratio: 1 / 1;
            object-fit: cover;
        }

        .product-thumbnail-strip {
            overflow-x: auto;
            padding-bottom: 0.25rem;
            scrollbar-width: thin;
        }

        .thumbnail {
            width: 100%;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .thumbnail:hover {
            transform: scale(1.05);
        }

        .thumbnail img {
            width: 100%;
            aspect-ratio: 1 / 1;
            object-fit: cover;
        }

        .thumbnail.active {
            border-color: #000;
        }

        .product-variation-section {
            border-top: 1px solid rgba(15, 23, 42, 0.08);
            padding-top: 1.25rem;
        }

        .product-variation-label {
            color: #111827;
            font-size: 0.92rem;
            font-weight: 600;
        }

        .variation-option {
            min-width: 72px;
            transition: all 0.2s ease;
        }

        .variation-option:hover {
            border-color: #000;
        }

        .variation-option.selected {
            background-color: #000;
            color: white;
            border-color: #000;
        }

        .variation-option.disabled {
            opacity: 0.5;
            cursor: not-allowed !important;
            pointer-events: none;
        }

        .product-variation-summary {
            margin-top: 1rem;
            padding: 1rem;
            border: 1px solid rgba(15, 23, 42, 0.08);
            border-radius: 0.875rem;
            background: #f8fafc;
        }

        .product-variation-summary-title {
            color: #111827;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .product-variation-summary-meta {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            margin-top: 0.4rem;
            color: #4b5563;
            font-size: 0.92rem;
        }

        .product-variation-summary-price {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
            margin-top: 0.6rem;
        }

        .product-variation-summary-stock {
            margin-top: 0.6rem;
            color: #374151;
            font-size: 0.92rem;
            font-weight: 500;
        }

        .quantity-btn:hover {
            background-color: #f3f4f6;
        }

        .product-details-tabs-section .tab-content {
            display: block;
        }

        .product-details-tabs-section .nav-tabs {
            flex-wrap: nowrap;
            gap: 0.75rem;
            overflow-x: auto;
            overflow-y: hidden;
            scrollbar-width: none;
        }

        .product-details-tabs-section .nav-tabs::-webkit-scrollbar {
            display: none;
        }

        .product-details-tabs-section .nav-link {
            white-space: nowrap;
            border-radius: 999px;
        }

        .product-details-tabs-section .tab-pane:not(.active) {
            display: none;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @media (max-width: 767.98px) {
            .product-gallery-row {
                gap: 0.9rem;
            }

            .product-thumbnail-strip {
                margin: 0 -0.75rem;
                padding: 0 0.75rem 0.25rem;
            }

            .thumbnail {
                width: 72px;
            }

            .product-details-panel {
                padding: 1.25rem 1rem;
                border: 1px solid rgba(15, 23, 42, 0.08);
                border-radius: 1rem;
                background: #fff;
                box-shadow: 0 12px 30px rgba(15, 23, 42, 0.05);
            }

            .product-details-title {
                max-width: none;
                font-size: 1.65rem;
                line-height: 1.2;
            }

            .product-price-block {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 0.5rem;
            }

            .product-quantity-group {
                width: 100%;
            }

            .product-quantity-group .btn,
            .product-quantity-group .input-group-text {
                min-height: 48px;
                justify-content: center;
            }

            .product-action-buttons {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .product-action-buttons .btn,
            .product-secondary-actions .btn {
                width: 100%;
                min-height: 48px;
            }

            .product-secondary-actions {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .product-details-tabs-section {
                padding-top: 2.5rem;
                padding-bottom: 2.5rem;
            }
        }

        @media (min-width: 768px) {
            .product-thumbnail-strip {
                overflow: visible;
            }

            .product-action-buttons,
            .product-secondary-actions {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .product-quantity-group {
                width: auto;
            }
        }

        /* Description Styles for Mobile & Desktop */
        #description {
            padding: 1rem 0;
        }

        #description h5 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: #111827;
        }

        /* Description Content Styling */
        #description p {
            margin-bottom: 1rem;
            line-height: 1.6;
            color: #374151;
            font-size: 0.95rem;
        }

        #description img {
            max-width: 100%;
            height: auto;
            display: block;
            margin: 1.5rem 0;
            border-radius: 0.5rem;
        }

        #description ul,
        #description ol {
            margin-left: 1.5rem;
            margin-bottom: 1rem;
            line-height: 1.8;
        }

        #description li {
            margin-bottom: 0.5rem;
            color: #374151;
        }

        #description table {
            width: 100%;
            border-collapse: collapse;
            margin: 1.5rem 0;
            border: 1px solid rgba(15, 23, 42, 0.08);
        }

        #description table th,
        #description table td {
            padding: 0.75rem;
            text-align: left;
            border: 1px solid rgba(15, 23, 42, 0.08);
        }

        #description table th {
            background-color: #f8fafc;
            font-weight: 600;
            color: #111827;
        }

        #description table td {
            color: #374151;
        }

        #description blockquote {
            border-left: 4px solid #3b82f6;
            padding-left: 1rem;
            margin: 1.5rem 0;
            color: #6b7280;
            font-style: italic;
        }

        #description h1,
        #description h2,
        #description h3,
        #description h4,
        #description h5,
        #description h6 {
            margin-top: 1.5rem;
            margin-bottom: 0.75rem;
            font-weight: 600;
            color: #111827;
        }

        #description h1 {
            font-size: 1.75rem;
        }

        #description h2 {
            font-size: 1.5rem;
        }

        #description h3 {
            font-size: 1.25rem;
        }

        #description h4 {
            font-size: 1.1rem;
        }

        #description hr {
            margin: 1.5rem 0;
            border: none;
            border-top: 1px solid rgba(15, 23, 42, 0.08);
        }

        #description strong,
        #description b {
            font-weight: 600;
            color: #111827;
        }

        #description em,
        #description i {
            font-style: italic;
        }

        @media (max-width: 576px) {
            #description {
                padding: 0.75rem 0;
            }

            #description h5 {
                font-size: 1.1rem;
            }

            #description p {
                font-size: 0.9rem;
                margin-bottom: 0.9rem;
            }

            #description ul,
            #description ol {
                margin-left: 1.25rem;
                margin-bottom: 0.9rem;
            }

            #description table {
                font-size: 0.85rem;
                margin: 1rem 0;
            }

            #description table th,
            #description table td {
                padding: 0.5rem;
            }

            #description img {
                margin: 1rem 0;
                border-radius: 0.375rem;
            }

            #description h1 {
                font-size: 1.5rem;
            }

            #description h2 {
                font-size: 1.25rem;
            }

            #description h3 {
                font-size: 1.1rem;
            }

            #description h4 {
                font-size: 1rem;
            }
        }

        @media (min-width: 768px) {
            #description {
                padding: 1.5rem 0;
            }

            #description img {
                max-width: 80%;
            }
        }
    </style>
@endsection

@section('js')
    <script>
        window.productVariations = @json($variationMap);
        window.valueToVariations = @json($valueToVariations);
        window.baseProductData = @json($baseProductData);
        window.facebookPixelProduct = @json($facebookPixelProduct);

        document.addEventListener('DOMContentLoaded', function() {
            trackFacebookEvent('ViewContent', window.facebookPixelProduct || {});

            // Wishlist toggle
            const wishlistButton = document.querySelector('.fa-heart');
            if (wishlistButton) {
                wishlistButton.addEventListener('click', function() {
                    if (this.classList.contains('far')) {
                        this.classList.remove('far');
                        this.classList.add('fas', 'text-red-500');
                    } else {
                        this.classList.remove('fas', 'text-red-500');
                        this.classList.add('far');
                    }
                });
            }
        });
    </script>

    <script>
        let selectedAttributes = {};
        let currentQuantity = 1;
        const isCustomerLoggedIn = @json(Auth::guard('customer')->check());

        // Change main image when thumbnail is clicked
        function changeMainImage(imageSrc, element) {
            document.getElementById('main-image').src = imageSrc;
            document.querySelectorAll('.thumbnail').forEach(thumb => {
                thumb.classList.remove('active', 'border-2', 'border-black');
            });
            element.classList.add('active', 'border-2', 'border-black');
        }

        // Select variation option with variation IDs data
        function selectVariationOption(element, attribute, value, variationIds) {
            // Toggle selection
            const allOptions = document.querySelectorAll(`[data-attribute="${attribute}"]`);
            allOptions.forEach(opt => {
                opt.classList.remove('selected', 'bg-black', 'text-white', 'border-black');
                opt.classList.add('border-gray-300');
            });

            element.classList.add('selected', 'bg-black', 'text-white', 'border-black');
            element.classList.remove('border-gray-300');

            // Update selected attributes
            selectedAttributes[attribute] = {
                value: value,
                variationIds: variationIds
            };

            // Enable/disable other options based on compatibility
            disableUnavailableOptions(attribute, value, variationIds);

            // Find matching variation
            findMatchingVariation();
        }

        // Disable unavailable options
        function disableUnavailableOptions(selectedAttribute, selectedValue, selectedVariationIds) {
            // Reset all options first
            document.querySelectorAll('.variation-option').forEach(option => {
                option.classList.remove('disabled');
                option.style.opacity = '1';
                option.style.cursor = 'pointer';
            });

            // If no selection yet, keep all enabled
            if (Object.keys(selectedAttributes).length === 0) return;

            // Get variations that have the selected value
            const possibleVariations = selectedVariationIds;

            // For each other attribute, check which values exist in the possible variations
            document.querySelectorAll('.variation-option').forEach(option => {
                const attribute = option.dataset.attribute;
                const value = option.dataset.value;
                const valueVariationIds = JSON.parse(option.dataset.variationIds || '[]');

                // Skip if this is the selected attribute
                if (attribute === selectedAttribute) return;

                // Check if any of the possible variations have this attribute value
                const hasMatch = possibleVariations.some(vid =>
                    valueVariationIds.includes(vid)
                );

                if (!hasMatch) {
                    option.classList.add('disabled');
                    option.style.opacity = '0.5';
                    option.style.cursor = 'not-allowed';
                }
            });
        }

        // Find matching variation based on selected attributes
        function findMatchingVariation() {
            if (Object.keys(selectedAttributes).length === 0) {
                // No selection - show base product price
                showBaseProductPrice();
                document.getElementById('selected-variation-info').classList.add('hidden');
                updateCartButtons(null);
                return;
            }

            const attributeKeys = Object.keys(selectedAttributes);

            // Start with variations that have the first selected value
            const firstAttribute = attributeKeys[0];
            const firstKey = `${firstAttribute}::${selectedAttributes[firstAttribute].value}`;
            let possibleVariationIds = window.valueToVariations[firstKey] || [];

            // Filter down by other selected attributes
            for (let i = 1; i < attributeKeys.length; i++) {
                const attribute = attributeKeys[i];
                const key = `${attribute}::${selectedAttributes[attribute].value}`;
                const variationsWithThisValue = window.valueToVariations[key] || [];

                possibleVariationIds = possibleVariationIds.filter(id =>
                    variationsWithThisValue.includes(id)
                );
            }

            // Check if we found a variation
            if (possibleVariationIds.length > 0) {
                const variationId = possibleVariationIds[0];
                const variation = window.productVariations[variationId];
                updateSelectedVariation(variation);
            } else {
                // Partial selection - show base price
                showBaseProductPrice();
                document.getElementById('selected-variation-info').classList.add('hidden');
                updateCartButtons(null);
            }
        }

        // Show base product price (when no variation selected)
        function showBaseProductPrice() {
            const displayPrice = document.getElementById('display-price');
            const displayBasePrice = document.getElementById('display-base-price');
            const displayDiscount = document.getElementById('display-discount');

            // Ensure price is a number
            const price = typeof window.baseProductData.price === 'number' ? window.baseProductData.price : parseFloat(
                window.baseProductData.price) || 0;
            const basePrice = typeof window.baseProductData.base_price === 'number' ? window.baseProductData.base_price :
                parseFloat(window.baseProductData.base_price) || 0;

            console.log('Base Price Data:', window.baseProductData);
            console.log('Price:', price, 'Base Price:', basePrice);

            displayPrice.textContent = price.toFixed(2) + ' TK';

            if (basePrice > price) {
                displayBasePrice.textContent = basePrice.toFixed(2) + ' TK';
                displayBasePrice.style.display = 'inline';

                if (window.baseProductData.discount_type == 0) {
                    const discountValue = typeof window.baseProductData.discount_value === 'number' ? window.baseProductData
                        .discount_value : parseFloat(window.baseProductData.discount_value) || 0;
                    displayDiscount.textContent = discountValue + '% OFF';
                } else {
                    const discountAmount = typeof window.baseProductData.discount_amount === 'number' ? window
                        .baseProductData.discount_amount : parseFloat(window.baseProductData.discount_amount) || 0;
                    displayDiscount.textContent = 'Save ' + discountAmount.toFixed(2) + ' TK';
                }
                displayDiscount.style.display = 'inline-block';
            } else {
                displayBasePrice.style.display = 'none';
                displayDiscount.style.display = 'none';
            }
        }

        // Update UI with selected variation
        function updateSelectedVariation(variation) {
            // Ensure variation data exists
            if (!variation) return;

            // Debug: Log variation data
            console.log('Selected Variation:', variation);

            // Update hidden inputs
            document.getElementById('selected-variation-id').value = variation.id;
            document.getElementById('selected-variation-price-value').value = variation.price;
            document.getElementById('selected-variation-sku-value').value = variation.sku || '';

            // Update main price display
            const displayPrice = document.getElementById('display-price');
            const displayBasePrice = document.getElementById('display-base-price');
            const displayDiscount = document.getElementById('display-discount');

            // Ensure prices are numbers - use parseFloat for safety
            const price = typeof variation.price === 'number' ? variation.price : parseFloat(variation.price) || 0;
            const basePrice = typeof variation.base_price === 'number' ? variation.base_price : parseFloat(variation
                .base_price) || 0;

            console.log('Price:', price, 'Base Price:', basePrice);

            displayPrice.textContent = price.toFixed(2) + ' TK';

            if (basePrice > price) {
                displayBasePrice.textContent = basePrice.toFixed(2) + ' TK';
                displayBasePrice.style.display = 'inline';

                if (variation.discount_type == 0) {
                    const discountValue = typeof variation.discount_value === 'number' ? variation.discount_value :
                        parseFloat(variation.discount_value) || 0;
                    displayDiscount.textContent = discountValue + '% OFF';
                } else {
                    const discountAmount = typeof variation.discount_amount === 'number' ? variation.discount_amount :
                        parseFloat(variation.discount_amount) || 0;
                    displayDiscount.textContent = 'Save ' + discountAmount.toFixed(2) + ' TK';
                }
                displayDiscount.style.display = 'inline-block';
            } else {
                displayBasePrice.style.display = 'none';
                displayDiscount.style.display = 'none';
            }

            // Update selected attributes display
            const attributesText = Object.entries(selectedAttributes)
                .map(([attr, data]) => `${attr}: ${data.value}`)
                .join(', ');
            document.getElementById('selected-attributes').textContent = attributesText;

            // Update SKU
            if (variation.sku) {
                document.getElementById('selected-variation-sku').textContent = 'SKU: ' + variation.sku;
            } else {
                document.getElementById('selected-variation-sku').textContent = '';
            }

            // Update price and stock in variation info box
            const variationPrice = typeof variation.price === 'number' ? variation.price : parseFloat(variation.price) || 0;
            const variationBasePrice = typeof variation.base_price === 'number' ? variation.base_price : parseFloat(
                variation.base_price) || 0;

            document.getElementById('selected-variation-price').textContent = variationPrice.toFixed(2) + ' TK';

            if (variationBasePrice > variationPrice) {
                document.getElementById('selected-variation-base-price').textContent = variationBasePrice.toFixed(2) +
                    ' TK';
                if (variation.discount_type == 0) {
                    const discountValue = typeof variation.discount_value === 'number' ? variation.discount_value :
                        parseFloat(variation.discount_value) || 0;
                    document.getElementById('selected-variation-discount').textContent = discountValue + '% OFF';
                } else {
                    const discountAmount = typeof variation.discount_amount === 'number' ? variation.discount_amount :
                        parseFloat(variation.discount_amount) || 0;
                    document.getElementById('selected-variation-discount').textContent = 'Save ' + discountAmount.toFixed(
                        2) + ' TK';
                }
            } else {
                document.getElementById('selected-variation-base-price').textContent = '';
                document.getElementById('selected-variation-discount').textContent = '';
            }

            const stock = typeof variation.stock === 'number' ? variation.stock : parseInt(variation.stock) || 0;
            const stockStatus = stock > 0 ?
                `In Stock (${stock})` :
                'Out of Stock';
            document.getElementById('selected-variation-stock').textContent = stockStatus;

            // Show variation info
            document.getElementById('selected-variation-info').classList.remove('hidden');

            // Update buttons based on stock
            updateCartButtons(variation);

            // Show stock alert if low
            const alertQty = typeof variation.alert_qty === 'number' ? variation.alert_qty : parseInt(variation
                .alert_qty) || 0;

            if (stock > 0 && stock <= alertQty) {
                showStockAlert(stock);
            } else {
                // Remove existing alert if any
                const existingAlert = document.querySelector('.stock-alert');
                if (existingAlert) existingAlert.remove();
            }
        }

        // Update cart buttons
        function updateCartButtons(variation) {
            const addToCartBtn = document.getElementById('add-to-cart-btn');
            const buyNowBtn = document.getElementById('buy-now-btn');

            if (!variation) {
                // No valid variation selected
                addToCartBtn.disabled = true;
                addToCartBtn.innerHTML = '<i class="fas fa-shopping-bag"></i> Select Options';
                buyNowBtn.disabled = true;
                return;
            }

            const stock = typeof variation.stock === 'number' ? variation.stock : parseInt(variation.stock) || 0;

            if (stock <= 0) {
                addToCartBtn.disabled = true;
                addToCartBtn.innerHTML = '<i class="fas fa-shopping-bag"></i> Out of Stock';
                buyNowBtn.disabled = true;
            } else {
                addToCartBtn.disabled = false;
                addToCartBtn.innerHTML = '<i class="fas fa-shopping-bag"></i> Add to Cart';
                buyNowBtn.disabled = false;
            }
        }

        // Update quantity
        function updateQuantity(action) {
            const selectedVariationId = document.getElementById('selected-variation-id')?.value;
            const selectedVariation = selectedVariationId ? window.productVariations[selectedVariationId] : null;
            const stock = selectedVariation ? parseInt(selectedVariation.stock) || 0 : parseInt(@json($product->available_qty)) || 0;
            const maxQty = stock;

            if (action === 'increase' && currentQuantity < maxQty) {
                currentQuantity++;
            } else if (action === 'decrease' && currentQuantity > 1) {
                currentQuantity--;
            } else if (action === 'increase' && currentQuantity >= maxQty) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Stock limit reached',
                    text: `Maximum ${maxQty} items available`,
                    confirmButtonText: 'OK'
                });
                return;
            }

            document.getElementById('quantity-display').textContent = currentQuantity;
        }

        // Show stock alert
        function showStockAlert(qty) {
            // Remove existing alert if any
            const existingAlert = document.querySelector('.stock-alert');
            if (existingAlert) existingAlert.remove();

            const alertDiv = document.createElement('div');
            alertDiv.className = 'mb-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg stock-alert';
            alertDiv.innerHTML = `
                <p class="text-yellow-800 text-sm">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Only ${qty} items left in stock!
                </p>
            `;

            document.querySelector('#add-to-cart-btn').parentElement.parentElement.before(alertDiv);
        }

        // Add to cart function
        function addToCartFromDetails() {
            const variationId = document.getElementById('selected-variation-id').value;
            const quantity = currentQuantity;
            // Validate selection
            if (!variationId) {
                successMessage('Please select all required options', 'warning');
                return;
            }
            addToCart(variationId, quantity, document.getElementById('add-to-cart-btn'));
        }

        // Buy now function
        function buyNowFromDetails() {
            const variationId = document.getElementById('selected-variation-id').value;
            const quantity = currentQuantity;

            // Validate selection
            if (!variationId) {
                successMessage('Please select all required options', 'warning');
                return;
            }
            buyNow(variationId, quantity);
        }

        // Wishlist function
        async function addToWishlist(productId) {
            if (!isCustomerLoggedIn) {
                const loginModalElement = document.getElementById('loginModal');

                if (loginModalElement && window.bootstrap) {
                    const loginModal = bootstrap.Modal.getOrCreateInstance(loginModalElement);
                    loginModal.show();
                } else {
                    Swal.fire({
                        icon: 'info',
                        title: 'Login required',
                        text: 'Please login or register first to add products to your wishlist.'
                    });
                }

                return;
            }

            try {
                const response = await fetch("{{ route('frontend.wishlist.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        product_id: productId
                    })
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Unable to add product to wishlist.');
                }

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: result.message || 'Product added to wishlist successfully.',
                    showConfirmButton: false,
                    timer: 1800,
                    timerProgressBar: true
                });
            } catch (error) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Wishlist',
                    text: error.message || 'Something went wrong. Please try again.'
                });
            }
        }

        // Share function
        function shareProduct() {
            if (navigator.share) {
                navigator.share({
                    title: '{{ $product->name }}',
                    text: 'Check out this product!',
                    url: window.location.href,
                });
            } else {
                // Fallback for browsers that don't support Web Share API
                navigator.clipboard.writeText(window.location.href).then(() => {
                    alert('Share link copied to clipboard!');
                });
            }
        }

        // Initialize first variation selection if variations exist
        @if ($product->variations && count($product->variations) > 0)
            document.addEventListener('DOMContentLoaded', function() {
                // Debug: Check if data is loaded correctly
                console.log('Window data loaded:', {
                    productVariations: window.productVariations,
                    valueToVariations: window.valueToVariations,
                    baseProductData: window.baseProductData
                });

                // Auto-select first variation if only one exists
                if (Object.keys(window.productVariations).length === 1) {
                    const variationId = Object.keys(window.productVariations)[0];
                    const variation = window.productVariations[variationId];

                    // Auto-select all attributes
                    for (const [attribute, value] of Object.entries(variation.attributes)) {
                        const key = `${attribute}::${value}`;
                        const variationIds = window.valueToVariations[key] || [];

                        selectedAttributes[attribute] = {
                            value: value,
                            variationIds: variationIds
                        };

                        // Find and select the corresponding option button
                        const option = document.querySelector(
                            `[data-attribute="${attribute}"][data-value="${value}"]`);
                        if (option) {
                            option.classList.add('selected', 'bg-black', 'text-white', 'border-black');
                            option.classList.remove('border-gray-300');
                        }
                    }
                    updateSelectedVariation(variation);
                } else {
                    showBaseProductPrice();
                    updateCartButtons(null);
                }
            });
        @else
            document.addEventListener('DOMContentLoaded', function() {
                showBaseProductPrice();
            });
        @endif
    </script>
@endsection
