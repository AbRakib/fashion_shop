<!-- Create Slider Modal -->
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="addSliderModalLabel">Add Slider</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        <form id="sliderStoreForm" method="POST" action="{{ route('backend.slider.store') }}" enctype="multipart/form-data">
          @csrf
          <div class="row mb-3">
            <div class="col-12">
              <label for="title" class="form-label">Title</label>
              <input type="text" id="title" class="form-control" name="title" placeholder="{{ old('title', 'slider title') }}">
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-12">
              <label for="subtitle" class="form-label">Sub Title</label>
              <input type="text" id="subtitle" class="form-control" name="subtitle" placeholder="{{ old('subtitle', 'slider sub title') }}">
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-12">
              <label for="sliderImage" class="form-label">Image<span class="text-danger">*</span></label>
              <input type="file" id="sliderImage" class="form-control slider-image-input"
                name="image"
                data-preview="#sliderPreview"
                accept="image/*">
              <small class="text-muted d-block mt-1">Upload the original banner image for best quality. Recommended ratio: 11:6.</small>
                     
              <img id="sliderPreview" class="image-upload-preview mt-2" style="display:none" alt="Preview"/>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-12">
              <label for="button_link" class="form-label">Button Link</label>
              <input type="text" id="button_link" class="form-control" name="button_link" placeholder="{{ old('button_link', 'https://twisttank.com/products') }}">
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-12">
              <label for="button_text" class="form-label">Button Text</label>
              <input type="text" id="button_text" class="form-control" name="button_text" placeholder="{{ old('button_text', 'Shop Now') }}">
            </div>
          </div>

          <div class="row">
            <div class="col-12 text-end">
              <button type="submit" class="btn btn-primary">Submit</button>
            </div>
          </div>
          
        </form>
      </div>
    </div>
  </div>
</div>
