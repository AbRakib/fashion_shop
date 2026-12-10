<div class="modal fade store-settings-modal" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content cash-in-modal">
            <form id="userStoreForm" action="{{ route('backend.user.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="createUserModalLabel">Create New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="user-form-field"><label for="name"><i class="fa fa-user" aria-hidden="true"></i>Name <span class="text-danger">*</span></label><input type="text" id="name" class="form-control" name="name" placeholder="Your Name" required></div>
                    <div class="user-form-field"><label for="phone"><i class="fa fa-phone" aria-hidden="true"></i>Phone <span class="text-danger">*</span></label><input type="text" id="phone" class="form-control" name="phone" placeholder="Phone Number" required></div>
                    <div class="user-form-field"><label for="email"><i class="fa fa-envelope" aria-hidden="true"></i>Email <span class="text-danger">*</span></label><input type="text" id="email" class="form-control" name="email" placeholder="Email" required></div>
                    <div class="user-form-field"><label for="gender"><i class="fa fa-user" aria-hidden="true"></i>Gender <span class="text-danger">*</span></label><select name="gender_id" id="gender" class="form-control"><option value="0">Male</option><option value="1">Female</option></select></div>
                    <div class="user-form-field"><label for="password"><i class="fa fa-lock" aria-hidden="true"></i>Password <span class="text-danger">*</span></label><input type="password" id="password" class="form-control" name="password" placeholder="Password" required></div>
                    <div class="user-form-field"><label for="image"><i class="fa fa-image" aria-hidden="true"></i>Image</label><input type="file" id="image" class="form-control" name="image" accept=".jpg,.jpeg,.png"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="user-modal-close" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="addSubmit" class="cash-in-primary">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>
