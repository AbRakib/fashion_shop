<!-- _edit.blade.php -->
<form class="px-2" id="taxUpdateForm" action="{{ route('backend.tax.update', $item->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row mb-3">
        <div class="col-12">
            <label for="name" class="form-label">
                Name <span class="text-danger">*</span>
            </label>
            <input type="text" id="name" class="form-control" name="name" value="{{ $item->name }}" required>
        </div>
        <div class="col-12">
            <label for="value" class="form-label">
                Value (%) <span class="text-danger">*</span>
            </label>
            <input type="text" id="value" class="form-control" name="value" value="{{ $item->value }}" required>
        </div>
    </div>
    <div class="row">
        <div class="col-12 text-end">
            <button type="submit" id="addSubmit" class="btn btn-primary">Update</button>
        </div>
    </div>
</form>
