<form id="currierUpdateForm" action="{{ route('backend.currier.update') }}" method="post" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $currier->id ?? '' }}">
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-info currier-notice">
                Save your Steadfast credentials here. The active configuration will be used when you click <strong>Send Courier</strong> from the order list.
            </div>
        </div>
        <div class="col-md-12">
            <div class="row">
                <div class="col-md-5">
                    <div class="currier-field">
                        <label for="currierUrl"><i class="fa fa-link" aria-hidden="true"></i>Steadfast Order API URL</label>
                        <input id="currierUrl" type="text" class="form-control" name="currier_url" value="{{ $currier->currier_url ?? 'https://portal.packzy.com/api/v1' }}" placeholder="https://portal.packzy.com/api/v1">
                        <small class="text-danger currier_url_error"></small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="currier-field">
                        <label for="currierApi"><i class="fa fa-key" aria-hidden="true"></i>API Key</label>
                        <input id="currierApi" type="text" class="form-control" name="currier_api" value="{{ $currier->currier_api ?? '' }}">
                        <small class="text-danger currier_api_error"></small>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="currier-field">
                        <label for="currierKey"><i class="fa fa-lock" aria-hidden="true"></i>API Secret</label>
                        <input id="currierKey" type="text" class="form-control" name="currier_key" value="{{ $currier->currier_key ?? '' }}">
                        <small class="text-danger currier_key_error"></small>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="currier-field">
                        <label for="currierStatus"><i class="fa fa-list" aria-hidden="true"></i>Status</label>
                        <select id="currierStatus" class="form-control" name="status">
                            <option value="1" {{ (int) ($currier->status ?? 1) === 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ isset($currier) && (int) $currier->status === 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                        <small class="text-danger status_error"></small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-12">
            <div>
                <button class="cash-in-primary" type="submit">
                    <i class="fa-regular fa-floppy-disk"></i>
                    Update
                </button>
            </div>
        </div>
    </div>
</form>
