<!-- Modal -->
<div class="modal fade" id="createCustomerModal" tabindex="-1" aria-labelledby="createCustomerModalLabel" aria-hidden="true">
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
                            <label class="mt-3" for="image">Image</label>
                            <input type="file" id="image" class="form-control" name="image" accept="image/*">
                        </div>
                    </div>
                    <div class="mt-3 text-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" id="addSubmit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
            
        </div>
    </div>
</div>