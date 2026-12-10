<form id="taxUpdateForm" action="{{ route('backend.tax.update', $item->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
        <div class="tax-form-field">
            <label for="editTaxName"><i class="fa fa-tag" aria-hidden="true"></i>Tax Name <span class="text-danger">*</span></label>
            <input type="text" id="editTaxName" class="form-control" name="name" value="{{ $item->name }}" required>
        </div>
        <div class="tax-form-field">
            <label for="editTaxValue"><i class="fa fa-percent" aria-hidden="true"></i>Tax Value <span class="text-danger">*</span></label>
            <input type="text" id="editTaxValue" class="form-control" name="value" value="{{ $item->value }}" required>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="tax-modal-close" data-bs-dismiss="modal">Close</button>
        <button type="submit" id="addSubmit" class="cash-in-primary">Save Changes</button>
    </div>
</form>
