<!-- Create unit Modal -->
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="addTaxModalLabel">Add Tax</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>

			<div class="modal-body">
				<form id="taxStoreForm" method="POST" action="{{ route('backend.tax.store') }}" enctype="multipart/form-data">
					@csrf
					<div class="row mb-3">
						<div class="col-12">
							<label for="taxName" class="form-label">Tax Name</label>
							<input type="text" id="taxName" class="form-control" name="name" required>
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-12">
							<label for="value" class="form-label">Tax Value</label>
							<input type="text" id="value" class="form-control" name="value" required>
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
