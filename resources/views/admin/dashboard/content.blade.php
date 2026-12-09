<div class="fashion-dashboard">
    <div class="fashion-stats">
        <div class="fashion-stat stat-pink"><div class="stat-icon"><i class="fa-solid fa-bag-shopping"></i></div><div><span>Total Sales</span><strong>$48,290</strong></div></div>
        <div class="fashion-stat stat-purple"><div class="stat-icon"><i class="fa-solid fa-cart-shopping"></i></div><div><span>Total Orders</span><strong>1,342</strong></div></div>
        <div class="fashion-stat stat-blue"><div class="stat-icon"><i class="fa-regular fa-user"></i></div><div><span>Total Customers</span><strong>18,420</strong></div></div>
        <div class="fashion-stat stat-peach"><div class="stat-icon"><i class="fa-solid fa-shirt"></i></div><div><span>Conversion Rate</span><strong>3.6%</strong></div></div>
    </div>
    <div class="fashion-main-grid">
        <section class="fashion-card sales-card">
            <div class="card-heading"><div><h2>Sales Overview</h2><div class="sales-total">$48,290 <span>↑ +18.4%</span> <small>vs. previous 30 days</small></div></div><span class="fashion-select">Sales <i class="fa-solid fa-chevron-down"></i></span></div>
            <div class="sales-chart" aria-label="Sample sales chart for January">
                <div class="chart-y"><span>5K</span><span>4K</span><span>3K</span><span>2K</span><span>1K</span><span>0</span></div>
                <div class="chart-plot"><svg viewBox="0 0 760 190" preserveAspectRatio="none" aria-hidden="true"><defs><linearGradient id="salesFill" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#a16cf5" stop-opacity=".35"/><stop offset="1" stop-color="#a16cf5" stop-opacity=".05"/></linearGradient></defs><path d="M0 160 C30 140 37 137 65 140 S103 123 125 129 S170 151 190 130 S220 96 245 108 S300 139 325 126 S365 103 395 92 S420 105 450 94 S480 84 505 68 S535 63 560 77 S590 93 610 80 S650 55 680 34 S710 42 760 50 L760 190 L0 190 Z" fill="url(#salesFill)"/><path d="M0 160 C30 140 37 137 65 140 S103 123 125 129 S170 151 190 130 S220 96 245 108 S300 139 325 126 S365 103 395 92 S420 105 450 94 S480 84 505 68 S535 63 560 77 S590 93 610 80 S650 55 680 34 S710 42 760 50" fill="none" stroke="#8b46fa" stroke-width="3" vector-effect="non-scaling-stroke"/></svg></div>
                <div class="chart-x"><span>Jan 1</span><span>Jan 5</span><span>Jan 9</span><span>Jan 13</span><span>Jan 17</span><span>Jan 21</span><span>Jan 25</span><span>Jan 29</span></div>
            </div>
        </section>
        <section class="fashion-card products-card"><div class="card-heading"><h2>Top Selling Products</h2><a href="{{ route('backend.product.index') }}">View All <span>→</span></a></div>
            @foreach ([['Oversized Blazer','427 sold','$89.00','insta-2.jpg'],['Ribbed Knit Top','398 sold','$39.00','insta-6.jpg'],['Wide-Leg Jeans','356 sold','$69.00','insta-4.jpg'],['Floral Midi Dress','321 sold','$79.00','insta-3.jpg']] as $product)
            <div class="fashion-product"><img src="{{ asset('images/insta/'.$product[3]) }}" alt=""><div><strong>{{ $product[0] }}</strong><span>{{ $product[1] }}</span></div><b>{{ $product[2] }}</b></div>
            @endforeach
        </section>
    </div>
    <div class="fashion-bottom-grid">
        <section class="fashion-card category-card"><h2>Sales by Category</h2><div class="category-content"><div class="donut"><div><strong>$48,290</strong><span>Total Sales</span></div></div><div class="category-legend">@foreach ([['Tops','32%','#9250ef'],['Dresses','24%','#fa96b1'],['Bottoms','18%','#8daffa'],['Outerwear','14%','#94e2a2'],['Accessories','7%','#ffda87'],['Others','5%','#dadbe4']] as $category)<div><i style="background:{{ $category[2] }}"></i><span>{{ $category[0] }}</span><b>{{ $category[1] }}</b></div>@endforeach</div></div></section>
        <section class="fashion-card recent-card"><div class="card-heading"><h2>Recent Orders</h2><a href="{{ route('backend.order.index') }}">View All <span>→</span></a></div><div class="table-responsive"><table class="fashion-table"><thead><tr><th>Order #</th><th>Customer</th><th>Items</th><th>Total</th><th>Status</th></tr></thead><tbody>@foreach ([['#SC10456','Emma Walker','3','$207.00','Shipped'],['#SC10455','Liam Carter','2','$129.00','Processing'],['#SC10454','Sophia Reed','4','$298.00','Shipped'],['#SC10453','Noah Brooks','1','$69.00','Pending']] as $order)<tr><td>{{ $order[0] }}</td><td>{{ $order[1] }}</td><td>{{ $order[2] }}</td><td>{{ $order[3] }}</td><td><span class="order-status status-{{ strtolower($order[4]) }}">{{ $order[4] }}</span></td></tr>@endforeach</tbody></table></div></section>
        <section class="collection-card"><div><h2>New<br>Collection</h2><p>Spring / Summer ’25</p><a href="{{ route('backend.product.index') }}">Manage Collection <span>→</span></a></div></section>
    </div>
    <p class="fashion-sample-note">Dashboard figures shown are sample data.</p>
</div>
