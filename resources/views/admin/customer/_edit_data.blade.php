<form id="customerUpdateForm" action="{{ route('backend.customer.update', $customer->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="modal-header">
        <h5 class="modal-title" id="editCustomerModalLabel">Edit Customer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
        <div class="cash-in-field"><label for="edit_name"><i class="fa fa-user" aria-hidden="true"></i>Name <span class="text-danger">*</span></label><input type="text" id="edit_name" class="form-control" name="name" placeholder="Enter name" value="{{ $customer->name }}" required></div>
        <div class="cash-in-field"><label for="edit_phone"><i class="fa fa-phone" aria-hidden="true"></i>Phone <span class="text-danger">*</span></label><input type="text" id="edit_phone" class="form-control" name="phone" placeholder="Enter phone" value="{{ $customer->phone }}" required></div>
        <div class="cash-in-field"><label for="edit_email"><i class="fa fa-envelope" aria-hidden="true"></i>Email</label><input type="email" id="edit_email" class="form-control" name="email" placeholder="Enter email" value="{{ $customer->email }}"></div>
        <div class="cash-in-field"><label for="edit_address"><i class="fa fa-map-marker" aria-hidden="true"></i>Address</label><input type="text" id="edit_address" class="form-control" name="address" placeholder="Enter address" value="{{ $customer->address }}"></div>
        <div class="customer-image-picker">
            <span class="customer-image-label">Customer image</span>
            <label class="customer-image-circle" for="edit_image">
                <img class="customer-image-preview" alt="Customer image" @if ($customer->image) src="{{ $customer->show_image }}" @else hidden @endif>
                <span class="customer-image-placeholder" @if ($customer->image) hidden @endif><i class="fa-solid fa-camera"></i><small>Add photo</small></span>
            </label>
            <input type="file" id="edit_image" class="customer-image-input" name="image" accept="image/jpeg,image/png,image/gif,image/webp" aria-label="Choose customer image">
            <small class="customer-image-help">JPEG, PNG, GIF or WebP · max 2 MB</small>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="updateCustomerSubmit" class="cash-in-primary">Save Changes</button>
    </div>
</form>
