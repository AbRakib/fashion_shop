@extends('welcome')
@section('content')
    @php
        $loggedInCustomer = Auth::guard('customer')->user();
    @endphp
    <!-- Breadcrumb -->
    <section class="py-2 bg-light">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('frontend.home') }}"
                            class="text-secondary text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item"><a href="#" class="text-secondary text-decoration-none">Cart</a></li>
                    <li class="breadcrumb-item active text-dark" aria-current="page">Checkout</li>
                </ol>
            </nav>
        </div>
    </section>

    <form id="checkout-form" class="needs-validation" method="POST" action="{{ route('frontend.order.store') }}">
            @csrf
            <section class="py-4">
                <div class="container">
                    <div class="row g-4">
                        <div class="col-lg-8 order-2 order-lg-1">
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <h2 class="h4 fw-bold mb-0">Shipping Information</h2>
                                @if ($loggedInCustomer)
                                    <span class="badge text-bg-light border text-success border-success">Logged in as {{ $loggedInCustomer->name }}</span>
                                @endif
                            </div>

                            <div class="card mb-4">
                                <div class="card-body">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label for="full-name" class="form-label">Full Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" id="full-name" name="name" class="form-control"
                                                value="{{ old('name', $loggedInCustomer?->name) }}"
                                                placeholder="John Cutter" required>
                                            <div class="text-danger small mt-1" id="full-name-error"></div>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="phone" class="form-label">Phone Number <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" id="phone" name="phone" class="form-control"
                                                value="{{ old('phone', $loggedInCustomer?->phone) }}"
                                                placeholder="+1 (555) 123-4567" required>
                                            <div class="text-danger small mt-1" id="phone-error"></div>
                                        </div>
                                    </div>

                                    <div class="mb-3 mt-3">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input type="email" id="email" name="email" class="form-control"
                                            value="{{ old('email', $loggedInCustomer?->email) }}"
                                            placeholder="john@example.com">
                                        <div class="text-danger small mt-1" id="email-error"></div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="address" class="form-label">Address <span
                                                class="text-danger">*</span></label>
                                        <input type="text" id="address" name="address" class="form-control"
                                            value="{{ old('address', $loggedInCustomer?->address) }}"
                                            placeholder="123 Main Street" required>
                                        <div class="text-danger small mt-1" id="address-error"></div>
                                    </div>

                                    <div class="mb-3">
                                        <label for="notes" class="form-label">Order Notes (optional)</label>
                                        <textarea id="notes" name="notes" class="form-control" placeholder="Any special instructions..." rows="3"></textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="card mb-4">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Delivery Charge</h5>
                                    <div class="row g-3">
                                        @forelse ($delivery_charges as $item)
                                            <input type="hidden" name="delivery_charge_id" value="{{ $item->id }}">
                                            <div class="col-md-4">
                                                <div class="form-check p-2 border rounded d-flex align-items-center gap-2">
                                                    <input class="delivery-charge-radio" type="radio"
                                                        id="delivery_charge_{{ $item->id }}" name="amount"
                                                        value="{{ $item->amount }}" data-amount="{{ $item->amount }}"
                                                        {{ $loop->first ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="delivery_charge_{{ $item->id }}">
                                                        <small>
                                                            {{ $item->name }} ({{ number_format($item->amount, 2) }} TK)
                                                        </small>
                                                    </label>
                                                </div>
                                            </div>
                                        @empty
                                            <p class="text-secondary">No delivery charges available</p>
                                        @endforelse
                                    </div>
                                </div>
                            </div>

                            <div class="card mb-4">
                                <div class="card-body">
                                    <h5 class="card-title mb-3">Payment Method</h5>
                                    <div class="row g-3">
                                        @foreach ($payment_methods as $method)
                                            <div class="col-md-4">
                                                <div class="form-check p-2 border rounded d-flex align-items-center gap-2">
                                                    <input class="" type="radio"
                                                        id="payment_method_id-{{ $method->id }}" name="payment_method_id"
                                                        value="{{ $method->id }}" checked>
                                                    <label class="form-check-label"
                                                        for="payment_method_id-{{ $method->id }}">
                                                        <small>{{ $method->name }}</small>
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between pt-3">
                                <a href="{{ route('frontend.shop') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i> 
                                    Return to Shop
                                </a>
                                <button type="submit" id="submit-btn" class="btn btn-dark">
                                    Complete Order
                                </button>
                            </div>
                        </div>

                        <div class="col-lg-4 order-1 order-lg-2">
                            <div class="card sticky-top" style="top: 2rem;">
                                <div class="card-body">
                                    <h2 class="h4 fw-bold mb-4">Order Summary</h2>
                                    <div class="mb-3" id="ajax-data-load"></div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </section>
        </form>
@endsection

@section('css')
    <style>
        #ajax-data-load {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .cart-item-wrapper:hover .checkout-item-remove-btn {
            opacity: 1;
        }

        .cart-item-wrapper {
            position: relative;
            border: 1px dashed #d9dde3;
            border-radius: 1rem !important;
        }

        .checkout-cart-item {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 2px;
        }

        .checkout-cart-item-main {
            min-width: 0;
            flex: 1 1 auto;
            display: flex;
            align-items: flex-start;
            gap: 3px;
        }

        .checkout-cart-item-image {
            width: 48px;
            height: 48px;
            border: 1px solid #e9ecef;
            border-radius: 0.75rem;
            object-fit: cover;
            flex-shrink: 0;
        }

        .checkout-cart-item-details {
            min-width: 0;
        }

        .checkout-cart-item-title {
            font-size: 14px;
            font-weight: 500;
            line-height: 1.1;
            overflow-wrap: anywhere;
        }

        .checkout-quantity-group {
            width: 108px;
            min-width: 108px;
            max-width: 108px;
            height: 34px;
            border: 1px solid #e9ecef;
            border-radius: 0.75rem;
            overflow: hidden;
        }

        .checkout-quantity-group .btn,
        .checkout-quantity-group .form-control {
            height: 34px;
            box-shadow: none;
        }

        .checkout-quantity-group .btn {
            width: 32px;
            min-width: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .checkout-quantity-group .form-control {
            min-width: 42px;
            line-height: 34px;
            font-size: 0.95rem;
        }

        .checkout-cart-item-pricing {
            flex: 0 0 110px;
            min-width: 110px;
            text-align: right;
            line-height: 1.35;
        }

        .checkout-summary-totals {
            padding-top: 1.25rem !important;
        }

        .checkout-summary-label {
            font-size: 0.95rem;
        }

        .checkout-item-remove {
            position: absolute;
            top: 0.7rem;
            right: 0.7rem;
        }

        .checkout-item-remove button {
            width: 26px;
            height: 26px;
            border: 1px solid #ff8484;
            color: red;
            background-color: #fff;
        }

        .checkout-item-remove-btn {
            border: none;
            background-color: transparent;
            border-radius: 50%;
            opacity: 0;
        }

        /* Improved Delivery Charge & Payment Method Styles */
        .payment-option-card {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            transition: all 0.3s ease;
            cursor: pointer;
            background: white;
            position: relative;
            overflow: hidden;
        }

        .payment-option-card:hover {
            border-color: #6c757d;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }

        .payment-option-card.selected {
            border-color: #198754;
            background-color: rgba(25, 135, 84, 0.02);
        }

        .delivery-option-card {
            border: 2px solid #e9ecef;
            border-radius: 12px;
            transition: all 0.3s ease;
            cursor: pointer;
            background: white;
            position: relative;
            overflow: hidden;
        }

        .delivery-option-card:hover {
            border-color: #0d6efd;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.1);
        }

        .delivery-option-card.selected {
            border-color: #0d6efd;
            background-color: rgba(13, 110, 253, 0.02);
        }

        .option-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            flex-shrink: 0;
        }

        .delivery-icon {
            background-color: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
        }

        .payment-icon {
            background-color: rgba(25, 135, 84, 0.1);
            color: #198754;
        }

        .option-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            font-size: 0.75rem;
            padding: 2px 8px;
            border-radius: 20px;
        }

        .delivery-badge {
            background-color: #0d6efd;
            color: white;
        }

        .payment-badge {
            background-color: #198754;
            color: white;
        }

        .form-check-input {
            margin-top: 0.5rem;
            margin-right: 0.5rem;
        }

        .option-description {
            font-size: 0.85rem;
            color: #6c757d;
            margin-top: 4px;
        }

        .option-price {
            font-weight: 600;
            color: #198754;
            font-size: 1.1rem;
        }

        /* Radio button customization */
        .form-check-input:checked {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .form-check-input:checked+.form-check-label {
            font-weight: 600;
        }

        @media (max-width: 575.98px) {
            .col-lg-4.order-1.order-lg-2 .card {
                border-radius: 1rem;
                overflow: hidden;
            }

            .col-lg-4.order-1.order-lg-2 .card-body {
                padding: 1rem;
            }

            .col-lg-4.order-1.order-lg-2 .h4 {
                font-size: 1.5rem;
                margin-bottom: 1rem !important;
            }

            .cart-item-wrapper {
                border-radius: 1.1rem !important;
                padding: 1rem !important;
            }

            .checkout-cart-item {
                flex-direction: column;
                gap: 0.85rem;
                padding-right: 0;
            }

            .checkout-cart-item-main {
                width: 100%;
                gap: 0.75rem;
                padding-right: 1.75rem;
            }

            .checkout-cart-item-image {
                width: 52px;
                height: 52px;
            }

            .checkout-cart-item-details {
                flex: 1 1 auto;
                min-width: 0;
            }

            .checkout-cart-item-title {
                font-size: 0.85rem;
                line-height: 1.3;
                margin-bottom: 0.35rem !important;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .checkout-quantity-group {
                width: 92px;
                min-width: 92px;
                max-width: 92px;
                height: 30px;
                border-radius: 0.65rem;
            }

            .checkout-quantity-group .btn,
            .checkout-quantity-group .form-control {
                height: 30px;
            }

            .checkout-quantity-group .btn {
                width: 28px;
                min-width: 28px;
            }

            .checkout-quantity-group .form-control {
                min-width: 36px;
                line-height: 30px;
                font-size: 0.88rem;
            }

            .checkout-cart-item-pricing {
                width: 100%;
                min-width: 0;
                display: flex;
                align-items: baseline;
                justify-content: space-between;
                gap: 0.75rem;
                text-align: left;
            }

            .checkout-cart-item-pricing p:first-child {
                font-size: 1.1rem;
                margin-bottom: 0 !important;
            }

            .checkout-cart-item-pricing p:last-child {
                font-size: 0.82rem;
                text-align: right;
            }

            .checkout-item-remove {
                top: 0.45rem;
                right: 0.45rem;
            }

            .checkout-item-remove-btn {
                opacity: 1;
            }

            .checkout-summary-totals {
                margin-top: 0.25rem !important;
                padding-top: 1rem !important;
            }

            .checkout-summary-label {
                font-size: 0.92rem;
            }

            #subtotal_field,
            #shipping_field {
                font-size: 0.95rem;
            }

            #total_field {
                font-size: 1.2rem;
            }
        }
    </style>
@endsection

@section('js')
    <script>
        let hasTrackedInitiateCheckout = false;

        function trackCheckoutInitiated(response) {
            if (hasTrackedInitiateCheckout || !response?.facebook_event) {
                return;
            }

            trackFacebookEvent('InitiateCheckout', response.facebook_event);
            hasTrackedInitiateCheckout = true;
        }

        function openCheckoutAuthModal(tab) {
            changeTab(tab);

            const loginModalElement = document.getElementById('loginModal');
            if (loginModalElement && window.bootstrap) {
                const loginModal = bootstrap.Modal.getOrCreateInstance(loginModalElement);
                loginModal.show();
            }
        }

        $(document).ready(function() {
            getData();
            $(document).on('click', 'input[name="amount"]', function() {
                calculateTotals();
            });
            $(document).on('cartUpdated', function() {
                calculateTotals();
            });
        });

        function getData() {
            let url = "{{ route('frontend.cart.index') }}";
            $.ajax({
                type: "GET",
                url: url,
                dataType: "json",
                success: function(response) {
                    if (response.status == 200) {
                        $('#ajax-data-load').html(response.view);
                        calculateTotals();
                        trackCheckoutInitiated(response);
                    } else {
                        toastr.error(response.message);
                    }
                }
            });
        }

        function calculateTotals() {
            let subtotal = 0;

            // Find all cart items and sum their prices
            $('.cart-item-wrapper').each(function() {
                // Try multiple selectors to find the price
                let priceText = $(this).find('.mb-1.fw-semibold').text() ||
                    $(this).find('p.font-semibold').text() ||
                    $(this).find('.fw-semibold').text();

                // Remove currency symbol and parse
                const price = parseFloat(priceText.replace(/[^0-9.-]+/g, "")) || 0;
                subtotal += price;
            });

            // Get selected shipping cost
            let shipping = parseFloat($('input[name="amount"]:checked').val()) || 0;
            let total = subtotal + shipping;

            // Update display
            $('#subtotal_field').text(formatCurrency(subtotal));
            $('#shipping_field').text(formatCurrency(shipping));
            $('#total_field').text(formatCurrency(total));

            // Remove old hidden inputs
            $('input[name="subtotal"]').remove();
            $('input[name="shipping"]').remove();
            $('input[name="total"]').remove();

            // Add new hidden inputs for form submission
            $('#checkout-form').append(`
            <input type="hidden" name="subtotal" value="${subtotal.toFixed(2)}">
            <input type="hidden" name="shipping" value="${shipping.toFixed(2)}">
            <input type="hidden" name="total" value="${total.toFixed(2)}">
        `);
        }

        function formatCurrency(amount) {
            return amount.toFixed(2) + ' TK';
        }

        function removeProduct(productId) {
            let url = "{{ route('frontend.cart.remove', ':id') }}".replace(':id', productId);
            $.ajax({
                type: "POST",
                url: url,
                data: {
                    _token: "{{ csrf_token() }}",
                    _method: "DELETE"
                },
                dataType: "json",
                success: function(response) {
                    if (response.status == 200) {
                        getData();
                        successMessage(response.message, 'success');
                    } else {
                        successMessage(response.message, 'error');
                    }
                }
            });
        }

        $('#checkout-form').submit(function(e) {
            e.preventDefault();
            let url = "{{ route('frontend.order.store') }}";
            $.ajax({
                type: "POST",
                url: url,
                data: $(this).serialize(),
                dataType: "json",
                success: function(response) {
                    if (response.status == 200) {
                        getData();
                        trackFacebookEvent('Purchase', response.facebook_event || {});
                        successMessage(response.message, 'success');
                        setTimeout(function() {
                            window.location.href = response.redirectUri;
                        }, 300);
                    } else {
                        successMessage(response.message, 'error');
                    }
                },
                error: function(xhr) {
                    const message = xhr.responseJSON?.message || 'Something went wrong. Please try again.';
                    successMessage(message, 'error');
                }
            });
        });
    </script>
@endsection
