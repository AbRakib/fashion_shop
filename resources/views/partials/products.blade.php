<section class="bg-light py-md-5 py-2">
    <div class="container">
        @forelse ($homeCategorySections as $category)
            <div class="{{ !$loop->first ? 'mt-5' : '' }}">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <p class="h5 mb-1">{{ $category->name }}</p>
                        <p class="text-muted mb-0">Latest products from this category</p>
                    </div>
                    <a href="{{ route('frontend.shop', ['category_id' => $category->id]) }}"
                        class="btn btn-sm btn-outline-secondary">
                        View All
                    </a>
                </div>

                <div class="row g-3">
                    @include('partials.render._products', ['products' => $category->latestProducts])
                </div>
            </div>
        @empty
            <div class="border rounded-3 bg-white p-5 text-center text-muted">
                No products are available right now.
            </div>
        @endforelse
    </div>
</section>
