<!-- Create Category Modal -->
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="addSupplierModalLabel">Add Supplier</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      
      <div class="modal-body">
        <form id="supplierStoreForm" method="POST" action="{{ route('backend.purchase.supplier.store') }}" enctype="multipart/form-data">
          @csrf
          
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="name" required>
            </div>
            <div class="col-md-6">
              <label for="company_name" class="form-label">Company Name</label>
              <input type="text" class="form-control" name="company_name">
            </div>
          </div>
          
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="phone" require>
            </div>
            <div class="col-md-6">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" name="email">
            </div>
          </div>
          
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="opening_balance" class="form-label">Opening Balance</label>
              <input type="number" step="any" class="form-control" name="opening_balance" value="0" min="0">
            </div>
            <div class="col-md-6">
              <label for="categoryImage" class="form-label">Image</label>
              <input type="file" id="categoryImage" class="form-control cropper-input"
                data-preview="#categoryPreview"
                data-hidden="#categoryCropped"
                accept="image/*">
              <img id="categoryPreview" class="image-upload-preview mt-2" style="display:none" alt="Preview"/>
              <input type="hidden" name="image" id="categoryCropped">
            </div>
          </div>
          
          <div class="row mb-3">
            <div class="col-md-6">
              <label for="address" class="form-label">Address</label>
              <textarea class="form-control" name="address" rows="2"></textarea>
            </div>
            <div class="col-md-6">
              <label for="notes" class="form-label">Notes</label>
              <textarea class="form-control" name="notes" rows="2"></textarea>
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
