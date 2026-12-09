<div class="modal fade variation-modal" id="createModal" tabindex="-1" aria-labelledby="addVariationModalLabel" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="addVariationModalLabel">Add Variation</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>

			<div class="modal-body">
				<form id="variationStoreForm" method="POST" action="{{ route('backend.variation.store') }}" enctype="multipart/form-data">
					@csrf
					
					<!-- Variation Name -->
					<div class="row mb-3">
						<div class="col-12">
							<label for="variationName" class="form-label">Variation Name<span class="text-danger">*</span></label>
							<input type="text" 
								id="variationName" 
								class="form-control" 
								name="name" 
								value="{{ old('name') }}"
								placeholder="Variation: Color"
								required>
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-12">
							<label class="form-label">Value<span class="text-danger">*</span></label>
							<div id="variationValues">
								<input type="text" 
									class="form-control mb-2" 
									name="value[]" 
									value="{{ old('value.0') }}"
									placeholder="Value: Black"
									required>
							</div>
							<button type="button" id="addValueBtn" class="variation-add-value"><i class="fa-solid fa-plus"></i> Add Value</button>
						</div>
					</div>

					<!-- Submit -->
					<div class="row">
						<div class="col-12 variation-modal-actions">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
							<button type="submit" class="btn btn-primary">Submit</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
</div>
