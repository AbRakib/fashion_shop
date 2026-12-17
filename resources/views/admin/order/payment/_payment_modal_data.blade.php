<form id="orderPaymentStoreForm" method="POST" action="{{ route('backend.order.payment.store', $order->id) }}" enctype="multipart/form-data">
    @csrf
    <p class="payment-due">Due Amount: <strong>{{ currencyInfo()['symbol'] }}{{ format_number($order->due_amount) }}</strong></p>
    <div class="cash-in-field">
        <label for="order_payment_date"><i class="fa fa-calendar" aria-hidden="true"></i>Date <span class="text-danger">*</span></label>
        <input type="date" id="order_payment_date" class="datepicker-default form-control" name="date" value="{{ now()->format('Y-m-d') }}" required>
    </div>
    <div class="cash-in-field">
        <label for="order_payment_account_id"><i class="fa fa-bank" aria-hidden="true"></i>Account <span class="text-danger">*</span></label>
        <select id="order_payment_account_id" name="account_id" class="form-control" required>
            @foreach ($accounts as $account)
                <option value="{{ $account->id }}">{{ $account->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="cash-in-field">
        <label for="order_payment_amount"><i class="fa fa-money" aria-hidden="true"></i>Amount <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0.01" max="{{ number_format((float) $order->due_amount, 2, '.', '') }}" id="order_payment_amount" name="amount" class="form-control" value="{{ number_format((float) $order->due_amount, 2, '.', '') }}" required>
    </div>
    @if (! $hasDeliveryChargeExpenseTransaction)
        <div class="cash-in-field">
            <label for="order_delivery_charge_amount"><i class="fa fa-truck" aria-hidden="true"></i>Delivery Charge</label>
            <input type="number" step="0.01" min="0" id="order_delivery_charge_amount" class="form-control" name="delivery_charge_amount" value="{{ number_format((float) ($deliveryChargeDue ?? 0), 2, '.', '') }}">
        </div>
    @endif
    <div class="cash-in-field">
        <label for="order_payment_note"><i class="fa fa-file-text-o" aria-hidden="true"></i>Description</label>
        <textarea id="order_payment_note" class="form-control" name="note" placeholder="Add a description" rows="3"></textarea>
    </div>
    <div class="modal-footer px-0 pb-0 mt-4">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="cash-in-primary">Save Payment</button>
    </div>
</form>
