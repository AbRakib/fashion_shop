<div id="shopResultsMeta" class="d-none" data-from="{{ $products->firstItem() ?? 0 }}" data-to="{{ $products->lastItem() ?? 0 }}" data-total="{{ $products->total() ?? $products->count() }}"></div>
@forelse ($products as $product)
    <div class="col-6 col-md-4 col-xl-3">
        @include('partials.product-card', ['product' => $product])
    </div>
@empty
    <div class="col-12"><div class="border rounded-3 p-5 text-center text-muted">No products are available right now.</div></div>
@endforelse
<div class="col-12 d-flex justify-content-center mt-4">{{ $products->links('pagination::bootstrap-5') }}</div>
