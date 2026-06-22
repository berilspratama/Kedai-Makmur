function alertSuccess(title = 'success', message = '') {
    Swal.fire({
        icon: 'success',
        title: title,
        text: message
    });
}

function alertError(title = 'error', message = '') {
    Swal.fire({
        icon: 'error',
        title: title,
        text: message
    });
}
