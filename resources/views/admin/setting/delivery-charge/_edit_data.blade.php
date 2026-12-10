<form id="deliveryChargeUpdateForm" action="{{ route('backend.delivery.charge.update', $item->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
        <div class="delivery-charge-field">
            <label for="editDeliveryChargeName"><i class="fa fa-map-marker" aria-hidden="true"></i>Area Name <span class="text-danger">*</span></label>
            <input type="text" id="editDeliveryChargeName" class="form-control" name="name" value="{{ $item->name }}" required>
        </div>
        <div class="delivery-charge-field">
            <label for="editDeliveryChargeAmount"><i class="fa fa-money" aria-hidden="true"></i>Delivery Charge Amount <span class="text-danger">*</span></label>
            <input type="text" id="editDeliveryChargeAmount" class="form-control" name="amount" value="{{ $item->amount }}" required>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="delivery-charge-close" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="addSubmit" class="cash-in-primary">Save Changes</button>
    </div>
</form>
