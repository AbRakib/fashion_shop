<!-- Create unit Modal -->
<div class="modal fade unit-modal" id="createModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="addUnitModalLabel">Add Unit</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>

			<div class="modal-body">
				<form id="unitStoreForm" method="POST" action="{{ route('backend.unit.store') }}" enctype="multipart/form-data">
					@csrf
					<div class="row mb-3">
						<div class="col-12">
							<label for="unitName" class="form-label">Unit Name <span class="text-danger">*</span></label>
							<input type="text" id="unitName" class="form-control" name="name" required>
						</div>
					</div>
					<div class="row">
						<div class="col-12 unit-modal-actions">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
							<button type="submit" class="btn btn-primary">Submit</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
