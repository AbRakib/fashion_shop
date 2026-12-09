@extends('welcome')
@section('content')
    <!-- Breadcrumb -->
    <section class="py-2 bg-light">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-secondary">Home</a></li>
                    <li class="breadcrumb-item active text-dark" aria-current="page">Collections</li>
                </ol>
            </nav>
        </div>
    </section>

    <!-- Hero Section -->
    <section class="py-5 bg-dark text-white text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Our Collections</h1>
            <p class="lead mb-4">Discover our carefully curated collections, each designed with a unique vision and crafted
                with exceptional attention to detail.</p>
        </div>
    </section>

    <!-- Collections Filter -->
    <section class="py-4 border-bottom">
        <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
            <h2 class="h4 fw-bold mb-3 mb-md-0">Explore Our Collections</h2>
            <div class="btn-group" role="group" aria-label="Collection filter">
                <button type="button" class="btn btn-outline-secondary active filter-btn">All Collections</button>
                <button type="button" class="btn btn-outline-secondary filter-btn">Seasonal</button>
                <button type="button" class="btn btn-outline-secondary filter-btn">Premium</button>
                <button type="button" class="btn btn-outline-secondary filter-btn">Essentials</button>
                <button type="button" class="btn btn-outline-secondary filter-btn">Limited Edition</button>
            </div>
        </div>
    </section>

    <!-- Featured Collections -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <!-- Collection Card Example -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card shadow-sm h-100 position-relative">
                        <span class="badge bg-success position-absolute m-2" style="z-index:10;">New</span>
                        <img src="https://images.unsplash.com/photo-1469334031218-e382a71b716b?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                            class="card-img-top" alt="Summer Collection">
                        <div
                            class="card-body text-white bg-dark bg-opacity-75 d-flex flex-column justify-content-end position-absolute bottom-0 w-100 p-3">
                            <h5 class="card-title fw-bold">Summer 2023</h5>
                            <p class="card-text small mb-2">Lightweight fabrics and vibrant colors for the sunny days ahead.
                            </p>
                            <a href="#" class="btn btn-light btn-sm text-dark">Explore Collection</a>
                        </div>
                    </div>
                </div>

                <!-- Repeat similar cards for Collection 2-6, just change images, titles, badges -->

            </div>
        </div>
    </section>

    <!-- Seasonal Spotlight -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-bold mb-3">Seasonal Spotlight</h2>
            <p class="text-center text-secondary mb-4">Discover our featured seasonal collections designed for the current
                weather and occasions.</p>
            <div class="row g-4">
                <!-- Spring Collection -->
                <div class="col-12 col-lg-6">
                    <div class="card shadow-sm h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1548536624-57d6ea8e8d96?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                                class="card-img-top" alt="Spring Collection">
                            <span class="badge bg-success position-absolute m-3">Spring Collection</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Spring Awakening</h5>
                            <p class="card-text text-secondary">Fresh pastels and lightweight layers perfect for
                                transitional weather. Our spring collection features breathable fabrics and versatile
                                pieces.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold">24 Items</span>
                                <a href="#" class="btn btn-dark btn-sm">View Collection</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Autumn Collection -->
                <div class="col-12 col-lg-6">
                    <div class="card shadow-sm h-100">
                        <div class="position-relative">
                            <img src="https://images.unsplash.com/photo-1548126032-079a0fb0099d?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                                class="card-img-top" alt="Autumn Collection">
                            <span class="badge bg-warning text-dark position-absolute m-3">Autumn Collection</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold">Autumn Hues</h5>
                            <p class="card-text text-secondary">Rich earth tones and cozy layers for crisp fall days. Warm
                                fabrics like wool and cashmere perfect for cooler months.</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold">18 Items</span>
                                <a href="#" class="btn btn-dark btn-sm">View Collection</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Limited Edition -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center fw-bold mb-3">Limited Edition</h2>
            <p class="text-center text-secondary mb-4">Exclusive collections available for a limited time only. Once they're
                gone, they're gone forever.</p>
            <div class="row g-4">
                <!-- Limited Edition 1 -->
                <div class="col-12 col-md-6">
                    <div class="card bg-dark text-white shadow-sm h-100 position-relative">
                        <span class="badge bg-danger position-absolute m-3">Limited Stock</span>
                        <div class="card-body d-flex flex-column">
                            <span class="text-secondary small">COLLABORATION</span>
                            <h5 class="card-title fw-bold my-2">Designer X Fashion Store</h5>
                            <p class="card-text text-secondary mb-3">An exclusive collaboration with renowned designer Elena
                                Rodriguez. Unique prints and custom detailing unavailable anywhere else.</p>
                            <div class="mb-3">
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-light" role="progressbar" style="width: 30%"></div>
                                </div>
                                <small>30% Sold</small>
                            </div>
                            <a href="#" class="btn btn-light text-dark mt-auto">Shop The Collection</a>
                        </div>
                    </div>
                </div>

                <!-- Limited Edition 2 -->
                <div class="col-12 col-md-6">
                    <div class="card bg-secondary text-white shadow-sm h-100 position-relative">
                        <span class="badge bg-warning text-dark position-absolute m-3">Last Chance</span>
                        <div class="card-body d-flex flex-column">
                            <span class="text-light small">ARCHIVE COLLECTION</span>
                            <h5 class="card-title fw-bold my-2">Vintage Revival</h5>
                            <p class="card-text text-light mb-3">Reissued classics from our archives, updated with modern
                                fits and sustainable materials. Back by popular demand for a limited time.</p>
                            <div class="mb-3">
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-light" role="progressbar" style="width: 75%"></div>
                                </div>
                                <small>75% Sold</small>
                            </div>
                            <a href="#" class="btn btn-light text-dark mt-auto">Shop The Collection</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Collection Features -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-bold mb-4">Why Shop Our Collections</h2>
            <div class="row g-4">
                <div class="col-12 col-md-4 text-center">
                    <div class="mb-3 rounded-circle bg-dark d-flex justify-content-center align-items-center mx-auto"
                        style="width:64px; height:64px;">
                        <i class="fas fa-palette text-white fs-4"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Curated Selections</h5>
                    <p class="text-secondary">Each collection is thoughtfully curated to ensure cohesive styling and
                        versatile pieces that work together seamlessly.</p>
                </div>
                <div class="col-12 col-md-4 text-center">
                    <div class="mb-3 rounded-circle bg-dark d-flex justify-content-center align-items-center mx-auto"
                        style="width:64px; height:64px;">
                        <i class="fas fa-award text-white fs-4"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Premium Quality</h5>
                    <p class="text-secondary">We use only the finest materials and craftsmanship, ensuring each piece
                        stands the test of time.</p>
                </div>
                <div class="col-12 col-md-4 text-center">
                    <div class="mb-3 rounded-circle bg-dark d-flex justify-content-center align-items-center mx-auto"
                        style="width:64px; height:64px;">
                        <i class="fas fa-leaf text-white fs-4"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Sustainable Practices</h5>
                    <p class="text-secondary">Our collections prioritize eco-friendly materials and ethical production
                        methods without compromising on style.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Filter buttons functionality
            const filterButtons = document.querySelectorAll('.filter-btn');

            filterButtons.forEach(button => {
                button.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterButtons.forEach(btn => btn.classList.remove('active'));

                    // Add active class to clicked button
                    this.classList.add('active');

                    // In a real implementation, you would filter the collections here
                    // For this demo, we'll just show an alert
                    const filterType = this.textContent;
                    console.log(`Filtering by: ${filterType}`);
                });
            });

            // Collection card hover effects
            const collectionCards = document.querySelectorAll('.collection-card');

            collectionCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px)';
                });

                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0)';
                });
            });

            // Add animation to elements as they come into view
            const observerOptions = {
                root: null,
                rootMargin: '0px',
                threshold: 0.1
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-fade-in');
                    }
                });
            }, observerOptions);

            // Observe all collection cards
            document.querySelectorAll('.collection-card').forEach(el => {
                observer.observe(el);
            });

            // Add CSS for fade-in animation
            const style = document.createElement('style');
            style.textContent = `
                .animate-fade-in {
                    animation: fadeInUp 0.6s ease-out forwards;
                }
                
                @keyframes fadeInUp {
                    from {
                        opacity: 0;
                        transform: translateY(30px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
@endsection
