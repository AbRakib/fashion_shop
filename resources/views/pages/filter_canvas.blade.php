<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="offcanvasRightLabel">Filter Products</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <form id="shopFilterForm" class="filter-section p-3">
            <input type="hidden" name="sub_category_id" value="{{ request('sub_category_id') }}">

            <div class="mb-4">
                <label for="shopCategoryFilter" class="form-label fw-semibold">Category</label>
                <select class="form-select" id="shopCategoryFilter" name="category_id">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="priceRange" class="form-label fw-semibold">Amount</label>
                <input type="range" class="form-range" min="0" max="{{ max(100, (int) ceil($maxShopPrice)) }}"
                    step="10" id="priceRange" name="max_amount" value="{{ max(100, (int) ceil($maxShopPrice)) }}">
                <div class="d-flex justify-content-between">
                    <span>0 TK</span>
                    <span>{{ number_format(max(100, (int) ceil($maxShopPrice))) }} TK</span>
                </div>
            </div>

            <div class="mb-4">
                <label for="shopSortFilter" class="form-label fw-semibold">Sort By Amount</label>
                <select class="form-select" id="shopSortFilter" name="sort">
                    <option value="">Newest</option>
                    <option value="price_low_to_high">Low to High</option>
                    <option value="price_high_to_low">High to Low</option>
                </select>
            </div>

            <div class="d-flex align-items-center justify-content-between mt-3">
                <button type="submit" class="btn btn-primary">Apply Filters</button>
                <button type="button" id="resetShopFilters" class="btn btn-outline-secondary">Reset</button>
            </div>
        </form>
    </div>
</div>
