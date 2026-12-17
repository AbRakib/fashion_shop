<div class="row g-3 mb-4">
    <div class="col-sm-6"><small class="text-muted">Purchase No</small><div class="fw-bold">{{ $purchase->purchase_no }}</div></div>
    <div class="col-sm-6"><small class="text-muted">Purchase Date</small><div class="fw-bold">{{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d M, Y') }}</div></div>
    <div class="col-sm-6"><small class="text-muted">Supplier</small><div class="fw-bold">{{ $purchase->supplier->name ?? 'N/A' }}</div><div>{{ $purchase->supplier->phone ?? '' }}</div></div>
    <div class="col-sm-6"><small class="text-muted">Payment Status</small><div class="fw-bold">{{ $purchase::PAYMENT_STATUSES[$purchase->payment_status] ?? 'N/A' }}</div></div>
</div>
<div class="table-responsive"><table class="table">
    <thead><tr><th>Product</th><th class="text-end">Qty</th><th class="text-end">Unit Price</th><th class="text-end">Total</th></tr></thead>
    <tbody>@foreach ($purchase->details as $item)<tr><td>{{ $item->product->name ?? 'Unavailable product' }} @if ($item->variation && $item->variation->name) <small>{{ $item->variation->name }}</small> @endif</td><td class="text-end">{{ $item->purchase_qty }}</td><td class="text-end">{{ currencyInfo()['symbol'] }}{{ format_number($item->cost_price) }}</td><td class="text-end">{{ currencyInfo()['symbol'] }}{{ format_number($item->subtotal) }}</td></tr>@endforeach</tbody>
</table></div>
<div class="text-end"><p class="mb-1">Total: <strong>{{ currencyInfo()['symbol'] }}{{ format_number($purchase->payable_amount) }}</strong></p><p class="mb-1">Paid: {{ currencyInfo()['symbol'] }}{{ format_number($purchase->paid_amount) }}</p><p class="mb-0">Due: {{ currencyInfo()['symbol'] }}{{ format_number($purchase->due_amount) }}</p></div>
@if ($purchase->note)<p class="mt-3 mb-0"><strong>Notes:</strong> {{ $purchase->note }}</p>@endif
