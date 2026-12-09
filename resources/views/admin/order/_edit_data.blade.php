<form class="px-2" id="orderUpdateForm" action="{{ route('backend.order.update', $order->id) }}" method="post">
    @csrf
    <div class="row g-3">
        <div class="col-md-6">
            <label for="order_customer_name" class="form-label">
                Customer Name
                <span class="text-danger">*</span>
            </label>
            <input type="text" id="order_customer_name" class="form-control" name="name"
                value="{{ $order->customer->name ?? '' }}" required>
        </div>
        <div class="col-md-6">
            <label for="order_phone" class="form-label">
                Phone
                <span class="text-danger">*</span>
            </label>
            <input type="text" id="order_phone" class="form-control" name="phone"
                value="{{ $order->customer->phone ?? '' }}" required>
        </div>

        <div class="col-md-6">
            <label for="order_email" class="form-label">Email</label>
            <input type="email" id="order_email" class="form-control" name="email"
                value="{{ $order->customer->email ?? '' }}">
        </div>
        <div class="col-md-6">
            <label for="order_date" class="form-label">
                Order Date
                <span class="text-danger">*</span>
            </label>
            <input type="date" id="order_date" class="form-control" name="order_date"
                value="{{ $order->order_date ? \Carbon\Carbon::parse($order->order_date)->format('Y-m-d') : now()->format('Y-m-d') }}" required>
        </div>

        <div class="col-md-6">
            <label for="delivery_charge_id" class="form-label">
                Delivery Charge
                <span class="text-danger">*</span>
            </label>
            <select id="delivery_charge_id" class="form-select" name="delivery_charge_id" required>
                @foreach ($deliveryCharges as $deliveryCharge)
                    <option value="{{ $deliveryCharge->id }}"
                        {{ (int) $order->shipping_method_id === (int) $deliveryCharge->id ? 'selected' : '' }}>
                        {{ $deliveryCharge->name }} ({{ number_format((float) $deliveryCharge->amount, 2) }} TK)
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label for="payment_method_id" class="form-label">
                Payment Method
                <span class="text-danger">*</span>
            </label>
            <select id="payment_method_id" class="form-select" name="payment_method_id" required>
                @foreach ($paymentMethods as $paymentMethod)
                    <option value="{{ $paymentMethod->id }}"
                        {{ (int) $order->payment_method_id === (int) $paymentMethod->id ? 'selected' : '' }}>
                        {{ $paymentMethod->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-12">
            <label for="order_address" class="form-label">
                Address
                <span class="text-danger">*</span>
            </label>
            <textarea id="order_address" class="form-control" name="address" rows="2" required>{{ $order->customer->address ?? '' }}</textarea>
        </div>

        <div class="col-12">
            <label for="order_note" class="form-label">Order Note</label>
            <textarea id="order_note" class="form-control" name="order_note" rows="3">{{ $order->order_note ?? '' }}</textarea>
        </div>

        <div class="col-12">
            <div class="border rounded-3 p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0">Order Items</h6>
                    <span class="badge bg-light text-dark border">{{ $order->orderItems->count() }} items</span>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-end" style="width: 130px;">Price</th>
                                <th class="text-end" style="width: 110px;">Qty</th>
                                <th class="text-end" style="width: 140px;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->orderItems as $item)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ optional($item->product)->name ?? 'Product' }}</div>
                                        <small class="text-muted">Item ID: {{ $item->id }}</small>
                                        <input type="hidden" name="order_detail_ids[]" value="{{ $item->id }}">
                                    </td>
                                    <td>
                                        <input type="number" step="0.01" min="0" class="form-control form-control-sm text-end order-item-price"
                                            name="sell_prices[]" value="{{ number_format((float) $item->sell_price, 2, '.', '') }}" required>
                                    </td>
                                    <td>
                                        <input type="number" min="1" class="form-control form-control-sm text-end order-item-qty"
                                            name="quantities[]" value="{{ (int) $item->qty }}" required>
                                    </td>
                                    <td class="text-end fw-semibold order-item-total">
                                        {{ number_format((float) $item->total_amount, 2) }} TK
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="border rounded-3 p-3 bg-light">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <strong id="order-edit-subtotal">{{ number_format((float) $order->subtotal, 2) }} TK</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Shipping</span>
                    <strong id="order-edit-shipping">{{ number_format((float) $order->shipping_cost, 2) }} TK</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Grand Total</span>
                    <strong id="order-edit-total">{{ number_format((float) $order->total, 2) }} TK</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Update Order</button>
    </div>
</form>
