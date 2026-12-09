<div class="row g-3">
    <div class="col-md-6">
        <div class="border rounded p-3 h-100">
            <h6 class="mb-3">Order Info</h6>
            <div class="mb-2"><strong>Order No:</strong> {{ $order->order_no }}</div>
            <div class="mb-2"><strong>Date:</strong> {{ date('d M Y', strtotime($order->order_date)) }}</div>
            <div class="mb-2"><strong>Status:</strong> {{ $order::INVOICE_STATUSS[$order->invoice_status] ?? 'Unknown' }}</div>
            <div class="mb-2"><strong>Consignment:</strong> {{ $order->consignment_id ?: 'N/A' }}</div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="border rounded p-3 h-100">
            <h6 class="mb-3">Customer Info</h6>
            <div class="mb-2"><strong>Name:</strong> {{ optional($order->customer)->name ?? 'N/A' }}</div>
            <div class="mb-2"><strong>Phone:</strong> {{ optional($order->customer)->phone ?? 'N/A' }}</div>
            <div class="mb-2"><strong>Email:</strong> {{ optional($order->customer)->email ?? 'N/A' }}</div>
            <div class="mb-2"><strong>Address:</strong> {{ optional($order->customer)->address ?? 'N/A' }}</div>
        </div>
    </div>

    <div class="col-12">
        <div class="border rounded p-3">
            <h6 class="mb-3">Items</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th class="text-end">Price</th>
                            <th class="text-end">Qty</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($order->orderItems as $item)
                            <tr>
                                <td>
                                    <div>{{ optional($item->product)->name ?? 'N/A' }}</div>
                                    @if (optional($item->variation)->variation_name || optional($item->variation)->name)
                                        <small class="text-muted">
                                            {{ optional($item->variation)->variation_name ?: optional($item->variation)->name }}
                                        </small>
                                    @endif
                                </td>
                                <td class="text-end">{{ number_format($item->sell_price, 2) }}</td>
                                <td class="text-end">{{ $item->qty }}</td>
                                <td class="text-end">{{ number_format($item->total_amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">No items found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="border rounded p-3">
                    <strong>Subtotal:</strong> {{ number_format($order->subtotal, 2) }}
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-3">
                    <strong>Discount:</strong> {{ number_format($order->discount ?? 0, 2) }}
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-3">
                    <strong>Shipping:</strong> {{ number_format($order->shipping_cost, 2) }}
                </div>
            </div>
            <div class="col-md-4">
                <div class="border rounded p-3">
                    <strong>Due Amount:</strong> {{ number_format($order->due_amount, 2) }}
                </div>
            </div>
        </div>
    </div>
</div>
