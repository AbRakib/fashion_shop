<div class="vertical-menu">
    <div class="navbar-brand-box">
        <a href="{{ route('backend.dashboard') }}" class="logo logo-dark h5">
            <i class="fa-solid fa-shop"></i>
            <strong>E-commerce Store</strong>
        </a>

        <a href="{{ route('backend.dashboard') }}" class="logo logo-light">
            <span class="logo-sm">
                <img class="img-fluid w-75" src="{{ $global_company?->show_image }}" alt="">
            </span>
            <span class="logo-lg">
                <img class="img-fluid w-75" src="{{ $global_company?->show_image }}" alt="">
            </span>
        </a>
    </div>
    <div data-simplebar class="sidebar-menu-scroll">
        <div id="sidebar-menu">
            <ul class="metismenu list-unstyled" id="side-menu">
                <li>
                    <a href="{{ route('backend.dashboard') }}">
                        <i class="fa-solid fa-gauge-high"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="menu-title">Ecommerce</li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="fa-solid fa-basket-shopping"></i>
                        <span>Sales & Payments</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('backend.order.index') }}">Orders</a></li>
                        <li><a href="{{ route('backend.customer.index') }}">Customer</a></li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <span>Purchase</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li>
                            <a href="{{ route('backend.purchase.index') }}">Purchase Items</a>
                        </li>
                        <li>
                            <a href="{{ route('backend.purchase.supplier.index') }}">Supplier</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="fa-brands fa-product-hunt"></i>
                        <span>Products</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('backend.product.index') }}">Products</a></li>
                        <li><a href="{{ route('backend.categories.index') }}">Categories</a></li>
                        <li><a href="{{ route('backend.subcategories.index') }}">Sub Categories</a></li>
                        <li><a href="{{ route('backend.units.index') }}">Units</a></li>
                        <li><a href="{{ route('backend.variations.index') }}">Variation</a></li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="fa-solid fa-tent-arrow-left-right"></i>
                        <span>Accounting</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="{{ route('backend.accounting.cash_in.index') }}">Cash In</a></li>
                        <li><a href="{{ route('backend.accounting.cash_out.index') }}">Cash Out</a></li>
                        <li><a href="{{ route('backend.accounting.chart_of_accounts.index') }}">Accounts</a></li>
                    </ul>
                </li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="fa-solid fa-bug"></i>
                        <span>Reports</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        {{-- <li><a href="ecommerce-products.html">Account Transaction</a></li>
                        <li><a href="ecommerce-orders.html">Stock Report</a></li> --}}
                        <li><a href="{{ route('backend.reports.profit_loss') }}">Profit & Loss Report</a></li>
                    </ul>
                </li>

                <li class="menu-title">Settings</li>
                <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="fa-solid fa-screwdriver-wrench"></i>
                        <span>Settings</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li>
                            <a href="{{ route('backend.setting.index') }}">Company Settings</a>
                        </li>
                        <li>
                            <a href="{{ route('backend.currier.index') }}">Currier Setup</a>
                        </li>
                        <li>
                            <a href="{{ route('backend.slider.index') }}">Slider & Banners</a>
                        </li>
                        <li>
                            <a href="{{ route('backend.payment.method.index') }}">Payment Method</a>
                        </li>
                        <li>
                            <a href="{{ route('backend.delivery.charge.index') }}">Delivery Charge</a>
                        </li>
                        <li>
                            <a href="{{ route('backend.shipping.delivery.index') }}">Shipping & Delivery</a>
                        </li>
                        <li>
                            <a href="{{ route('backend.taxes.index') }}">Tax & Legal</a>
                        </li>
                        <li>
                            <a href="{{ route('backend.users.index') }}">Users</a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</div>
