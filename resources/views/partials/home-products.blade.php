@forelse($featured as $product)
    @include('partials.product-card', ['product' => $product])
@empty
    <p>Products are coming soon.</p>
@endforelse
