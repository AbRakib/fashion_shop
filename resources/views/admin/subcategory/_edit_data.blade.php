<form class="px-2" id="subcategoryUpdateForm" action="{{ route('backend.subcategory.update', $subcategory->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    <label for="name">
        Name
        <span class="text-danger">*</span>
    </label>
    <input type="text" id="name" class="form-control" name="name" value="{{ $subcategory->name }}" required>

    <label class="mt-3" for="category">Category<span class="text-danger">*</span></label>
    <select name="category_id" id="category" class="form-control" required>
        @foreach ($categories as $item)
            <option value="{{ $item->id }}" @selected($subcategory->category->id == $item->id)>{{ $item->name }}</option>
        @endforeach
    </select>

    @if($subcategory->image)
    <div class="row mb-3">
        <div class="col-12">
            <label class="form-label">Current Image</label>
            <div class="mb-2">
                <img src="{{ $subcategory->show_image }}" alt="Current image" style="max-width: 200px;">
            </div>
        </div>
    </div>
    @endif

    <div class="row mb-3">
        <div class="col-12">
            <label class="form-label">New Image (Optional)</label>
            <input type="file" class="form-control cropper-input"
                   data-preview="#editSubCategoryPreview"
                   data-hidden="#editSubCategoryCropped"
                   accept="image/*">
            <img id="editSubCategoryPreview" class="image-upload-preview mt-2" style="display:none" alt="Preview"/>
            <input type="hidden" name="image" id="editSubCategoryCropped">
        </div>
    </div>

    <div class="mt-3 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="addSubmit" class="btn btn-primary">Submit</button>
    </div>
</form>