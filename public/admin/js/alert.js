function showConfirmAlert(title, subtitle) {
    return Swal.fire({
        confirmButtonText: 'Yes',
        cancelButtonText: 'No',
        buttonsStyling: false,
        showCancelButton: true,
        allowOutsideClick: false,
        allowEscapeKey: false,
        allowEnterKey: false,
        title: title,
        text: subtitle,
        icon: 'warning',
        width: '300px',
        customClass: {
            confirmButton: 'btn geo-primary',
            cancelButton: 'btn btn-danger',
            title: 'swal-title',
            content: 'swal-subtitle'
        }
    });
}

function showAlert(icon, title, message) {
    return Swal.fire({
        icon: icon,
        title: title,
        text: Array.isArray(message) ? message.join('\n') : (message || 'Something went wrong. Please try again.'),
        confirmButtonText: 'OKAY',
        buttonsStyling: false,
        allowOutsideClick: false,
        // SweetAlert's success and info icons finish animating within 800 ms.
        timer: icon === 'error' || icon === 'warning' ? 500 : 800,
        width: '380px',
        customClass: {
            popup: 'admin-notification',
            confirmButton: 'btn geo-primary swal-okay-button',
            title: 'swal-title',
            htmlContainer: 'swal-subtitle'
        }
    });
}

function showSuccessAlert(title, message) { return showAlert('success', title, message); }
function showErrorAlert(title, message) { return showAlert('error', title, message); }
function showInfoAlert(title, message) { return showAlert('info', title, message); }
function showWarningAlert(title, message) { return showAlert('warning', title, message); }

function showLoader(title, subtitle) {
    Swal.fire({
        // confirmButtonText: 'OKAY',
        allowOutsideClick: false,
        allowEscapeKey: false,
        allowEnterKey: false,
        title: title,
        html: subtitle,
        width: '300px',
    });
    Swal.showLoading ();
}

function showHttpErrorAlert(err) {
    if (err.status == 0) {
        showErrorAlert('Error', 'Check your internet connection and try again');
    } else {
        showErrorAlert(err.statusText, err.responseJSON.message);
    }
}

function showModal(title, subtitle) {
    Swal.fire({
        showConfirmButton: false,
        allowOutsideClick: false,
        allowEscapeKey: false,
        allowEnterKey: false,
        title: title,
        html: subtitle,
        width: '350px',
        customClass: {
            title: 'swal-title',
            content: 'swal-subtitle'
        }
    });
}

function deletePermission(locationHref) {
    Swal.fire({
        title: '',
        html: 'Are you sure to delete this?',
        showDenyButton: true,
        confirmButtonText: 'Yes',
        denyButtonText: `No`,
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = locationHref;
        } else if (result.isDenied) {

        }
    })
}

function hideLoader() {
    Swal.close();
}
