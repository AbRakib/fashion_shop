<!-- _edit.blade.php -->
<form class="px-2" id="categoryUpdateForm" action="{{ route('backend.category.update', $item->id) }}" method="POST" enctype="multipart/form-data">
    @csrf    
    <label for="name">
        Name
        <span class="text-danger">*</span>
    </label>
    <input type="text" id="name" class="form-control" name="name" value="{{ $item->name }}" required>

    <label class="mt-3">Current Image</label>
    @if($item->image)
    <div class="mb-2">
        <img src="{{ $item->show_image }}" alt="Current image" style="max-width: 200px;">
    </div>
    @endif
    
    <label class="mt-3">New Image (Optional)</label>
    <input type="file" class="form-control cropper-input"
            data-preview="#editCategoryPreview"
            data-hidden="#editCategoryCropped"
            accept="image/*">
    <img id="editCategoryPreview" class="image-upload-preview mt-3"/>
    <input type="hidden" name="image" id="editCategoryCropped">

    <div class="mt-3 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="addSubmit" class="btn btn-primary">Update</button>
    </div>
</form>