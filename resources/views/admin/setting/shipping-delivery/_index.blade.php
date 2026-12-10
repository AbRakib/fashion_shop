<form id="shippingDeliveryFrom" action="{{ route('backend.shipping.delivery.update') }}" method="post" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $shippingDelivery->id ?? '' }}">
    <div class="row">
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-12">
                    <label class="shipping-details-label" for="details">Shipping & Delivery Details</label>
                    <textarea class="form-control" name="details" id="details" cols="10" rows="5">{{ $shippingDelivery?->details }}</textarea>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="my-3">
                <button class="cash-in-primary" type="submit">
                    <i class="fa-regular fa-floppy-disk"></i>
                    Update Shipping & Delivery
                </button>
            </div>
        </div>
    </div>
</form>