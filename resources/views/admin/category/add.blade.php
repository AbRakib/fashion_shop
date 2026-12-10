<div class="modal fade category-modal" id="createModal" tabindex="-1" aria-labelledby="categoryModalLabel" aria-hidden="true"><div class="modal-dialog"><div class="modal-content cash-in-modal">
<form id="categoryStoreForm" action="{{ route('backend.category.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="modal-header"><h5 class="modal-title" id="categoryModalLabel">Add Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
    <div class="modal-body">
        <div class="category-field"><label for="categoryName"><i class="fa fa-tag" aria-hidden="true"></i>Category Name <span class="text-danger">*</span></label><input id="categoryName" class="form-control" name="name" type="text" placeholder="Enter category name" required></div>
        <div class="category-image-picker"><span class="category-image-label">Category image</span>
            <label class="category-image-circle" for="categoryImage"><img id="categoryPreview" class="category-image-preview" alt="Category image" hidden><span class="category-image-placeholder" ><i class="fa-solid fa-camera"></i><small>Add photo</small></span></label>
            <input type="file" id="categoryImage" class="category-image-input cropper-input" data-preview="#categoryPreview" data-hidden="#categoryCropped" accept="image/*" aria-label="Choose category image"><input type="hidden" name="image" id="categoryCropped"><small class="category-image-help">Choose an image to crop</small>
        </div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button><button type="submit" class="cash-in-primary">Save Category</button></div>
</form>
</div></div></div>
