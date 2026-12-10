<form id="variationUpdateForm" action="{{ route('backend.variation.update', $item->id) }}" method="POST">@csrf
<div class="modal-header"><h5 class="modal-title" id="editVariationModalLabel">Edit Variation</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
<div class="modal-body"><div class="variation-field"><label for="editVariationName"><i class="fa fa-tag" aria-hidden="true"></i>Variation Name <span class="text-danger">*</span></label><input type="text" id="editVariationName" class="form-control" name="name" value="{{ $item->name }}" placeholder="Enter variation name" required></div>
<div class="variation-values"><div class="variation-field"><label for="editVariationValue"><i class="fa fa-list" aria-hidden="true"></i>Values <span class="text-danger">*</span></label><input type="text" id="editVariationValue" class="form-control variation-value-input" placeholder="Type a value, then press Tab or comma" autocomplete="off"></div><small class="variation-value-help">Press Tab or comma to add each value.</small><div id="editVariationValues" class="variation-value-list" aria-live="polite">
@foreach ($item->values as $value)
<div class="variation-value-item"><span>{{ $value->name }}</span><input type="hidden" name="value_id[]" value="{{ $value->id }}"><input type="hidden" name="value[]" value="{{ $value->name }}"><button type="button" class="variation-value-remove" aria-label="Remove {{ $value->name }}"><i class="fa-solid fa-xmark" aria-hidden="true"></i></button></div>
@endforeach
</div></div></div>
<div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button><button type="submit" class="cash-in-primary">Save Changes</button></div></form>
