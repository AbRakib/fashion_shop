@extends('welcome')
@section('content')
    <script>document.documentElement.classList.add('home-loading');</script>
    <div class="shop-home home-page-skeleton" role="status" aria-label="Loading home page">
        <span class="visually-hidden">Loading home page</span>
        <div class="home-skeleton-hero" aria-hidden="true">
            <div class="home-skeleton-menu">@for ($i = 0; $i < 9; $i++)<span class="skeleton skeleton-line"></span>@endfor</div>
            <div class="skeleton home-skeleton-banner"></div>
            <div class="home-skeleton-promos"><span class="skeleton"></span><span class="skeleton"></span></div>
        </div>
        <div class="home-skeleton-section" aria-hidden="true">
            <span class="skeleton home-skeleton-heading"></span>
            <div class="home-skeleton-categories">@for ($i = 0; $i < 7; $i++)<span class="skeleton"></span>@endfor</div>
        </div>
    </div>
    <div class="shop-home">
        <div class="market-hero-grid">
            <aside class="market-categories" aria-label="Product categories">
                @foreach ($global_categories->take(10) as $category)
                    <div class="market-category-item">
                        <a href="{{ route('frontend.shop', ['category_id' => $category->id]) }}">
                            @if ($category->image)
                            <img src="{{ $category->show_image }}" alt="">@else<i
                                    class="fa-solid fa-layer-group"></i>
                            @endif
                            <span>
                                {{ $category->name }}</span>
                            @if ($category->subcategories->isNotEmpty())
                                <span aria-hidden="true">›</span>
                            @endif
                        </a>
                        @if ($category->subcategories->isNotEmpty())
                            <div class="market-subcategories" aria-label="{{ $category->name }} subcategories">
                                <strong>{{ $category->name }}</strong>
                                @foreach ($category->subcategories as $subcategory)
                                    <a
                                        href="{{ route('frontend.shop', ['sub_category_id' => $subcategory->id]) }}">{{ $subcategory->name }}</a>
                                @endforeach
                                <a class="market-subcategories-all"
                                    href="{{ route('frontend.shop', ['category_id' => $category->id]) }}">All in
                                    {{ $category->name }} <span aria-hidden="true">→</span></a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </aside>
            <section class="market-slider" aria-label="Featured offers">
                @if ($sliders->isNotEmpty())
                    <div id="marketSlider" class="carousel slide" data-bs-ride="carousel">
                        @if ($sliders->count() > 1)
                            <div class="carousel-indicators">
                                @foreach ($sliders as $key => $slider)
                                    <button type="button" data-bs-target="#marketSlider"
                                        data-bs-slide-to="{{ $key }}" class="{{ $key === 0 ? 'active' : '' }}"
                                        aria-label="Slide {{ $key + 1 }}"></button>
                                @endforeach
                            </div>
                        @endif
                        <div class="carousel-inner">
                            @foreach ($sliders as $key => $slider)
                                <div class="carousel-item {{ $key === 0 ? 'active' : '' }}"><a
                                        href="{{ $slider->link ?: route('frontend.shop') }}"><img
                                            src="{{ $slider->show_image }}"
                                            alt="{{ $slider->title ?: 'Shop our latest offers' }}"></a></div>
                            @endforeach
                        </div>
                        @if ($sliders->count() > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#marketSlider"
                                data-bs-slide="prev"><span aria-hidden="true">‹</span><span
                                    class="visually-hidden">Previous</span></button><button class="carousel-control-next"
                                type="button" data-bs-target="#marketSlider" data-bs-slide="next"><span
                                    aria-hidden="true">›</span><span class="visually-hidden">Next</span></button>
                        @endif
                    </div>
                @else
                    <div class="market-fallback">
                        <div>
                            <h1>Discover your style</h1>
                            <p>Find something you love for every day.</p><a href="{{ route('frontend.shop') }}">Explore</a>
                        </div>
                    </div>
                @endif
            </section>
            <div class="market-promos">
                @forelse($banners as $banner)
                    <a href="{{ $banner->link ?: route('frontend.shop') }}"><img src="{{ $banner->show_image }}"
                        alt="Shop our offers"></a>@empty<a href="{{ route('frontend.shop') }}"><img
                            src="{{ asset('images/banner/banner-2.jpg') }}" alt="Explore the collection"></a><a
                        href="{{ route('frontend.shop') }}"><img src="{{ asset('images/banner/banner-1.jpg') }}"
                            alt="Shop the latest styles"></a>
                @endforelse
            </div>
        </div>
        <section class="shop-section" id="shop-categories">
            <div class="shop-section-heading">
                <h2>Categories</h2><a href="{{ route('frontend.shop') }}">View all →</a>
            </div>
            <div class="shop-categories {{ $global_categories->isNotEmpty() ? 'owl-carousel' : '' }}">
                @forelse($global_categories as $category)
                    <a class="shop-category" href="{{ route('frontend.shop', ['category_id' => $category->id]) }}">
                        @if ($category->image)
                        <span class="shop-category-media"><img src="{{ $category->show_image }}" alt="{{ $category->name }}" loading="lazy"></span>@else<span
                                class="shop-category-media category-placeholder"><i class="fa-solid fa-layer-group"></i></span>
                        @endif
                        <span>
                            {{ $category->name }}</span>
                </a>@empty<p>Categories are coming soon.</p>
                @endforelse
            </div>
        </section>
        <section class="shop-section shop-featured">
            <div class="shop-section-heading">
                <h2>Products</h2><a href="{{ route('frontend.shop') }}">View all →</a>
            </div>
            <div class="shop-products" id="home-products" aria-live="polite" aria-busy="true" data-url="{{ route('frontend.home.featured') }}">
                @for ($i = 0; $i < 8; $i++)
                    <div class="skeleton-product" aria-hidden="true"><div class="skeleton skeleton-product-image"></div><div class="skeleton skeleton-line"></div><div class="skeleton skeleton-line skeleton-line-short"></div></div>
                @endfor
            </div>
            <noscript><p>Visit <a href="{{ route('frontend.shop') }}">the shop</a> to browse products.</p></noscript>
        </section>
        @include('partials.review')
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('admin/libs/owl.carousel/owl.carousel.min.js') }}"></script>
    <script>
        function revealHomePage() {
            document.documentElement.classList.remove('home-loading');
        }
        if (document.readyState === 'complete') revealHomePage();
        else window.addEventListener('load', revealHomePage, {once: true});
        // Do not leave the page hidden if a third-party resource stalls.
        window.setTimeout(revealHomePage, 4000);

        const homeProducts = document.getElementById('home-products');
        let productsRequested = false;

        function loadHomeProducts() {
            if (productsRequested) return;
            productsRequested = true;
            fetch(homeProducts.dataset.url, {headers: {'Accept': 'application/json'}})
                .then(response => {
                    if (!response.ok) throw new Error('Unable to load products');
                    return response.json();
                })
                .then(data => { homeProducts.innerHTML = data.view; })
                .catch(() => {
                    homeProducts.innerHTML = '<p>Unable to load products. <button type="button" id="retry-home-products">Try again</button></p>';
                    document.getElementById('retry-home-products').addEventListener('click', () => {
                        homeProducts.innerHTML = skeletonMarkup;
                        homeProducts.setAttribute('aria-busy', 'true');
                        productsRequested = false;
                        loadHomeProducts();
                    });
                })
                .finally(() => homeProducts.setAttribute('aria-busy', 'false'));
        }

        const skeletonMarkup = homeProducts.innerHTML;
        function startProductObserver() {
            window.removeEventListener('scroll', startProductObserver);
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver(entries => {
                    if (entries.some(entry => entry.isIntersecting)) {
                        observer.disconnect();
                        loadHomeProducts();
                    }
                }, {rootMargin: '200px'});
                observer.observe(homeProducts);
            } else {
                loadHomeProducts();
            }
        }
        startProductObserver();

        $(function() {
            $('.customer-reviews-grid.owl-carousel').owlCarousel({
                margin: 18,
                nav: true,
                dots: true,
                navText: [
                    '<span aria-hidden="true">‹</span><span class="visually-hidden">Previous reviews</span>',
                    '<span aria-hidden="true">›</span><span class="visually-hidden">Next reviews</span>'
                ],
                responsive: {
                    0: { items: 1, margin: 12 },
                    600: { items: 2 },
                    900: { items: 3 }
                }
            });
            $('.shop-categories.owl-carousel').owlCarousel({
                margin: 15,
                nav: true,
                dots: false,
                navText: [
                    '<span aria-hidden="true">‹</span><span class="visually-hidden">Previous categories</span>',
                    '<span aria-hidden="true">›</span><span class="visually-hidden">Next categories</span>'
                ],
                responsive: {
                    0: {
                        items: 2,
                        margin: 10
                    },
                    480: {
                        items: 3
                    },
                    768: {
                        items: 4
                    },
                    992: {
                        items: 5
                    },
                    1200: {
                        items: 7
                    }
                }
            });
        });
    </script>
@endpush
