@once
    <style>
        .hero-slider {
            background: transparent;
        }

        .hero-slider .carousel-inner,
        .hero-slider .carousel-item {
            aspect-ratio: 11 / 6;
            height: auto;
            min-height: auto;
        }

        .hero-slide-image {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: cover;
            transform: none;
        }

        @media (max-width: 767.98px) {
            .hero-slider .carousel-item {
                aspect-ratio: 11 / 6;
                height: auto;
                min-height: auto;
            }

            .hero-slide-image {
                width: 100%;
                height: 100%;
            }
        }
    </style>
@endonce

<section class="hero-slider">
    <div id="homeSlider" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
        @if ($sliders->count() > 1)
            <div class="carousel-indicators">
                @foreach ($sliders as $key => $slider)
                    <button type="button" data-bs-target="#homeSlider" data-bs-slide-to="{{ $key }}"
                        class="{{ $key === 0 ? 'active' : '' }}"
                        aria-current="{{ $key === 0 ? 'true' : 'false' }}"
                        aria-label="Slide {{ $key + 1 }}"></button>
                @endforeach
            </div>
        @endif

        <div class="carousel-inner">
            @foreach ($sliders as $key => $slider)
                <div class="carousel-item {{ $key === 0 ? 'active' : '' }}">
                    <img src="{{ $slider->show_image }}" class="hero-slide-image" alt="{{ $slider->title ?: 'Store banner' }}">
                </div>
            @endforeach
        </div>

        @if ($sliders->count() > 1)
            <button class="carousel-control-prev" type="button" data-bs-target="#homeSlider" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#homeSlider" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        @endif
    </div>
</section>
