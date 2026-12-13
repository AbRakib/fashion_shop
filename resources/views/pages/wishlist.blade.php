@extends('welcome')

@section('content')
    <div class="wishlist-page container">
        <nav class="wishlist-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('frontend.home') }}">Home</a><span>/</span>
            <a href="{{ route('frontend.customer.account') }}">My Account</a><span>/</span>
            <span aria-current="page">Wishlist</span>
        </nav>

        <section class="wishlist-products" aria-label="Saved products">
            @if ($wishlistProducts->isEmpty())
                @include('partials.wishlist-empty')
            @else
                <div class="wishlist-grid" id="wishlist-grid">
                    @foreach ($wishlistItems as $wishlistItem)
                        @if ($wishlistItem->product)
                            <div class="wishlist-item-card" data-wishlist-id="{{ $wishlistItem->id }}" data-price="{{ (float) $wishlistItem->product->sell_price }}">
                                <button type="button" class="wishlist-remove-btn" onclick="removeWishlistItem({{ $wishlistItem->id }}, this)" aria-label="Remove {{ $wishlistItem->product->name }} from wishlist"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
                                @include('partials.product-card', ['product' => $wishlistItem->product])
                            </div>
                        @endif
                    @endforeach
                </div>
            @endif
        </section>
        <template id="wishlist-empty-template">@include('partials.wishlist-empty')</template>

        @if ($recommendedProducts->isNotEmpty())
            <section class="wishlist-recommendations">
                <div class="wishlist-section-heading"><div><p class="wishlist-eyebrow">DISCOVER MORE</p><h2>You Might Also Like</h2><p>More styles to fall in love with.</p></div><a href="{{ route('frontend.shop') }}">View all <span aria-hidden="true">→</span></a></div>
                <div class="wishlist-grid">
                    @foreach ($recommendedProducts as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection

@section('css')
<style>
    .wishlist-page{padding-top:24px;padding-bottom:64px}.wishlist-breadcrumb{display:flex;flex-wrap:wrap;gap:10px;align-items:center;color:#7b8493;font-size:12px;margin-bottom:32px}.wishlist-breadcrumb a{color:#7b8493;text-decoration:none}.wishlist-breadcrumb [aria-current]{color:#151922}.wishlist-heading,.wishlist-section-heading{display:flex;align-items:end;justify-content:space-between;gap:20px}.wishlist-heading{padding-bottom:24px;border-bottom:1px solid #e8e9ed}.wishlist-eyebrow{color:#f45100!important;font-size:11px!important;font-weight:800;letter-spacing:.14em;margin:0 0 8px!important}.wishlist-heading h1,.wishlist-section-heading h2{font-weight:800;letter-spacing:-.04em;color:#151922;margin:0 0 8px}.wishlist-heading h1{font-size:clamp(30px,4vw,42px)}.wishlist-heading p,.wishlist-section-heading p{color:#77808e;font-size:14px;margin:0}.wishlist-summary{display:flex;flex-direction:column;align-items:flex-end;gap:4px;white-space:nowrap}.wishlist-summary span{font-weight:700;font-size:14px}.wishlist-summary small{color:#77808e;font-size:12px}.wishlist-products{padding-top:24px}.wishlist-grid{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:16px}.wishlist-item-card{position:relative;min-width:0}.wishlist-remove-btn{position:absolute;top:10px;right:10px;z-index:2;width:34px;height:34px;border:0;border-radius:50%;background:#fff;color:#161b23;box-shadow:0 2px 10px #0002;transition:background .2s,color .2s}.wishlist-remove-btn:hover{background:#f45100;color:#fff}.wishlist-remove-btn:focus-visible{outline:3px solid #233e67;outline-offset:2px}.wishlist-empty{text-align:center;padding:64px 20px;background:#f7f8fa;border:1px solid #eceef1;border-radius:12px}.wishlist-empty-icon{display:grid;place-items:center;width:64px;height:64px;border-radius:50%;background:#fff0e9;color:#f45100;font-size:25px;margin:0 auto 18px}.wishlist-empty h2{font-size:22px;font-weight:800;margin:0 0 8px}.wishlist-empty p{color:#77808e;font-size:14px;margin:0 0 22px}.wishlist-empty a{display:inline-block;padding:11px 22px;border-radius:8px;background:#f45100;color:#fff;text-decoration:none;font-size:13px;font-weight:700}.wishlist-recommendations{padding-top:60px}.wishlist-section-heading{margin-bottom:20px}.wishlist-section-heading h2{font-size:28px}.wishlist-section-heading>a{color:#f45100;text-decoration:none;font-weight:700;font-size:13px;white-space:nowrap}.wishlist-section-heading>a span{font-size:18px;margin-left:5px}@media(min-width:768px) and (max-width:1199px){.wishlist-grid{grid-template-columns:repeat(4,minmax(0,1fr))}}@media(max-width:767px){.wishlist-page{padding-top:18px;padding-bottom:42px}.wishlist-breadcrumb{margin-bottom:24px}.wishlist-heading{align-items:flex-start}.wishlist-grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}.wishlist-recommendations{padding-top:42px}.wishlist-section-heading h2{font-size:23px}}@media(max-width:420px){.wishlist-heading{flex-direction:column}.wishlist-summary{align-items:flex-start}}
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
                totalLabel.textContent = `Total value: ৳${Math.round(total).toLocaleString()}`;
            }
        }

        function showWishlistEmptyState() {
            const grid = document.getElementById('wishlist-grid');
            const container = grid?.parentElement;

            if (!grid || !container || document.getElementById('wishlist-empty-state')) {
                return;
            }

            const emptyState = document.getElementById('wishlist-empty-template').content.cloneNode(true);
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
