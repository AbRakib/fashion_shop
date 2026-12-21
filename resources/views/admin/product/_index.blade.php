<div class="table-responsive">
    <table class="product-table">
        <thead><tr><th>ID</th><th>Product</th><th>Cost / Sell Price</th><th>Stock</th><th>Publish</th><th>Action</th></tr></thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>#{{ $product->id }}</td>
                    <td><div class="product-person">
                        <img src="{{ $product->productImages->first()->show_image ?? asset('/images/default.png') }}" alt="">
                        <div><strong>{{ $product->name }}</strong><small>Category: {{ optional($product->category)->name ?? 'N/A' }} · SKU: {{ $product->sku ?: 'N/A' }}</small></div>
                    </div></td>
                    <td><span class="product-value">Cost: {{ $product->cost_price }}</span><span class="product-muted product-sell-price">Sell Price: {{ $product->sell_price }}</span></td>
                    <td><span class="product-value product-stock">Stock: {{ $product->available_qty }}</span><span class="product-muted">Unit: {{ optional($product->unit)->name ?? 'N/A' }}</span></td>
                    <td><div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" aria-label="Publish {{ $product->name }}" @checked($product->is_published == $product::IS_PUBLISHED_YES) onclick="publishItem({{ $product->id }}, {{ $product->is_published }})">
                    </div></td>
                    <td><div class="product-actions">
                        <a href="{{ route('backend.product.edit', $product->id) }}" class="product-action" aria-label="Edit {{ $product->name }}" title="Edit"><i class="fa-solid fa-pen"></i></a>
                        <button type="button" class="product-action delete" onclick="deleteItem({{ $product->id }})" aria-label="Delete {{ $product->name }}" title="Delete"><i class="fa-regular fa-trash-can"></i></button>
                    </div></td>
                </tr>
            @empty
                <tr><td colspan="6" class="product-empty">No products found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="product-footer">
    <div>Showing {{ $products->firstItem() ?? 0 }} to {{ $products->lastItem() ?? 0 }} of <strong>{{ $products->total() }}</strong> products</div>
    @if ($products->hasPages())
        <nav class="product-pages" aria-label="Product pages">
            <button type="button" data-href="{{ $products->previousPageUrl() }}" onclick="getPaginatedData(this)" {{ $products->onFirstPage() ? 'disabled' : '' }} aria-label="Previous page">‹</button>
            @php $start = max(1, $products->currentPage() - 2); $end = min($products->lastPage(), $products->currentPage() + 2); @endphp
            @if ($start > 1)<button type="button" data-href="{{ $products->url(1) }}" onclick="getPaginatedData(this)">1</button>@if ($start > 2)<span>…</span>@endif @endif
            @for ($page = $start; $page <= $end; $page++)
                <button type="button" class="{{ $page == $products->currentPage() ? 'active' : '' }}" data-href="{{ $products->url($page) }}" onclick="getPaginatedData(this)" {{ $page == $products->currentPage() ? 'aria-current=page' : '' }}>{{ $page }}</button>
            @endfor
            @if ($end < $products->lastPage()) @if ($end < $products->lastPage() - 1)<span>…</span>@endif <button type="button" data-href="{{ $products->url($products->lastPage()) }}" onclick="getPaginatedData(this)">{{ $products->lastPage() }}</button>@endif
            <button type="button" data-href="{{ $products->nextPageUrl() }}" onclick="getPaginatedData(this)" {{ $products->hasMorePages() ? '' : 'disabled' }} aria-label="Next page">›</button>
        </nav>
    @endif
</div>
