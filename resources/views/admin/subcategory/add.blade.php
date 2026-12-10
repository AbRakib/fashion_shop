<div class="modal fade category-modal" id="createModal" tabindex="-1" aria-labelledby="subcategoryModalLabel" aria-hidden="true"><div class="modal-dialog"><div class="modal-content cash-in-modal">
<form id="subcategoryStoreForm" action="{{ route('backend.subcategory.store') }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="modal-header"><h5 class="modal-title" id="subcategoryModalLabel">Add Subcategory</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
    <div class="modal-body">
        <div class="category-field"><label for="subcategoryName"><i class="fa fa-tag" aria-hidden="true"></i>Subcategory Name <span class="text-danger">*</span></label><input type="text" id="subcategoryName" class="form-control" name="name" placeholder="Enter subcategory name" required></div>
        <div class="category-field"><label for="subcategoryCategory"><i class="fa fa-list" aria-hidden="true"></i>Category <span class="text-danger">*</span></label><select id="subcategoryCategory" name="category_id" class="form-control" required><option value="">Select category</option>@foreach ($categories as $item)<option value="{{ $item->id }}">{{ $item->name }}</option>@endforeach</select></div>
        <div class="category-image-picker"><span class="category-image-label">Subcategory image</span><label class="category-image-circle" for="subcategoryImage"><img id="subcategoryPreview" class="category-image-preview" alt="Subcategory image" hidden><span class="category-image-placeholder" ><i class="fa-solid fa-camera"></i><small>Add photo</small></span></label><input type="file" id="subcategoryImage" class="category-image-input cropper-input" data-preview="#subcategoryPreview" data-hidden="#subcategoryCropped" accept="image/*" aria-label="Choose subcategory image"><input type="hidden" name="image" id="subcategoryCropped"><small class="category-image-help">Choose an image to crop</small></div>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button><button type="submit" class="cash-in-primary">Save Subcategory</button></div>
</form>
</div></div></div>
