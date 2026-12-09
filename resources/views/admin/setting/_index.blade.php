<form id="settingFrom" action="{{ route('backend.setting.update') }}" method="post" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $setting->id ?? '' }}">
    <div class="row">
        <div class="col-md-8">
            <div class="row">
                <div class="col-md-4">
                    <label for="">Company Name<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="name" value="{{ $setting?->name }}" required>
                </div>
                <div class="col-md-4">
                    <label for="">Email<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="email" value="{{ $setting?->email }}" required>
                </div>
                <div class="col-md-4">
                    <label for="">Phone<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="phone" value="{{ $setting?->phone }}" required>
                </div>
                <div class="col-md-12">
                    <label class="mt-2" for="">Address</label>
                    <textarea class="form-control" name="address" id="address" rows="1">{{ $setting?->address }}</textarea>
                </div>
                <div class="col-md-12">
                    <label class="mt-2" for="">Overview</label>
                    <textarea class="form-control" name="overview" id="overview" rows="2">{{ $setting?->overview }}</textarea>
                </div>

                <div class="col-md-6">
                    <label class="mt-2" for="">Facebook</label>
                    <input type="text" class="form-control" name="facebook" value="{{ $setting?->facebook }}">
                </div>
                <div class="col-md-6">
                    <label class="mt-2" for="">Instagram</label>
                    <input type="text" class="form-control" name="instagram" value="{{ $setting?->instagram }}">
                </div>
                <div class="col-md-6">
                    <label class="mt-2" for="">TikTok</label>
                    <input type="text" class="form-control" name="tiktok" value="{{ $setting?->tiktok }}">
                </div>
                <div class="col-md-6">
                    <label class="mt-2" for="">WhatsApp</label>
                    <input type="text" class="form-control" name="whatsapp" value="{{ $setting?->whatsapp }}">
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="row">
                <div class="col-md-12">
                    <label class="mb-3" for="logoImage">Company Logo</label>
                    <img id="logoPreview" class="border img-fluid p-2" 
                        src="{{ $setting?->show_image ?: asset('admin/images/default_logo.webp') }}" 
                        alt="Company Logo">
                    <div class="mt-3">
                        <input type="file" id="logoImage" class="form-control cropper-input"
                            data-preview="#logoPreview"
                            data-hidden="#logoCropped"
                            accept="image/*">
                    </div>
                    <input type="hidden" name="image" id="logoCropped">
                </div>
                
            </div>
        </div>
        <div class="col-md-12">
            <div class="my-3">
                <button class="btn btn-primary" type="submit">
                    <i class="fa-regular fa-floppy-disk"></i>
                    Update Company
                </button>
            </div>
        </div>
    </div>
</form>