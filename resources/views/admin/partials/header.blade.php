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
                    <span class="badge bg-danger rounded-pill">3</span>
                </button>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                    aria-labelledby="page-header-notifications-dropdown">
                    <div class="p-3">
                        <div class="row align-items-center">
                            <div class="col">
                                <h5 class="m-0 font-size-16"> Notifications </h5>
                            </div>
                            <div class="col-auto">
                                <a href="#!" class="small"> Mark all as read</a>
                            </div>
                        </div>
                    </div>
                    <div data-simplebar style="max-height: 230px;">
                        <a href="javascript:void(0);" class="text-dark notification-item">
                            <div class="d-flex align-items-start">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar-xs">
                                        <span class="avatar-title bg-primary rounded-circle font-size-16">
                                            <i class="uil-shopping-basket"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Your order is placed</h6>
                                    <div class="font-size-12 text-muted">
                                        <p class="mb-1">If several languages coalesce the grammar</p>
                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> 3 min ago</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <a href="javascript:void(0);" class="text-dark notification-item">
                            <div class="d-flex align-items-start">
                                <div class="flex-shrink-0 me-3">
                                    <img src="{{ asset('admin/images/users/avatar-3.jpg') }}" class="rounded-circle avatar-xs" alt="user-pic">
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">James Lemire</h6>
                                    <div class="font-size-12 text-muted">
                                        <p class="mb-1">It will seem like simplified English.</p>
                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> 1 hour ago</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <a href="javascript:void(0);" class="text-dark notification-item">
                            <div class="d-flex align-items-start">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar-xs">
                                        <span class="avatar-title bg-success rounded-circle font-size-16">
                                            <i class="uil-truck"></i>
                                        </span>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Your item is shipped</h6>
                                    <div class="font-size-12 text-muted">
                                        <p class="mb-1">If several languages coalesce the grammar</p>
                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> 3 min ago</p>
                                    </div>
                                </div>
                            </div>
                        </a>

                        <a href="javascript:void(0);" class="text-dark notification-item">
                            <div class="d-flex align-items-start">
                                <div class="flex-shrink-0 me-3">
                                    <img src="{{ asset('admin/images/users/avatar-4.jpg') }}" class="rounded-circle avatar-xs" alt="user-pic">
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">Salena Layfield</h6>
                                    <div class="font-size-12 text-muted">
                                        <p class="mb-1">As a skeptical Cambridge friend of mine occidental.</p>
                                        <p class="mb-0"><i class="mdi mdi-clock-outline"></i> 1 hours ago</p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="p-2 border-top">
                        <div class="d-grid">
                            <a class="btn btn-sm btn-link font-size-14 text-center" href="javascript:void(0)">
                                <i class="uil-arrow-circle-right me-1"></i> View More..
                            </a>
                        </div>
                    </div>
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
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
