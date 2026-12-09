@extends('welcome')
@section('content')
    <!-- Slider Header -->
    @include('partials.slider')
    <!-- SubCategories Section -->
    @include('partials.subcategories')
    <!-- Product Grid -->
    @include('partials.products')
    <!-- best sell Section -->
    {{-- @include('partials.best_sell') --}}
    <!-- new arrival Section -->
    {{-- @include('partials.new_arrival') --}}

    <!-- feature banner section -->
    {{-- @include('partials.banner') --}}

    <!-- Featured Section -->
    {{-- @include('partials.featured') --}}
    <!-- Customer Reviews Section -->
    {{-- @include('partials.review') --}}
    <!-- Newsletter Section -->
    @include('partials.newsletter')

    @section('js')
         <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Reviews Carousel Functionality
                const track = document.querySelector('.carousel-track');
                const items = document.querySelectorAll('.carousel-track > div');
                const prevBtnReview = document.querySelector('.carousel-btn.prev');
                const nextBtnReview = document.querySelector('.carousel-btn.next');
                const indicatorsReview = document.querySelectorAll('.carousel-indicator');

                if (track && items.length && prevBtnReview && nextBtnReview && indicatorsReview.length) {
                    let currentIndex = 0;
                    const getItemsPerView = () => Math.min(3, window.innerWidth < 768 ? 1 : window.innerWidth < 1024 ? 2 : 3);

                    function updateCarousel() {
                        const itemWidth = items[0].offsetWidth;
                        track.style.transform = `translateX(-${currentIndex * itemWidth}px)`;

                        indicatorsReview.forEach((indicator, index) => {
                            indicator.classList.toggle('active', index === currentIndex);
                        });
                    }

                    function nextSlide() {
                        const itemsPerView = getItemsPerView();
                        currentIndex = (currentIndex + 1) % (itemCount - itemsPerView + 1);
                        updateCarousel();
                    }

                    function prevSlide() {
                        const itemsPerView = getItemsPerView();
                        currentIndex = (currentIndex - 1 + (itemCount - itemsPerView + 1)) % (itemCount - itemsPerView + 1);
                        updateCarousel();
                    }

                    const itemCount = items.length;

                    nextBtnReview.addEventListener('click', nextSlide);
                    prevBtnReview.addEventListener('click', prevSlide);

                    indicatorsReview.forEach((indicator, index) => {
                        indicator.addEventListener('click', () => {
                            currentIndex = index;
                            updateCarousel();
                        });
                    });

                    setInterval(nextSlide, 5000);

                    window.addEventListener('resize', function() {
                        const itemsPerView = getItemsPerView();
                        currentIndex = Math.min(currentIndex, Math.max(0, itemCount - itemsPerView));
                        updateCarousel();
                    });
                }
            });
        </script>
    @endsection
@endsection
