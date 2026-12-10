<div class="modal fade customer-modal" id="createCustomerModal" tabindex="-1" aria-labelledby="createCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content cash-in-modal">
            <form id="customerStoreForm" action="{{ route('backend.customer.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="createCustomerModalLabel">Add Customer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
        <div class="cash-in-field"><label for="name"><i class="fa fa-user" aria-hidden="true"></i>Name <span class="text-danger">*</span></label><input type="text" id="name" class="form-control" name="name" placeholder="Enter name" required></div>
        <div class="cash-in-field"><label for="phone"><i class="fa fa-phone" aria-hidden="true"></i>Phone <span class="text-danger">*</span></label><input type="text" id="phone" class="form-control" name="phone" placeholder="Enter phone" required></div>
        <div class="cash-in-field"><label for="email"><i class="fa fa-envelope" aria-hidden="true"></i>Email</label><input type="email" id="email" class="form-control" name="email" placeholder="Enter email"></div>
        <div class="cash-in-field"><label for="address"><i class="fa fa-map-marker" aria-hidden="true"></i>Address</label><input type="text" id="address" class="form-control" name="address" placeholder="Enter address"></div>
        <div class="customer-image-picker">
            <span class="customer-image-label">Customer image</span>
            <label class="customer-image-circle" for="image">
                <img class="customer-image-preview" alt="Customer image" hidden>
                <span class="customer-image-placeholder" ><i class="fa-solid fa-camera"></i><small>Add photo</small></span>
            </label>
            <input type="file" id="image" class="customer-image-input" name="image" accept="image/jpeg,image/png,image/gif,image/webp" aria-label="Choose customer image">
            <small class="customer-image-help">JPEG, PNG, GIF or WebP · max 2 MB</small>
        </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="addSubmit" class="cash-in-primary">Save Customer</button>
                </div>
            </form>
        </div>
    </div>
</div>
