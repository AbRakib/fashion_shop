@php
    $normalizeWhatsappNumber = function ($value) {
        $number = preg_replace('/[^0-9]/', '', (string) $value);

        if ($number === '') {
            return '';
        }

        if (str_starts_with($number, '0') && strlen($number) === 11) {
            return '880' . substr($number, 1);
        }

        if (str_starts_with($number, '880') && strlen($number) === 13) {
            return $number;
        }

        if (strlen($number) >= 11) {
            return $number;
        }

        return '';
    };

    $whatsappNumber = $normalizeWhatsappNumber($global_company?->whatsapp);

    if ($whatsappNumber === '') {
        $whatsappNumber = $normalizeWhatsappNumber($global_company?->phone);
    }
@endphp

<!-- Footer -->
<footer class="site-footer pt-5 pb-3">
    <div class="container footer-wrap">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">

            <!-- Logo & Description -->
            <div class="col">
                <div class="footer-column footer-brand">
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{ $global_company?->show_image ?: asset('admin/images/default_logo.webp') }}" alt="" class="img-fluid">
                    </div>
                    <p class="footer-text">
                        {{$global_company?->overview}}
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        @if ($global_company?->facebook)
                            <a href="{{ $global_company->facebook }}" class="social-link" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        @endif
                        @if ($global_company?->instagram)
                            <a href="{{ $global_company->instagram }}" class="social-link" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-instagram"></i>
                            </a>
                        @endif
                        @if ($global_company?->tiktok)
                            <a href="{{ $global_company->tiktok }}" class="social-link" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-tiktok"></i>
                            </a>
                        @endif
                        @if ($whatsappNumber !== '')
                            <a href="https://wa.me/{{ $whatsappNumber }}" class="social-link" target="_blank" rel="noopener noreferrer">
                                <i class="fab fa-whatsapp"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Category Links -->
            <div class="col">
                <div class="footer-column">
                    <h5 class="footer-title">Categories</h5>
                    <ul class="list-unstyled footer-links mb-0">
                        @forelse ($global_categories as $category)
                            <li>
                                <a href="{{ route('frontend.shop', ['category_id' => $category->id]) }}"
                                    class="footer-link">
                                    {{ $category->name }}
                                </a>
                            </li>
                        @empty
                            <li>
                                <span class="footer-link">No categories found</span>
                            </li>
                        @endforelse
                    </ul>
                </div>
            </div>

            <!-- Help Links -->
            <div class="col">
                <div class="footer-column">
                    <h5 class="footer-title">Help</h5>
                    <ul class="list-unstyled footer-links mb-0">
                        <li>
                            <a href="#" class="footer-link">Customer Service</a>
                        </li>
                        <li>
                            <a href="{{ route('frontend.customer.account') }}" class="footer-link">My Account</a>
                        </li>
                        <li>
                            <a href="#" class="footer-link">Find a Store</a>
                        </li>
                        <li>
                            <a href="{{ route('frontend.conditions') }}" class="footer-link">Legal & Privacy</a>
                        </li>
                        <li>
                            <a href="{{ route('frontend.contact') }}" class="footer-link">Contact</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Contact -->
            <div class="col">
                <div class="footer-column">
                    <h5 class="footer-title">Contact</h5>
                    <ul class="list-unstyled footer-contact mb-0">
                        <li class="d-flex align-items-start gap-3">
                            <span class="contact-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </span>
                            <a href="https://www.google.com/maps/search/{{ urlencode($global_company->address ?? '') }}" target="_blank" rel="noopener noreferrer" class="footer-link">
                                {{ $global_company->address ?? '' }}
                            </a>
                        </li>
                        <li class="d-flex align-items-center gap-3">
                            <span class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </span>
                            @if ($whatsappNumber !== '')
                                <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Hello, I would like to know more about your products.') }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="footer-link">
                                    {{ $global_company->phone ?? '' }}
                                </a>
                            @else
                                <span class="footer-link">{{ $global_company->phone ?? '' }}</span>
                            @endif
                        </li>
                        <li class="d-flex align-items-center gap-3">
                            <span class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <a href="mailto:{{ $global_company->email ?? '' }}" class="footer-link">
                                {{ $global_company->email ?? '' }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>

        <div class="footer-bottom d-flex flex-column flex-md-row align-items-center justify-content-between gap-3 text-center text-md-start fw-semibold">
            <p class="m-0">{{ $global_company?->name }} &copy; {{ date('Y') }} Fashion Store. All rights reserved.</p>
        </div>
    </div>
</footer>

@if ($whatsappNumber !== '')
    <a href="https://wa.me/{{ $whatsappNumber }}?text={{ urlencode('Hello, I would like to know more about your products.') }}"
        target="_blank"
        rel="noopener noreferrer"
        class="whatsapp-sticky-btn"
        aria-label="Chat on WhatsApp">
        <span class="whatsapp-sticky-text">Live Chat</span>
        <i class="fab fa-whatsapp"></i>
    </a>
@endif

@include('partials.modal.auth')
@yield('modal')

<!-- Scripts -->
<script src="{{ asset('frontend/jquery.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('frontend/alert.js') }}"></script>

@stack('scripts')
@yield('js')
<script>
    function trackFacebookEvent(eventName, payload = {}) {
        if (typeof window.fbq !== 'function' || !eventName) {
            return;
        }

        const normalizedPayload = {};

        Object.entries(payload || {}).forEach(([key, value]) => {
            if (value === null || value === undefined || value === '') {
                return;
            }

            normalizedPayload[key] = value;
        });

        window.fbq('track', eventName, normalizedPayload);
    }

    window.trackFacebookEvent = trackFacebookEvent;
</script>
<script>
    const storefrontNavbar = document.getElementById('storefrontNavbar');

    function handleStorefrontNavbarSticky() {
        if (!storefrontNavbar) return;

        const stickyPoint = 60;

        if (window.scrollY > stickyPoint) {
            storefrontNavbar.classList.add('is-sticky');
            document.body.classList.add('navbar-sticky');
        } else {
            storefrontNavbar.classList.remove('is-sticky');
            document.body.classList.remove('navbar-sticky');
        }
    }

    handleStorefrontNavbarSticky();
    window.addEventListener('scroll', handleStorefrontNavbarSticky);

    const toggleBtn = document.getElementById('mobile-menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');

    if (toggleBtn && mobileMenu) {
        toggleBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }
</script>
<style>
    .whatsapp-sticky-btn {
        position: fixed;
        right: 20px;
        bottom: 20px;
        width: 56px;
        height: 56px;
        padding: 0;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #25d366;
        color: #fff;
        font-size: 28px;
        font-weight: 700;
        box-shadow: 0 10px 24px rgba(37, 211, 102, 0.35);
        overflow: hidden;
        z-index: 1050;
        text-decoration: none;
        transition: width 0.35s ease, padding 0.35s ease, transform 0.2s ease, box-shadow 0.2s ease;
    }

    .whatsapp-sticky-text {
        max-width: 0;
        opacity: 0;
        margin-right: 0;
        font-size: 13px;
        line-height: 1;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        white-space: nowrap;
        transform: translateX(10px);
        transition: max-width 0.35s ease, opacity 0.25s ease, margin-right 0.35s ease, transform 0.35s ease;
    }

    .whatsapp-sticky-btn i {
        flex-shrink: 0;
    }

    .whatsapp-sticky-btn.is-expanded {
        width: 164px;
        padding: 0 16px 0 18px;
        justify-content: flex-start;
    }

    .whatsapp-sticky-btn.is-expanded .whatsapp-sticky-text {
        max-width: 92px;
        opacity: 1;
        margin-right: 10px;
        transform: translateX(0);
    }

    .whatsapp-sticky-btn:hover {
        color: #fff;
        transform: translateY(-2px);
        box-shadow: 0 14px 28px rgba(37, 211, 102, 0.42);
    }

    @media (max-width: 575.98px) {
        .whatsapp-sticky-btn {
            right: 14px;
            bottom: 14px;
            width: 52px;
            height: 52px;
        }

        .whatsapp-sticky-btn.is-expanded {
            width: 146px;
            padding: 0 14px 0 16px;
        }

        .whatsapp-sticky-text {
            font-size: 12px;
        }
    }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const whatsappStickyButton = document.querySelector('.whatsapp-sticky-btn');

        if (!whatsappStickyButton) {
            return;
        }

        const initialDelay = 2500;
        const visibleDuration = 2800;
        const repeatInterval = 7000;

        function showWhatsappText() {
            whatsappStickyButton.classList.add('is-expanded');

            window.setTimeout(() => {
                whatsappStickyButton.classList.remove('is-expanded');
            }, visibleDuration);
        }

        window.setTimeout(() => {
            showWhatsappText();
            window.setInterval(showWhatsappText, repeatInterval);
        }, initialDelay);
    });
</script>

{{-- shop page script --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Filter options functionality
        const filterOptions = document.querySelectorAll('.filter-option');
        filterOptions.forEach(option => {
            option.addEventListener('click', function() {
                // Remove active class from all options in the same container
                const parent = this.parentElement;
                const siblings = parent.querySelectorAll('.filter-option');
                siblings.forEach(sibling => {
                    sibling.classList.remove('active');
                });

                // Add active class to clicked option
                this.classList.add('active');
            });
        });

        // Wishlist toggle
        const wishlistButtons = document.querySelectorAll('.fa-heart');
        wishlistButtons.forEach(button => {
            button.addEventListener('click', function() {
                if (this.classList.contains('far')) {
                    this.classList.remove('far');
                    this.classList.add('fas', 'text-red-500');
                } else {
                    this.classList.remove('fas', 'text-red-500');
                    this.classList.add('far');
                }
            });
        });
    });
</script>

<!-- add to cart item/product -->
<script>
    function refreshCartState() {
        if (typeof getData === 'function') {
            getData();
            return;
        }

        const cartCountElements = document.querySelectorAll('.cart-count');
        if (cartCountElements.length === 0) {
            return;
        }

        $.ajax({
            type: "GET",
            url: "{{ route('frontend.cart.index') }}",
            dataType: "json",
            success: function(response) {
                const count = response.cart_count ?? 0;
                cartCountElements.forEach(element => {
                    element.textContent = count;
                });
            }
        });
    }

    function addToCart(id, quantity = 1) {
        console.log(id + ' ' + quantity);

        let url = "{{ route('frontend.add.to.cart') }}";
        $.ajax({
            type: "GET",
            url: url,
            data: {
                id: id,
                quantity: quantity
            },
            dataType: "json",
            success: function(response) {
                if (response.status == 200) {
                    successMessage(response.message, 'success');
                    refreshCartState();
                    trackFacebookEvent('AddToCart', response.facebook_event || {});
                } else {
                    successMessage(response.message, 'error');
                }
            },
            error: function(xhr) {
                const message = xhr.responseJSON?.message || 'Unable to add product to cart.';
                successMessage(message, 'error');
            }
        });
    }

    function buyNow(id, quantity = 1) {
        let url = "{{ route('frontend.add.to.cart') }}";
        $.ajax({
            type: "GET",
            url: url,
            data: {
                id: id,
                quantity: quantity
            },
            dataType: "json",
            success: function(response) {
                if (response.status == 200) {
                    successMessage(response.message, 'success');
                    trackFacebookEvent('AddToCart', response.facebook_event || {});
                    window.location.href = "{{ route('frontend.checkout') }}";
                } else {
                    successMessage(response.message, 'error');
                }
            },
            error: function(xhr) {
                const message = xhr.responseJSON?.message || 'Unable to continue to checkout.';
                successMessage(message, 'error');
            }
        });
    }

    // Add to cart
    $('.add-to-cart').on('click', function() {
        const productId = $(this).data('id');

        $.ajax({
            url: '/cart',
            method: 'POST',
            data: {
                id: productId,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                updateCartUI(response.cart_count);
                showNotification(response.message);
            }
        });
    });

    // Update cart UI
    function updateCartUI(cartCount) {
        $('.cart-count').text(cartCount);

        // Refresh cart items
        $.get('/cart/items', function(response) {
            $('.cart-items-container').html(response.view);
        });
    }

    function removeProduct(id) {
        let url = "{{ route('frontend.cart.remove') }}";
        $.ajax({
            type: "GET",
            url: url,
            data: {
                id: id
            },
            dataType: "json",
            success: function(response) {
                if (response.status == 200) {
                    successMessage(response.message, 'success');
                    if (typeof getData === 'function') {
                        getData();
                    }
                } else {
                    successMessage(response.message, 'error');
                }
            }
        });
    }

    function updateCartQuantity(productId, action) {
        const wrapper = $(`.cart-item-wrapper[data-product-id="${productId}"]`);
        const input = wrapper.find('.quantity-input');
        const currentQty = parseInt(input.val()) || 0;
        let newQty = currentQty;

        if (action === 'increase') {
            newQty = currentQty + 1;
        } else if (action === 'decrease') {
            newQty = Math.max(1, currentQty - 1);
        }

        if (newQty === currentQty) {
            return;
        }

        updateCartItemQuantity(productId, newQty);
    }

    function updateCartItemQuantity(productId, quantity) {
        let url = "{{ route('frontend.cart.update') }}";
        $.ajax({
            type: "POST",
            url: url,
            data: {
                _token: "{{ csrf_token() }}",
                id: productId,
                quantity: quantity
            },
            dataType: "json",
            success: function(response) {
                if (response.status == 200) {
                    successMessage(response.message, 'success');
                    if (typeof getData === 'function') {
                        getData();
                    } else {
                        location.reload();
                    }
                } else {
                    successMessage(response.message, 'error');
                }
            },
            error: function() {
                successMessage('Unable to update cart quantity', 'error');
            }
        });
    }

    function changeTab(tab) {
        if (tab == 1) {
            $('#signInForm').removeClass('d-none');
            $('#signUpForm').addClass('d-none');
            $('.my-4 .btn-primary').text('Login'); // Update button text
        } else {
            $('#signInForm').addClass('d-none');
            $('#signUpForm').removeClass('d-none');
            $('.my-4 .btn-primary').text('Sign Up'); // Update button text
        }
    }
</script>

<script>
    $(document).ready(function() {

        $('#signInForm').on('submit', function(e) {
            e.preventDefault();

            let form = $(this);
            let button = form.find('button[type="submit"]');
            let btnTxt = button.text();

            button.prop('disabled', true).text('Logging in...');

            $.ajax({
                url: $(this).attr('action'),
                type: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        window.location.href = response.redirect;
                    } else {
                        Swal.fire({
                            title: "Invalid phone or password!",
                            icon: "warning"
                        });
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let msg = Object.values(errors).map(e => e[0]).join('\n');
                        Swal.fire({
                            title: msg,
                            icon: "warning"
                        });
                    } else {
                        Swal.fire({
                            title: "Something went wrong. Please try again.",
                            icon: "warning"
                        });
                    }
                },
                complete: function() {
                    button.prop('disabled', false).text(btnTxt);
                }
            });
        });


        $('#signUpForm').on('submit', function(e) {
            e.preventDefault();

            let form = $(this);
            let button = form.find('button[type="submit"]');
            let btnTxt = button.text();

            button.prop('disabled', true).text('Signing in...');

            $.ajax({
                url: $(this).attr('action'),
                type: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            title: "Registration success!",
                            icon: "success",
                            timer: 2000,
                            showConfirmButton: false
                        });
                        if (response.redirect) {
                            window.location.href = response.redirect;
                        } else {
                            changeTab(1); // switch to login
                        }
                    } else {
                        Swal.fire({
                            title: "Registration failed!",
                            icon: "warning"
                        });
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        let msg = Object.values(errors).map(e => e[0]).join('\n');
                        Swal.fire({
                            title: msg,
                            icon: "warning"
                        });
                    } else {
                        Swal.fire({
                            title: "Something went wrong. Please try again.",
                            icon: "warning"
                        });
                    }
                },
                complete: function() {
                    button.prop('disabled', false).text(btnTxt);
                }
            });
        });

    });
</script>
</body>

</html>
