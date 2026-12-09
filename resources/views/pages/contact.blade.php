@extends('welcome')
@section('content')
    <!-- Breadcrumb -->
    <section class="py-3 bg-light">
        <div class="container">
            <nav class="breadcrumb mb-0">
                <a class="breadcrumb-item text-secondary" href="{{ route('frontend.home') }}">Home</a>
                <span class="breadcrumb-item active text-dark">Contact</span>
            </nav>
        </div>
    </section>

    <!-- Page Header -->
    <section class="py-5 bg-secondary bg-opacity-10 text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-3">Get In Touch</h1>
            <p class="lead mb-4">We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">

                <!-- Contact Form -->
                <div class="col-lg-6">
                    <h2 class="h3 fw-bold mb-4">Send Us a Message</h2>
                    <form class="row g-3">
                        <div class="col-md-6">
                            <label for="first-name" class="form-label">First Name *</label>
                            <input type="text" class="form-control" id="first-name" placeholder="John" required>
                        </div>
                        <div class="col-md-6">
                            <label for="last-name" class="form-label">Last Name *</label>
                            <input type="text" class="form-control" id="last-name" placeholder="Doe" required>
                        </div>
                        <div class="col-12">
                            <label for="email" class="form-label">Email Address *</label>
                            <input type="email" class="form-control" id="email" placeholder="your@email.com" required>
                        </div>
                        <div class="col-12">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" placeholder="+1 (555) 123-4567">
                        </div>
                        <div class="col-12">
                            <label for="subject" class="form-label">Subject *</label>
                            <select id="subject" class="form-select" required>
                                <option value="">Select a subject</option>
                                <option value="general">General Inquiry</option>
                                <option value="product">Product Question</option>
                                <option value="order">Order Issue</option>
                                <option value="return">Return & Exchange</option>
                                <option value="wholesale">Wholesale Inquiry</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="message" class="form-label">Message *</label>
                            <textarea id="message" rows="6" class="form-control" placeholder="How can we help you?" required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-dark w-100">Send Message</button>
                        </div>
                    </form>
                </div>

                <!-- Contact Information -->
                <div class="col-lg-6">
                    <h2 class="h3 fw-bold mb-4">Contact Information</h2>

                    <div class="mb-3 card p-3">
                        <div class="d-flex align-items-start">
                            <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                style="width:50px; height:50px;">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div>
                                <h5 class="mb-1">Our Store</h5>
                                <p class="mb-0 text-muted">123 Fashion Street, New York, NY 10001</p>
                                <p class="mb-0 text-muted">United States</p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 card p-3">
                        <div class="d-flex align-items-start">
                            <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                style="width:50px; height:50px;">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <h5 class="mb-1">Phone Number</h5>
                                <p class="mb-0 text-muted">+1 (212) 555-1234</p>
                                <p class="mb-0 text-muted">Mon-Fri: 9am-6pm EST</p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3 card p-3">
                        <div class="d-flex align-items-start">
                            <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                style="width:50px; height:50px;">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <h5 class="mb-1">Email Address</h5>
                                <p class="mb-0 text-muted">support@fashionstore.com</p>
                                <p class="mb-0 text-muted">We respond within 24 hours</p>
                            </div>
                        </div>
                    </div>

                    <!-- Store Hours -->
                    <div class="card p-3">
                        <h5 class="mb-3">Store Hours</h5>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Monday - Friday</span>
                            <span class="fw-medium">9:00 AM - 8:00 PM</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Saturday</span>
                            <span class="fw-medium">10:00 AM - 7:00 PM</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Sunday</span>
                            <span class="fw-medium">11:00 AM - 6:00 PM</span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="h3 fw-bold mb-4">Find Our Store</h2>
            <div class="d-flex align-items-center justify-content-center bg-secondary bg-opacity-25 rounded"
                style="height:400px;">
                <div>
                    <i class="fas fa-map-marked-alt text-secondary fs-1 mb-2"></i>
                    <p class="text-muted mb-0">Interactive Map Would Appear Here</p>
                    <small class="text-muted">123 Fashion Street, New York, NY 10001</small>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="h3 text-center fw-bold mb-5">Frequently Asked Questions</h2>
            <div class="row g-4 justify-content-center">

                <div class="col-md-6">
                    <div class="card p-3 shadow-sm">
                        <h5 class="fw-medium mb-2">What is your return policy?</h5>
                        <p class="text-muted mb-0">We offer a 30-day return policy for all items in original condition with
                            tags attached. Sale items are final sale.</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3 shadow-sm">
                        <h5 class="fw-medium mb-2">How long does shipping take?</h5>
                        <p class="text-muted mb-0">Standard shipping takes 3-5 business days. Express shipping is available
                            for 1-2 business day delivery.</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3 shadow-sm">
                        <h5 class="fw-medium mb-2">Do you offer international shipping?</h5>
                        <p class="text-muted mb-0">Yes, we ship to over 50 countries worldwide. Shipping costs and delivery
                            times vary by location.</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3 shadow-sm">
                        <h5 class="fw-medium mb-2">How can I track my order?</h5>
                        <p class="text-muted mb-0">Once your order ships, you'll receive a tracking number via email to
                            monitor your package's journey.</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3 shadow-sm">
                        <h5 class="fw-medium mb-2">Do you have physical stores?</h5>
                        <p class="text-muted mb-0">We have flagship stores in New York, Los Angeles, and Chicago. Visit our
                            store locator for addresses and hours.</p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card p-3 shadow-sm">
                        <h5 class="fw-medium mb-2">Can I modify or cancel my order?</h5>
                        <p class="text-muted mb-0">Orders can be modified or cancelled within 1 hour of placement. Contact
                            us immediately for assistance.</p>
                    </div>
                </div>

            </div>
            <div class="text-center mt-4">
                <a href="#" class="text-dark fw-medium text-decoration-none">
                    View All FAQs <i class="fas fa-chevron-right ms-1"></i>
                </a>
            </div>
        </div>
    </section>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Form validation
            const contactForm = document.querySelector('form');
            const firstName = document.getElementById('first-name');
            const lastName = document.getElementById('last-name');
            const email = document.getElementById('email');
            const subject = document.getElementById('subject');
            const message = document.getElementById('message');

            contactForm.addEventListener('submit', function(e) {
                let isValid = true;

                // Reset error states
                document.querySelectorAll('.form-input').forEach(input => {
                    input.classList.remove('border-red-500');
                });

                // Validate first name
                if (!firstName.value.trim()) {
                    firstName.classList.add('border-red-500');
                    isValid = false;
                }

                // Validate last name
                if (!lastName.value.trim()) {
                    lastName.classList.add('border-red-500');
                    isValid = false;
                }

                // Validate email
                if (!email.value.trim() || !isValidEmail(email.value)) {
                    email.classList.add('border-red-500');
                    isValid = false;
                }

                // Validate subject
                if (!subject.value) {
                    subject.classList.add('border-red-500');
                    isValid = false;
                }

                // Validate message
                if (!message.value.trim()) {
                    message.classList.add('border-red-500');
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                    alert('Please fill in all required fields correctly.');
                } else {
                    // In a real implementation, you would submit the form here
                    e.preventDefault();
                    alert('Thank you for your message! We will get back to you soon.');
                    contactForm.reset();
                }
            });

            function isValidEmail(email) {
                const re =
                    /^(([^<>()\[\]\\.,;:\s@"]+(\.[^<>()\[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
                return re.test(String(email).toLowerCase());
            }

            // Add focus effects to form inputs
            document.querySelectorAll('.form-input').forEach(input => {
                input.addEventListener('focus', function() {
                    this.classList.add('border-black');
                });

                input.addEventListener('blur', function() {
                    this.classList.remove('border-black');
                });
            });
        });
    </script>
@endsection
