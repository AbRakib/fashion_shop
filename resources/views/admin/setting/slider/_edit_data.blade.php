<!-- _edit.blade.php -->
<form class="px-2" id="sliderUpdateForm" action="{{ route('backend.slider.update', $item->id) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row mb-3">
        <div class="col-12">
            <label for="title" class="form-label">
                Slider Title
            </label>
            <input type="text" id="title" class="form-control" name="title" value="{{ $item->title }}">
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12">
            <label for="subtitle" class="form-label">
                Sub Title
            </label>
            <input type="text" id="subtitle" class="form-control" name="subtitle" value="{{ $item->subtitle }}">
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
            <input type="file" class="form-control slider-image-input"
                   name="image"
                   data-preview="#editCategoryPreview"
                   accept="image/*">
            <small class="text-muted d-block mt-1">Upload the original banner image for best quality. Recommended ratio: 11:6.</small>
            <img id="editCategoryPreview" class="image-upload-preview mt-2" style="display:none" alt="Preview"/>
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12">
            <label for="link" class="form-label">
                Button Link
            </label>
            <input type="text" id="link" class="form-control" name="button_link" value="{{ $item->link }}">
        </div>
    </div>

    <div class="row mb-3">
        <div class="col-12">
            <label for="button_text" class="form-label">
                Button Text
            </label>
            <input type="text" id="button_text" class="form-control" name="button_text" value="{{ $item->button_text }}">
        </div>
    </div>

    <div class="row">
        <div class="col-12 text-end">
            <button type="submit" id="addSubmit" class="btn btn-primary">Update</button>
        </div>
    </div>
</form>
