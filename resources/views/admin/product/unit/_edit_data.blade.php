<!-- _edit.blade.php -->
<form  id="unitUpdateForm" action="{{ route('backend.unit.update', $item->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row mb-3">
        <div class="col-12">
            <label for="name" class="form-label">
                Unit Name <span class="text-danger">*</span>
            </label>
            <input type="text" id="name" class="form-control" name="name" value="{{ $item->name }}" required>
        </div>
    </div>
    <div class="row">
        <div class="col-12 unit-modal-actions">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" id="addSubmit" class="btn btn-primary">Update</button>
        </div>
    </div>
</form>
