<form id="unitUpdateForm" action="{{ route('backend.unit.update', $item->id) }}" method="POST">
    @csrf
    <div class="modal-header"><h5 class="modal-title" id="editUnitModalLabel">Edit Unit</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
    <div class="modal-body"><div class="unit-field"><label for="editUnitName"><i class="fa fa-tag" aria-hidden="true"></i>Unit Name <span class="text-danger">*</span></label><input type="text" id="editUnitName" class="form-control" name="name" placeholder="Enter unit name" value="{{ $item->name }}" required></div></div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button><button type="submit" class="cash-in-primary">Save Changes</button></div>
</form>
