<form id="bannerUpdateForm" action="{{ route('backend.banner.update', $item->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="modal-body">
        <div class="banner-form-field"><label for="editBannerImage">New image (optional)</label><input type="file" id="editBannerImage" class="form-control" name="image" accept="image/*"><small class="text-muted d-block">Maximum size: 5 MB.</small><img src="{{ $item->show_image }}" alt="Current banner" class="banner-modal-image mt-2"></div>
        <div class="banner-form-field"><label for="editBannerLink">Link</label><input type="text" id="editBannerLink" class="form-control" name="link" maxlength="255" value="{{ $item->link }}" placeholder="https://example.com/products"></div>
    </div>
    <div class="modal-footer"><button type="button" class="banner-modal-close" data-bs-dismiss="modal">Close</button><button type="submit" class="cash-in-primary">Save Changes</button></div>
</form>
