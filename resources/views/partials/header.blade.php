@php
    $cartCount = count(session('cart', []));
    $isHomePage = Route::currentRouteName() === 'frontend.home';
@endphp
<header class="site-header">
    <div class="header-topbar py-2">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span>New season arrivals live now. Free delivery on selected orders.</span>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('frontend.collections') }}">Collections</a>
                <a href="{{ route('frontend.contact') }}">Support</a>
                <a href="{{ route('frontend.conditions') }}">Policies</a>
            </div>
        </div>
    </div>

    <nav class="navbar navbar-expand-lg storefront-navbar" id="storefrontNavbar">
        <div class="container">
            <a class="navbar-brand storefront-brand" href="{{ route('frontend.home') }}">
                <img class="storefront-brand-logo" src="{{ $global_company?->show_image ?: asset('admin/images/default_logo.webp') }}"
                    alt="{{ $global_company?->name }}">
                <span class="storefront-brand-copy">
                    <small class="storefront-brand-kicker">Ecommerce Store</small>
                    <span class="storefront-brand-title">{{ $global_company?->name ?? config('app.name') }}</span>
                </span>
            </a>

            <button class="navbar-toggler storefront-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#frontendNavbar" aria-controls="frontendNavbar" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="frontendNavbar">
                <ul class="navbar-nav mx-auto align-items-lg-center mb-3 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('frontend.home') ? 'active' : '' }}"
                            href="{{ route('frontend.home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::is('frontend.shop') ? 'active' : '' }}"
                            href="{{ route('frontend.shop') }}">Shop</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Categories
                        </a>
                        <ul class="dropdown-menu storefront-dropdown">
                            @foreach ($global_categories as $category)
                                <li>
                                    <a class="dropdown-item"
                                        href="{{ route('frontend.shop', ['category_id' => $category->id]) }}">
                                        {{ $category->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ Route::currentRouteName() == 'frontend.collections' ? 'active' : '' }}"
                            href="{{ route('frontend.collections') }}">Collections</a>
                    </li>
                </ul>

                <div class="storefront-actions">
                    <a href="{{ route('frontend.wishlist') }}" class="storefront-action-btn" aria-label="Wishlist">
                        <i class="fa-regular fa-heart"></i>
                    </a>

                    @if (Auth::guard('customer')->check())
                        <a href="{{ route('frontend.customer.account') }}" class="storefront-action-btn" aria-label="Account">
                            <i class="fa-regular fa-user"></i>
                        </a>
                    @else
                        <a href="javascript:void(0)" class="storefront-action-btn" aria-label="Sign In"
                            data-bs-toggle="modal" data-bs-target="#loginModal">
                            <i class="fa-regular fa-user"></i>
                        </a>
                    @endif

                    <a href="{{ route('frontend.checkout') }}" class="storefront-action-btn storefront-cart-btn"
                        aria-label="Cart">
                        <i class="fa-solid fa-bag-shopping"></i>
                        <span class="storefront-badge">{{ $cartCount }}</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>
<div class="storefront-header-spacer"></div>
