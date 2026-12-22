@extends('welcome')

@section('title', 'Shop')
@section('content')
@include('partials.storefront-breadcrumb', ['items' => [['label' => 'Shop']]])
<div class="shop-page container">
    
    <div class="shop-layout">
        <aside class="shop-sidebar">
            <div class="shop-filter-heading"><h2><i class="fa-solid fa-sliders"></i> Filters</h2><button type="button" id="resetShopFilters">Reset All</button></div>
            <form id="shopFilterForm">
                <input type="hidden" name="sub_category_id" value="{{ request('sub_category_id') }}">
                <details class="shop-filter-group" open><summary>Categories <i class="fa-solid fa-angle-down" aria-hidden="true"></i></summary><label><input type="radio" name="category_id" value="" checked> All products</label>@foreach($categories as $category)<label><input type="radio" name="category_id" value="{{ $category->id }}"> {{ $category->name }}</label>@endforeach</details>
                <details class="shop-filter-group" open><summary>Price range <i class="fa-solid fa-angle-down" aria-hidden="true"></i></summary><input type="range" min="0" max="{{ max(100, (int) ceil($maxShopPrice)) }}" step="10" id="priceRange" name="max_amount" value="{{ max(100, (int) ceil($maxShopPrice)) }}"><div class="shop-price-labels"><span>Min<br><b>Tk 0</b></span><span>Max<br><b class="price-display"></b></span></div></details>
                
            </form>
        </aside>
        <div class="shop-main"><div class="shop-results-heading"><div><h2>All products</h2><small id="shopResultsSummary">Loading products...</small></div><div class="shop-sort"><select name="sort" form="shopFilterForm" id="shopSortFilter" hidden><option value="">Featured</option><option value="price_low_to_high">Price: Low to High</option><option value="price_high_to_low">Price: High to Low</option></select><details class="shop-sort-menu"><summary><span class="shop-sort-label">Sort by: <strong>Featured</strong></span><i class="fa-solid fa-angle-down" aria-hidden="true"></i></summary><div class="shop-sort-options"><button type="button" data-sort="">Featured</button><button type="button" data-sort="price_low_to_high">Price: Low to High</button><button type="button" data-sort="price_high_to_low">Price: High to Low</button></div></details></div></div><div class="row g-3" id="ajax_load_data" aria-live="polite" aria-busy="true">@include('partials.product-skeleton')</div><template id="shop-skeleton">@include('partials.product-skeleton')</template></div>
    </div>

</div>
@endsection

@section('js')
    <script>
        $(function() {
            const shopDataUrl = "{{ route('frontend.shop.data') }}";
            const shopPageUrl = "{{ route('frontend.shop') }}";
            const $results = $('#ajax_load_data');
            const $summary = $('#shopResultsSummary');
            const $filterForm = $('#shopFilterForm');
            let shopRequest;


            syncFiltersFromUrl();
            updateSortMenu();
            loadShopData();
            initializePriceRange();
            $('.shop-category-pill').removeClass('active').filter('[data-category="' + ($filterForm.find('[name=category_id]:checked').val() || '') + '"]').addClass('active');

            $filterForm.on('submit', function(event) {
                event.preventDefault();
                loadShopData();

            });

            $filterForm.on('change', 'input, select', function() {
                if (this.name === 'category_id') $('.shop-category-pill').removeClass('active').filter('[data-category="' + this.value + '"]').addClass('active');
                loadShopData();
            });
            $('#shopSortFilter').on('change', function() { updateSortMenu(); loadShopData(); });
            $('.shop-sort-options button').on('click', function() {
                $('#shopSortFilter').val($(this).data('sort')).trigger('change');
                $('.shop-sort-menu').removeAttr('open');
            });
            $(document).on('click', function(event) {
                if (!$(event.target).closest('.shop-sort').length) $('.shop-sort-menu').removeAttr('open');
            });
            function updateSortMenu() {
                const value = $('#shopSortFilter').val();
                $('.shop-sort-label strong').text($('#shopSortFilter option:selected').text());
                $('.shop-sort-options button').each(function() {
                    $(this).toggleClass('is-selected', String($(this).data('sort')) === value);
                });
            }
            $('.shop-category-pill').on('click', function() {
                $filterForm.find('[name=sub_category_id]').val('');
                $filterForm.find('[name=category_id]').prop('checked', false).filter('[value="' + $(this).data('category') + '"]').prop('checked', true);
                $('.shop-category-pill').removeClass('active'); $(this).addClass('active'); loadShopData();
            });
            $('#resetShopFilters').on('click', function() {
                if ($filterForm.length === 0) {
                    return;
                }

                $filterForm[0].reset();
                $filterForm.find('[name=sub_category_id]').val('');
                $('.shop-category-pill').removeClass('active').first().addClass('active');
                $('#shopSortFilter').val('');
                updateSortMenu();
                initializePriceRange();
                loadShopData();
            });

            $(document).on('click', '#ajax_load_data .pagination a', function(event) {
                event.preventDefault();

                const nextPageUrl = $(this).attr('href');
                if (!nextPageUrl) {
                    return;
                }

                loadShopData(nextPageUrl);
            });

            $(document).on('mouseenter', '.hover-swap', function() {
                if (this.dataset.hoverSrc) {
                    this.src = this.dataset.hoverSrc;
                }

                this.classList.add('is-hovered');
            });

            $(document).on('mouseleave', '.hover-swap', function() {
                if (this.dataset.originalSrc) {
                    this.src = this.dataset.originalSrc;
                }

                this.classList.remove('is-hovered');
            });

            function loadShopData(url = shopDataUrl) {
                const requestUrl = buildRequestUrl(url);
                if (shopRequest) shopRequest.abort();

                $summary.text('Loading products...');
                $results.attr('aria-busy', 'true').html($('#shop-skeleton').html());

                shopRequest = $.ajax({
                    url: requestUrl,
                    method: 'GET',
                    success: function(response) {
                        $results.attr('aria-busy', 'false').html(response.view);
                        updateResultsSummary();
                        window.history.replaceState({}, '', buildHistoryUrl(requestUrl));
                    },
                    error: function(xhr, status) {
                        if (status === 'abort') return;
                        $results.attr('aria-busy', 'false');
                        $summary.text('Unable to load products.');
                        $results.html(`
                            <div class="col-12">
                                <div class="alert alert-warning mb-0 text-center">
                                    We couldn't load the shop items right now. Please try again.
                                </div>
                            </div>
                        `);
                    }
                });
            }

            function buildRequestUrl(url) {
                const requestUrl = new URL(url, window.location.origin);
                const formData = new FormData($filterForm[0]);
                const search = new URLSearchParams(window.location.search).get('search');
                if (search) requestUrl.searchParams.set('search', search);

                requestUrl.searchParams.delete('category_id');
                requestUrl.searchParams.delete('sub_category_id');
                requestUrl.searchParams.delete('max_amount');
                requestUrl.searchParams.delete('sort');

                for (const [key, value] of formData.entries()) {
                    if (value !== '') {
                        requestUrl.searchParams.set(key, value);
                    }
                }

                return requestUrl.toString();
            }

            function buildHistoryUrl(requestUrl) {
                const request = new URL(requestUrl, window.location.origin);
                const historyUrl = new URL(shopPageUrl, window.location.origin);

                historyUrl.search = request.search;

                return historyUrl.toString();
            }

            function syncFiltersFromUrl() {
                if ($filterForm.length === 0) {
                    return;
                }

                const searchParams = new URLSearchParams(window.location.search);

                ['category_id', 'sub_category_id', 'max_amount', 'sort'].forEach(function(field) {
                    const value = searchParams.get(field);
                    if (value !== null) {
                        const input = $filterForm.find(`[name="${field}"]`);
                        if (input.is(':radio')) input.filter(`[value="${value}"]`).prop('checked', true);
                        else if (field === 'sort') $('#shopSortFilter').val(value);
                        else input.val(value);
                    }
                });
            }

            function updateResultsSummary() {
                const meta = document.getElementById('shopResultsMeta');
                if (!meta) {
                    $summary.text('Products loaded');
                    return;
                }

                const from = meta.dataset.from || 0;
                const to = meta.dataset.to || 0;
                const total = meta.dataset.total || 0;

                if (Number(total) === 0) {
                    $summary.text('No products found');
                    return;
                }

                $summary.text(`Showing ${from}-${to} of ${total} products`);
            }
        });

        function initializePriceRange() {
            const priceRange = document.getElementById('priceRange');
            if (!priceRange) {
                return;
            }

            let priceDisplay = priceRange.parentNode.querySelector('.price-display');

            if (!priceDisplay) {
                priceDisplay = document.createElement('div');
                priceDisplay.className = 'price-display mt-2 text-center';
                priceRange.parentNode.appendChild(priceDisplay);
            }

            const renderPrice = value => {
                priceDisplay.textContent = `Tk ${Number(value).toLocaleString()}`;
            };

            renderPrice(priceRange.value);
            priceRange.addEventListener('input', function() {
                renderPrice(this.value);
            });
        }
    </script>
@endsection
