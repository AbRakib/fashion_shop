@if ($reviews->isNotEmpty())
    <section class="shop-section customer-reviews" aria-labelledby="customer-reviews-heading">
        <div class="shop-section-heading">
            <div>
                <h2 id="customer-reviews-heading">Customer Reviews</h2>
                <p>Hear what our customers have to say.</p>
            </div>
        </div>
        <div class="customer-reviews-grid owl-carousel">
            @foreach ($reviews as $review)
                <article class="customer-review-card">
                    <span class="customer-review-quote" aria-hidden="true">“</span>
                    <h3>{{ $review->title }}</h3>
                    <p>{{ $review->review_text }}</p>
                    <div class="customer-review-author">
                        <span class="customer-review-avatar" aria-hidden="true">{{ mb_substr($review->customer_name, 0, 1) }}</span>
                        <strong>{{ $review->customer_name }}</strong>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif
