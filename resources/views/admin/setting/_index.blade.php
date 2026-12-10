<form id="settingFrom" action="{{ route('backend.setting.update') }}" method="post" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="id" value="{{ $setting->id ?? '' }}">
    <div class="row">
        <div class="col-lg-8">
            <div class="row">
                <div class="col-md-4"><div class="settings-field">
                    <label for="companyName"><i class="fa fa-building" aria-hidden="true"></i>Company Name <span class="text-danger">*</span></label>
                    <input id="companyName" type="text" class="form-control" name="name" value="{{ $setting?->name }}" placeholder="Enter company name" required>
                </div></div>
                <div class="col-md-4"><div class="settings-field">
                    <label for="companyEmail"><i class="fa fa-envelope" aria-hidden="true"></i>Email <span class="text-danger">*</span></label>
                    <input id="companyEmail" type="text" class="form-control" name="email" value="{{ $setting?->email }}" placeholder="Enter email address" required>
                </div></div>
                <div class="col-md-4"><div class="settings-field">
                    <label for="companyPhone"><i class="fa fa-phone" aria-hidden="true"></i>Phone <span class="text-danger">*</span></label>
                    <input id="companyPhone" type="text" class="form-control" name="phone" value="{{ $setting?->phone }}" placeholder="Enter phone number" required>
                </div></div>
                <div class="col-md-6"><div class="settings-field">
                    <label for="address"><i class="fa fa-map-marker" aria-hidden="true"></i>Address</label>
                    <textarea class="form-control" name="address" id="address" rows="2" placeholder="Enter company address">{{ $setting?->address }}</textarea>
                </div></div>
                <div class="col-md-6"><div class="settings-field">
                    <label for="overview"><i class="fa fa-file-text-o" aria-hidden="true"></i>Overview</label>
                    <textarea class="form-control" name="overview" id="overview" rows="3" placeholder="Enter a company overview">{{ $setting?->overview }}</textarea>
                </div></div>
                <div class="col-md-6"><div class="settings-field">
                    <label for="companyFacebook"><i class="fa fa-facebook" aria-hidden="true"></i>Facebook</label>
                    <input id="companyFacebook" type="text" class="form-control" name="facebook" value="{{ $setting?->facebook }}" placeholder="Enter Facebook URL">
                </div></div>
                <div class="col-md-6"><div class="settings-field">
                    <label for="companyInstagram"><i class="fa fa-instagram" aria-hidden="true"></i>Instagram</label>
                    <input id="companyInstagram" type="text" class="form-control" name="instagram" value="{{ $setting?->instagram }}" placeholder="Enter Instagram URL">
                </div></div>
                <div class="col-md-6"><div class="settings-field">
                    <label for="companyTiktok"><i class="fa fa-link" aria-hidden="true"></i>TikTok</label>
                    <input id="companyTiktok" type="text" class="form-control" name="tiktok" value="{{ $setting?->tiktok }}" placeholder="Enter TikTok URL">
                </div></div>
                <div class="col-md-6"><div class="settings-field">
                    <label for="companyWhatsapp"><i class="fa fa-whatsapp" aria-hidden="true"></i>WhatsApp</label>
                    <input id="companyWhatsapp" type="text" class="form-control" name="whatsapp" value="{{ $setting?->whatsapp }}" placeholder="Enter WhatsApp number">
                </div></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="settings-logo">
                <div class="settings-logo-heading">Company Logo <span>3:1 ratio</span></div>
                <div class="settings-logo-preview">
                    <img id="logoPreview" src="{{ $setting?->show_image ?: asset('admin/images/default_logo.webp') }}" alt="Company logo preview">
                </div>
                <input type="file" id="logoImage" class="cropper-input settings-logo-input" data-preview="#logoPreview" data-hidden="#logoCropped" data-aspect-ratio="3" data-crop-width="1200" data-crop-height="400" accept="image/*">
                <label for="logoImage" class="settings-logo-upload"><i class="fa fa-upload" aria-hidden="true"></i> Choose logo</label>
                <p class="settings-logo-help">Choose an image to crop. Recommended size: 1200 × 400 pixels.</p>
                <input type="hidden" name="image" id="logoCropped">
            </div>
        </div>
        <div class="col-12">
            <button class="cash-in-primary settings-save" type="submit">
                <i class="fa-regular fa-floppy-disk" aria-hidden="true"></i> Update Company
            </button>
        </div>
    </div>
</form>
