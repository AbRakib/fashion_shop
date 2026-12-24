@extends('admin.layout')

@section('css')
@include('admin.accounting.report._table_styles')
@include('admin.accounting.report._product_filter_styles')
@endsection

@section('content')
<div class="product-report-card">
    <div class="product-report-body">
        <form method="GET" action="{{ route('backend.reports.stock') }}" class="row g-3 align-items-end mb-4 product-report-filter">
            <div class="col-md-4 stock-product-filter">
                <label for="product-filter" class="form-label">Product</label>
                <select id="product-filter" name="product_id" class="form-control">
                    <option value="">All Products</option>
                    @foreach ($productOptions as $option)
                        <option value="{{ $option->id }}" @selected((string) $selectedProduct === (string) $option->id)>{{ $option->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('backend.reports.stock') }}" class="btn btn-light border">Reset</a>
            </div>
        </form>
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <p class="product-report-note">Total is the cost value of available purchase batches (available quantity × purchase cost).</p>
        <div class="product-report-table-wrap">
            <table class="product-report-table">
                <thead><tr><th>SL</th><th>Product</th><th>Category</th><th class="text-center">Available Qty</th><th class="text-end">Total (Cost)</th></tr></thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $products->firstItem() + $loop->index }}</td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category->name ?? 'N/A' }}</td>
                            <td class="text-center">{{ rtrim(rtrim(number_format($product->available_qty, 2, '.', ''), '0'), '.') }}</td>
                            <td class="text-end">{{ number_format($product->stock_value ?? 0, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="report-empty">No products found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="product-report-footer">
            <div>Showing <strong>{{ $products->firstItem() ?? 0 }}</strong> to <strong>{{ $products->lastItem() ?? 0 }}</strong> of <strong>{{ $products->total() }}</strong> entries</div>
            @if ($products->hasPages())
                <nav class="product-report-pages" aria-label="Stock report pages">
                    @if ($products->onFirstPage()) <span aria-disabled="true">Previous</span> @else <a href="{{ $products->previousPageUrl() }}">Previous</a> @endif
                    @if ($products->hasMorePages()) <a href="{{ $products->nextPageUrl() }}">Next</a> @else <span aria-disabled="true">Next</span> @endif
                </nav>
            @endif
        </div>
    </div>
</div>
@endsection

@include('admin.accounting.report._product_filter_scripts')
