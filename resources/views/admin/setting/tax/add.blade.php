<div class="modal fade store-settings-modal" id="createModal" tabindex="-1" aria-labelledby="addTaxModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content cash-in-modal">
            <form id="taxStoreForm" method="POST" action="{{ route('backend.tax.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="addTaxModalLabel">Add Tax</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="tax-form-field">
                        <label for="taxName"><i class="fa fa-tag" aria-hidden="true"></i>Tax Name</label>
                        <input type="text" id="taxName" class="form-control" name="name" placeholder="Enter tax name" required>
                    </div>
                    <div class="tax-form-field">
                        <label for="value"><i class="fa fa-percent" aria-hidden="true"></i>Tax Value</label>
                        <input type="text" id="value" class="form-control" name="value" placeholder="Enter tax value (%)" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="tax-modal-close" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="cash-in-primary">Add Tax</button>
                </div>
            </form>
        </div>
    </div>
</div>
