<!-- Reusable SweetAlert2 Confirmation Modal for SSD Stock Management -->

<script>
/**
 * Reusable confirmation modal function for SSD Stock Management
 * Usage: 
 *   showConfirmationModal(summary, callback) 
 *   or
 *   showConfirmationModal(summary, callback, options)
 */
function showConfirmationModal(summary, callback, options = {}) {
    const defaultOptions = {
        title: options.title || 'Adakah anda pasti?',
        confirmButtonText: options.confirmButtonText || 'Ya, Hantar',
        cancelButtonText: options.cancelButtonText || 'Batal',
        icon: options.icon || 'question',
        showLoaderOnConfirm: true,
        preConfirm: () => {
            return new Promise((resolve) => {
                callback(resolve);
            });
        }
    };

    // Merge with provided options
    const finalOptions = { ...defaultOptions, ...options };
    finalOptions.html = summary;

    if (typeof Swal !== 'undefined') {
        Swal.fire(finalOptions).then((result) => {
            if (result.isConfirmed) {
                // The callback is already called in preConfirm
                return;
            }
        });
    } else {
        // Fallback to standard confirm
        if (confirm(`${defaultOptions.title}\n\n${summary}`)) {
            callback();
        }
    }
}

/**
 * Reusable AJAX submission handler
 * Usage: submitWithAjax(url, data, successCallback, errorCallback)
 */
function submitWithAjax(url, data, successCallback, errorCallback) {
    $.ajax({
        url: url,
        method: 'POST',
        data: {
            ...data,
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            console.log('Response:', response);
            
            if (response.success) {
                if (successCallback) {
                    successCallback(response);
                } else {
                    // Default success handler
                    const message = response.message || 'Tindakan telah dihantar';
                    if (typeof Swal !== 'undefined') {
                        Swal.fire('Berjaya', message, 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        alert(message);
                        location.reload();
                    }
                }
            } else {
                const errorMsg = response.message || 'Terdapat masalah semasa menghantar tindakan';
                if (typeof Swal !== 'undefined') {
                    Swal.fire('Ralat', errorMsg, 'error');
                } else {
                    alert('Ralat: ' + errorMsg);
                }
                
                if (errorCallback) {
                    errorCallback(response);
                }
            }
        },
        error: function(xhr) {
            console.error('Error:', xhr);
            
            let errorMessage = 'Terdapat masalah semasa menghantar tindakan';
            if (xhr.responseJSON) {
                if (xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                } else if (xhr.responseJSON.errors) {
                    const errors = Object.values(xhr.responseJSON.errors).flat();
                    errorMessage = errors.join('\n');
                }
            }
            
            if (typeof Swal !== 'undefined') {
                Swal.fire('Ralat', errorMessage, 'error');
            } else {
                alert('Ralat: ' + errorMessage);
            }
            
            if (errorCallback) {
                errorCallback(xhr);
            }
        }
    });
}

/**
 * Complete submission flow with confirmation
 * Usage: submitWithConfirmation(summary, url, data, successCallback, errorCallback)
 */
function submitWithConfirmation(summary, url, data, successCallback, errorCallback) {
    showConfirmationModal(summary, function(resolve) {
        submitWithAjax(url, data, function(response) {
            if (resolve) resolve(response);
            if (successCallback) successCallback(response);
        }, function(error) {
            if (resolve) resolve();
            if (errorCallback) errorCallback(error);
        });
    }, {
        preConfirm: async () => {
            return new Promise((resolve, reject) => {
                submitWithAjax(url, data, 
                    (response) => resolve(response),
                    (error) => {
                        reject(error);
                        return false;
                    }
                );
            });
        }
    });
}
</script>

