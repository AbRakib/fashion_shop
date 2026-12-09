<section class="py-4 py-md-5 bg-white">
    <div class="container">
        <p class="h5">Subcategories</p>

        <div class="subcategory-grid subcategory-carousel owl-carousel owl-theme">
            @foreach ($subCategories as $subcategory)
                <div class="item">
                    <a href="{{ route('frontend.shop', ['sub_category_id' => $subcategory->id]) }}"
                        class="text-decoration-none d-block">
                        <div class="subcategory-card position-relative mx-auto">
                            <div class="subcategory-card-media">
                                @if ($subcategory->image)
                                    <img src="{{ $subcategory->image }}"
                                        alt="{{ $subcategory->name }}"
                                        class="img-fluid">
                                @else
                                    <img src="{{ asset('/images/demo.png') }}"
                                        alt="{{ $subcategory->name }}"
                                        class="img-fluid">
                                @endif
                            </div>

                            <div class="subcategory-card-title line-clamp-2 position-absolute">
                                {{ $subcategory->name }}
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

@push('scripts')
    @once
        <script src="{{ asset('admin/libs/owl.carousel/owl.carousel.min.js') }}"></script>
    @endonce
    <script>
        $(function() {
            const $carousel = $('.subcategory-carousel');

            if ($carousel.length && typeof $.fn.owlCarousel === 'function') {
                $carousel.owlCarousel({
                    loop: {{ $subCategories->count() > 6 ? 'true' : 'false' }},
                    margin: 16,
                    nav: true,
                    dots: true,
                    autoplay: true,
                    autoplayTimeout: 3000,
                    autoplayHoverPause: true,
                    smartSpeed: 700,
                    navText: [
                        '<i class="fa-solid fa-arrow-left"></i>',
                        '<i class="fa-solid fa-arrow-right"></i>'
                    ],
                    responsive: {
                        0: {
                            items: 3,
                            nav: false,
                            margin: 8
                        },
                        576: {
                            items: 3,
                            nav: false,
                            margin: 10
                        },
                        768: {
                            items: 4,
                            margin: 12
                        },
                        992: {
                            items: 5
                        },
                        1200: {
                            items: 8
                        }
                    }
                });
            }
        });
    </script>
@endpush
