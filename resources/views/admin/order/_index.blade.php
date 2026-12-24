<div class="admin-order-table-wrap">
    <table class="admin-order-table">
        <thead>
            <tr>
                <th class="admin-col-id">ID</th>
                <th class="admin-col-order">Order</th>
                <th class="admin-col-customer">Customer</th>
                <th class="text-center admin-col-amount">Total Amount</th>
                <th class="text-center admin-col-amount">Due Amount</th>
                <th class="text-center admin-col-items">Items</th>
                <th class="text-center admin-col-status">Status</th>
                <th class="text-end admin-col-action">Action</th>
            </tr>
        </thead>
        <tbody class="mb-4 order-tbody">
            @forelse ($orders as $key=>$order)
                @php
                    $itemCount = (int) $order->orderItems->sum('qty');
                    $dueAmount = (float) $order->due_amount;
                    $canReceivePayment = $dueAmount > 0 && (int) $order->status === $order::STATUS_ACTIVE && in_array((int) $order->invoice_status, [
                        $order::ORDER_STATUS_CONFIRMED,
                        $order::ORDER_SENT_TO_COURIER,
                        $order::ORDER_STATUS_DELIVERED,
                    ], true);
                    $statusText = 'Refunded';
                    $statusClass = 'status-refunded';

                    if ($order->invoice_status == $order::INVOICE_STATUS_PENDING) {
                        $statusText = 'Pending';
                        $statusClass = 'status-pending';
                    } elseif ($order->invoice_status == $order::ORDER_STATUS_CONFIRMED) {
                        $statusText = 'Confirmed';
                        $statusClass = 'status-confirmed';
                    } elseif ($order->invoice_status == $order::ORDER_SENT_TO_COURIER) {
                        $statusText = 'Dispatched';
                        $statusClass = 'status-shipped';
                    } elseif ($order->invoice_status == $order::ORDER_STATUS_DELIVERED) {
                        $statusText = 'Delivered';
                        $statusClass = 'status-delivered';
                    } elseif ($order->invoice_status == $order::ORDER_STATUS_COMPLETED) {
                        $statusText = 'Completed';
                        $statusClass = 'status-completed';
                    } elseif ($order->invoice_status == $order::INVOICE_STATUS_CANCEL) {
                        $statusText = 'Cancelled';
                        $statusClass = 'status-cancelled';
                    }
                @endphp
                <tr>
                    <td class="admin-row-id">{{ $orders->firstItem() + $key }}</td>
                    <td>
                        <div class="admin-order-main admin-order-main-inline">
                            <button type="button"
                                class="admin-order-number admin-order-number-btn"
                                data-order='@json($order->modal_order_payload)'
                                data-order-id="{{ $order->id }}"
                                onclick="showOrderDetails(this)">
                                #ORD-{{ $order->order_no }}
                            </button>
                            <small class="admin-order-date">{{ $order->order_date ? date('d M Y', strtotime($order->order_date)) : 'N/A' }}</small>
                            @if ($order->consignment_id)
                                <span class="admin-order-chip">
                                   CID: {{ $order->consignment_id }}
                                </span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="admin-order-customer-person">
                            @if ($order->customer?->image)
                                <img class="admin-customer-avatar" src="{{ $order->customer->show_image }}" alt="">
                            @else
                                <span class="admin-customer-avatar admin-customer-initial">{{ mb_strtoupper(mb_substr(trim($order->customer->name ?? '?'), 0, 1)) }}</span>
                            @endif
                            <div class="admin-order-customer admin-order-customer-inline">
                                <span class="admin-customer-name">{{ $order->customer->name ?? 'N/A' }}</span>
                                <small class="admin-customer-phone">{{ $order->customer->phone ?? '' }}</small>
                            </div>
                        </div>
                    </td>
                    <td class="text-center">
                        <span class="admin-amount">{{ number_format((float) $order->total, 2) }}</span>
                    </td>
                    <td class="text-center">
                        @if ($dueAmount > 0)
                            <div class="admin-due-wrap">
                                <span class="admin-amount admin-amount-due">{{ number_format($dueAmount, 2) }}</span>
                                @if ($canReceivePayment)
                                    <button type="button"
                                        class="admin-receive-payment-btn"
                                        onclick="receiveDuePayment({{ $order->id }})">
                                        Receive Payment
                                    </button>
                                @endif
                            </div>
                        @else
                            <span class="admin-paid-indicator">Paid</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <button type="button"
                            class="admin-items-pill admin-items-pill-btn"
                            data-order='@json($order->modal_order_payload)'
                            onclick="showOrderProducts(this)">
                            {{ $itemCount }}
                        </button>
                    </td>
                    <td class="text-center">
                        @if ($order->invoice_status == $order::ORDER_STATUS_PENDING)
                            <button type="button" class="admin-status-btn {{ $statusClass }}" onclick="statusChange({{ $order->id }}, {{ $order::ORDER_STATUS_CONFIRMED }})" title="Confirm order">{{ $statusText }}</button>
                        @elseif ($order->invoice_status == $order::ORDER_STATUS_CONFIRMED)
                            <button type="button" class="admin-status-btn {{ $statusClass }}" data-order='@json($order->modal_order_payload)' onclick="confirmDispatch(this, {{ $order->id }})" title="Mark as dispatched">{{ $statusText }}</button>
                        @else
                            <span class="admin-status-btn {{ $statusClass }}">{{ $statusText }}</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="dropdown">
                            <button class="admin-order-action-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Order actions">
                                <i class="fa-solid fa-ellipsis-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end admin-order-action-menu p-0">
                                @if ($order->invoice_status == $order::INVOICE_STATUS_PENDING)
                                    <li>
                                        <a href="javascript:void(0);"
                                            class="dropdown-item d-flex align-items-center gap-2"
                                            onclick="statusChange({{ $order->id }}, {{ $order::ORDER_STATUS_CONFIRMED }})">
                                            <i class="fa-solid fa-circle-check"></i>
                                            Confirm Order
                                        </a>
                                    </li>
                                @elseif($order->invoice_status == $order::ORDER_STATUS_CONFIRMED)
                                    <li>
                                        <a href="javascript:void(0);" class="dropdown-item d-flex align-items-center gap-2"
                                            data-order='@json($order->modal_order_payload)' onclick="confirmDispatch(this, {{ $order->id }})">
                                            <i class="fa-solid fa-truck"></i>
                                            Mark as Dispatched
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);"
                                            class="dropdown-item d-flex align-items-center gap-2"
                                            onclick='openSendCurrierModal({{ $order->id }}, @json($order->order_no), {{ (float) $order->due_amount }})'>
                                            <i class="fa-solid fa-paper-plane"></i>
                                            Send Courier
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);"
                                            class="dropdown-item d-flex align-items-center gap-2"
                                            onclick="statusChange({{ $order->id }}, {{ $order::ORDER_STATUS_DELIVERED }})">
                                            <i class="fa-solid fa-forward-step"></i>
                                            Skip Courier
                                        </a>
                                    </li>
                                @elseif($order->invoice_status == $order::ORDER_SENT_TO_COURIER)
                                    <li>
                                        <a href="javascript:void(0);"
                                            class="dropdown-item d-flex align-items-center gap-2"
                                            onclick="statusChange({{ $order->id }}, {{ $order::ORDER_STATUS_DELIVERED }})">
                                            <i class="fa-solid fa-truck-ramp-box"></i>
                                            Mark as Delivered
                                        </a>
                                    </li>
                                @endif
                                @if($canReceivePayment)
                                    <li>
                                        <a href="javascript:void(0);"
                                            class="dropdown-item d-flex align-items-center gap-2"
                                            onclick="receivePayment({{ $order->id }})">
                                            <i class="fa-solid fa-circle-check"></i>
                                            Receive Payment
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <a href="javascript:void(0);"
                                        class="text-secondary dropdown-item"
                                        onclick="generateInvoice({{ $order->id }})">
                                        <i class="fa-solid fa-file-invoice"></i>
                                        Invoice
                                    </a>
                                </li>
                                <li>
                                    <a href="javascript:void(0);"
                                        class="text-info dropdown-item"
                                        data-order='@json($order->modal_order_payload)'
                                        data-order-id="{{ $order->id }}"
                                onclick="showOrderDetails(this)">
                                        <i class="fa-regular fa-eye"></i>
                                        Details
                                    </a>
                                </li>
                                @if ($order->invoice_status == $order::ORDER_STATUS_PENDING)
                                    <li>
                                        <a href="javascript:void(0);" 
                                            class="text-primary dropdown-item"
                                            onclick="editItem({{ $order->id }})">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                            Edit
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" 
                                            class="text-danger dropdown-item"
                                            onclick="deleteItem({{ $order->id }})">
                                            <i class="fa-regular fa-trash-can"></i>
                                            Delete
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="order-list-empty">No orders found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="order-list-footer">
    <div>Showing {{ $orders->firstItem() ?? 0 }} to {{ $orders->lastItem() ?? 0 }} of <strong>{{ $orders->total() }}</strong> orders</div>
    @if ($orders->hasPages())
        <nav class="order-list-pages" aria-label="Order pages">
            <button type="button" data-href="{{ $orders->previousPageUrl() }}" onclick="getPaginatedData(this)" {{ $orders->onFirstPage() ? 'disabled' : '' }} aria-label="Previous page">‹</button>
            @php $start = max(1, $orders->currentPage() - 2); $end = min($orders->lastPage(), $orders->currentPage() + 2); @endphp
            @if ($start > 1)<button type="button" data-href="{{ $orders->url(1) }}" onclick="getPaginatedData(this)">1</button>@if ($start > 2)<span>…</span>@endif @endif
            @for ($page = $start; $page <= $end; $page++)
                <button type="button" class="{{ $page == $orders->currentPage() ? 'active' : '' }}" data-href="{{ $orders->url($page) }}" onclick="getPaginatedData(this)" {{ $page == $orders->currentPage() ? 'aria-current=page' : '' }}>{{ $page }}</button>
            @endfor
            @if ($end < $orders->lastPage()) @if ($end < $orders->lastPage() - 1)<span>…</span>@endif <button type="button" data-href="{{ $orders->url($orders->lastPage()) }}" onclick="getPaginatedData(this)">{{ $orders->lastPage() }}</button>@endif
            <button type="button" data-href="{{ $orders->nextPageUrl() }}" onclick="getPaginatedData(this)" {{ $orders->hasMorePages() ? '' : 'disabled' }} aria-label="Next page">›</button>
        </nav>
    @endif
</div>
