<div class="fashion-dashboard">
    <div class="fashion-stats">
        <div class="fashion-stat stat-peach"><div class="stat-icon"><i class="fa-solid fa-wallet"></i></div><div><span>Account Balance</span><strong>{{ currencyInfo()['symbol'] }} {{ number_format($dashboardStats['account_balance'], 2) }}</strong></div></div>
        <div class="fashion-stat stat-pink"><div class="stat-icon"><i class="fa-solid fa-bag-shopping"></i></div><div><span>Total Sales</span><strong>{{ currencyInfo()['symbol'] }} {{ number_format($dashboardStats['total_balance'], 2) }}</strong></div></div>
        <div class="fashion-stat stat-purple"><div class="stat-icon"><i class="fa-solid fa-cart-shopping"></i></div><div><span>Total Orders</span><strong>{{ number_format($dashboardStats['total_orders']) }}</strong></div></div>
        <div class="fashion-stat stat-blue"><div class="stat-icon"><i class="fa-regular fa-user"></i></div><div><span>Total Customers</span><strong>{{ number_format($dashboardStats['total_customers']) }}</strong></div></div>
    </div>
    <div class="fashion-main-grid">
        <section class="fashion-card sales-card" id="sales-overview" aria-busy="false">
            <div class="sales-overview-content">@include('admin.dashboard.sales-overview')</div>
            <p class="sales-overview-feedback small mt-2 mb-0" role="status" aria-live="polite" hidden></p>
        </section>
        <section class="fashion-card products-card"><div class="card-heading"><h2>Top Selling Products</h2><a href="{{ route('backend.product.index') }}">View All <span>→</span></a></div>
            @forelse ($topSellingProducts as $product)
            <div class="fashion-product"><img src="{{ $product->productImages->first()?->show_image ?? asset('images/default.png') }}" alt="{{ $product->name }}"><div><strong>{{ $product->name }}</strong><span>{{ number_format($product->sell_qty ?? 0) }} sold</span></div><b>{{ currencyInfo()['symbol'] }} {{ number_format($product->sell_price, 2) }}</b></div>
            @empty
            <p class="text-muted">No products available.</p>
            @endforelse
        </section>
    </div>
    <div class="fashion-bottom-grid">
        <section class="fashion-card category-card"><h2>Sales by Category</h2><div class="category-content"><div class="donut"><div><strong>$48,290</strong><span>Total Sales</span></div></div><div class="category-legend">@foreach ([['Tops','32%','#9250ef'],['Dresses','24%','#fa96b1'],['Bottoms','18%','#8daffa'],['Outerwear','14%','#94e2a2'],['Accessories','7%','#ffda87'],['Others','5%','#dadbe4']] as $category)<div><i style="background:{{ $category[2] }}"></i><span>{{ $category[0] }}</span><b>{{ $category[1] }}</b></div>@endforeach</div></div></section>
        <section class="fashion-card recent-card">
            <div class="card-heading"><h2>Recent Orders</h2><a href="{{ route('backend.order.index') }}">View All <span>→</span></a></div>
            <div class="table-responsive">
                <table class="fashion-table">
                    <thead><tr><th>Order #</th><th>Customer</th><th>Items</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($latestOrders as $order)
                            <tr>
                                <td>{{ $order->order_no }}</td>
                                <td>{{ $order->customer?->name ?? 'Guest' }}</td>
                                <td>{{ number_format($order->dashboard_items_count) }}</td>
                                <td>{{ currencyInfo()['symbol'] }} {{ number_format($order->total, 2) }}</td>
                                <td><span class="order-status badge bg-{{ $order->dashboard_status_class }}">{{ $order->dashboard_status_label }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">No orders yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>
