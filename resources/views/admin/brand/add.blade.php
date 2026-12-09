<!-- Modal -->
<div class="modal fade" id="createBrandModal" tabindex="-1" aria-labelledby="createBrandModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="createBrandModalLabel">Create New Brand</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="px-2" id="brandStoreForm" action="{{ route('backend.brand.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <label for="name">
                        Name
                        <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="name" class="form-control" name="name" placeholder="Brand Name..." required>

                    <label class="mt-3" for="image">Image</label>
                    <input type="file" id="image" class="form-control" name="image" accept="image/*">

                    <div class="mt-3 text-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" id="addSubmit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
            
        </div>
    </div>
</div>