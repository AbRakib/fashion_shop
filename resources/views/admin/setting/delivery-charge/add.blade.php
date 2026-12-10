<div class="modal fade store-settings-modal" id="createModal" tabindex="-1" aria-labelledby="addDeliveryChargeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content cash-in-modal">
            <form id="deliveryChargeStoreForm" method="POST" action="{{ route('backend.delivery.charge.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addDeliveryChargeModalLabel">Add Delivery Charge</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="delivery-charge-field">
                        <label for="deliveryChargeName"><i class="fa fa-map-marker" aria-hidden="true"></i>Area Name</label>
                        <input type="text" id="deliveryChargeName" class="form-control" name="name" placeholder="Inside Dhaka" required>
                    </div>
                    <div class="delivery-charge-field">
                        <label for="deliveryChargeAmount"><i class="fa fa-money" aria-hidden="true"></i>Delivery Charge Amount</label>
                        <input type="text" id="deliveryChargeAmount" class="form-control" name="amount" placeholder="150" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="delivery-charge-close" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="cash-in-primary">Add Delivery Charge</button>
                </div>
            </form>
        </div>
    </div>
</div>
