function successMessage(message, type) {
    const titles = { success: 'Success', error: 'Error', warning: 'Warning', info: 'Information' };
    return Swal.fire({
        title: titles[type] || 'Notice',
        text: message,
        confirmButtonText: 'OK'
    });
}
