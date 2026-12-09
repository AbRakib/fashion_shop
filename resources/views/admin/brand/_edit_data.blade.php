<form class="px-2" id="brandUpdateForm" action="{{ route('backend.brand.update', $item->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    <label for="name">
        Name
        <span class="text-danger">*</span>
    </label>
    <input type="text" id="name" class="form-control" name="name" value="{{ $item->name }}" required>

    <label class="mt-3" for="image">Image</label>
    <input type="file" id="image" class="form-control" name="image" accept="image/*">

    <div class="mt-3 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="addSubmit" class="btn btn-primary">Submit</button>
    </div>
</form>