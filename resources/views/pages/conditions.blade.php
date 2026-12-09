@extends('welcome')
@section('content')
    <!-- Breadcrumb -->
    <section class="py-3 bg-light">
        <div class="container">
            <nav class="breadcrumb mb-0">
                <a class="breadcrumb-item text-secondary" href="{{ route('frontend.home') }}">Home</a>
                <span class="breadcrumb-item active text-dark">Legal & Privacy</span>
            </nav>
        </div>
    </section>

    <!-- Page Header -->
    <section class="py-5 bg-secondary bg-opacity-10 text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Legal & Privacy</h1>
            <p class="lead mb-0">Your trust is important to us. This page outlines our policies regarding your data,
                purchases, and rights as a customer.</p>
        </div>
    </section>

    <!-- Legal Content -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">

                <!-- Sidebar Navigation -->
                <div class="col-lg-3">
                    <div class="card p-3 sticky-top" style="top: 2rem;">
                        <h5 class="fw-bold mb-3">Legal Documents</h5>
                        <nav class="nav flex-column">
                            <a href="#" class="nav-link active d-flex align-items-center mb-2" data-tab="privacy">
                                <i class="fas fa-shield-alt me-2 text-secondary"></i> Privacy Policy
                            </a>
                            <a href="#" class="nav-link d-flex align-items-center mb-2" data-tab="terms">
                                <i class="fas fa-file-contract me-2 text-secondary"></i> Terms of Service
                            </a>
                            <a href="#" class="nav-link d-flex align-items-center mb-2" data-tab="returns">
                                <i class="fas fa-undo-alt me-2 text-secondary"></i> Return Policy
                            </a>
                            <a href="#" class="nav-link d-flex align-items-center mb-2" data-tab="shipping">
                                <i class="fas fa-shipping-fast me-2 text-secondary"></i> Shipping Policy
                            </a>
                            <a href="#" class="nav-link d-flex align-items-center mb-2" data-tab="cookies">
                                <i class="fas fa-cookie-bite me-2 text-secondary"></i> Cookie Policy
                            </a>
                            <a href="#" class="nav-link d-flex align-items-center mb-2" data-tab="intellectual">
                                <i class="fas fa-copyright me-2 text-secondary"></i> Intellectual Property
                            </a>
                        </nav>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="col-lg-9">

                    <!-- Privacy Policy -->
                    <div class="tab-content active" id="privacy">
                        <div class="card p-4 mb-4">
                            <h2 class="h4 fw-bold mb-3">Privacy Policy</h2>
                            <p class="text-muted mb-3">Last updated: June 15, 2023</p>

                            <div class="mb-4">
                                <h5 class="fw-bold mb-2">1. Information We Collect</h5>
                                <p class="text-muted mb-2">We collect information you provide directly to us when you:</p>
                                <ul class="list-unstyled ps-3 text-muted">
                                    <li>• Create an account or make a purchase</li>
                                    <li>• Subscribe to our newsletter</li>
                                    <li>• Contact our customer service team</li>
                                    <li>• Participate in surveys or promotions</li>
                                </ul>
                                <p class="text-muted">This may include your name, email, shipping address, payment info, and
                                    purchase history.</p>
                            </div>

                            <div class="mb-4">
                                <h5 class="fw-bold mb-2">2. How We Use Your Information</h5>
                                <ul class="list-unstyled ps-3 text-muted">
                                    <li>• Process and fulfill your orders</li>
                                    <li>• Communicate about orders, products, and promotions</li>
                                    <li>• Improve website and customer experience</li>
                                    <li>• Detect and prevent fraud</li>
                                    <li>• Comply with legal obligations</li>
                                </ul>
                            </div>

                            <div class="mb-4">
                                <h5 class="fw-bold mb-2">3. Information Sharing</h5>
                                <p class="text-muted mb-2">We do not sell your personal information. We may share with:</p>
                                <ul class="list-unstyled ps-3 text-muted">
                                    <li>• Service providers (payment, shipping, marketing)</li>
                                    <li>• Legal authorities when required</li>
                                    <li>• Business partners during mergers/acquisitions</li>
                                </ul>
                            </div>

                            <div class="mb-4">
                                <h5 class="fw-bold mb-2">4. Your Rights</h5>
                                <ul class="list-unstyled ps-3 text-muted">
                                    <li>• Access and update personal info</li>
                                    <li>• Request deletion</li>
                                    <li>• Opt-out of marketing</li>
                                    <li>• Request copy of data</li>
                                </ul>
                                <p class="text-muted">Contact us at privacy@fashionstore.com to exercise your rights.</p>
                            </div>

                            <div class="mb-4">
                                <h5 class="fw-bold mb-2">5. Data Security</h5>
                                <p class="text-muted">We implement security measures including SSL encryption to protect
                                    your data.</p>
                            </div>

                            <div>
                                <h5 class="fw-bold mb-2">6. Changes to This Policy</h5>
                                <p class="text-muted">Updates will be posted on this page with a new "Last updated" date.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Terms of Service -->
                    <div class="tab-content" id="terms">
                        <div class="card p-4 mb-4">
                            <h2 class="h4 fw-bold mb-3">Terms of Service</h2>
                            <p class="text-muted mb-3">Last updated: June 15, 2023</p>
                            <p class="text-muted">Full terms content goes here…</p>
                        </div>
                    </div>

                    <!-- Return Policy -->
                    <div class="tab-content" id="returns">
                        <div class="card p-4 mb-4">
                            <h2 class="h4 fw-bold mb-3">Return Policy</h2>
                            <p class="text-muted mb-3">Last updated: June 15, 2023</p>
                            <p class="text-muted">Return policy content goes here…</p>
                        </div>
                    </div>

                    <!-- Shipping Policy -->
                    <div class="tab-content" id="shipping">
                        <div class="card p-4 mb-4">
                            <h2 class="h4 fw-bold mb-3">Shipping Policy</h2>
                            <p class="text-muted mb-3">Last updated: June 15, 2023</p>
                            <p class="text-muted">Shipping policy content goes here…</p>
                        </div>
                    </div>

                    <!-- Cookie Policy -->
                    <div class="tab-content" id="cookies">
                        <div class="card p-4 mb-4">
                            <h2 class="h4 fw-bold mb-3">Cookie Policy</h2>
                            <p class="text-muted mb-3">Last updated: June 15, 2023</p>
                            <p class="text-muted">Cookie policy content goes here…</p>
                        </div>
                    </div>

                    <!-- Intellectual Property -->
                    <div class="tab-content" id="intellectual">
                        <div class="card p-4 mb-4">
                            <h2 class="h4 fw-bold mb-3">Intellectual Property</h2>
                            <p class="text-muted mb-3">Last updated: June 15, 2023</p>
                            <p class="text-muted">Intellectual property content goes here…</p>
                        </div>
                    </div>

                    <!-- Back to Top -->
                    <div class="text-center mt-3">
                        <button class="btn btn-dark">
                            <i class="fas fa-arrow-up me-2"></i> Back to Top
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Contact Legal -->
    <section class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="h4 fw-bold mb-3">Questions About Our Policies?</h2>
            <p class="text-muted mb-4">If you have any questions about our legal policies or how we handle your
                information, please contact our legal team.</p>
            <div class="d-flex justify-content-center gap-2 flex-wrap">
                <a href="mailto:legal@fashionstore.com" class="btn btn-dark">Email Legal Team</a>
                <a href="tel:+12125551234" class="btn btn-outline-dark">Call +1 (212) 555-1234</a>
            </div>
        </div>
    </section>
@endsection
@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tab navigation functionality
            const navItems = document.querySelectorAll('.nav-item');
            const tabContents = document.querySelectorAll('.tab-content');

            navItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    e.preventDefault();

                    const tabId = this.getAttribute('data-tab');

                    // Remove active class from all nav items and tab contents
                    navItems.forEach(nav => nav.classList.remove('active'));
                    tabContents.forEach(content => content.classList.remove('active'));

                    // Add active class to clicked nav item and corresponding tab content
                    this.classList.add('active');
                    document.getElementById(tabId).classList.add('active');

                    // Scroll to top of the content
                    document.getElementById(tabId).scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                });
            });

            // Back to top functionality
            const backToTopBtn = document.querySelector('.back-to-top');

            backToTopBtn.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Show/hide back to top button based on scroll position
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTopBtn.style.display = 'inline-flex';
                } else {
                    backToTopBtn.style.display = 'inline-flex';
                }
            });

            // Add subtle animation to legal sections as they come into view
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

            // Observe all legal sections
            document.querySelectorAll('.legal-section').forEach(el => {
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
                        transform: translateY(20px);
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
