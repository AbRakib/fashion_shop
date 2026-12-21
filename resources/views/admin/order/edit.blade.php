@extends('admin.layout')

@section('content')
<div class="order-edit-page">
    <form id="orderUpdateForm" action="{{ route('backend.order.update', $order->id) }}" method="post">
        @csrf
        <div class="order-edit-layout">
            <section class="fashion-card order-edit-card">
                <h2>Order Details</h2>
                <div class="order-edit-fields">
                    <div class="customer-summary">
                        <strong class="customer-caption">Customer Info:</strong>
                        <strong id="customer-summary-name">{{ $order->customer->name ?? '' }}</strong>
                        <span id="customer-summary-phone">{{ $order->customer->phone ?? '' }}</span>
                        <span id="customer-summary-address">{{ $order->customer->address ?? '' }}</span>
                    </div>
                    <div id="customer-fields" class="customer-fields" hidden>
                    <div class="order-field"><label for="customer_name">Customer Name</label><input id="customer_name" class="form-control" name="name" value="{{ $order->customer->name ?? '' }}" required></div>
                    <div class="order-field"><label for="customer_phone">Phone</label><input id="customer_phone" class="form-control" name="phone" value="{{ $order->customer->phone ?? '' }}" required></div>
                    <div class="order-field"><label for="customer_email">Email</label><input id="customer_email" type="email" class="form-control" name="email" value="{{ $order->customer->email ?? '' }}"></div>
                    <div class="order-field"><label for="customer_address">Address</label><textarea id="customer_address" class="form-control" name="address" required>{{ $order->customer->address ?? '' }}</textarea></div>
                    </div>
                    <div class="order-field"><label for="order_date">Order Date</label><input id="order_date" type="date" class="form-control" name="order_date" value="{{ \Carbon\Carbon::parse($order->order_date)->format('Y-m-d') }}" required></div>
                    <div class="order-field"><label for="payment_method_id">Payment Method</label><select id="payment_method_id" class="form-select" name="payment_method_id" required>@foreach ($paymentMethods as $method)<option value="{{ $method->id }}" @selected((int) $order->payment_method_id === (int) $method->id)>{{ $method->name }}</option>@endforeach</select></div>
                    <div class="order-field"><label for="delivery_charge_id">Delivery Charge</label><select id="delivery_charge_id" class="form-select" name="delivery_charge_id" required>@foreach ($deliveryCharges as $charge)<option value="{{ $charge->id }}" data-amount="{{ $charge->amount }}" @selected((int) $order->shipping_method_id === (int) $charge->id)>{{ $charge->name }} ({{ number_format((float) $charge->amount, 2) }} TK)</option>@endforeach</select></div>
                    <div class="order-field"><label for="delivery_charge_amount">Custom Delivery Amount</label><input id="delivery_charge_amount" type="number" min="0" step="0.01" class="form-control" name="delivery_charge_amount" value="{{ $order->shipping_cost }}" required></div>
                </div>
            </section>
            <section class="fashion-card order-edit-card items-card">
                <h2>Order Items</h2>
                <div class="table-responsive"><table class="table align-middle order-edit-table"><colgroup><col class="col-index"><col class="col-product"><col class="col-available"><col class="col-qty"><col class="col-price"><col class="col-total"></colgroup><thead><tr><th>#</th><th>Product</th><th>Available</th><th>Qty</th><th>Sell Price</th><th>Total</th></tr></thead><tbody>
                    @foreach ($order->orderItems as $item)
                    <tr data-variation-id="{{ $item->variation_id }}"><td><span class="item-index">{{ $loop->iteration }}</span></td><td>{{ $item->variation->full_name ?? $item->product->name ?? 'Product' }}@if ($item->variation && $item->variation->sku)<small class="item-sku">{{ $item->variation->sku }}</small>@endif<input type="hidden" name="order_detail_ids[]" value="{{ $item->id }}"></td><td>{{ $item->variation->available_qty ?? "—" }}</td><td><input type="number" min="1" name="quantities[]" class="form-control item-qty" value="{{ (int) $item->qty }}" required></td><td><input type="number" min="0" step="0.01" name="sell_prices[]" class="form-control item-price" value="{{ $item->sell_price }}" required></td><td class="item-total"></td></tr>
                    @endforeach
                </tbody></table></div>
                <div class="add-order-item">
                    <button type="button" id="add-order-item" class="add-order-item-button"><i class="fa-solid fa-plus"></i> Add new item</button>
                    <div id="product-picker" class="product-picker" hidden>
                        <input id="product-search" type="search" class="form-control" placeholder="Search Products" autocomplete="off">
                        <div id="product-results" class="product-results"></div>
                    </div>
                </div>
                <div class="order-edit-totals">
                    <div><span>Subtotal</span><strong id="subtotal"></strong></div>
                    <div><label for="discount">Discount</label><div class="order-discount-input"><span>{{ currencyInfo()['symbol'] }}</span><input type="number" id="discount" name="discount" min="0" step="0.01" class="form-control" value="{{ $order->discount }}" required></div></div>
                    <div><span>Delivery Charge</span><strong id="shipping"></strong></div>
                    <div class="grand-total"><strong>Grand Total</strong><strong id="total"></strong></div>
                </div>
                <div class="order-edit-note"><label for="order_note">Notes / Terms</label><textarea id="order_note" name="order_note" class="form-control" rows="3">{{ $order->order_note }}</textarea></div>
            </section>
        </div>
        <div class="order-submit text-end mobile-text-center mt-4 mb-5">
            <a href="{{ route('backend.order.index') }}" class="order-cancel">Cancel</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check" aria-hidden="true"></i> Update Order</button>
        </div>
    </form>
</div>
@endsection

@section('css')
<style>
 .order-edit-layout{display:grid;grid-template-columns:minmax(0,1fr);gap:24px;align-items:start}
.order-edit-page .order-submit{display:flex;align-items:center;justify-content:flex-end;gap:12px}
.order-edit-page .order-submit .btn{padding:11px 20px;border-radius:8px;background:#8441df;border-color:#8441df;font-size:13px;font-weight:600}
.order-edit-page .order-submit .btn:hover{background:#7135c3;border-color:#7135c3}
.order-edit-page .order-submit .btn i{margin-right:5px}
.order-edit-page .order-cancel{padding:10px 16px;border:1px solid #e5def1;border-radius:8px;color:#544763;font-size:13px;font-weight:600}
.order-edit-page .order-cancel:hover{color:#7440bd;background:#f7f2ff}
@media(max-width:575.98px){.order-edit-page .order-submit{justify-content:center}}
.order-edit-card{padding:0;margin:0;overflow:hidden;border:1px solid #e5e5ed;border-radius:16px;background:#fff;box-shadow:0 2px 8px rgba(32,27,58,.04)}
.order-edit-card h2{font-size:18px;font-weight:700;margin:0;padding:24px 26px;color:#101828}
.order-edit-fields{display:grid;gap:16px;padding:8px 26px 26px}
.customer-summary{display:flex;flex-direction:column;background:#f9f7fb;border:1px solid #e8e2ef;border-radius:10px;padding:18px;color:#243552;font-size:13px}.customer-caption{color:#7c8999;font-size:11px;margin-bottom:10px}.customer-edit-link{align-self:flex-start;padding:0;margin-top:12px;background:none;border:0;color:#8542d4;font-size:12px}.customer-fields{display:grid;gap:16px}.customer-fields[hidden]{display:none}.item-index{display:inline-block;background:#f0e6fa;color:#8542d4;border-radius:3px;padding:2px 6px;font-size:11px}.item-sku{display:block;color:#8793a2;margin-top:4px}.item-total{color:#00a76f;font-weight:600}
.order-field{position:relative}.order-field label{position:absolute;top:-8px;left:12px;background:#fff;padding:0 5px;font-size:11px;z-index:1;color:#243552}.order-field .form-control,.order-field .form-select{min-height:44px;border:1px solid #c9d3e1;border-radius:7px;color:#243552}.order-field textarea.form-control{min-height:70px}
.order-edit-table{min-width:700px;margin:0;color:#243552;table-layout:fixed}.order-edit-table .col-index{width:56px}.order-edit-table .col-product{width:auto}.order-edit-table .col-available{width:120px}.order-edit-table .col-qty{width:120px}.order-edit-table .col-price{width:150px}.order-edit-table .col-total{width:180px}.order-edit-table tbody tr{background:#f8f9fa}.order-edit-table tbody td{background:transparent}.order-edit-table th:nth-child(3),.order-edit-table td:nth-child(3),.order-edit-table th:nth-child(4),.order-edit-table th:nth-child(5){text-align:center}.order-edit-table td:nth-child(3){color:#00a76f;font-weight:600}.order-edit-table .item-qty,.order-edit-table .item-price{text-align:center;margin:auto}.order-edit-table thead{background:#f7f5fa}.order-edit-table th{font-size:12px;font-weight:600}.order-edit-table th,.order-edit-table td{padding:14px 16px;vertical-align:middle}.order-edit-table .item-qty,.order-edit-table .item-price{min-width:0;width:100%;max-width:none;height:44px;border:1px solid #c9d3e1;border-radius:7px;background:#fff;color:#263449}.order-edit-table th:last-child,.order-edit-table td:last-child{text-align:right;padding-right:30px}
.order-edit-totals{margin-left:auto;width:min(100%,420px);padding:12px 26px}.order-edit-totals>div{display:flex;align-items:center;justify-content:space-between;gap:20px;padding:10px 0}.order-edit-totals .order-discount-input{display:inline-flex;align-items:center;gap:6px;width:150px}.order-discount-input span{color:#6b7280;font-weight:600}.order-edit-totals input{min-width:0;width:100%;height:44px;text-align:right;border:1px solid #c9d3e1;border-radius:7px;background:#fff;color:#263449}.order-edit-totals .grand-total{border-top:1px solid #e9ebf0;margin-top:8px;padding-top:16px;color:#243552}.order-edit-note{border-top:1px solid #eee;padding:20px 26px}.order-edit-note label{font-size:11px;margin-bottom:6px;color:#243552}.order-edit-note textarea{border:0;box-shadow:none;padding:0;resize:vertical}
.add-order-item{position:relative;border-top:1px solid #e9ebf0;border-bottom:1px solid #e9ebf0;padding:16px 24px}.add-order-item-button{border:0;background:none;color:#7440bd;font-size:13px;font-weight:600}.add-order-item-button i{font-size:18px;margin-right:8px}.product-picker{position:absolute;z-index:10;top:100%;left:14px;right:14px;padding:10px;background:#fff;border:1px solid #d8dfeb;border-radius:0 0 8px 8px;box-shadow:0 3px 10px #0002}.product-picker>input{height:44px;border:1px solid #c9d3e1;border-radius:8px}.product-picker[hidden]{display:none}.product-results{max-height:260px;overflow:auto;margin:8px -10px -10px}.product-result{width:100%;display:flex;align-items:center;justify-content:space-between;gap:12px;text-align:left;background:#fff;border:0;border-bottom:1px solid #ddd;padding:10px 24px;color:#263449}.product-result:hover{background:#f8f5fc}.product-result-info{display:flex;align-items:center;gap:12px;min-width:0}.product-result-image{width:48px;height:48px;object-fit:cover;border-radius:6px;flex:none}.product-result-price{text-align:right;white-space:nowrap;font-weight:600}.product-result small{display:block;color:#788394;font-size:12px;font-weight:400}
@media(min-width:1200px){.order-edit-layout{grid-template-columns:minmax(280px,22fr) minmax(0,78fr)}}
</style>
@endsection

@section('js')
<script>
$(function () {
    const form = $('#orderUpdateForm');
    let productSearchTimer;
    let productRequest;
    let newItemIndex = 0;
    const picker = document.getElementById('product-picker');
    function searchProducts() {
        if (productRequest) productRequest.abort();
        $('#product-results').text('Loading...');
        productRequest = $.get("{{ route('backend.order.get-all-products') }}", {q: $('#product-search').val()})
            .done(function (response) {
                const results = $('#product-results').empty();
                const selectedIds = new Set(form.find('tbody tr[data-variation-id]').map(function () {
                    return String($(this).data('variation-id'));
                }).get());
                const products = (response.variations || []).filter(function (product) {
                    return !selectedIds.has(String(product.id));
                });
                if (!products.length) results.text('No products found');
                products.forEach(function (product) {
                    const button = $('<button type="button" class="product-result"></button>');
                    const info = $('<span class="product-result-info"></span>').append($('<img class="product-result-image" alt="">').attr('src', product.image), $('<span></span>').text(product.name).append($('<small></small>').text(product.sku || '')));
                    const stock = $('<span class="product-result-price"></span>').text("{{ currencyInfo()['symbol'] }} " + Number(product.sell_price).toFixed(2)).append($('<small></small>').text('Stock: ' + product.available_qty));
                    button.append(info, stock).on('click', function () { addProduct(product); });
                    results.append(button);
                });
            }).fail(function (xhr, status) { if (status !== 'abort') $('#product-results').text('Could not load products. Please try again.'); });
    }
    $('#add-order-item').on('click', function () {
        picker.hidden = !picker.hidden;
        if (!picker.hidden) { $('#product-search').val('').trigger('focus'); searchProducts(); }
    });
    $('#product-search').on('input', function () { clearTimeout(productSearchTimer); productSearchTimer = setTimeout(searchProducts, 300); });
    function addProduct(product) {
        const existing = form.find('tbody tr').filter(function () { return String($(this).data('variation-id')) === String(product.id); });
        if (existing.length) { showErrorAlert('Product already added', 'Update the quantity of the existing item.'); return; }
        const index = newItemIndex++;
        const row = $('<tr></tr>').attr('data-variation-id', product.id);
        row.append($('<td></td>').append($('<span class="item-index"></span>').text(form.find('tbody tr').length + 1)));
        const productCell = $('<td></td>').text(product.name).append($('<small class="item-sku"></small>').text(product.sku || ''));
        productCell.append($('<input type="hidden">').attr('name', 'new_items[' + index + '][variation_id]').val(product.id));
        row.append(productCell, $('<td></td>').text(product.available_qty));
        row.append($('<td></td>').append($('<input type="number" min="1" required class="form-control item-qty">').attr({name: 'new_items[' + index + '][quantity]', max: product.available_qty}).val(1)));
        row.append($('<td></td>').append($('<input type="number" min="0" step="0.01" required class="form-control item-price">').attr('name', 'new_items[' + index + '][sell_price]').val(Number(product.sell_price).toFixed(2))));
        row.append($('<td class="item-total"></td>'));
        form.find('tbody').append(row);
        picker.hidden = true;
        updateTotals();
    }
    function updateTotals() {
        let subtotal = 0;
        form.find('tbody tr').each(function () {
            const total = (parseFloat($(this).find('.item-qty').val()) || 0) * (parseFloat($(this).find('.item-price').val()) || 0);
            subtotal += total;
            $(this).find('.item-total').text('{{ currencyInfo()['symbol'] }} ' + total.toFixed(2));
        });
        const shipping = parseFloat($('#delivery_charge_amount').val()) || 0;
        const discount = parseFloat($('#discount').val()) || 0;
        $('#subtotal').text('{{ currencyInfo()['symbol'] }} ' + subtotal.toFixed(2));
        $('#shipping').text('{{ currencyInfo()['symbol'] }} ' + shipping.toFixed(2));
        $('#total').text('{{ currencyInfo()['symbol'] }} ' + (subtotal - discount + shipping).toFixed(2));
    }
    $('#delivery_charge_id').on('change', function () { $('#delivery_charge_amount').val($(this).find(':selected').data('amount')); updateTotals(); });
    form.on('input', '.item-qty, .item-price, #delivery_charge_amount, #discount', updateTotals);
    form.on('submit', function (e) {
        e.preventDefault();
        formPost(this.action, new FormData(this), function (res) {
            if (res.status == 200) {
                showSuccessAlert('Success', res.message).then(function () { window.location.href = "{{ route('backend.order.index') }}"; });
            } else { showErrorAlert('Error', res.message); }
        }, 'show_input_error');
    });
    updateTotals();
});
</script>
@endsection
