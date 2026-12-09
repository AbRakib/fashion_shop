@extends('welcome')
@section('content')
<!-- Breadcrumb -->
<section class="py-2 bg-light">
    <div class="container">
        <nav class="d-flex small">
            <a href="#" class="text-secondary text-decoration-none">Home</a>
            <span class="mx-2 text-muted">/</span>
            <span class="text-dark">My Account</span>
        </nav>
    </div>
</section>

<!-- Profile Section -->
<section class="py-5" id="account-page" data-active-tab="{{ session('account_tab', $errors->any() ? 'settings' : 'dashboard') }}">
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
                <div class="card sticky-top" style="top: 2rem;">
                    <!-- Profile Summary -->
                    <div class="card-body border-bottom text-center">
                        <div class="mb-3">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::guard('customer')->user()->name) }}&background=random"
                                alt="Profile" class="rounded-circle img-fluid"
                                style="width: 80px; height: 80px; object-fit: cover;">
                        </div>
                        <h5 class="card-title mb-0">{{ $customer->name }}</h5>
                        <small class="text-muted">{{ $customer->phone }}</small>
                    </div>

                    <!-- Navigation -->
                    <div class="list-group list-group-flush">
                        <a href="#" class="list-group-item list-group-item-action active" data-tab="dashboard">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                        <a href="#" class="list-group-item list-group-item-action" data-tab="profile">
                            <i class="fas fa-user me-2"></i> Profile Information
                        </a>
                        <a href="#" class="list-group-item list-group-item-action" data-tab="orders">
                            <i class="fas fa-shopping-bag me-2"></i> Order History
                        </a>
                        <a href="#" class="list-group-item list-group-item-action" data-tab="settings">
                            <i class="fas fa-cog me-2"></i> Account Settings
                        </a>
                        <a href="{{ route('frontend.customer.logout') }}" class="list-group-item list-group-item-action">
                            <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-9">
                <!-- Dashboard Tab -->
                <div class="tab-content active" id="dashboard">
                    <h2 class="mb-4">Dashboard</h2>

                    <!-- Welcome Card -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Welcome back, {{ explode(' ', $customer->name)[0] }}!</h5>
                            <p class="card-text text-muted">Here's a quick overview of your account activity.</p>
                            <small class="text-muted"><i class="fas fa-calendar-alt me-2"></i>Last login: {{ now()->format('M d, Y') }}</small>
                        </div>
                    </div>

                    <!-- Stats Cards -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="account-stat-card account-stat-card-orders">
                                <div class="account-stat-card__icon">
                                    <i class="fas fa-shopping-bag"></i>
                                </div>
                                <div>
                                    <p class="account-stat-card__label mb-1">Total Orders</p>
                                    <h3 class="account-stat-card__value mb-0">{{ $orders->count() }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="account-stat-card account-stat-card-wishlist">
                                <div class="account-stat-card__icon">
                                    <i class="fas fa-heart"></i>
                                </div>
                                <div>
                                    <p class="account-stat-card__label mb-1">Wishlist Items</p>
                                    <h3 class="account-stat-card__value mb-0">{{ $wishlistCount }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Orders -->
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Recent Orders</h5>
                        </div>
                        <div class="list-group list-group-flush">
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
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between align-items-center flex-column flex-md-row">
                                        <div>
                                            <p class="mb-1 fw-medium">Order #{{ $order->order_no }}</p>
                                            <small class="text-muted">Placed on {{ \Carbon\Carbon::parse($order->order_date ?? $order->created_at)->format('M d, Y') }}</small>
                                        </div>
                                        <div class="d-flex align-items-center gap-3 mt-2 mt-md-0">
                                            <span class="badge bg-{{ $order->invoice_status == \App\Models\Order\Order::ORDER_STATUS_COMPLETED ? 'success' : ($order->invoice_status == \App\Models\Order\Order::INVOICE_STATUS_PENDING ? 'warning' : 'secondary') }}">
                                                {{ \App\Models\Order\Order::INVOICE_STATUSS[$order->invoice_status] ?? 'Pending' }}
                                            </span>
                                            <span class="fw-bold">Tk{{ number_format($order->total ?? 0, 2) }}</span>
                                            <button type="button"
                                                class="btn btn-sm btn-outline-dark"
                                                data-bs-toggle="modal"
                                                data-bs-target="#orderDetailsModal"
                                                data-order='@json($orderPayload)'>
                                                Details
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="list-group-item text-muted">No orders yet.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="tab-content" id="orders">
                    <h2 class="mb-4">Order History</h2>
                    <div class="card">
                        <div class="card-body">
                            @if ($orders->isEmpty())
                                <p class="text-muted mb-0">You have not placed any orders yet.</p>
                            @else
                                <div class="table-responsive">
                                    <table class="table align-middle">
                                        <thead>
                                            <tr>
                                                <th>Order No</th>
                                                <th>Date</th>
                                                <th>Items</th>
                                                <th>Status</th>
                                                <th>Total</th>
                                                <th class="text-end">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($orders as $order)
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
                                                <tr>
                                                    <td>#{{ $order->order_no }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($order->order_date ?? $order->created_at)->format('M d, Y') }}</td>
                                                    <td>{{ $order->orderItems->sum('qty') }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $order->invoice_status == \App\Models\Order\Order::ORDER_STATUS_COMPLETED ? 'success' : ($order->invoice_status == \App\Models\Order\Order::INVOICE_STATUS_PENDING ? 'warning' : 'secondary') }}">
                                                            {{ \App\Models\Order\Order::INVOICE_STATUSS[$order->invoice_status] ?? 'Pending' }}
                                                        </span>
                                                    </td>
                                                    <td>Tk{{ number_format($order->total ?? 0, 2) }}</td>
                                                    <td class="text-end">
                                                        <button type="button"
                                                            class="btn btn-sm btn-outline-dark"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#orderDetailsModal"
                                                            data-order='@json($orderPayload)'>
                                                            Details
                                                        </button>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="tab-content" id="profile">
                    <h2 class="mb-4">Profile Information</h2>
                    <div class="card">
                        <div class="card-body">
                            <div class="row g-4 align-items-start">
                                <div class="col-md-4 text-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($customer->name) }}&background=random"
                                        alt="{{ $customer->name }}"
                                        class="rounded-circle img-fluid border shadow-sm mb-3"
                                        style="width: 110px; height: 110px; object-fit: cover;">
                                    <h5 class="mb-1">{{ $customer->name }}</h5>
                                    <p class="text-muted mb-0">Customer Account</p>
                                </div>

                                <div class="col-md-8">
                                    <div class="row g-3">
                                        <div class="col-sm-6">
                                            <div class="profile-info-card">
                                                <small class="profile-info-label">Full Name</small>
                                                <div class="profile-info-value">{{ $customer->name ?? 'N/A' }}</div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="profile-info-card">
                                                <small class="profile-info-label">Phone Number</small>
                                                <div class="profile-info-value">{{ $customer->phone ?? 'N/A' }}</div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="profile-info-card">
                                                <small class="profile-info-label">Email Address</small>
                                                <div class="profile-info-value">{{ $customer->email ?? 'N/A' }}</div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="profile-info-card">
                                                <small class="profile-info-label">Customer Type</small>
                                                <div class="profile-info-value">
                                                    {{ $customer->type == \App\Models\Sales\Customer::CUSTOMER_TYPE_DEFAULT ? 'Default' : 'Other' }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="profile-info-card">
                                                <small class="profile-info-label">Address</small>
                                                <div class="profile-info-value">{{ $customer->address ?? 'N/A' }}</div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="profile-info-card">
                                                <small class="profile-info-label">Account Status</small>
                                                <div class="profile-info-value">
                                                    {{ \App\Models\Sales\Customer::STATUSES[$customer->status] ?? 'Active' }}
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="profile-info-card">
                                                <small class="profile-info-label">Verified</small>
                                                <div class="profile-info-value">
                                                    {{ $customer->is_verified == \App\Models\Sales\Customer::IS_VERIFIED_YES ? 'Yes' : 'No' }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tab-content" id="settings">
                    <h2 class="mb-4">Account Settings</h2>
                    <div class="card">
                        <div class="card-body">
                            <form action="{{ route('frontend.customer.account.update') }}" method="POST">
                                @csrf
                                <div class="row g-3">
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

                                <div class="pt-4">
                                    <button type="submit" class="btn btn-dark px-4">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <div>
                    <h5 class="modal-title" id="orderDetailsModalLabel">Order Details</h5>
                    <small class="text-muted" id="modal-order-date"></small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-3">
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="order-details-meta-card">
                            <small class="text-muted d-block mb-1">Order No</small>
                            <strong id="modal-order-no">-</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="order-details-meta-card">
                            <small class="text-muted d-block mb-1">Status</small>
                            <strong id="modal-order-status">-</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="order-details-meta-card">
                            <small class="text-muted d-block mb-1">Shipping Address</small>
                            <strong id="modal-order-address">-</strong>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-middle mb-3">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Price</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody id="modal-order-items"></tbody>
                    </table>
                </div>

                <div class="row justify-content-end">
                    <div class="col-md-5">
                        <div class="order-summary-box">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Subtotal</span>
                                <strong id="modal-order-subtotal">Tk0.00</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Shipping</span>
                                <strong id="modal-order-shipping">Tk0.00</strong>
                            </div>
                            <div class="d-flex justify-content-between pt-2 border-top">
                                <span class="fw-semibold">Total</span>
                                <strong id="modal-order-total">Tk0.00</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
<style>
    .account-stat-card {
        display: flex;
        align-items: center;
        gap: 1rem;
        height: 100%;
        padding: 1.35rem 1.5rem;
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 22px;
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        box-shadow: 0 18px 35px rgba(15, 23, 42, 0.05);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .account-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 22px 40px rgba(15, 23, 42, 0.08);
    }

    .account-stat-card__icon {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    .account-stat-card-orders .account-stat-card__icon {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        box-shadow: 0 14px 26px rgba(37, 99, 235, 0.22);
    }

    .account-stat-card-wishlist .account-stat-card__icon {
        background: linear-gradient(135deg, #16a34a 0%, #15803d 100%);
        box-shadow: 0 14px 26px rgba(22, 163, 74, 0.22);
    }

    .account-stat-card__label {
        color: #6b7280;
        font-size: 0.9rem;
        font-weight: 600;
    }

    .account-stat-card__value {
        color: #111827;
        font-size: 2rem;
        font-weight: 700;
        line-height: 1;
    }

    .order-details-meta-card,
    .order-summary-box {
        padding: 1rem;
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 16px;
        background: #f8fafc;
        height: 100%;
    }

    .profile-info-card {
        padding: 1rem 1.1rem;
        border: 1px solid rgba(15, 23, 42, 0.08);
        border-radius: 16px;
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        height: 100%;
    }

    .profile-info-label {
        display: block;
        margin-bottom: 0.35rem;
        color: #6b7280;
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .profile-info-value {
        color: #111827;
        font-size: 0.98rem;
        font-weight: 600;
        word-break: break-word;
    }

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
                        itemsContainer.insertAdjacentHTML('beforeend', `
                            <tr>
                                <td>${item.name || 'Product'}</td>
                                <td class="text-center">${item.qty || 0}</td>
                                <td class="text-end">${formatCurrency(item.price)}</td>
                                <td class="text-end">${formatCurrency(item.total)}</td>
                            </tr>
                        `);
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
