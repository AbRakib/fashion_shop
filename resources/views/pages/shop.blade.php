@extends('welcome')
@section('content')
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <p class="text-muted mb-0" id="shopResultsSummary">Loading products...</p>
                        <button class="btn btn-sm btn-outline-dark" type="button" data-bs-toggle="offcanvas"
                            data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
                            <i class="fas fa-filter me-1"></i> Filter
                        </button>
                    </div>
                    <div class="row g-4" id="ajax_load_data" aria-live="polite">
                        <div class="col-12">
                            <div class="border rounded-3 p-5 text-center text-muted">
                                Loading shop items...
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('modal')
    @include('pages.filter_canvas')
@endsection

@section('css')
    <style>
        .shop-product-image {
            aspect-ratio: 1 / 1;
            object-fit: cover;
            transition: transform 0.35s ease;
        }

        .shop-product-image.is-hovered {
            transform: scale(1.05);
        }
    </style>
@endsection

@section('js')
    <script>
        $(function() {
            const shopDataUrl = "{{ route('frontend.shop.data') }}";
            const shopPageUrl = "{{ route('frontend.shop') }}";
            const $results = $('#ajax_load_data');
            const $summary = $('#shopResultsSummary');
            const $filterForm = $('#shopFilterForm');
            const $filterCanvas = $('#offcanvasRight');

            syncFiltersFromUrl();
            loadShopData();
            initializePriceRange();

            $filterForm.on('submit', function(event) {
                event.preventDefault();
                loadShopData();

                const canvasInstance = bootstrap.Offcanvas.getInstance($filterCanvas[0]);
                if (canvasInstance) {
                    canvasInstance.hide();
                }
            });

            $('#resetShopFilters').on('click', function() {
                if ($filterForm.length === 0) {
                    return;
                }

                $filterForm[0].reset();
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

                $summary.text('Loading products...');
                $results.html(`
                    <div class="col-12">
                        <div class="border rounded-3 p-5 text-center text-muted">
                            Loading shop items...
                        </div>
                    </div>
                `);

                $.ajax({
                    url: requestUrl,
                    method: 'GET',
                    success: function(response) {
                        $results.html(response.view);
                        updateResultsSummary();
                        window.history.replaceState({}, '', buildHistoryUrl(requestUrl));
                    },
                    error: function() {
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
                        $filterForm.find(`[name="${field}"]`).val(value);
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
                priceDisplay.textContent = `Selected: ${value} TK`;
            };

            renderPrice(priceRange.value);
            priceRange.addEventListener('input', function() {
                renderPrice(this.value);
            });
        }
    </script>
@endsection
