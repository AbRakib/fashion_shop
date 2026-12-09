<!-- _edit.blade.php -->
<form class="px-2" id="variationUpdateForm" action="{{ route('backend.variation.update', $item->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row mb-3">
        <div class="col-12">
            <label for="name" class="form-label">
                Name <span class="text-danger">*</span>
            </label>
            <input type="text" id="name" class="form-control" name="name" value="{{ $item->name }}" required>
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
                        <button type="button" class="btn btn-danger btn-sm edit-value-remove-btn">
                            <i class="fa-solid fa-trash-can-arrow-up"></i>
                        </button>
                    </div>
                @empty
                    <div class="d-flex mb-2">
                        <input type="hidden" name="value_id[]" value="">
                        <input type="text" name="value[]" class="form-control me-2" required>
                        <button type="button" class="btn btn-danger btn-sm edit-value-remove-btn">
                            <i class="fa-solid fa-trash-can-arrow-up"></i>
                        </button>
                    </div>
                @endforelse
            </div>
            <button type="button" id="editAddValueBtn" class="btn btn-sm btn-primary">+ Add Value</button>
        </div>
    </div>
    <div class="row">
        <div class="col-12 text-end">
            <button type="submit" id="addSubmit" class="btn btn-primary">Update</button>
        </div>
    </div>
</form>
