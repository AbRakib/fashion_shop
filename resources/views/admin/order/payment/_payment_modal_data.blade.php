<form id="orderPaymentStoreForm" method="POST" action="{{ route('backend.order.payment.store', $order->id) }}" enctype="multipart/form-data">
    @csrf

    <h5>Due Amount: <span class="text-primary">{{ currencyInfo()['symbol'] }}{{ format_number($order->due_amount) }}</span></h5>
    <div class="row mb-3">
        <div class="col-6">
            <label for="order_payment_date" class="form-label">Date <span class="text-danger">*</span></label>
            <input type="date" id="order_payment_date" class="datepicker-default form-control" name="date" value="{{ now()->format('Y-m-d') }}" required>
        </div>

        <div class="col-6">
            <label for="order_payment_account_id" class="form-label">Account <span class="text-danger">*</span></label>
            <select id="order_payment_account_id" name="account_id" class="form-control select2" required>
                @foreach ($accounts as $account)
                    <option value="{{ $account->id }}">{{ $account->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-6">
            <label for="order_payment_amount" class="form-label">Amount <span class="text-danger">*</span></label>
            <input type="number" step="0.01" min="0.01" max="{{ number_format((float) $order->due_amount, 2, '.', '') }}" id="order_payment_amount" name="amount" class="form-control paymentAmt" value="{{ number_format((float) $order->due_amount, 2, '.', '') }}" required>
        </div>

        @if (! $hasDeliveryChargeExpenseTransaction)
            <div class="col-6">
                <label for="order_delivery_charge_amount" class="form-label">Delivery Charge</label>
                <input type="number" step="0.01" min="0" id="order_delivery_charge_amount" class="form-control" name="delivery_charge_amount" value="{{ number_format((float) ($deliveryChargeDue ?? 0), 2, '.', '') }}">
            </div>
        @endif
    </div>

    <div class="row mb-3">
        <div class="col-12">
            <label for="order_payment_note" class="form-label">Description</label>
            <textarea id="order_payment_note" class="form-control" name="note" placeholder="Description" rows="1"></textarea>
        </div>
    </div>

    <div class="row">
        <div class="col-12 text-end">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </div>
</form>
