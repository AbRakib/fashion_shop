<!-- Modal -->
<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="createSubcategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="createSubcategoryModalLabel">Create New Subcategory</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="px-2" id="subcategoryStoreForm" action="{{ route('backend.subcategory.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <label for="name">
                        Name
                        <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="name" class="form-control" name="name" placeholder="Subcategory Name..." required>
                    
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <label class="mt-3" for="category">Category<span class="text-danger">*</span></label>
                            <select name="category_id" id="category" class="form-control" required>
                                @foreach ($categories as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-12">
                        <label for="subcategoryImage" class="form-label">Sub Category Image</label>
                        <input type="file" id="subcategoryImage" class="form-control cropper-input"
                            data-preview="#subcategoryPreview"
                            data-hidden="#subcategoryCropped"
                            accept="image/*">
                                
                        <img id="subcategoryPreview" class="image-upload-preview mt-2" style="display:none" alt="Preview"/>
                        <input type="hidden" name="image" id="subcategoryCropped">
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