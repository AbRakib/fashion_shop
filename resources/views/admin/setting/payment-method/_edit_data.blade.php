<form id="paymentMethodUpdateForm" action="{{ route('backend.payment.method.update', $item->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
        <div class="payment-method-field">
            <label for="editPaymentMethodName"><i class="fa fa-credit-card" aria-hidden="true"></i>Payment Method Name <span class="text-danger">*</span></label>
            <input type="text" id="editPaymentMethodName" class="form-control" name="name" value="{{ $item->name }}" required>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="payment-method-close" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="addSubmit" class="cash-in-primary">Save Changes</button>
    </div>
</form>
