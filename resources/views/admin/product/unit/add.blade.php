<div class="modal fade unit-modal" id="createModal" tabindex="-1" aria-labelledby="addUnitModalLabel" aria-hidden="true"><div class="modal-dialog"><div class="modal-content cash-in-modal">
<form id="unitStoreForm" action="{{ route('backend.unit.store') }}" method="POST">
    @csrf
    <div class="modal-header"><h5 class="modal-title" id="addUnitModalLabel">Add Unit</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
    <div class="modal-body"><div class="unit-field"><label for="addUnitName"><i class="fa fa-tag" aria-hidden="true"></i>Unit Name <span class="text-danger">*</span></label><input type="text" id="addUnitName" class="form-control" name="name" placeholder="Enter unit name" required></div></div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button><button type="submit" class="cash-in-primary">Save Unit</button></div>
</form>
</div></div></div>
