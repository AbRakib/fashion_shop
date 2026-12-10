<form id="categoryUpdateForm" action="{{ route('backend.category.update', $item->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="modal-header"><h5 class="modal-title" id="editCategoryModalLabel">Edit Category</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
    <div class="modal-body">
        <div class="category-field"><label for="editCategoryName"><i class="fa fa-tag" aria-hidden="true"></i>Category Name <span class="text-danger">*</span></label><input id="editCategoryName" class="form-control" name="name" type="text" placeholder="Enter category name" value="{{ $item->name }}" required></div>
        <div class="category-image-picker"><span class="category-image-label">Category image</span>
            <label class="category-image-circle" for="editCategoryImage"><img id="editCategoryPreview" class="category-image-preview" alt="Category image" @if ($item->image) src="{{ $item->show_image }}" @else hidden @endif><span class="category-image-placeholder" @if ($item->image) hidden @endif><i class="fa-solid fa-camera"></i><small>Add photo</small></span></label>
            <input type="file" id="editCategoryImage" class="category-image-input cropper-input" data-preview="#editCategoryPreview" data-hidden="#editCategoryCropped" accept="image/*" aria-label="Choose category image"><input type="hidden" name="image" id="editCategoryCropped"><small class="category-image-help">Choose an image to crop</small>
        </div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button><button type="submit" class="cash-in-primary">Save Changes</button></div>
</form>
