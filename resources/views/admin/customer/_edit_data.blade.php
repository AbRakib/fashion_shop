<form class="px-2" id="customerUpdateForm" action="{{ route('backend.customer.update', $customer->id) }}" method="post"
    enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-md-12">
            <label for="edit_name">
                Name
                <span class="text-danger">*</span>
            </label>
            <input type="text" id="edit_name" class="form-control" name="name" value="{{ $customer->name }}" required>
        </div>
        <div class="col-md-6">
            <label class="mt-3" for="edit_phone">
                Phone
                <span class="text-danger">*</span>
            </label>
            <input type="text" id="edit_phone" class="form-control" name="phone" value="{{ $customer->phone }}" required>
        </div>
        <div class="col-md-6">
            <label class="mt-3" for="edit_email">
                Email
            </label>
            <input type="email" id="edit_email" class="form-control" name="email" value="{{ $customer->email }}">
        </div>
        <div class="col-md-12">
            <label class="mt-3" for="edit_address">
                Address
            </label>
            <input type="text" id="edit_address" class="form-control" name="address" value="{{ $customer->address }}">
        </div>
        <div class="col-md-12">
            <div class="customer-image-picker mt-3">
                <span class="customer-image-label">Customer image</span>
                <label class="customer-image-circle" for="edit_image">
                    <img class="customer-image-preview" alt="Customer image" @if ($customer->image) src="{{ $customer->show_image }}" @else hidden @endif>
                    <span class="customer-image-placeholder" @if ($customer->image) hidden @endif><i class="fa-solid fa-camera"></i><small>Add photo</small></span>
                </label>
                <input type="file" id="edit_image" class="customer-image-input" name="image" accept="image/jpeg,image/png,image/gif,image/webp" aria-label="Choose customer image">
                <small class="customer-image-help">JPEG, PNG, GIF or WebP · max 2 MB</small>
            </div>
        </div>
    </div>

    <div class="mt-3 text-end customer-modal-actions">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="updateCustomerSubmit" class="btn btn-primary">Update</button>
    </div>
</form>
