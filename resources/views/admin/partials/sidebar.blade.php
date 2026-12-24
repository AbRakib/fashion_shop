<div class="vertical-menu">
    <div class="navbar-brand-box">
        <a href="{{ route('backend.dashboard') }}" class="logo logo-dark">
            <img src="{{ $global_company?->show_image ?: asset('admin/images/default_logo.webp') }}" alt="{{ $global_company?->name ?: 'Company logo' }}" style="max-width: 175px; max-height: 48px; width: auto; height: auto; object-fit: contain;">
        </a>

        <a href="{{ route('backend.dashboard') }}" class="logo logo-light">
            <img src="{{ $global_company?->show_image ?: asset('admin/images/default_logo.webp') }}" alt="{{ $global_company?->name ?: 'Company logo' }}" style="max-width: 175px; max-height: 48px; width: auto; height: auto; object-fit: contain;">
        </a>
    </div>
    <div data-simplebar class="sidebar-menu-scroll">
        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">
                <li>
                    <a href="{{ route('backend.dashboard') }}" class="{{ request()->routeIs('backend.dashboard') ? 'active' : '' }}">
                        <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                        <span>Dashboard</span>
                    </a>
                </li>
                
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 4h2l2 11h11l2-8H6M9 20h.01M17 20h.01"/></svg>
                        <span>Sales & Payments</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('backend.order.index') }}"><i class="fa-solid fa-receipt submenu-icon" aria-hidden="true"></i><span>Orders</span></a></li>
                        <li><a href="{{ route('backend.customer.index') }}"><i class="fa-solid fa-user submenu-icon" aria-hidden="true"></i><span>Customer</span></a></li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16v13H4zM8 7V5a4 4 0 0 1 8 0v2"/></svg>
                        <span>Purchase</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li>
                            <a href="{{ route('backend.purchase.index') }}"><i class="fa-solid fa-bag-shopping submenu-icon" aria-hidden="true"></i><span>Purchase Items</span></a>
                        </li>
                        <li>
                            <a href="{{ route('backend.purchase.supplier.index') }}"><i class="fa-solid fa-truck submenu-icon" aria-hidden="true"></i><span>Supplier</span></a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m12 3 9 5v8l-9 5-9-5V8l9-5ZM3 8l9 5 9-5M12 13v8"/></svg>
                        <span>Products</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('backend.product.index') }}"><i class="fa-solid fa-box submenu-icon" aria-hidden="true"></i><span>Products</span></a></li>
                        <li><a href="{{ route('backend.categories.index') }}"><i class="fa-solid fa-layer-group submenu-icon" aria-hidden="true"></i><span>Categories</span></a></li>
                        <li><a href="{{ route('backend.subcategories.index') }}"><i class="fa-solid fa-folder-tree submenu-icon" aria-hidden="true"></i><span>Sub Categories</span></a></li>
                        <li><a href="{{ route('backend.units.index') }}"><i class="fa-solid fa-ruler submenu-icon" aria-hidden="true"></i><span>Units</span></a></li>
                        <li><a href="{{ route('backend.variations.index') }}"><i class="fa-solid fa-sliders submenu-icon" aria-hidden="true"></i><span>Variation</span></a></li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="15" rx="2"/><path d="M3 9h18M16 15h2"/></svg>
                        <span>Accounting</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('backend.accounting.cash_in.index') }}"><i class="fa-solid fa-arrow-down submenu-icon" aria-hidden="true"></i><span>Cash In</span></a></li>
                        <li><a href="{{ route('backend.accounting.cash_out.index') }}"><i class="fa-solid fa-arrow-up submenu-icon" aria-hidden="true"></i><span>Cash Out</span></a></li>
                        <li><a href="{{ route('backend.accounting.chart_of_accounts.index') }}"><i class="fa-solid fa-wallet submenu-icon" aria-hidden="true"></i><span>Accounts</span></a></li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 20V13M9 20V9M14 20V4M19 20V11"/></svg>
                        <span>Reports</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        {{-- <li><a href="ecommerce-products.html">Account Transaction</a></li>
                        <li><a href="ecommerce-orders.html">Stock Report</a></li> --}}
                        <li><a href="{{ route('backend.reports.profit_loss') }}"><i class="fa-solid fa-chart-line submenu-icon" aria-hidden="true"></i><span>Profit & Loss Report</span></a></li>
                        <li><a href="{{ route('backend.reports.product_wise') }}"><i class="fa-solid fa-box submenu-icon" aria-hidden="true"></i><span>Product Wise Report</span></a></li>
                        <li><a href="{{ route('backend.reports.stock') }}"><i class="fa-solid fa-boxes-stacked submenu-icon" aria-hidden="true"></i><span>Stock Report</span></a></li>
                    </ul>
                </li>

                
                <li><a href="{{ route('backend.outlets.index') }}" class="waves-effect"><svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 10h18M5 10v10h14V10M4 10l1-6h14l1 6M9 20v-6h6v6"/></svg><span>Outlets</span></a></li>
                <li><a href="{{ route('backend.page.index') }}" class="waves-effect"><svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 3h10l4 4v14H5zM14 3v5h5M8 12h8M8 16h8"/></svg><span>Pages</span></a></li>
                <li><a href="{{ route('backend.customer-review.index') }}" class="waves-effect"><svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.5 8.5 0 0 1-8.5 8.5 9 9 0 0 1-3.5-.7L4 21l1.7-4.5A8.5 8.5 0 1 1 21 11.5Z"/><path d="M8 10h9M8 14h6"/></svg><span>Customer Review</span></a></li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M19 13.5v-3l-2-.6-.6-1.4 1-1.9-2.1-2.1-1.9 1L12 4l-1.4.5-1.9-1-2.1 2.1 1 1.9L7 9.9l-2 .6v3l2 .6.6 1.4-1 1.9 2.1 2.1 1.9-1 1.4.5 1.4-.5 1.9 1 2.1-2.1-1-1.9.6-1.4 2-.6Z"/></svg>
                        <span>Settings</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li>
                            <a href="{{ route('backend.setting.index') }}"><i class="fa-solid fa-gear submenu-icon" aria-hidden="true"></i><span>Company Settings</span></a>
                        </li>
                        <li>
                            <a href="{{ route('backend.currier.index') }}"><i class="fa-solid fa-truck submenu-icon" aria-hidden="true"></i><span>Currier Setup</span></a>
                        </li>
                        <li>
                            <a href="{{ route('backend.slider.index') }}"><i class="fa-solid fa-image submenu-icon" aria-hidden="true"></i><span>Slider</span></a>
                        </li>
                        <li>
                            <a href="{{ route('backend.banner.index') }}"><i class="fa-solid fa-images submenu-icon" aria-hidden="true"></i><span>Banners</span></a>
                        </li>
                        <li>
                            <a href="{{ route('backend.payment.method.index') }}"><i class="fa-solid fa-credit-card submenu-icon" aria-hidden="true"></i><span>Payment Method</span></a>
                        </li>
                        <li>
                            <a href="{{ route('backend.delivery.charge.index') }}"><i class="fa-solid fa-money-bill submenu-icon" aria-hidden="true"></i><span>Delivery Charge</span></a>
                        </li>
                        <li>
                            <a href="{{ route('backend.shipping.delivery.index') }}"><i class="fa-solid fa-box submenu-icon" aria-hidden="true"></i><span>Shipping & Delivery</span></a>
                        </li>
                        <li>
                            <a href="{{ route('backend.taxes.index') }}"><i class="fa-solid fa-scale-balanced submenu-icon" aria-hidden="true"></i><span>Tax & Legal</span></a>
                        </li>
                        <li>
                            <a href="{{ route('backend.users.index') }}"><i class="fa-solid fa-users submenu-icon" aria-hidden="true"></i><span>Users</span></a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    <div class="sidebar-promo"><strong>Grow Your Fashion<br>Brand</strong><a href="{{ route('backend.banner.index') }}">Manage Banners <span>→</span></a></div>
</div>
