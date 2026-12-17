<form id="purchasePaymentStoreForm" method="POST" action="{{ route('backend.purchase.payment.store', $purchase->id) }}" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
        <h5 class="purchase-payment-due">Due Amount: <span>{{ currencyInfo()['symbol'] }}{{ format_number($purchase->due_amount) }}</span></h5>
        <div class="cash-in-field">
            <label for="purchase_payment_date"><i class="fa fa-calendar" aria-hidden="true"></i>Date <span class="text-danger">*</span></label>
            <input type="date" id="purchase_payment_date" class="datepicker-default form-control" name="date" value="{{ now()->format('Y-m-d') }}" required>
        </div>
        <div class="cash-in-field">
            <label for="purchase_payment_account"><i class="fa fa-bank" aria-hidden="true"></i>Account <span class="text-danger">*</span></label>
            <select id="purchase_payment_account" name="account_id" class="form-control select2" required>
                @foreach ($accounts as $account)
                    <option value="{{ $account->id }}">{{ $account->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="cash-in-field">
            <label for="purchase_payment_amount"><i class="fa fa-money" aria-hidden="true"></i>Amount <span class="text-danger">*</span></label>
            <input type="number" id="purchase_payment_amount" class="form-control paymentAmt" name="amount" placeholder="Enter amount" value="{{ format_number($purchase->due_amount) }}" required>
        </div>
        <div class="cash-in-field">
            <label for="categoryImage"><i class="fa fa-image" aria-hidden="true"></i>Upload Receipt</label>
            <input type="file" id="categoryImage" class="form-control cropper-input" data-preview="#categoryPreview" data-hidden="#categoryCropped" accept="image/*">
            <img id="categoryPreview" class="image-upload-preview mt-2" style="display:none" alt="Preview"/>
            <input type="hidden" name="image" id="categoryCropped">
        </div>
        <div class="cash-in-field">
            <label for="purchase_payment_description"><i class="fa fa-file-text-o" aria-hidden="true"></i>Description</label>
            <textarea id="purchase_payment_description" class="form-control" name="description" placeholder="Add a description" rows="3"></textarea>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="cash-in-primary">Save Payment</button>
    </div>
</form>