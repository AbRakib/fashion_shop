@extends('welcome')
@section('content')
<!-- Breadcrumb -->
<section class="account-breadcrumb">
    <div class="container">
        <nav class="d-flex small">
            <a href="{{ route('frontend.home') }}" class="text-secondary text-decoration-none">Home</a>
            <span class="mx-2 text-muted">/</span>
            <span class="text-dark">My Account</span>
        </nav>
    </div>
</section>

<!-- Profile Section -->
<section class="account-page" id="account-page" data-active-tab="{{ session('account_tab', $errors->any() ? 'settings' : 'dashboard') }}">
    <div class="container">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row g-4">
            <!-- Sidebar Navigation -->
            <div class="col-lg-3">
                <div class="account-sidebar">
                    <div class="account-person">
                        <div class="account-avatar">{{ collect(explode(' ', trim($customer->name)))->filter()->take(2)->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))->implode('') }}</div>
                        <h5>{{ $customer->name }}</h5>
                        <span>{{ $customer->phone }}</span>
                    </div>
                    <nav class="account-nav" aria-label="Account navigation">
                        <a href="#" class="list-group-item-action active" data-tab="dashboard"><i class="fas fa-home"></i><span>Dashboard</span></a>
                        <a href="#" class="list-group-item-action" data-tab="profile"><i class="far fa-user"></i><span>Profile Information</span></a>
                        <a href="#" class="list-group-item-action" data-tab="orders"><i class="fas fa-shopping-bag"></i><span>Order History</span><b>{{ $orders->count() }}</b></a>
                        <a href="{{ route('frontend.wishlist') }}"><i class="far fa-heart"></i><span>Wishlist</span><b>{{ $wishlistCount }}</b></a>
                        <a href="#" class="list-group-item-action" data-tab="settings"><i class="fas fa-cog"></i><span>Account Settings</span></a>
                        <a href="{{ route('frontend.customer.logout') }}" class="account-logout"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
                    </nav>
                    <a class="account-help" href="{{ route('frontend.contact') }}"><i class="fas fa-headset"></i><span><strong>Need a hand?</strong><small>Contact support <span>→</span></small></span></a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Dashboard Tab -->
                <div class="tab-content active" id="dashboard">
                    <div class="account-heading"><h2>My Dashboard</h2><a href="{{ route('frontend.shop') }}" class="account-shopping"><i class="fas fa-shopping-bag"></i> Continue shopping</a></div>
                    <div class="account-welcome">
                        <div><h3>Welcome back, {{ explode(' ', $customer->name)[0] }}!</h3><p>Manage your orders and account in one place.</p></div>
                        <div class="account-welcome-icon"><i class="fas fa-shopping-bag"></i></div>
                    </div>
                    <div class="row g-3 account-stats">
                        <div class="col-md-4"><div class="account-stat-card"><div class="account-stat-card__icon"><i class="fas fa-shopping-bag"></i></div><div><p class="account-stat-card__label">Total Orders</p><h3 class="account-stat-card__value">{{ $orders->count() }}</h3></div></div></div>
                        <div class="col-md-4"><div class="account-stat-card"><div class="account-stat-card__icon"><i class="far fa-clock"></i></div><div><p class="account-stat-card__label">Pending Orders</p><h3 class="account-stat-card__value">{{ $orders->where('invoice_status', \App\Models\Order\Order::INVOICE_STATUS_PENDING)->count() }}</h3></div></div></div>
                        <div class="col-md-4"><div class="account-stat-card"><div class="account-stat-card__icon"><i class="far fa-heart"></i></div><div><p class="account-stat-card__label">Wishlist Items</p><h3 class="account-stat-card__value">{{ $wishlistCount }}</h3></div></div></div>
                    </div>

                    <!-- Recent Orders -->
                    <div class="card account-recent">
                        <div class="account-recent-header"><h3>Recent Orders</h3><a href="#" data-tab="orders" class="account-tab-link">View all orders <span>→</span></a></div>
                        <div class="account-order-table"><div class="account-order-head"><span>Order</span><span>Date</span><span>Status</span><span>Total</span><span>Action</span></div>
                            @forelse ($orders->take(5) as $order)
                                @php
                                    $orderPayload = [
                                        'order_no' => $order->order_no,
                                        'date' => \Carbon\Carbon::parse($order->order_date ?? $order->created_at)->format('M d, Y'),
                                        'status' => \App\Models\Order\Order::INVOICE_STATUSS[$order->invoice_status] ?? 'Pending',
                                        'subtotal' => (float) ($order->subtotal ?? 0),
                                        'shipping_cost' => (float) ($order->shipping_cost ?? 0),
                                        'total' => (float) ($order->total ?? 0),
                                        'address' => $customer->address,
                                        'items' => $order->orderItems->map(function ($item) {
                                            return [
                                                'name' => $item->product?->name ?? 'Product',
                                                'qty' => (int) ($item->qty ?? 0),
                                                'price' => (float) ($item->sell_price ?? 0),
                                                'total' => (float) ($item->total_amount ?? 0),
                                            ];
                                        })->values(),
                                    ];
                                @endphp
                                <div class="account-order-row">
                                    <strong>Order #{{ $order->order_no }}</strong>
                                    <span>{{ \Carbon\Carbon::parse($order->order_date ?? $order->created_at)->format('M d, Y') }}</span>
                                    <span><span class="account-status">{{ \App\Models\Order\Order::INVOICE_STATUSS[$order->invoice_status] ?? 'Pending' }}</span></span>
                                    <strong>Tk {{ number_format($order->total ?? 0, 2) }}</strong>
                                    <span><button type="button" class="account-details" data-bs-toggle="modal" data-bs-target="#orderDetailsModal" data-order='@json($orderPayload)'>View details <span>→</span></button></span>
                                </div>
                            @empty
                                <div class="account-empty">No orders yet.</div>
                            @endforelse
                        </div>
                    </div>
                    <div class="account-shortcuts">
                        <a href="#" data-tab="settings" class="account-shortcut account-tab-link"><span class="account-shortcut-icon"><i class="far fa-user"></i></span><span><strong>Your profile</strong><small>Keep your personal details up to date.</small></span><b>Edit profile →</b></a>
                        <a href="#" data-tab="settings" class="account-shortcut account-tab-link"><span class="account-shortcut-icon"><i class="fas fa-cog"></i></span><span><strong>Account settings</strong><small>Manage your account preferences.</small></span><b>Manage settings →</b></a>
                    </div>
                </div>

                <div class="tab-content" id="orders">
                    <div class="profile-heading"><div><span class="profile-eyebrow">MY ACCOUNT</span><h2>Order History</h2><p>View and manage your orders in one place.</p></div><a href="{{ route('frontend.shop') }}" class="profile-edit"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i> Continue shopping</a></div>
                    <div class="orders-panel">
                        <div class="orders-panel-heading"><div><span class="profile-eyebrow">YOUR PURCHASES</span><h3>All orders</h3></div><span class="orders-count">{{ $orders->count() }} {{ \Illuminate\Support\Str::plural('order', $orders->count()) }}</span></div>
                        @forelse ($orders as $order)
                                                @php
                                                    $orderPayload = [
                                                        'order_no' => $order->order_no,
                                                        'date' => \Carbon\Carbon::parse($order->order_date ?? $order->created_at)->format('M d, Y'),
                                                        'status' => \App\Models\Order\Order::INVOICE_STATUSS[$order->invoice_status] ?? 'Pending',
                                                        'subtotal' => (float) ($order->subtotal ?? 0),
                                                        'shipping_cost' => (float) ($order->shipping_cost ?? 0),
                                                        'total' => (float) ($order->total ?? 0),
                                                        'address' => $customer->address,
                                                        'items' => $order->orderItems->map(function ($item) {
                                                            return [
                                                                'name' => $item->product?->name ?? 'Product',
                                                                'qty' => (int) ($item->qty ?? 0),
                                                                'price' => (float) ($item->sell_price ?? 0),
                                                                'total' => (float) ($item->total_amount ?? 0),
                                                            ];
                                                        })->values(),
                                                    ];
                                                @endphp
                            <article class="order-list-card">
                                <div class="order-list-top"><div class="order-list-identity"><span class="order-list-icon"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i></span><div><strong>Order #{{ $order->order_no }}</strong><small>Placed {{ \Carbon\Carbon::parse($order->order_date ?? $order->created_at)->format('M d, Y') }}</small></div></div><span class="order-list-status">{{ \App\Models\Order\Order::INVOICE_STATUSS[$order->invoice_status] ?? 'Pending' }}</span></div>
                                <div class="order-list-bottom"><div class="order-list-facts"><div><small>ITEMS</small><strong>{{ $order->orderItems->sum('qty') }}</strong></div><div><small>TOTAL</small><strong>Tk{{ number_format($order->total ?? 0, 2) }}</strong></div></div><button type="button" class="order-list-button" data-bs-toggle="modal" data-bs-target="#orderDetailsModal" data-order='@json($orderPayload)'>View details <span aria-hidden="true">→</span></button></div>
                            </article>
                        @empty
                            <div class="orders-empty"><span class="order-list-icon"><i class="fa-solid fa-bag-shopping" aria-hidden="true"></i></span><h3>No orders yet</h3><p>When you place an order, it will appear here.</p><a href="{{ route('frontend.shop') }}" class="profile-edit">Start shopping <span aria-hidden="true">→</span></a></div>
                        @endforelse
                    </div>
                </div>

                <div class="tab-content" id="profile">
                    <div class="profile-heading"><div><span class="profile-eyebrow">MY ACCOUNT</span><h2>Profile Information</h2><p>Your personal details, all in one place.</p></div><a href="#" data-tab="settings" class="profile-edit account-tab-link"><i class="fa-solid fa-pen" aria-hidden="true"></i> Edit profile</a></div>
                    <div class="profile-panel">

                        <div class="profile-details"><div class="profile-details-heading"><div><span class="profile-eyebrow">YOUR DETAILS</span><h3>Personal information</h3></div></div>
                            <div class="profile-info-grid">
                                <div class="profile-info-card"><span class="profile-info-label">Full name</span><div class="profile-info-value">{{ $customer->name ?? 'N/A' }}</div></div>
                                <div class="profile-info-card"><span class="profile-info-label">Phone number</span><div class="profile-info-value">{{ $customer->phone ?? 'N/A' }}</div></div>
                                <div class="profile-info-card"><span class="profile-info-label">Email address</span><div class="profile-info-value">{{ $customer->email ?? 'N/A' }}</div></div>
                                <div class="profile-info-card profile-info-wide"><span class="profile-info-label">Address</span><div class="profile-info-value">{{ $customer->address ?? 'N/A' }}</div></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-content" id="settings">
                    <div class="profile-heading"><div><span class="profile-eyebrow">MY ACCOUNT</span><h2>Account Settings</h2><p>Update your personal details and password.</p></div></div>
                    <div class="settings-panel">
                            <form action="{{ route('frontend.customer.account.update') }}" method="POST">
                                @csrf
                                <div class="settings-section-heading"><span><i class="fa-solid fa-user" aria-hidden="true"></i></span><div><h3>Personal details</h3><p>Keep your contact information up to date.</p></div></div>
                                <div class="row g-3 settings-fields">
                                    <div class="col-md-6">
                                        <label class="form-label" for="settings-name">Full Name</label>
                                        <input type="text" id="settings-name" name="name" class="form-control @error('name') is-invalid @enderror"
                                            value="{{ old('name', $customer->name) }}">
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="settings-phone">Phone Number</label>
                                        <input type="text" id="settings-phone" name="phone" class="form-control @error('phone') is-invalid @enderror"
                                            value="{{ old('phone', $customer->phone) }}">
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="settings-email">Email Address</label>
                                        <input type="email" id="settings-email" name="email" class="form-control @error('email') is-invalid @enderror"
                                            value="{{ old('email', $customer->email) }}">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="settings-address">Address</label>
                                        <input type="text" id="settings-address" name="address" class="form-control @error('address') is-invalid @enderror"
                                            value="{{ old('address', $customer->address) }}">
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="settings-section-heading settings-security"><span><i class="fa-solid fa-lock" aria-hidden="true"></i></span><div><h3>Password</h3><p>Leave blank to keep your current password.</p></div></div>
                                <div class="row g-3 settings-fields">
                                    <div class="col-md-6">
                                        <label class="form-label" for="settings-password">New Password</label>
                                        <input type="password" id="settings-password" name="password" class="form-control @error('password') is-invalid @enderror"
                                            placeholder="Leave blank to keep current password">
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label" for="settings-password-confirmation">Confirm Password</label>
                                        <input type="password" id="settings-password-confirmation" name="password_confirmation" class="form-control"
                                            placeholder="Confirm new password">
                                    </div>
                                </div>

                                <div class="settings-actions">
                                    <button type="submit">Save changes <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
                                </div>
                            </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade order-modal" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <div class="order-modal-header">
                <div><span class="order-modal-eyebrow">YOUR ORDER</span><h2 id="orderDetailsModalLabel">Order details</h2><p>Placed on <span id="modal-order-date"></span></p></div>
                <button type="button" class="order-modal-close" data-bs-dismiss="modal" aria-label="Close"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button>
            </div>
            <div class="modal-body order-modal-body">
                <div class="order-meta-grid">
                    <div class="order-meta"><span class="order-meta-icon"><i class="fa-solid fa-hashtag" aria-hidden="true"></i></span><div><small>ORDER NUMBER</small><strong id="modal-order-no">-</strong></div></div>
                    <div class="order-meta"><span class="order-meta-icon"><i class="fa-regular fa-clock" aria-hidden="true"></i></span><div><small>ORDER STATUS</small><strong id="modal-order-status">-</strong></div></div>
                    <div class="order-meta order-meta-address"><span class="order-meta-icon"><i class="fa-solid fa-location-dot" aria-hidden="true"></i></span><div><small>SHIPPING ADDRESS</small><strong id="modal-order-address">-</strong></div></div>
                </div>
                <div class="order-items-heading"><div><span class="order-modal-eyebrow">THE DETAILS</span><h3>Items in your order</h3></div></div>
                <div class="order-items-table-wrap"><table class="order-items-table"><thead><tr><th scope="col">Product</th><th scope="col" class="text-center">Qty</th><th scope="col" class="text-end">Price</th><th scope="col" class="text-end">Total</th></tr></thead><tbody id="modal-order-items"></tbody></table></div>
                <div class="order-modal-bottom"><div class="order-help-text"><i class="fa-regular fa-circle-question" aria-hidden="true"></i><span>Need help with your order?<br><a href="{{ route('frontend.contact') }}">Contact support <span aria-hidden="true">→</span></a></span></div><div class="order-totals"><div><span>Subtotal</span><strong id="modal-order-subtotal">Tk0.00</strong></div><div><span>Shipping</span><strong id="modal-order-shipping">Tk0.00</strong></div><div class="order-grand-total"><span>Total</span><strong id="modal-order-total">Tk0.00</strong></div></div></div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
<style>
    .account-breadcrumb { background:#f8f7f6; padding:10px 0; }
    .account-page { background:#f8f7f6; padding:18px 0 30px; color:#101828; }
    .account-sidebar, .account-page .card, .account-stat-card, .account-shortcut { background:#fff; border:1px solid #e4e4e4; border-radius:13px; box-shadow:0 1px 2px rgba(16,24,40,.08); }
    .account-sidebar { padding:20px 10px 28px; }
    .account-person { text-align:center; padding-bottom:16px; margin:0 12px 12px; border-bottom:1px solid #e2e5e9; }
    .account-avatar { width:74px; height:74px; display:grid; place-items:center; margin:0 auto 10px; background:#ffeadf; color:#ff5a00; border-radius:50%; font-size:28px; font-weight:700; }
    .account-person h5 { font-size:20px; font-weight:700; margin:0; }.account-person > span { color:#647084; font-size:14px; }
    .account-nav a { display:flex; align-items:center; gap:18px; min-height:40px; padding:8px 17px; color:#171b23; text-decoration:none; border-radius:7px; font-size:15px; }
    .account-nav a i { width:20px; font-size:17px; text-align:center; }.account-nav a span { flex:1; }.account-nav a b { background:#f0f1f2; padding:1px 7px; border-radius:5px; font-size:13px; }
    .account-nav a { transition: background-color .2s ease, color .2s ease; }
    .account-nav a:hover, .account-nav a:focus-visible { background:#fff0e8; color:#ff5a00; }
    .account-nav a:focus-visible { outline:2px solid #ffad80; outline-offset:2px; }
    .account-nav a.active { background:#fff0e8; color:#ff5a00; border-left:4px solid #ff5a00; padding-left:13px; font-weight:600; }.account-nav .account-logout { border-top:1px solid #e2e5e9; border-radius:0; margin:10px 12px 0; padding-left:5px; }
    .account-help { display:flex; gap:14px; align-items:center; background:#fff3ee; color:#101828; border-radius:13px; margin:20px 4px 0; padding:18px; text-decoration:none; }.account-help > i { color:#ff5a00; font-size:22px; }.account-help strong,.account-help small { display:block; }.account-help small { color:#667085; }.account-help small span { color:#ff5a00; margin-left:8px; }
    .account-heading { display:flex; align-items:center; justify-content:space-between; gap:15px; margin-bottom:17px; }.account-heading h2 { font-size:30px; font-weight:700; margin:0; }.account-shopping { border:1px solid #ff5a00; border-radius:8px; padding:9px 20px; color:#ff5a00; font-size:14px; font-weight:600; text-decoration:none; white-space:nowrap; }.account-shopping i { margin-right:10px; }
    .account-welcome { display:flex; align-items:center; justify-content:space-between; background:#fff0e8; border-radius:13px; padding:16px 20px; margin-bottom:18px; }.account-welcome h3 { font-size:24px; font-weight:700; margin:0 0 5px; }.account-welcome p { margin:0; color:#5e6b7c; }.account-welcome-icon { display:grid; place-items:center; background:#ffe4d6; color:#ff5a00; border-radius:13px; width:76px; height:76px; font-size:32px; }
    .account-stats { margin-bottom:22px; }.account-stat-card { display:flex; align-items:center; gap:22px; height:100%; padding:16px 22px; }.account-stat-card__icon,.account-shortcut-icon { display:grid; place-items:center; flex-shrink:0; width:59px; height:56px; border-radius:11px; background:#fff0e8; color:#ff5a00; font-size:25px; }.account-stat-card__label { color:#536074; font-weight:600; font-size:14px; margin:0 0 3px; }.account-stat-card__value { font-size:30px; font-weight:700; line-height:1; margin:0; }
    .account-recent { padding:14px 18px; }.account-recent-header { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:12px; }.account-recent-header h3 { font-size:23px; font-weight:700; margin:0; }.account-recent-header a { color:#ff5a00; text-decoration:none; font-size:14px; font-weight:600; }.account-recent-header a span { margin-left:7px; }.account-order-head,.account-order-row { display:grid; grid-template-columns:1.05fr 1fr 1.08fr 1.08fr 1fr; gap:12px; align-items:center; }.account-order-head { background:#fff1eb; border-radius:7px; padding:8px 16px; font-weight:700; font-size:13px; }.account-order-row { padding:10px 16px; border-bottom:1px solid #e5e7eb; font-size:14px; }.account-status { display:inline-block; background:#fff0c9; color:#694400; border-radius:6px; padding:4px 10px; }.account-details { border:0; background:#ff5a00; color:white; border-radius:7px; padding:8px 16px; font-size:13px; font-weight:600; white-space:nowrap; }.account-details span { margin-left:7px; }.account-empty { padding:18px 16px; color:#667085; }
    .account-shortcuts { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-top:16px; }.account-shortcut { display:flex; align-items:center; gap:16px; padding:13px 16px; color:#101828; text-decoration:none; }.account-shortcut-icon { width:48px; height:46px; font-size:21px; }.account-shortcut strong,.account-shortcut small { display:block; }.account-shortcut small { color:#667085; font-size:13px; }.account-shortcut b { margin-left:auto; color:#ff5a00; font-size:13px; white-space:nowrap; }
    @media(max-width:767px) { .account-heading h2 { font-size:25px; }.account-shopping { padding:8px; font-size:12px; }.account-welcome h3 { font-size:21px; }.account-welcome-icon { width:55px; height:55px; font-size:24px; }.account-order-table { overflow-x:auto; }.account-order-head,.account-order-row { min-width:670px; }.account-shortcuts { grid-template-columns:1fr; } }
    .order-modal .modal-content { border:0; border-radius:18px; overflow:hidden; box-shadow:0 24px 80px #10182833; }
    .order-modal-header { display:flex; justify-content:space-between; align-items:flex-start; gap:20px; padding:16px 30px; background:#fff6f1; border-bottom:1px solid #ffeadf; }
    .order-modal-eyebrow { display:block; color:#f45100; font-size:10px; font-weight:800; letter-spacing:.14em; margin-bottom:6px; }
    .order-modal-header h2 { color:#101828; font-size:21px; font-weight:800; letter-spacing:-.035em; margin:0 0 2px; }.order-modal-header p { color:#667085; font-size:13px; margin:0; }
    .order-modal-close { flex:none; display:grid; place-items:center; width:36px; height:36px; border:1px solid #f2ded4; border-radius:50%; background:#fff; color:#344054; }.order-modal-close:hover { color:#f45100; }.order-modal-close:focus-visible { outline:3px solid #ffad80; outline-offset:2px; }
    .order-modal-body { padding:24px 30px 30px; }.order-meta-grid { display:grid; grid-template-columns:1fr 1fr 1.35fr; gap:10px; }.order-meta { display:flex; gap:10px; align-items:flex-start; min-width:0; padding:15px 12px; background:#f8f9fb; border:1px solid #edf0f3; border-radius:11px; }.order-meta-icon { flex:none; display:grid; place-items:center; width:33px; height:33px; background:#fff0e8; color:#f45100; border-radius:9px; font-size:13px; }.order-meta small { display:block; color:#818b9a; font-size:10px; font-weight:700; letter-spacing:.06em; margin:1px 0 5px; }.order-meta strong { display:block; color:#182230; font-size:13px; overflow-wrap:anywhere; }
    .order-items-heading { margin:28px 0 12px; }.order-items-heading h3 { font-size:18px; font-weight:750; margin:0; color:#101828; }.order-items-table-wrap { overflow-x:auto; }.order-items-table { width:100%; border-collapse:collapse; font-size:13px; }.order-items-table th { background:#f8f9fb; color:#667085; font-size:11px; font-weight:700; padding:11px 12px; }.order-items-table th:first-child { border-radius:8px 0 0 8px; }.order-items-table th:last-child { border-radius:0 8px 8px 0; }.order-items-table td { padding:14px 12px; border-bottom:1px solid #edf0f3; color:#344054; }.order-items-table td:first-child { color:#182230; font-weight:600; }.order-items-table td:not(:first-child) { white-space:nowrap; }
    .order-modal-bottom { display:flex; align-items:flex-end; justify-content:space-between; gap:24px; margin-top:24px; }.order-help-text { display:flex; gap:9px; color:#818b9a; font-size:12px; line-height:1.7; }.order-help-text i { color:#f45100; margin-top:4px; }.order-help-text a { color:#f45100; font-weight:700; text-decoration:none; }.order-totals { width:300px; max-width:100%; padding:16px; background:#f8f9fb; border-radius:11px; }.order-totals>div { display:flex; justify-content:space-between; gap:20px; color:#667085; font-size:13px; margin-bottom:10px; }.order-totals strong { color:#182230; }.order-totals .order-grand-total { border-top:1px solid #e2e6eb; padding-top:12px; margin:12px 0 0; color:#182230; font-size:15px; font-weight:700; }.order-grand-total strong { color:#f45100; }
    @media(max-width:575px) { .order-modal .modal-dialog { margin:12px; }.order-modal-header { padding:14px 20px; }.order-modal-body { padding:20px; }.order-meta-grid { grid-template-columns:1fr 1fr; }.order-meta-address { grid-column:1 / -1; }.order-items-table { min-width:450px; }.order-modal-bottom { flex-direction:column-reverse; align-items:stretch; }.order-totals { width:100%; } }

    .orders-panel { padding:24px; background:#fff; border:1px solid #e4e4e4; border-radius:13px; box-shadow:0 1px 2px #10182814; }.orders-panel-heading { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:18px; }.orders-panel-heading h3 { font-size:18px; font-weight:750; margin:0; }.orders-count { padding:5px 10px; border-radius:20px; background:#fff0e8; color:#e95000; font-size:12px; font-weight:700; }.order-list-card { border:1px solid #e9ecf0; border-radius:11px; overflow:hidden; margin-top:12px; }.order-list-top,.order-list-bottom { display:flex; align-items:center; justify-content:space-between; gap:16px; padding:16px 18px; }.order-list-top { border-bottom:1px solid #edf0f3; }.order-list-identity { display:flex; align-items:center; gap:12px; min-width:0; }.order-list-icon { display:grid; place-items:center; flex:none; width:42px; height:42px; border-radius:10px; background:#fff0e8; color:#ff5a00; }.order-list-identity strong,.order-list-identity small,.order-list-facts small,.order-list-facts strong { display:block; }.order-list-identity strong { font-size:14px; color:#101828; }.order-list-identity small { font-size:12px; color:#77808e; margin-top:3px; }.order-list-status { padding:5px 10px; border-radius:20px; background:#f4f5f7; color:#475467; font-size:12px; font-weight:700; }.order-list-bottom { background:#fafbfc; }.order-list-facts { display:flex; gap:50px; }.order-list-facts small { color:#818b9a; font-size:10px; font-weight:700; letter-spacing:.06em; margin-bottom:4px; }.order-list-facts strong { color:#182230; font-size:13px; }.order-list-button { padding:9px 14px; border:1px solid #ff5a00; border-radius:7px; background:#fff; color:#f45100; font-size:12px; font-weight:700; white-space:nowrap; }.order-list-button:hover { background:#ff5a00; color:#fff; }.order-list-button span { margin-left:8px; }.orders-empty { padding:40px 15px; text-align:center; }.orders-empty .order-list-icon { margin:0 auto 14px; }.orders-empty h3 { font-size:18px; font-weight:700; }.orders-empty p { color:#667085; font-size:13px; }.orders-empty .profile-edit { margin-top:6px; } @media(max-width:575px) { .orders-panel { padding:18px; }.order-list-top,.order-list-bottom { padding:14px; }.order-list-facts { gap:24px; } }
    .settings-panel { background:#fff; border:1px solid #ececf0; border-radius:11px; padding:22px; box-shadow:0 3px 10px #1b24330a; }.settings-section-heading { display:flex; align-items:center; gap:14px; margin-bottom:18px; }.settings-section-heading>span { display:grid; place-items:center; width:38px; height:38px; border-radius:50%; background:#fff0e8; color:#ff5000; }.settings-section-heading h3 { font-size:16px; font-weight:750; margin:0 0 3px; color:#11182d; }.settings-section-heading p { font-size:12px; color:#667085; margin:0; }.settings-security { border-top:1px solid #eceef2; padding-top:22px; margin-top:24px; }.settings-fields label { position:relative; display:table; z-index:1; font-size:12px; font-weight:500; line-height:1; background:#fff; padding:0 5px; margin:0 0 -6px 12px; color:#273b60; }.settings-fields .form-control { width:100%; min-height:43px; border:1px solid #d6dbe4; border-radius:6px; background:#fff; padding:14px 12px 10px; font-size:12px; }.settings-fields .form-control:focus { border-color:#ff5000; box-shadow:0 0 0 3px #ff500019; }.settings-fields .form-control.is-invalid { border-color:#dc3545; }.settings-fields .form-control::placeholder { color:#8792a3; }.settings-actions { display:flex; justify-content:flex-end; padding-top:24px; }.settings-actions button { border:0; border-radius:8px; background:#ff5000; color:#fff; padding:10px 25px; min-width:170px; font-size:13px; font-weight:700; }.settings-actions button:hover { background:#df4600; }.settings-actions button i { margin-left:12px; } @media(max-width:767px) { .settings-panel { padding:18px; }.settings-actions button { width:100%; } }
    .profile-heading { display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:20px; }.profile-eyebrow { display:block; color:#f45100; font-size:10px; font-weight:800; letter-spacing:.14em; margin-bottom:6px; }.profile-heading h2 { margin:0 0 5px; font-size:30px; font-weight:800; letter-spacing:-.035em; }.profile-heading p { margin:0; color:#667085; font-size:14px; }.profile-edit { display:inline-flex; align-items:center; gap:9px; padding:10px 16px; border-radius:8px; background:#ff5a00; color:#fff; font-size:13px; font-weight:700; text-decoration:none; white-space:nowrap; }.profile-edit:hover { background:#e94e00; color:#fff; }
    .profile-panel { background:#fff; border:1px solid #e4e4e4; border-radius:13px; box-shadow:0 1px 2px #10182814; overflow:hidden; }.profile-person { padding:32px 20px; text-align:center; background:#fff6f1; border-right:1px solid #ffeadf; }.profile-avatar { display:grid; place-items:center; width:86px; height:86px; margin:0 auto 16px; border:5px solid #fff; border-radius:50%; background:#ffdfce; color:#f45100; font-size:28px; font-weight:800; }.profile-person h3 { color:#101828; font-size:18px; font-weight:700; margin:0 0 4px; overflow-wrap:anywhere; }.profile-person p { color:#667085; font-size:13px; margin:0; }.profile-details { padding:26px; }.profile-details-heading { margin-bottom:18px; }.profile-details-heading h3 { margin:0; font-size:18px; font-weight:750; }.profile-info-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }.profile-info-card { padding:15px 16px; background:#f8f9fb; border:1px solid #edf0f3; border-radius:10px; min-width:0; }.profile-info-wide { grid-column:1 / -1; }.profile-info-label { display:block; margin-bottom:6px; color:#818b9a; font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:.06em; }.profile-info-value { color:#182230; font-size:14px; font-weight:600; overflow-wrap:anywhere; }
    @media(max-width:767px) { .profile-heading h2 { font-size:25px; }.profile-panel { grid-template-columns:1fr; }.profile-person { padding:22px; border-right:0; border-bottom:1px solid #ffeadf; }.profile-avatar { width:70px; height:70px; font-size:23px; margin-bottom:10px; }.profile-details { padding:20px; } }
    @media(max-width:420px) { .profile-heading { align-items:flex-start; flex-direction:column; }.profile-info-grid { grid-template-columns:1fr; }.profile-info-wide { grid-column:auto; } }

    @media (max-width: 575.98px) {
        .account-stat-card {
            padding: 1.1rem 1rem;
            border-radius: 18px;
        }

        .account-stat-card__icon {
            width: 52px;
            height: 52px;
            border-radius: 16px;
        }

        .account-stat-card__value {
            font-size: 1.7rem;
        }
    }
</style>
@endsection

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const accountPage = document.getElementById('account-page');
        const navItems = document.querySelectorAll('.list-group-item-action');
        const tabContents = document.querySelectorAll('.tab-content');
        const orderDetailsModal = document.getElementById('orderDetailsModal');

        function activateTab(tabId) {
            navItems.forEach(nav => nav.classList.remove('active'));
            tabContents.forEach(content => content.classList.remove('active'));

            const activeNav = document.querySelector(`.list-group-item-action[data-tab="${tabId}"]`);
            const activeContent = document.getElementById(tabId);

            activeNav?.classList.add('active');
            activeContent?.classList.add('active');
        }

        document.querySelectorAll('.account-tab-link').forEach(item => {
            item.addEventListener('click', function(e) { e.preventDefault(); activateTab(this.dataset.tab); });
        });

        navItems.forEach(item => {
            item.addEventListener('click', function(e) {
                if (!this.dataset.tab || this.getAttribute('href') !== '#') {
                    return;
                }

                e.preventDefault();
                const tabId = this.dataset.tab;
                activateTab(tabId);
            });
        });

        if (accountPage?.dataset.activeTab) {
            activateTab(accountPage.dataset.activeTab);
        }

        function formatCurrency(amount) {
            return `Tk${Number(amount || 0).toFixed(2)}`;
        }

        if (orderDetailsModal) {
            orderDetailsModal.addEventListener('show.bs.modal', function(event) {
                const trigger = event.relatedTarget;
                if (!trigger) return;

                const order = JSON.parse(trigger.getAttribute('data-order') || '{}');
                const itemsContainer = document.getElementById('modal-order-items');

                document.getElementById('modal-order-no').textContent = `#${order.order_no || '-'}`;
                document.getElementById('modal-order-date').textContent = order.date || '';
                document.getElementById('modal-order-status').textContent = order.status || '-';
                document.getElementById('modal-order-address').textContent = order.address || 'N/A';
                document.getElementById('modal-order-subtotal').textContent = formatCurrency(order.subtotal);
                document.getElementById('modal-order-shipping').textContent = formatCurrency(order.shipping_cost);
                document.getElementById('modal-order-total').textContent = formatCurrency(order.total);

                itemsContainer.innerHTML = '';

                if (Array.isArray(order.items) && order.items.length) {
                    order.items.forEach((item) => {
                        const row = document.createElement('tr');
                        [item.name || 'Product', item.qty || 0, formatCurrency(item.price), formatCurrency(item.total)].forEach((value, index) => {
                            const cell = document.createElement('td');
                            cell.textContent = value;
                            if (index === 1) cell.className = 'text-center';
                            if (index > 1) cell.className = 'text-end';
                            row.appendChild(cell);
                        });
                        itemsContainer.appendChild(row);
                    });
                } else {
                    itemsContainer.innerHTML = `
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No items found for this order.</td>
                        </tr>
                    `;
                }
            });
        }
    });
</script>
@endsection
