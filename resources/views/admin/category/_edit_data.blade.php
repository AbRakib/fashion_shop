<!-- _edit.blade.php -->
<form class="px-2" id="categoryUpdateForm" action="{{ route('backend.category.update', $item->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row mb-3">
        <div class="col-12">
            <label for="name" class="form-label">
                Name <span class="text-danger">*</span>
            </label>
            <input type="text" id="name" class="form-control" name="name" value="{{ $item->name }}" required>
        </div>
    </div>

    @if($item->image)
    <div class="row mb-3">
        <div class="col-12">
            <label class="form-label">Current Image</label>
            <div class="mb-2">
                <img src="{{ $item->show_image }}" alt="Current image" style="max-width: 200px;">
            </div>
        </div>
    </div>
    @endif

    <div class="row mb-3">
        <div class="col-12">
            <label class="form-label">New Image (Optional)</label>
            <input type="file" class="form-control cropper-input"
                   data-preview="#editCategoryPreview"
                   data-hidden="#editCategoryCropped"
                   accept="image/*">
            <img id="editCategoryPreview" class="image-upload-preview mt-2" style="display:none" alt="Preview"/>
            <input type="hidden" name="image" id="editCategoryCropped">
        </div>
    </div>

    <div class="row">
        <div class="col-12 text-end">
            <button type="submit" id="addSubmit" class="btn btn-primary">Update</button>
        </div>
    </div>
</form>
