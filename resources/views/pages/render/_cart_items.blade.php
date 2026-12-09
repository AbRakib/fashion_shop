@forelse ($products as $productId => $product)
    <input type="hidden" name="product_ids[]" value="{{ $product['id'] }}">
    <div class="p-2 bg-white rounded mb-3 cart-item-wrapper" data-product-id="{{ $product['id'] }}">
        <div class="checkout-cart-item">
            <div class="text-end checkout-item-remove">
                <button type="button" class="checkout-item-remove-btn"
                    onclick="removeProduct({{ $product['id'] }})">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="checkout-cart-item-main">
                <img src="{{ asset($product['image']) }}" alt="Product Image" class="checkout-cart-item-image">
                <div class="checkout-cart-item-details">
                    <h6 class="mb-1 checkout-cart-item-title line-clamp-3">{{ $product['name'] }}</h6>
                    @if (! empty($product['variation_item']) && $product['variation_item'] !== 'Single Variant')
                        <p class="mb-0 small text-muted">
                            <b>({{ $product['variation_item'] }})</b>
                        </p>
                    @endif
                    <div class="mt-2">
                        <div class="input-group checkout-quantity-group">
                            <button type="button" class="btn btn-light border-0"
                                style="background:#f5f5f5;"
                                onclick="updateCartQuantity({{ $product['id'] }}, 'decrease')">
                                <i class="fa-solid fa-minus" style="font-size:0.75rem;"></i>
                            </button>
                            <input type="text" class="form-control text-center quantity-input border-0 bg-transparent"
                                value="{{ $product['quantity'] }}" readonly data-product-id="{{ $product['id'] }}"
                                style="padding:0;">
                            <button type="button" class="btn btn-light border-0"
                                style="background:#f5f5f5;"
                                onclick="updateCartQuantity({{ $product['id'] }}, 'increase')">
                                <i class="fa-solid fa-plus" style="font-size:0.75rem;"></i>
                            </button>
                        </div>
                    </div>
                    <input type="hidden" name="quantities[]" value="{{ $product['quantity'] }}">
                </div>
            </div>

            <div class="checkout-cart-item-pricing">
                <p class="mb-1 fw-semibold">{{ number_format($product['price'] * $product['quantity'], 2) }} TK</p>
                <p class="mb-0 small text-muted">{{ number_format($product['price'], 2) }} TK each</p>
            </div>
        </div>
    </div>
@empty
    <p class="text-center text-muted">No cart items found.</p>
@endforelse

<!-- Order Totals -->
<div class="checkout-summary-totals border-top pt-3 mt-3">
    <div class="d-flex justify-content-between mb-2">
        <span class="text-muted checkout-summary-label">Subtotal</span>
        <span id="subtotal_field" class="fw-medium">0.00 TK</span>
    </div>
    <div class="d-flex justify-content-between mb-2">
        <span class="text-muted checkout-summary-label">Shipping</span>
        <span id="shipping_field" class="fw-medium">0.00 TK</span>
    </div>
    <div class="d-flex justify-content-between fw-bold fs-5 border-top pt-3 mt-2">
        <span>Total</span>
        <span id="total_field" class="text-dark">0.00 TK</span>
    </div>
</div>
