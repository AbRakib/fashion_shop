@extends('admin.layout')

@section('css')
@include('admin.accounting.report._table_styles')
@include('admin.accounting.report._product_filter_styles')
@endsection

@section('content')
<div class="product-report-card">
    <div class="product-report-body">
        <form method="GET" action="{{ route('backend.reports.product_wise') }}" class="row g-3 align-items-end mb-4 product-report-filter">
            <div class="col-md-3 stock-product-filter">
                <label for="product-filter" class="form-label">Product</label>
                <select id="product-filter" name="product_id" class="form-control">
                    <option value="">All Products</option>
                    @foreach ($productOptions as $option)
                        <option value="{{ $option->id }}" @selected((string) $selectedProduct === (string) $option->id)>{{ $option->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="start-date" class="form-label">Start Date</label>
                <input id="start-date" type="date" name="start_date" value="{{ $startDate }}" class="form-control">
            </div>
            <div class="col-md-3">
                <label for="end-date" class="form-label">End Date</label>
                <input id="end-date" type="date" name="end_date" value="{{ $endDate }}" class="form-control">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('backend.reports.product_wise') }}" class="btn btn-light border">Reset</a>
            </div>
        </form>
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <p class="product-report-note">Discount is the order-level discount and may appear on multiple rows. Product totals are before order discounts and shipping.</p>
        <div class="product-report-table-wrap">
            <table class="product-report-table">
                <thead><tr><th>SL</th><th>Order Number</th><th>Product</th><th class="text-center">Qty</th><th class="text-center">Price</th><th class="text-center">Discount (Order)</th><th class="text-end">Total</th></tr></thead>
                <tbody>
                    @forelse ($items as $item)
                        <tr>
                            <td>{{ $items->firstItem() + $loop->index }}</td>
                            <td class="report-order-number">#ORD-{{ $item->order_no }}</td>
                            <td>{{ $item->product_name ?? 'Product #' . $item->product_id }}</td>
                            <td class="text-center">{{ rtrim(rtrim(number_format($item->qty, 2, '.', ''), '0'), '.') }}</td>
                            <td class="text-center">{{ number_format($item->sell_price, 2) }}</td>
                            <td class="text-center">{{ number_format($item->discount, 2) }}</td>
                            <td class="text-end">{{ number_format($item->total_amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="report-empty">No products found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="product-report-footer">
            <div>Showing <strong>{{ $items->firstItem() ?? 0 }}</strong> to <strong>{{ $items->lastItem() ?? 0 }}</strong> of <strong>{{ $items->total() }}</strong> entries</div>
            @if ($items->hasPages())
                <nav class="product-report-pages" aria-label="Report pages">
                    @if ($items->onFirstPage()) <span aria-disabled="true">Previous</span> @else <a href="{{ $items->previousPageUrl() }}">Previous</a> @endif
                    @if ($items->hasMorePages()) <a href="{{ $items->nextPageUrl() }}">Next</a> @else <span aria-disabled="true">Next</span> @endif
                </nav>
            @endif
        </div>
    </div>
</div>
@endsection

@include('admin.accounting.report._product_filter_scripts')
