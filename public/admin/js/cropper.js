let cropper;
let activePreview = null;
let activeHiddenInput = null;
let activeAspectRatio = 1;
let activeCropWidth = 800;
let activeCropHeight = 800;
let activePreserveQuality = false;
let activeMimeType = "image/png";
let activeMaxWidth = 0;
let activeQuality = 1;

// Event delegation: works for both create & edit modals
document.addEventListener("change", function(e) {
    if (e.target.classList.contains("cropper-input")) {
        const file = e.target.files[0];
        if (!file) return;

        activePreview = document.querySelector(e.target.dataset.preview);
        activeHiddenInput = document.querySelector(e.target.dataset.hidden);
        activeAspectRatio = parseFloat(e.target.dataset.aspectRatio) || 1;
        activeCropWidth = parseInt(e.target.dataset.cropWidth, 10) || 800;
        activeCropHeight = parseInt(e.target.dataset.cropHeight, 10) || 800;
        activePreserveQuality = e.target.dataset.preserveQuality === "true";
        activeMimeType = e.target.dataset.outputType || file.type || "image/png";
        activeMaxWidth = parseInt(e.target.dataset.maxWidth, 10) || 0;
        activeQuality = parseFloat(e.target.dataset.outputQuality) || 1;

        const reader = new FileReader();
        reader.onload = (ev) => {
            document.getElementById("cropperImage").src = ev.target.result;
            const modal = new bootstrap.Modal(document.getElementById("cropperModal"));
            modal.show();
        };
        reader.readAsDataURL(file);
    }
});

// Init cropper when cropper modal is shown
document.getElementById("cropperModal").addEventListener("shown.bs.modal", function() {
    if (cropper) cropper.destroy();

    cropper = new Cropper(document.getElementById("cropperImage"), {
        aspectRatio: activeAspectRatio,
        viewMode: 1,
        autoCropArea: 1,
        responsive: true,
        restore: false,
        guides: true,
        center: true,
        highlight: false,
        cropBoxMovable: true,
        cropBoxResizable: true,
        toggleDragModeOnDblclick: false,
    });
});

// Crop & save
document.getElementById("cropAndSave").addEventListener("click", () => {
    if (cropper && activePreview && activeHiddenInput) {
        const canvasOptions = {
            imageSmoothingEnabled: true,
            imageSmoothingQuality: "high"
        };

        if (!activePreserveQuality) {
            canvasOptions.width = activeCropWidth;
            canvasOptions.height = activeCropHeight;
        }
        if (activeMaxWidth) canvasOptions.maxWidth = activeMaxWidth;
        if (activeMimeType === "image/jpeg") canvasOptions.fillColor = "#fff";

        cropper.getCroppedCanvas(canvasOptions).toBlob((blob) => {
            if (!blob) return;

            const reader = new FileReader();
            reader.onloadend = () => {
                activeHiddenInput.value = reader.result;
                activePreview.src = reader.result;
                activePreview.style.display = "block";
                bootstrap.Modal.getInstance(document.getElementById("cropperModal")).hide();
            };
            reader.readAsDataURL(blob);
        }, activeMimeType, activeQuality);
    }
});
