<div class="modal fade store-settings-modal" id="createModal" tabindex="-1" aria-labelledby="addPaymentMethodModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content cash-in-modal">
            <form id="paymentMethodStoreForm" method="POST" action="{{ route('backend.payment.method.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addPaymentMethodModalLabel">Add Payment Method</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="payment-method-field">
                        <label for="paymentMethodName"><i class="fa fa-credit-card" aria-hidden="true"></i>Payment Method Name</label>
                        <input type="text" id="paymentMethodName" class="form-control" name="name" placeholder="Bkash" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="payment-method-close" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="cash-in-primary">Add Payment Method</button>
                </div>
            </form>
        </div>
    </div>
</div>
