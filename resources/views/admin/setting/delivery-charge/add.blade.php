<!-- Create unit Modal -->
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h1 class="modal-title fs-5" id="addDeliveryChargeModalLabel">Add Delivery Charge</h1>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>

			<div class="modal-body">
				<form id="deliveryChargeStoreForm" method="POST" action="{{ route('backend.delivery.charge.store') }}" enctype="multipart/form-data">
					@csrf
					<div class="row mb-3">
						<div class="col-12">
							<label for="deliveryChargeName" class="form-label">Area Name</label>
							<input type="text" id="deliveryChargeName" class="form-control" name="name" placeholder="Inside Dhaka" required>
						</div>
					</div>
					<div class="row mb-3">
						<div class="col-12">
							<label for="deliveryChargeAmount" class="form-label">Delivery Charge Amount</label>
							<input type="text" id="deliveryChargeAmount" class="form-control" name="amount" placeholder="150" required>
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
