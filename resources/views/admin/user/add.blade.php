<!-- Modal -->
<div class="modal fade" id="createUserModal" tabindex="-1" aria-labelledby="createUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="createUserModalLabel">Create New User</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form class="px-2" id="userStoreForm" action="{{ route('backend.user.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <label for="name">Name<span class="text-danger">*</span></label>
                    <input type="text" id="name" class="form-control" name="name" placeholder="Your Name" required>

                    <label class="mt-3" for="phone">Phone<span class="text-danger">*</span></label>
                    <input type="text" id="phone" class="form-control" name="phone" placeholder="Phone Number" required>

                    <label class="mt-3" for="email">Email<span class="text-danger">*</span></label>
                    <input type="text" id="email" class="form-control" name="email" placeholder="Email" required>

                    <label class="mt-3" for="gender">Gender<span class="text-danger">*</span></label>
                    <select name="gender_id" id="gender" class="form-control">
                        <option value="0">Male</option>
                        <option value="1">Female</option>
                    </select>

                    <label class="mt-3" for="password">Password<span class="text-danger">*</span></label>
                    <input type="password" id="password" class="form-control" name="password" placeholder="Password" required>

                    <label class="mt-3" for="image">Image</label>
                    <input type="file" id="image" class="form-control" name="image" accept="jpg,jpeg,png">

                    <div class="mt-3 text-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" id="addSubmit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
            
        </div>
    </div>
</div>