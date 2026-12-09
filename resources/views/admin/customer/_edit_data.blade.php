<form class="px-2" id="customerUpdateForm" action="{{ route('backend.customer.update', $customer->id) }}" method="post"
    enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-md-12">
            <label for="name">
                Name
                <span class="text-danger">*</span>
            </label>
            <input type="text" id="name" class="form-control" name="name" value="{{ $customer->name }}" required>
        </div>
        <div class="col-md-6">
            <label class="mt-3" for="phone">
                Phone
                <span class="text-danger">*</span>
            </label>
            <input type="text" id="phone" class="form-control" name="phone" value="{{ $customer->phone }}" required>
        </div>
        <div class="col-md-6">
            <label class="mt-3" for="email">
                Email
            </label>
            <input type="email" id="email" class="form-control" name="email" value="{{ $customer->email }}">
        </div>
        <div class="col-md-12">
            <label class="mt-3" for="address">
                Address
            </label>
            <input type="text" id="address" class="form-control" name="address" value="{{ $customer->address }}">
        </div>
        <div class="col-md-12">
            <label class="mt-3" for="image">Image</label>
            <input type="file" id="image" class="form-control" name="image" accept="image/*">
        </div>
    </div>

    <div class="mt-3 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="addSubmit" class="btn btn-primary">Update</button>
    </div>
</form>
