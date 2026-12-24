@extends('welcome')

@section('title', 'Checkout')
@section('content')
    @php $loggedInCustomer = Auth::guard('customer')->user(); @endphp
    @include('partials.storefront-breadcrumb', ['items' => [['label' => 'Shop', 'url' => route('frontend.shop')], ['label' => 'Checkout']]])
    <div class="checkout-page">
        <div class="container checkout-container">

            <div class="checkout-heading"><div><h1>Checkout</h1><p>You're just a few details away from something lovely.</p></div><div class="checkout-progress" aria-label="Checkout sections"><span class="active"><b>1</b>Details</span><span><b>2</b>Delivery</span><span><b>3</b>Payment</span></div></div>
            <form id="checkout-form" class="needs-validation" method="POST" action="{{ route('frontend.order.store') }}">
                @csrf
                <div class="checkout-layout">
                    <div class="checkout-form-column">
                        <section class="checkout-panel">
                            <div class="checkout-section-heading"><span class="checkout-step">1</span><i class="fa-solid fa-user checkout-section-icon" aria-hidden="true"></i><div><h2>Shipping details</h2><p>Where should we send your order?</p></div></div>
                            @if ($loggedInCustomer)<div class="checkout-account">Signed in as <strong>{{ $loggedInCustomer->name }}</strong></div>@endif
                            <div class="checkout-fields">
                                <div><label for="full-name">Full name <span>*</span></label><input type="text" id="full-name" name="name" value="{{ old('name', $loggedInCustomer?->name) }}" placeholder="Your full name" required><div class="text-danger small mt-1" id="full-name-error"></div></div>
                                <div><label for="phone">Phone number <span>*</span></label><input type="tel" id="phone" name="phone" value="{{ old('phone', $loggedInCustomer?->phone) }}" placeholder="Your phone number" required><div class="text-danger small mt-1" id="phone-error"></div></div>
                                <div class="checkout-field-wide"><label for="email">Email address <small>Optional</small></label><input type="email" id="email" name="email" value="{{ old('email', $loggedInCustomer?->email) }}" placeholder="you@example.com"><div class="text-danger small mt-1" id="email-error"></div></div>
                                <div class="checkout-field-wide"><label for="address">Delivery address <span>*</span></label><input type="text" id="address" name="address" value="{{ old('address', $loggedInCustomer?->address) }}" placeholder="House, street, area" required><div class="text-danger small mt-1" id="address-error"></div></div>
                                <div class="checkout-field-wide"><label for="notes">Order notes <small>Optional</small></label><textarea id="notes" name="notes" rows="3" placeholder="Anything else we should know?">{{ old('notes') }}</textarea></div>
                            </div>
                        </section>
                        <section class="checkout-panel"><div class="checkout-section-heading"><span class="checkout-step">2</span><i class="fa-solid fa-truck checkout-section-icon" aria-hidden="true"></i><div><h2>Delivery</h2></div></div><div class="checkout-options checkout-delivery-options">
                            @forelse ($delivery_charges as $item)
                                <label class="checkout-option" for="delivery_charge_{{ $item->id }}"><input class="delivery-charge-radio" type="radio" id="delivery_charge_{{ $item->id }}" name="amount" value="{{ $item->amount }}" data-id="{{ $item->id }}" data-amount="{{ $item->amount }}" {{ $loop->first ? 'checked' : '' }}><i class="fa-solid fa-truck checkout-option-icon" aria-hidden="true"></i><span class="checkout-option-name">{{ $item->name }}</span><strong>{{ number_format($item->amount, 2) }} TK</strong></label>
                            @empty <p class="text-secondary mb-0">No delivery charges available.</p> @endforelse
                            <input type="hidden" name="delivery_charge_id" id="delivery-charge-id" value="{{ $delivery_charges->first()?->id }}">
                        </div></section>
                        <section class="checkout-panel"><div class="checkout-section-heading"><span class="checkout-step">3</span><i class="fa-solid fa-credit-card checkout-section-icon" aria-hidden="true"></i><div><h2>Payment</h2></div></div><div class="checkout-options checkout-delivery-options">
                            @foreach ($payment_methods as $method)
                                <label class="checkout-option" for="payment_method_id-{{ $method->id }}"><input type="radio" id="payment_method_id-{{ $method->id }}" name="payment_method_id" value="{{ $method->id }}" {{ $loop->first ? 'checked' : '' }}><i class="fa-regular fa-money-bill-1 checkout-option-icon" aria-hidden="true"></i><span class="checkout-option-name">{{ $method->name }}</span></label>
                            @endforeach
                        </div></section>
                        <div class="checkout-actions"><a href="{{ route('frontend.shop') }}"><i class="fas fa-arrow-left"></i> Continue shopping</a><button type="submit" id="submit-btn">Place order <i class="fas fa-arrow-right"></i></button></div>
                    </div>
                    <div class="checkout-sidebar"><aside class="checkout-summary"><div class="checkout-summary-heading"><span class="checkout-summary-icon"><i class="fa-solid fa-cart-shopping"></i></span><div><h2>Order summary</h2><p>Review your items and total.</p></div><span class="checkout-item-count">Loading…</span></div><div id="ajax-data-load" aria-live="polite" aria-busy="true">@include('partials.loading-skeleton', ['label' => 'Loading order summary'])</div><div class="checkout-summary-note"><i class="fa-solid fa-lock"></i><span>Your order details are handled securely.</span></div></aside>
                        @if ($terms && trim((string) $terms->description) !== '')
                            <section class="checkout-terms" aria-labelledby="checkout-terms-heading">
                                <h2 id="checkout-terms-heading">{{ $terms->title }}</h2>
                                <p>{{ $terms->description }}</p>
                            </section>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('css')
<style>
.checkout-page{background:#fffafa;color:#11182d;padding:16px 0 22px}.checkout-container{max-width:1440px}.checkout-breadcrumb{display:flex;gap:8px;align-items:center;font-size:11px;color:#8c96a7;margin-bottom:14px}.checkout-breadcrumb a{color:#687386;text-decoration:none}.checkout-breadcrumb strong{color:#11182d}.checkout-heading{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px}.checkout-heading h1{font-family:inherit;font-size:34px;font-weight:750;line-height:1.1;margin:0 0 3px;color:#222b41}.checkout-heading p{color:#667085;margin:0;font-size:13px}.checkout-progress{display:flex;width:260px;justify-content:space-between;margin-right:410px}.checkout-progress span{position:relative;display:flex;align-items:center;flex-direction:column;gap:4px;font-size:11px;color:#5d687d}.checkout-progress span:not(:last-child):after{content:'';position:absolute;top:12px;left:32px;width:68px;height:1px;background:#ccd2db}.checkout-progress .active:after{background:#ff5000}.checkout-progress b{display:grid;place-items:center;width:25px;height:25px;border:1px solid #cbd2dd;border-radius:50%;font-size:11px;background:#fff;font-weight:500}.checkout-progress .active{font-weight:700;color:#11182d}.checkout-progress .active b{background:#ff5000;color:#fff;border-color:#ff5000}.checkout-layout{display:grid;grid-template-columns:minmax(0,1fr) 385px;gap:22px;align-items:start}.checkout-form-column{display:grid;gap:10px}.checkout-panel,.checkout-summary{background:#fff;border:1px solid #ececf0;border-radius:11px;padding:20px;box-shadow:0 3px 10px #1b24330a}.checkout-section-heading{display:flex;gap:18px;align-items:center;margin-bottom:15px}.checkout-step{display:grid;place-items:center;width:27px;height:27px;border:1px solid #ff5000;border-radius:50%;font-size:13px;color:#ff5000;flex:none}.checkout-section-icon{font-size:21px;color:#ff5000;width:26px;text-align:center}.checkout-section-heading h2,.checkout-summary h2{font-family:inherit;font-size:16px;font-weight:750;margin:0 0 3px;letter-spacing:-.02em;color:#11182d}.checkout-section-heading p,.checkout-summary-heading p{font-size:11px;color:#667085;margin:0}.checkout-account{background:#fff3ec;padding:8px 12px;font-size:12px;color:#667085;margin-bottom:12px;border-radius:6px}.checkout-fields{display:grid;grid-template-columns:1fr 1fr;gap:9px 16px;padding:0 6px}.checkout-field-wide{grid-column:1/-1}.checkout-fields>div{position:relative}.checkout-fields label{position:relative;display:table;z-index:1;font-size:12px;font-weight:500;line-height:1;background:#fff;padding:0 5px;margin:0 0 -6px 12px;color:#273b60}.checkout-fields label span{color:#ff5000}.checkout-fields label small{font-weight:400;color:#8992a3;margin-left:5px}.checkout-fields input,.checkout-fields textarea{width:100%;border:1px solid #d6dbe4;border-radius:6px;background:#fff;padding:14px 12px 10px;font-size:12px;outline:none;transition:border-color .2s}.checkout-fields input:focus,.checkout-fields textarea:focus{border-color:#ff5000;box-shadow:0 0 0 3px #ff500019}.checkout-fields input:-webkit-autofill,.checkout-fields input:-webkit-autofill:hover,.checkout-fields input:-webkit-autofill:focus{-webkit-box-shadow:0 0 0 1000px #fff inset;-webkit-text-fill-color:#11182d}.checkout-fields input:-webkit-autofill:focus{box-shadow:0 0 0 1000px #fff inset,0 0 0 3px #ff500019}.checkout-fields input::placeholder,.checkout-fields textarea::placeholder{color:#8792a3}.checkout-fields textarea{resize:vertical;min-height:70px}.checkout-fields .text-danger:empty{display:none}.checkout-options{display:grid;gap:4px}.checkout-delivery-options{grid-template-columns:repeat(4,minmax(0,1fr));gap:8px}.checkout-delivery-options .checkout-option{min-width:0;gap:8px}.checkout-delivery-options .checkout-option strong{white-space:nowrap}.checkout-option{display:flex;align-items:center;gap:13px;border:1px solid #dce0e7;border-radius:6px;padding:7px 12px;cursor:pointer;font-size:12px;margin:0}.checkout-option:has(input:checked){border-color:#ff5000;background:#fff3ec}.checkout-option input{accent-color:#ff5000}.checkout-option-name{flex:1;font-weight:700}.checkout-option strong{font-size:12px}.checkout-option-icon{color:#ff5000;font-size:16px}.checkout-actions{display:flex;justify-content:space-between;align-items:center;padding:2px 0}.checkout-actions a{color:#667085;text-decoration:none;font-size:12px}.checkout-actions a i{margin-right:8px}.checkout-actions button{border:0;border-radius:8px;background:#ff5000;color:#fff;padding:10px 25px;min-width:198px;font-size:13px;font-weight:700}.checkout-actions button i{margin-left:12px}.checkout-actions button:hover{background:#df4600}.checkout-sidebar{display:grid;gap:20px;min-width:0}.checkout-summary{padding:16px 20px}.checkout-terms{background:#fff;border:1px solid #ececf0;border-radius:11px;padding:20px;box-shadow:0 3px 10px #1b24330a}.checkout-terms h2{font-size:16px;font-weight:750;color:#11182d;margin:0 0 10px}.checkout-terms p{font-size:12px;line-height:1.6;color:#667085;white-space:pre-line;overflow-wrap:anywhere;margin:0}.checkout-summary-heading{display:flex;gap:12px;align-items:center;padding-bottom:12px;border-bottom:1px solid #eceef2;margin-bottom:10px}.checkout-summary-heading>div{flex:1}.checkout-summary-icon{display:grid;place-items:center;width:42px;height:42px;border-radius:50%;background:#fff0e8;color:#ff5000;font-size:18px}.checkout-item-count{border-radius:20px;background:#fff0e8;color:#e64a00;padding:5px 10px;font-size:11px;white-space:nowrap}#ajax-data-load{display:flex;flex-direction:column}.cart-item-wrapper{position:relative;border:0!important;border-bottom:1px solid #f0f1f4!important;border-radius:0!important;padding:0 0 8px!important;margin-bottom:8px!important}.checkout-cart-item,.checkout-cart-item-main{display:flex;align-items:flex-start;gap:12px}.checkout-cart-item-main{min-width:0;flex:1}.checkout-cart-item-image{width:58px;height:58px;object-fit:cover;background:#f7f7f7;border-radius:6px}.checkout-cart-item-details{min-width:0}.checkout-cart-item-title{font-size:12px;font-weight:700;line-height:1.25;overflow-wrap:anywhere;padding-right:5px}.checkout-cart-item-pricing{min-width:90px;text-align:right;font-size:12px;padding-top:19px}.checkout-cart-item-pricing .small{font-size:10px}.checkout-quantity-group{width:80px;height:24px;border:1px solid #e1e5ec;border-radius:5px;overflow:hidden}.checkout-quantity-group .btn,.checkout-quantity-group .form-control{height:22px;font-size:11px;box-shadow:none}.checkout-quantity-group .btn{width:25px;display:flex;align-items:center;justify-content:center}.checkout-item-remove{position:absolute;right:0;top:0}.checkout-item-remove-btn{border:0;background:transparent;color:#8994a5;font-size:12px}.checkout-summary-totals{border:0!important;padding-top:0!important;margin-top:0!important;font-size:13px}.checkout-summary-totals>div{margin-bottom:8px!important}.checkout-summary-totals .checkout-summary-label{color:#273247!important}.checkout-summary-totals>div:last-child{font-size:17px!important;border:0!important;border-radius:7px;background:#fff0e8;padding:9px 12px!important;margin:10px -4px 0!important}.checkout-summary-totals #total_field{color:#f45100!important}.checkout-summary-note{display:flex;gap:10px;align-items:center;background:#fff3ed;color:#765849;font-size:11px;padding:9px 12px;margin-top:10px;border-radius:7px}.checkout-summary-note i{color:#ff5000}@media(max-width:1199px){.checkout-delivery-options{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:991px){.checkout-layout{grid-template-columns:minmax(0,1fr) 340px;gap:16px}.checkout-progress{margin-right:345px;width:220px}.checkout-progress span:not(:last-child):after{width:48px}}@media(max-width:480px){.checkout-delivery-options{grid-template-columns:1fr}}@media(max-width:767px){.checkout-page{padding:20px 0 35px}.checkout-heading{align-items:flex-start;gap:16px;flex-direction:column}.checkout-heading h1{font-size:32px}.checkout-progress{margin:0;width:min(260px,100%)}.checkout-layout{display:flex;flex-direction:column}.checkout-form-column,.checkout-sidebar{width:100%}.checkout-summary{position:static}.checkout-fields{grid-template-columns:1fr;gap:10px}.checkout-field-wide{grid-column:auto}.checkout-actions button{min-width:150px}.checkout-panel,.checkout-summary{padding:18px}}
</style>
@endsection

@section('js')
    <script>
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
                $("#delivery-charge-id").val($(this).data("id"));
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
                        $('#ajax-data-load').attr('aria-busy', 'false').html(response.view);
                        const itemCount = $('#ajax-data-load .cart-item-wrapper').length;
                        $('.checkout-item-count').text(itemCount + (itemCount === 1 ? ' item' : ' items'));
                        calculateTotals();
                    } else {
                        $('#ajax-data-load').attr('aria-busy', 'false').text('Unable to load your order summary. Please refresh and try again.');
                        $('.checkout-item-count').text('Unavailable');
                        toastr.error(response.message);
                    }
                },
                error: function() {
                    $('#ajax-data-load').attr('aria-busy', 'false').text('Unable to load your order summary. Please refresh and try again.');
                    $('.checkout-item-count').text('Unavailable');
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
