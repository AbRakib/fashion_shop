<div class="modal fade" id="createModal" tabindex="-1" aria-labelledby="addBannerModalLabel" aria-hidden="true"><div class="modal-dialog"><div class="modal-content cash-in-modal">
<form id="bannerStoreForm" method="POST" action="{{ route('backend.banner.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="modal-header"><h5 class="modal-title" id="addBannerModalLabel">Add Banner</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
    <div class="modal-body">
        <div class="banner-form-field"><label for="bannerImage">Image <span class="text-danger">*</span></label><input type="file" id="bannerImage" class="form-control cropper-input" data-preview="#bannerPreview" data-hidden="#bannerCropped" data-aspect-ratio="1.8333333333" data-preserve-quality="true" accept="image/*" required><input type="hidden" id="bannerCropped"><small class="text-muted">Crop to the 11:6 banner ratio. Maximum size: 5 MB.</small><img id="bannerPreview" class="banner-modal-image mt-2" style="display:none" alt="Cropped banner preview"></div>
        <div class="banner-form-field"><label for="bannerLink">Link</label><input type="text" id="bannerLink" class="form-control" name="link" maxlength="255" placeholder="https://example.com/products"></div>
    </div>
    <div class="modal-footer"><button type="button" class="banner-modal-close" data-bs-dismiss="modal">Close</button><button type="submit" class="cash-in-primary">Add Banner</button></div>
</form></div></div></div>
