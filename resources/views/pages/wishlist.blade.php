@extends('welcome')

@section('content')
    <section class="py-3 bg-light">
        <div class="container">
            <nav class="d-flex text-muted small">
                <a href="{{ route('frontend.home') }}" class="text-muted text-decoration-none">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('frontend.customer.account') }}" class="text-muted text-decoration-none">My Account</a>
                <span class="mx-2">/</span>
                <span class="text-dark">Wishlist</span>
            </nav>
        </div>
    </section>

    <section class="py-4">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
            <div>
                <h1 class="h3 fw-bold mb-1">My Wishlist</h1>
                <p class="text-muted mb-0">Saved products you want to keep for later.</p>
            </div>
            <div class="text-md-end">
                <div class="fw-semibold" id="wishlist-count">{{ $wishlistCount }}
                    {{ \Illuminate\Support\Str::plural('item', $wishlistCount) }}</div>
                <div class="text-muted small" id="wishlist-total">Total value:
                    Tk{{ number_format($wishlistTotalValue, 0) }}</div>
            </div>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            @if ($wishlistProducts->isEmpty())
                <div class="rounded-4 border bg-light p-5 text-center" id="wishlist-empty-state">
                    <h2 class="h5 fw-bold mb-2">Your wishlist is empty</h2>
                    <p class="text-muted mb-4">Browse products and save your favorites to see them here.</p>
                    <a href="{{ route('frontend.shop') }}" class="btn btn-dark px-4">Continue Shopping</a>
                </div>
            @else
                <div class="row g-3" id="wishlist-grid">
                    @foreach ($wishlistItems as $wishlistItem)
                        @php
                            $product = $wishlistItem->product;

                            if (!$product) {
                                continue;
                            }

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

                        <div class="col-6 col-md-4 col-lg-3 col-xl-2 wishlist-item-card"
                            data-wishlist-id="{{ $wishlistItem->id }}"
                            data-price="{{ $sellPrice }}">
                            <div class="product-showcase-card h-100 position-relative">
                                <button type="button"
                                    class="wishlist-remove-btn"
                                    onclick="removeWishlistItem({{ $wishlistItem->id }}, this)"
                                    aria-label="Remove from wishlist">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>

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
                </div>
            @endif
        </div>
    </section>

    @if ($recommendedProducts->isNotEmpty())
        <section class="py-5 bg-light">
            <div class="container">
                <div class="text-center mb-4">
                    <h2 class="h4 fw-bold mb-2">You Might Also Like</h2>
                    <p class="text-muted mb-0">A few more picks based on your shopping journey.</p>
                </div>

                <div class="row g-3">
                    @include('partials.render._products', ['products' => $recommendedProducts])
                </div>
            </div>
        </section>
    @endif
@endsection

@section('css')
    <style>
        .wishlist-remove-btn {
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            z-index: 3;
            width: 34px;
            height: 34px;
            border: 0;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.96);
            color: #111827;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12);
            transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease;
        }

        .wishlist-remove-btn:hover {
            background: #111827;
            color: #fff;
            transform: scale(1.05);
        }
    </style>
@endsection

@section('js')
    <script>
        function updateWishlistSummary() {
            const cards = document.querySelectorAll('.wishlist-item-card');
            const count = cards.length;
            const total = Array.from(cards).reduce((sum, card) => {
                return sum + (parseFloat(card.dataset.price || '0') || 0);
            }, 0);

            const countLabel = document.getElementById('wishlist-count');
            const totalLabel = document.getElementById('wishlist-total');

            if (countLabel) {
                countLabel.textContent = `${count} ${count === 1 ? 'item' : 'items'}`;
            }

            if (totalLabel) {
                totalLabel.textContent = `Total value: Tk${Math.round(total).toLocaleString()}`;
            }
        }

        function showWishlistEmptyState() {
            const grid = document.getElementById('wishlist-grid');
            const container = grid?.parentElement;

            if (!grid || !container || document.getElementById('wishlist-empty-state')) {
                return;
            }

            const emptyState = document.createElement('div');
            emptyState.id = 'wishlist-empty-state';
            emptyState.className = 'rounded-4 border bg-light p-5 text-center';
            emptyState.innerHTML = `
                <h2 class="h5 fw-bold mb-2">Your wishlist is empty</h2>
                <p class="text-muted mb-4">Browse products and save your favorites to see them here.</p>
                <a href="{{ route('frontend.shop') }}" class="btn btn-dark px-4">Continue Shopping</a>
            `;

            grid.remove();
            container.appendChild(emptyState);
        }

        async function removeWishlistItem(wishlistId, button) {
            const card = button.closest('.wishlist-item-card');

            const confirmation = await Swal.fire({
                icon: 'warning',
                title: 'Remove item?',
                text: 'This product will be removed from your wishlist.',
                showCancelButton: true,
                confirmButtonText: 'Remove',
                cancelButtonText: 'Cancel'
            });

            if (!confirmation.isConfirmed) {
                return;
            }

            button.disabled = true;

            try {
                const response = await fetch("{{ route('frontend.wishlist.remove') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': "{{ csrf_token() }}",
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        wishlist_id: wishlistId
                    })
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Unable to remove wishlist item.');
                }

                card?.remove();
                updateWishlistSummary();

                if (!document.querySelector('.wishlist-item-card')) {
                    showWishlistEmptyState();
                }

                Swal.fire({
                    icon: 'success',
                    title: 'Removed',
                    text: result.message || 'Product removed from wishlist successfully.',
                    timer: 1600,
                    showConfirmButton: false
                });
            } catch (error) {
                button.disabled = false;
                Swal.fire({
                    icon: 'error',
                    title: 'Wishlist',
                    text: error.message || 'Something went wrong. Please try again.'
                });
            }
        }
    </script>
@endsection
