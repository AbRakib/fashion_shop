<form class="px-2" id="userUpdateForm" action="{{ route('backend.user.update', $item->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    <label for="name">Name<span class="text-danger">*</span></label>
    <input type="text" id="name" class="form-control" name="name" value="{{ $item->name }}" required>

    <label class="mt-3" for="phone">Phone<span class="text-danger">*</span></label>
    <input type="text" id="phone" class="form-control" name="phone" value="{{ $item->phone }}" required>

    <label class="mt-3" for="email">Email<span class="text-danger">*</span></label>
    <input type="text" id="email" class="form-control" name="email" value="{{ $item->email }}" required>

    <label class="mt-3" for="gender">Gender<span class="text-danger">*</span></label>
    <select name="gender_id" id="gender" class="form-control">
        <option value="0">Male</option>
        <option value="1">Female</option>
    </select>

    <label class="mt-3" for="image">Image</label>
    <input type="file" id="image" class="form-control" name="image" accept="jpg,jpeg,png">

    <div class="mt-3 text-end">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="updateSubmit" class="btn btn-primary">Submit</button>
    </div>
</form>