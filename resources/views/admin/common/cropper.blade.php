<div class="modal fade" id="cropperModal" tabindex="-1" aria-labelledby="cropperModalTitle" aria-describedby="cropperHelp" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content cropper-dialog">
            <div class="modal-header cropper-dialog-header">
                <div>
                    <h5 class="modal-title" id="cropperModalTitle">Crop your image</h5>
                    <p id="cropperHelp" class="cropper-help">Drag the image or resize the frame to choose what to keep.</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body cropper-modal-body">
                <div class="cropper-stage">
                    <img id="cropperImage" alt="Image to crop">
                </div>
            </div>

            <div class="modal-footer cropper-dialog-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="cropAndSave" class="btn btn-primary">Apply crop</button>
            </div>
        </div>
    </div>
</div>
