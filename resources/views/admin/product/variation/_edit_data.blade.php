<!-- _edit.blade.php -->
<form id="variationUpdateForm" action="{{ route('backend.variation.update', $item->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row mb-3">
        <div class="col-12">
            <label for="editVariationName" class="form-label">
                Variation Name <span class="text-danger">*</span>
            </label>
            <input type="text" id="editVariationName" class="form-control" name="name" value="{{ $item->name }}" required>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-12">
            <label class="form-label">Value <span class="text-danger">*</span></label>
            <div id="editVariationValues">
                @forelse ($item->values as $value)
                    <div class="d-flex mb-2">
                        <input type="hidden" name="value_id[]" value="{{ $value->id }}">
                        <input type="text" name="value[]" class="form-control me-2" value="{{ $value->name }}" required>
                        <button type="button" class="variation-remove-value edit-value-remove-btn" aria-label="Remove value">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                @empty
                    <div class="d-flex mb-2">
                        <input type="hidden" name="value_id[]" value="">
                        <input type="text" name="value[]" class="form-control me-2" required>
                        <button type="button" class="variation-remove-value edit-value-remove-btn" aria-label="Remove value">
                            <i class="fa-solid fa-trash-can"></i>
                        </button>
                    </div>
                @endforelse
            </div>
            <button type="button" id="editAddValueBtn" class="variation-add-value"><i class="fa-solid fa-plus"></i> Add Value</button>
        </div>
    </div>
    <div class="row">
        <div class="col-12 variation-modal-actions">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" id="addSubmit" class="btn btn-primary">Update</button>
        </div>
    </div>
</form>
