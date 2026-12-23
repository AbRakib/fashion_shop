<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="addSliderModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content cash-in-modal">
      <form id="sliderStoreForm" method="POST" action="{{ route('backend.slider.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="addSliderModalLabel">Add Slider</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="slider-form-field">
            <label for="title"><i class="fa fa-font" aria-hidden="true"></i>Title</label>
            <input type="text" id="title" class="form-control" name="title" placeholder="{{ old('title', 'Slider title') }}">
          </div>
          <div class="slider-form-field">
            <label for="subtitle"><i class="fa fa-font" aria-hidden="true"></i>Sub Title</label>
            <input type="text" id="subtitle" class="form-control" name="subtitle" placeholder="{{ old('subtitle', 'Slider sub title') }}">
          </div>
          <div class="slider-form-field">
            <label for="sliderImage"><i class="fa fa-image" aria-hidden="true"></i>Image <span class="text-danger">*</span></label>
            <input type="file" id="sliderImage" class="form-control cropper-input" data-preview="#sliderPreview" data-hidden="#sliderCropped" data-aspect-ratio="1.8333333333" data-preserve-quality="true" data-max-width="1920" data-output-type="image/jpeg" data-output-quality="0.85" accept="image/*">
            <small class="text-muted d-block mt-1">Crop the image to the 11:6 banner ratio.</small>
            <input type="hidden" name="image" id="sliderCropped">
            <img id="sliderPreview" class="slider-modal-image mt-2" style="display:none" alt="Preview">
          </div>
          <div class="slider-form-field">
            <label for="button_link"><i class="fa fa-link" aria-hidden="true"></i>Button Link</label>
            <input type="text" id="button_link" class="form-control" name="button_link" placeholder="{{ old('button_link', 'https://twisttank.com/products') }}">
          </div>
          <div class="slider-form-field">
            <label for="button_text"><i class="fa fa-font" aria-hidden="true"></i>Button Text</label>
            <input type="text" id="button_text" class="form-control" name="button_text" placeholder="{{ old('button_text', 'Shop Now') }}">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="slider-modal-close" data-bs-dismiss="modal">Close</button>
          <button type="submit" class="cash-in-primary">Add Slider</button>
        </div>
      </form>
    </div>
  </div>
</div>
