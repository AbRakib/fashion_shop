<!-- Modal -->
<div class="modal fade customer-modal" id="createCustomerModal" tabindex="-1" aria-labelledby="createCustomerModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="createCustomerModalLabel">Create New Customer</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="px-2" id="customerStoreForm" action="{{ route('backend.customer.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <label for="name">
                                Name
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="name" class="form-control" name="name" placeholder="Name" required>
                        </div>
                        <div class="col-md-6">
                            <label class="mt-3" for="phone">
                                Phone
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="phone" class="form-control" name="phone" placeholder="Phone" required>
                        </div>
                        <div class="col-md-6">
                            <label class="mt-3" for="email">
                                Email
                            </label>
                            <input type="email" id="email" class="form-control" name="email" placeholder="Email">
                        </div>
                        <div class="col-md-12">
                            <label class="mt-3" for="address">
                                Address
                            </label>
                            <input type="text" id="address" class="form-control" name="address" placeholder="Customer Address">
                        </div>
                        <div class="col-md-12">
                            <div class="customer-image-picker mt-3">
                                <span class="customer-image-label">Customer image</span>
                                <label class="customer-image-circle" for="image">
                                    <img class="customer-image-preview" alt="Selected customer image" hidden>
                                    <span class="customer-image-placeholder"><i class="fa-solid fa-camera"></i><small>Add photo</small></span>
                                </label>
                                <input type="file" id="image" class="customer-image-input" name="image" accept="image/jpeg,image/png,image/gif,image/webp" aria-label="Choose customer image">
                                <small class="customer-image-help">JPEG, PNG, GIF or WebP · max 2 MB</small>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 text-end customer-modal-actions">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" id="addSubmit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
            
        </div>
    </div>
</div>