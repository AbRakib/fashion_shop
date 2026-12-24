<header id="page-topbar">
    <div class="navbar-header">
        <div class="d-flex align-items-center admin-header-main">
            <div class="navbar-brand-box">
                <a href="{{ route('backend.dashboard') }}" class="logo logo-dark">
                    <span class="logo-sm">
                        <img src="{{ $global_company?->show_image ?: asset('admin/images/default_logo.webp') }}" alt="" class="admin-header-logo admin-header-logo-sm">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ $global_company?->show_image ?: asset('admin/images/default_logo.webp') }}" alt="" class="admin-header-logo admin-header-logo-lg">
                    </span>
                </a>

                <a href="backend.dashboard" class="logo logo-light">
                    <span class="logo-sm">
                        <img src="{{ $global_company?->show_image ?: asset('admin/images/default_logo.webp') }}" alt="" class="admin-header-logo admin-header-logo-sm">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ $global_company?->show_image ?: asset('admin/images/default_logo.webp') }}" alt="" class="admin-header-logo admin-header-logo-lg">
                    </span>
                </a>
            </div>

            <button type="button" class="btn btn-sm px-3 font-size-16 header-item waves-effect vertical-menu-btn" aria-label="Toggle navigation">
                <i class="fa fa-fw fa-bars"></i>
            </button>
            <div class="admin-header-heading">
                <h1>{{ $pageHeaderTitle ?? $pageTitle ?? "Dashboard" }}</h1>
                @if (!empty($pageBreadcrumbs))
                    <nav aria-label="Breadcrumb" class="order-header-breadcrumb">
                        @foreach ($pageBreadcrumbs as $pageBreadcrumb)
                            @if (!$loop->first)<span aria-hidden="true"> / </span>@endif
                            @if (!$loop->last && !empty($pageBreadcrumb['link']))
                                <a href="{{ $pageBreadcrumb['link'] }}">{{ $pageBreadcrumb['text'] }}</a>
                            @else
                                <span {{ $loop->last ? 'aria-current=page' : '' }}>{{ $pageBreadcrumb['text'] }}</span>
                            @endif
                        @endforeach
                    </nav>
                @endif
            </div>
        </div>

        <div class="d-flex align-items-center admin-header-actions">

            <div class="d-flex align-items-center justify-content-center visit-site">
                <a href="{{ route('frontend.home') }}" target="_blank" rel="noopener noreferrer" class="admin-visit-button">
                    <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                    Visit Now
                </a>
            </div>
            <div class="dropdown d-inline-block">
                <button type="button" class="btn header-item noti-icon" id="page-header-notifications-dropdown"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Notifications">
                    <i class="fa-regular fa-bell"></i>
                    <span class="badge bg-danger rounded-pill d-none" id="notification-count"></span>
                </button>
                <div class="dropdown-menu dropdown-menu-end p-0 admin-notification-panel" aria-labelledby="page-header-notifications-dropdown">
                    <div class="admin-notification-header">
                        <div>
                            <h5>Notifications</h5>
                            <p>Your latest store activity</p>
                        </div>
                        <button type="button" id="notifications-read-all">Mark all as read</button>
                    </div>
                    <div class="admin-notification-section-label">RECENT ORDERS</div>
                    <div id="notification-list" class="admin-notification-list" aria-live="polite">
                        <div class="admin-notification-state"><span class="admin-notification-state-icon"><i class="fa-regular fa-bell" aria-hidden="true"></i></span><strong>Loading notifications</strong><span>Please wait a moment.</span></div>
                    </div>
                    <div class="admin-notification-footer"><a href="{{ route('backend.order.index') }}">View all orders <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></a></div>
                </div>
            </div>

            <div class="dropdown d-inline-block">
                @php
                    $adminUser = Auth::user();
                @endphp
                <button type="button" 
                    class="btn header-item admin-header-profile" 
                    id="page-header-user-dropdown"
                    data-bs-toggle="dropdown" 
                    aria-haspopup="true" 
                    aria-expanded="false">
                        <img class="rounded-circle header-profile-user" src="{{ $adminUser?->show_image }}"
                        alt="Header Avatar">
                    <span class="d-none d-md-flex admin-header-profile-copy">
                        <span>{{ $adminUser?->name ?? 'Admin' }}</span>
                        <small>{{ \App\Models\User::USER_TYPES[$adminUser?->type ?? \App\Models\User::USER_TYPE_ADMIN] ?? 'Admin' }}</small>
                    </span>
                    <i class="fa-solid fa-chevron-down d-none d-md-inline-block" aria-hidden="true"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end admin-profile-menu">
                    <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#adminProfileModal">
                        <i class="fa-regular fa-user" aria-hidden="true"></i>
                        <span class="align-middle">View Profile</span>
                    </button>
                    <a class="dropdown-item" href="{{ route('backend.setting.index') }}">
                        <i class="fa-solid fa-gear" aria-hidden="true"></i> <span class="align-middle">Settings</span>
                    </a>
                    <a class="dropdown-item" href="{{ route('auth.logout') }}">
                        <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>
                        <span class="align-middle">Sign out</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</header>

<div class="modal fade" id="adminProfileModal" tabindex="-1" aria-labelledby="adminProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title" id="adminProfileModalLabel">Admin Profile</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-3">
                <div class="text-center mb-4">
                    <img src="{{ $adminUser?->show_image }}"
                        alt="{{ $adminUser?->name ?? 'Admin' }}"
                        class="rounded-circle border shadow-sm mb-3"
                        style="width: 88px; height: 88px; object-fit: cover;">
                    <h4 class="mb-1">{{ $adminUser?->name ?? 'Admin' }}</h4>
                    <p class="text-muted mb-0">
                        {{ \App\Models\User::USER_TYPES[$adminUser?->type ?? \App\Models\User::USER_TYPE_ADMIN] ?? 'Admin' }}
                    </p>
                </div>

                <div class="list-group list-group-flush">
                    <div class="list-group-item px-0">
                        <small class="text-muted d-block mb-1">Email</small>
                        <span>{{ $adminUser?->email ?? 'N/A' }}</span>
                    </div>
                    <div class="list-group-item px-0">
                        <small class="text-muted d-block mb-1">Phone</small>
                        <span>{{ $adminUser?->phone ?? 'N/A' }}</span>
                    </div>
                    <div class="list-group-item px-0">
                        <small class="text-muted d-block mb-1">Employee ID</small>
                        <span>{{ $adminUser?->employee_id ?? 'N/A' }}</span>
                    </div>
                    <div class="list-group-item px-0">
                        <small class="text-muted d-block mb-1">Address</small>
                        <span>{{ $adminUser?->address ?? 'N/A' }}</span>
                    </div>
                    <div class="list-group-item px-0 border-bottom-0">
                        <small class="text-muted d-block mb-1">Joined</small>
                        <span>{{ $adminUser?->joining_date ?? ($adminUser?->created_at ?? 'N/A') }}</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <a href="{{ route('backend.setting.index') }}" class="btn btn-light">Settings</a>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const list = document.getElementById('notification-list');
    const count = document.getElementById('notification-count');
    const csrf = @json(csrf_token());
    const readUrl = @json(route('backend.notifications.order-read', ['orderId' => '__id__']));
    function showNotificationState(title, description) {
        list.replaceChildren();
        const state = document.createElement('div');
        state.className = 'admin-notification-state';
        const icon = document.createElement('span');
        icon.className = 'admin-notification-state-icon';
        icon.innerHTML = '<i class="fa-regular fa-bell" aria-hidden="true"></i>';
        const heading = document.createElement('strong');
        heading.textContent = title;
        const detail = document.createElement('span');
        detail.textContent = description;
        state.append(icon, heading, detail);
        list.appendChild(state);
    }
    async function refreshNotifications() {
        try {
            const response = await fetch(@json(route('backend.notifications.index')), {headers: {'Accept': 'application/json'}});
            if (!response.ok) throw new Error('Request failed');
            const data = await response.json();
            count.textContent = data.count;
            count.classList.toggle('d-none', !data.count);
            list.replaceChildren();
            if (!data.notifications.length) {
                showNotificationState('No orders yet', 'New online orders will appear here.');
            }
            data.notifications.forEach(function (notification) {
                const link = document.createElement('a');
                link.className = 'admin-notification-item';
                link.href = notification.url;
                const icon = document.createElement('span');
                icon.className = 'admin-notification-order-icon';
                icon.innerHTML = '<i class="fa-solid fa-bag-shopping" aria-hidden="true"></i>';
                const content = document.createElement('span');
                content.className = 'admin-notification-content';
                const title = document.createElement('strong');
                title.textContent = notification.message;
                const time = document.createElement('span');
                time.className = 'admin-notification-time';
                time.textContent = notification.time;
                content.append(title, time);
                link.append(icon, content);
                link.addEventListener('click', async function (event) {
                    event.preventDefault();
                    try {
                        const result = await fetch(readUrl.replace('__id__', notification.order_id), {method: 'POST', headers: {'X-CSRF-TOKEN': csrf, 'Accept': 'application/json'}});
                        if (result.ok) window.location.href = link.href;
                    } catch (error) { console.error('Could not mark notification as read', error); }
                });
                list.appendChild(link);
            });
        } catch (error) {
            showNotificationState('Unable to load notifications', 'Please try again in a moment.');
            console.error('Could not load notifications', error);
        }
    }
    window.markOrderNotificationRead = async function (orderId) {
        try {
            const response = await fetch(readUrl.replace('__id__', orderId), {method: 'POST', headers: {'X-CSRF-TOKEN': csrf, 'Accept': 'application/json'}});
            if (response.ok) refreshNotifications();
        } catch (error) { console.error('Could not mark notification as read', error); }
    };
    document.getElementById('notifications-read-all').addEventListener('click', async function () {
        try {
            const response = await fetch(@json(route('backend.notifications.read-all')), {method: 'POST', headers: {'X-CSRF-TOKEN': csrf, 'Accept': 'application/json'}});
            if (response.ok) refreshNotifications();
        } catch (error) { console.error('Could not mark notifications as read', error); }
    });
    document.getElementById('page-header-notifications-dropdown').addEventListener('show.bs.dropdown', async function () {
        try {
            const response = await fetch(@json(route('backend.notifications.read-all')), {method: 'POST', headers: {'X-CSRF-TOKEN': csrf, 'Accept': 'application/json'}});
            if (response.ok) await refreshNotifications();
        } catch (error) { console.error('Could not mark notifications as read', error); }
    });
    refreshNotifications();
    setInterval(refreshNotifications, 30000);
})();
</script>
