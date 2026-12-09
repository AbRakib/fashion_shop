
<form id="purchasePaymentStoreForm" method="POST" action="{{ route('backend.purchase.payment.store', $purchase->id) }}" enctype="multipart/form-data">
    @csrf
    
    <h5>Due Amount: <span class="text-primary">{{ currencyInfo()['symbol'] }}{{ format_number($purchase->due_amount) }}</span></h5>
    <div class="row mb-3">
        <div class="col-6">
            <label for="categoryName" class="form-label">Date <span class="text-danger">*</span></label>
            <input type="date" id="date" class="datepicker-default form-control" name="date" placeholder="Purchase Date" value="{{ now()->format('Y-m-d') }}" required>
        </div>
        
        <div class="col-6">
            <label for="categoryName" class="form-label">Account <span class="text-danger">*</span></label>
            <select name="account_id" class="form-control select2" required>
                @foreach ($accounts as $account)
                    <option value="{{ $account->id }}">{{ $account->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-6">
            <label for="" class="form-label">Amount <span class="text-danger">*</span></label>
            <input type="number" class="form-control paymentAmt" name="amount" placeholder="Amount" value="{{ format_number($purchase->due_amount) }}" required>
        </div>
        
        <div class="col-6">
            <label for="categoryImage" class="form-label">Upload Receipt</label>
            <input type="file" id="categoryImage" class="form-control cropper-input"
            data-preview="#categoryPreview"
            data-hidden="#categoryCropped"
            accept="image/*">
                    
            <img id="categoryPreview" class="image-upload-preview mt-2" style="display:none" alt="Preview"/>
            <input type="hidden" name="image" id="categoryCropped">
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12">
            <label for="" class="form-label">Description</label>
            <textarea class="form-control" name="description" placeholder="Description" rows="1"></textarea>
        </div>
    </div>

    <div class="row">
        <div class="col-12 text-end">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>
    </div>
    
</form>