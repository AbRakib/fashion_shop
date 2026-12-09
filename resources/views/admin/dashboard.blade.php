@extends('admin.layout')
@section('content')
    <!-- end page title -->
    <div class="row">
        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="float-end mt-2">
                        <div id="total-revenue-chart" data-colors='["--bs-primary"]'></div>
                    </div>
                    <div>
                        <h4 class="mb-1 mt-1">{{ number_format((float) ($dashboardStats['total_balance'] ?? 0), 2) }}</h4>
                        <p class="text-muted mb-0">Total Balance</p>
                    </div>
                </div>
            </div>
        </div> <!-- end col-->

        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="float-end mt-2">
                        <div id="orders-chart" data-colors='["--bs-success"]'> </div>
                    </div>
                    <div>
                        <h4 class="mb-1 mt-1"><span data-plugin="counterup">{{ $dashboardStats['total_orders'] ?? 0 }}</span></h4>
                        <p class="text-muted mb-0">Total Orders</p>
                    </div>
                </div>
            </div>
        </div> <!-- end col-->

        <div class="col-md-6 col-xl-3">
            <div class="card">
                <div class="card-body">
                    <div class="float-end mt-2">
                        <div id="customers-chart" data-colors='["--bs-primary"]'> </div>
                    </div>
                    <div>
                        <h4 class="mb-1 mt-1"><span data-plugin="counterup">{{ $dashboardStats['total_customers'] ?? 0 }}</span></h4>
                        <p class="text-muted mb-0">Total Customers</p>
                    </div>
                </div>
            </div>
        </div> <!-- end col-->

        <div class="col-md-6 col-xl-3">

            <div class="card">
                <div class="card-body">
                    <div class="float-end mt-2">
                        <div id="growth-chart" data-colors='["--bs-warning"]'></div>
                    </div>
                    <div>
                        <h4 class="mb-1 mt-1">+ <span data-plugin="counterup">12.58</span>%</h4>
                        <p class="text-muted mb-0">Growth</p>
                    </div>
                </div>
            </div>
        </div> <!-- end col-->
    </div> <!-- end row-->

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h4 class="card-title mb-0">Latest Orders</h4>
                        <a href="{{ route('backend.order.index') }}" class="btn btn-light btn-sm">View All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-centered table-nowrap mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Date</th>
                                    <th class="text-center">Items</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($latestOrders as $order)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold text-dark">#{{ $order->order_no }}</div>
                                            @if ($order->consignment_id)
                                                <small class="text-muted">Consignment: {{ $order->consignment_id }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="fw-medium">{{ $order->customer->name ?? 'Guest Customer' }}</div>
                                            <small class="text-muted">{{ $order->customer->phone ?? 'No phone' }}</small>
                                        </td>
                                        <td>{{ $order->order_date ? date('d M Y', strtotime($order->order_date)) : '-' }}</td>
                                        <td class="text-center">{{ $order->dashboard_items_count }}</td>
                                        <td class="text-end">{{ number_format((float) $order->total, 2) }}</td>
                                        <td class="text-center">
                                            <span class="badge rounded-pill bg-{{ $order->dashboard_status_class }}-subtle text-{{ $order->dashboard_status_class }} font-size-12">
                                                {{ $order->dashboard_status_label }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-5">No recent orders found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <!-- end table-responsive -->
                </div>
            </div>
        </div>
    </div>
            <!-- end row -->


        </div> <!-- container-fluid -->
    </div>
    <!-- End Page-content -->
@endsection
