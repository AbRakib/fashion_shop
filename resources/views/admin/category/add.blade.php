<!-- Create Category Modal -->
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="addCategoryModalLabel">Add Category</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        <form id="categoryStoreForm" method="POST" action="{{ route('backend.category.store') }}" enctype="multipart/form-data">
          @csrf
          <div class="row mb-3">
            <div class="col-12">
              <label for="categoryName" class="form-label">Category Name</label>
              <input type="text" id="categoryName" class="form-control" name="name" required>
            </div>
          </div>

          <div class="row mb-3">
            <div class="col-12">
              <label for="categoryImage" class="form-label">Category Image</label>
              <input type="file" id="categoryImage" class="form-control cropper-input"
                data-preview="#categoryPreview"
                data-hidden="#categoryCropped"
                accept="image/*">
                     
              <img id="categoryPreview" class="image-upload-preview mt-2" style="display:none" alt="Preview"/>
              <input type="hidden" name="image" id="categoryCropped">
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
