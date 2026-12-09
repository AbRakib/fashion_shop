@extends('welcome')
@section('content')
    <!-- Breadcrumb -->
    <section class="py-4 bg-light">
        <div class="container">
            <nav class="d-flex text-small">
                <a href="{{ route('frontend.home') }}" class="text-muted text-decoration-none">Home</a>
                <span class="mx-2 text-secondary">/</span>
                <span class="text-dark">About</span>
            </nav>
        </div>
    </section>

    <!-- Hero Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-md-6">
                    <h1 class="display-4 fw-bold mb-3">Our Story</h1>
                    <p class="lead text-muted mb-3">
                        Founded in 2010, Fashion Store began as a small boutique with a simple mission: to provide
                        high-quality, timeless clothing that celebrates individuality and craftsmanship.
                    </p>
                    <p class="text-muted">
                        Today, we've grown into a global brand, but our commitment to premium materials, ethical production,
                        and timeless design remains unchanged.
                    </p>
                </div>
                <div class="col-md-6">
                    <div class="shadow rounded overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                            alt="Our Store" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm p-4 h-100">
                        <div class="rounded-circle bg-dark d-flex align-items-center justify-content-center mb-3"
                            style="width:64px; height:64px;">
                            <i class="fas fa-bullseye text-white fs-4"></i>
                        </div>
                        <h2 class="h4 fw-bold mb-3">Our Mission</h2>
                        <p class="text-muted mb-2">
                            To inspire confidence and self-expression through thoughtfully designed, high-quality clothing
                            that stands the test of time.
                        </p>
                        <p class="text-muted">
                            We believe fashion should be both beautiful and responsible, creating pieces that you'll love
                            for years, not just seasons.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm p-4 h-100">
                        <div class="rounded-circle bg-dark d-flex align-items-center justify-content-center mb-3"
                            style="width:64px; height:64px;">
                            <i class="fas fa-eye text-white fs-4"></i>
                        </div>
                        <h2 class="h4 fw-bold mb-3">Our Vision</h2>
                        <p class="text-muted mb-2">
                            To become the world's most respected fashion brand by setting new standards for quality,
                            sustainability, and customer experience.
                        </p>
                        <p class="text-muted">
                            We envision a future where fashion celebrates both personal style and planetary health.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Values -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="h3 text-center fw-bold mb-3">Our Values</h2>
            <p class="text-center text-muted mb-5">These principles guide everything we do, from design to delivery.</p>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                <div class="col">
                    <div class="card border-0 h-100 text-center p-3">
                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="width:80px; height:80px;">
                            <i class="fas fa-award fs-4"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Quality Craftsmanship</h3>
                        <p class="text-muted mb-0">We use premium materials and attention to detail in every stitch.</p>
                    </div>
                </div>
                <div class="col">
                    <div class="card border-0 h-100 text-center p-3">
                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="width:80px; height:80px;">
                            <i class="fas fa-leaf fs-4"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Sustainability</h3>
                        <p class="text-muted mb-0">We're committed to ethical sourcing and reducing our environmental
                            impact.</p>
                    </div>
                </div>
                <div class="col">
                    <div class="card border-0 h-100 text-center p-3">
                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="width:80px; height:80px;">
                            <i class="fas fa-heart fs-4"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Customer Focus</h3>
                        <p class="text-muted mb-0">Your satisfaction is our priority, from browsing to aftercare.</p>
                    </div>
                </div>
                <div class="col">
                    <div class="card border-0 h-100 text-center p-3">
                        <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mx-auto mb-3"
                            style="width:80px; height:80px;">
                            <i class="fas fa-lightbulb fs-4"></i>
                        </div>
                        <h3 class="h6 fw-bold mb-2">Innovation</h3>
                        <p class="text-muted mb-0">We constantly evolve to bring you fresh, timeless designs.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="h3 text-center fw-bold mb-3">Our Journey</h2>
            <p class="text-center text-muted mb-5">From humble beginnings to becoming a leading fashion destination.</p>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <!-- Timeline items -->
                    @foreach ([['year' => '2010', 'title' => 'The Beginning', 'desc' => 'Fashion Store opened its first boutique in New York City with a curated collection of timeless pieces and a commitment to exceptional quality.'], ['year' => '2014', 'title' => 'Going Online', 'desc' => 'We launched our e-commerce platform, bringing our carefully curated collections to customers across the United States.'], ['year' => '2017', 'title' => 'Sustainability Initiative', 'desc' => 'We committed to using 100% sustainable materials and ethical manufacturing practices across our entire supply chain.'], ['year' => '2020', 'title' => 'Global Expansion', 'desc' => 'We opened flagship stores in London, Tokyo, and Sydney, bringing our vision of timeless fashion to international markets.'], ['year' => '2023', 'title' => 'The Future', 'desc' => 'We continue to innovate with new sustainable materials and expand our collections while staying true to our core values.']] as $item)
                        <div class="d-flex mb-4 position-relative ps-4">
                            <div class="position-absolute start-0 top-0"
                                style="width:10px; height:10px; background-color:#000; border-radius:50%;"></div>
                            <div class="card border-0 shadow-sm p-3 w-100">
                                <span class="badge bg-dark mb-2">{{ $item['year'] }}</span>
                                <h3 class="h5 fw-bold mb-2">{{ $item['title'] }}</h3>
                                <p class="text-muted mb-0">{{ $item['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="h3 text-center fw-bold mb-3">Meet Our Team</h2>
            <p class="text-center text-muted mb-5">The passionate individuals behind our brand's success.</p>
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                @foreach ([
            ['name' => 'Sarah Johnson', 'role' => 'Founder & Creative Director', 'img' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 'desc' => 'With over 15 years in the fashion industry, Sarah\'s vision drives our brand\'s creative direction.'],
            ['name' => 'Michael Chen', 'role' => 'Head of Design', 'img' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 'desc' => 'Michael brings his expertise in textile design and sustainable fashion to our collections.'],
            ['name' => 'Emma Rodriguez', 'role' => 'Sustainability Director', 'img' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 'desc' => 'Emma ensures our brand maintains its commitment to ethical and sustainable practices.'],
            ['name' => 'David Wilson', 'role' => 'Operations Manager', 'img' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-1.2.1&auto=format&fit=crop&w=500&q=80', 'desc' => 'David oversees our global operations, ensuring seamless experiences for our customers.'],
        ] as $team)
                    <div class="col">
                        <div class="card border-0 shadow-sm h-100 text-center p-3">
                            <div class="rounded-circle overflow-hidden mx-auto mb-3" style="width:128px; height:128px;">
                                <img src="{{ $team['img'] }}" alt="{{ $team['name'] }}"
                                    class="img-fluid h-100 w-100 object-fit-cover">
                            </div>
                            <h3 class="h6 fw-bold mb-1">{{ $team['name'] }}</h3>
                            <p class="text-muted mb-2">{{ $team['role'] }}</p>
                            <p class="small text-muted mb-3">{{ $team['desc'] }}</p>
                            <div class="d-flex justify-content-center gap-2">
                                <a href="#" class="text-muted"><i class="fab fa-linkedin"></i></a>
                                <a href="#" class="text-muted"><i class="fab fa-instagram"></i></a>
                                <a href="#" class="text-muted"><i class="fab fa-twitter"></i></a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Sustainability Commitment -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-md-6">
                    <div class="shadow rounded overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80"
                            alt="Sustainable Materials" class="img-fluid">
                    </div>
                </div>
                <div class="col-md-6">
                    <h2 class="h4 fw-bold mb-3">Our Sustainability Commitment</h2>
                    <p class="text-muted mb-3">
                        We believe fashion should be beautiful inside and out. That's why we're committed to sustainable
                        practices throughout our supply chain.
                    </p>
                    <ul class="list-unstyled">
                        <li class="d-flex align-items-start mb-2">
                            <i class="fas fa-check text-success me-2 mt-1"></i>
                            <span>100% organic and recycled materials by 2025</span>
                        </li>
                        <li class="d-flex align-items-start mb-2">
                            <i class="fas fa-check text-success me-2 mt-1"></i>
                            <span>Carbon-neutral shipping and operations</span>
                        </li>
                        <li class="d-flex align-items-start mb-2">
                            <i class="fas fa-check text-success me-2 mt-1"></i>
                            <span>Ethical manufacturing with fair wages</span>
                        </li>
                        <li class="d-flex align-items-start mb-2">
                            <i class="fas fa-check text-success me-2 mt-1"></i>
                            <span>Packaging made from 100% recycled materials</span>
                        </li>
                    </ul>
                    <a href="#" class="btn btn-outline-dark mt-3">Learn More About Our Initiatives</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5 bg-dark text-white">
        <div class="container text-center">
            <h2 class="h4 fw-bold mb-3">Join Our Fashion Journey</h2>
            <p class="lead mb-3">Discover our collections and become part of our story.</p>
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                <a href="#" class="btn btn-light mb-2 mb-sm-0">Shop Now</a>
                <a href="#" class="btn btn-outline-light">Explore Collections</a>
            </div>
        </div>
    </section>
@endsection
