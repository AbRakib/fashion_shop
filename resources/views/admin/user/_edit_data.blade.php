<form id="userUpdateForm" action="{{ route('backend.user.update', $item->id) }}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
        <div class="user-form-field"><label for="edit_user_name"><i class="fa fa-user" aria-hidden="true"></i>Name <span class="text-danger">*</span></label><input type="text" id="edit_user_name" class="form-control" name="name" value="{{ $item->name }}" required></div>
        <div class="user-form-field"><label for="edit_user_phone"><i class="fa fa-phone" aria-hidden="true"></i>Phone <span class="text-danger">*</span></label><input type="text" id="edit_user_phone" class="form-control" name="phone" value="{{ $item->phone }}" required></div>
        <div class="user-form-field"><label for="edit_user_email"><i class="fa fa-envelope" aria-hidden="true"></i>Email <span class="text-danger">*</span></label><input type="text" id="edit_user_email" class="form-control" name="email" value="{{ $item->email }}" required></div>
        <div class="user-form-field"><label for="edit_user_gender"><i class="fa fa-user" aria-hidden="true"></i>Gender <span class="text-danger">*</span></label><select name="gender_id" id="edit_user_gender" class="form-control"><option value="0" @selected((string) $item->gender_id === '0')>Male</option><option value="1" @selected((string) $item->gender_id === '1')>Female</option></select></div>
        <div class="user-form-field"><label for="edit_user_image"><i class="fa fa-image" aria-hidden="true"></i>Image</label><input type="file" id="edit_user_image" class="form-control" name="image" accept=".jpg,.jpeg,.png"></div>
    </div>
    <div class="modal-footer">
        <button type="button" class="user-modal-close" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="updateSubmit" class="cash-in-primary">Save Changes</button>
    </div>
</form>
