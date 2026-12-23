<form id="sliderUpdateForm" action="{{ route('backend.slider.update', $item->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
        <div class="slider-form-field">
            <label for="edit_slider_title"><i class="fa fa-font" aria-hidden="true"></i>Title</label>
            <input type="text" id="edit_slider_title" class="form-control" name="title" value="{{ $item->title }}" placeholder="Slider title">
        </div>
        <div class="slider-form-field">
            <label for="edit_slider_subtitle"><i class="fa fa-font" aria-hidden="true"></i>Sub Title</label>
            <input type="text" id="edit_slider_subtitle" class="form-control" name="subtitle" value="{{ $item->subtitle }}" placeholder="Slider sub title">
        </div>
        <div class="slider-form-field">
            <label for="editSliderImage"><i class="fa fa-image" aria-hidden="true"></i>New Image (Optional)</label>
            <input type="file" id="editSliderImage" class="form-control cropper-input"
                   data-hidden="#editSliderCropped" data-aspect-ratio="1.8333333333"
                   data-preserve-quality="true" data-max-width="1920" data-output-type="image/jpeg" data-output-quality="0.85" data-preview="#editSliderPreview" accept="image/*">
            <small class="text-muted d-block mt-1">Crop the image to the 11:6 banner ratio.</small>
            <input type="hidden" name="image" id="editSliderCropped">
            <img id="editSliderPreview" class="slider-modal-image mt-2" style="display:none" alt="New image preview">
            @if($item->image)
                <div class="mt-2"><small class="text-muted d-block">Current image</small><img src="{{ $item->show_image }}" alt="Current image" class="slider-modal-image"></div>
            @endif
        </div>
        <div class="slider-form-field">
            <label for="edit_slider_link"><i class="fa fa-link" aria-hidden="true"></i>Button Link</label>
            <input type="text" id="edit_slider_link" class="form-control" name="button_link" value="{{ $item->link }}" placeholder="https://twisttank.com/products">
        </div>
        <div class="slider-form-field">
            <label for="edit_slider_button_text"><i class="fa fa-font" aria-hidden="true"></i>Button Text</label>
            <input type="text" id="edit_slider_button_text" class="form-control" name="button_text" value="{{ $item->button_text }}" placeholder="Shop Now">
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="slider-modal-close" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="cash-in-primary">Save Changes</button>
    </div>
</form>
