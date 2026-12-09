<form id="currierUpdateForm" action="{{ route('backend.currier.update') }}" method="post" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $currier->id ?? '' }}">
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-info">
                Save your Steadfast credentials here. The active configuration will be used when you click <strong>Send Courier</strong> from the order list.
            </div>
        </div>
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-5">
                    <div class="">
                        <label for="">Steadfast Order API URL</label>
                        <input type="text" class="form-control" name="currier_url" value="{{ $currier->currier_url ?? 'https://portal.packzy.com/api/v1' }}" placeholder="https://portal.packzy.com/api/v1">
                        <small class="text-danger currier_url_error"></small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="">
                        <label for="">API Key</label>
                        <input type="text" class="form-control" name="currier_api" value="{{ $currier->currier_api ?? '' }}">
                        <small class="text-danger currier_api_error"></small>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="">
                        <label for="">API Secret</label>
                        <input type="text" class="form-control" name="currier_key" value="{{ $currier->currier_key ?? '' }}">
                        <small class="text-danger currier_key_error"></small>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="">
                        <label for="">Status</label>
                        <select class="form-control" name="status">
                            <option value="1" {{ (int) ($currier->status ?? 1) === 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ isset($currier) && (int) $currier->status === 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                        <small class="text-danger status_error"></small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div class="my-3 text-end">
                <button class="btn btn-primary" type="submit">
                    <i class="fa-regular fa-floppy-disk"></i>
                    Update
                </button>
            </div>
        </div>
    </div>
</form>
