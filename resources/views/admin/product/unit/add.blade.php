<!-- Create unit Modal -->
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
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
							<label for="unitName" class="form-label">Unit Name</label>
							<input type="text" id="unitName" class="form-control" name="name" required>
						</div>
					</div>
					<div class="row">
						<div class="col-12 text-end">
							<button type="submit" class="btn btn-primary">Submit</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
