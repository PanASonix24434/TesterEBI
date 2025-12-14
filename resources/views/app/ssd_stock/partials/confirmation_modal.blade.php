<!-- Reusable Bootstrap Confirmation Modal for SSD Stock Management -->
<div class="modal fade" id="confirmModal" tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="confirmModalLabel">Adakah anda pasti?</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="confirmModalBody">
                <!-- Content will be inserted here dynamically -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="confirmModalYesBtn">
                    <i class="fas fa-check me-2"></i> Ya, Hantar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 bg-success text-white">
                <h5 class="modal-title d-flex align-items-center" id="successModalLabel">
                    <i class="fas fa-check-circle me-2 fs-4"></i> Berjaya
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4" id="successModalBody">
                <!-- Content will be inserted here dynamically -->
                <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                <p class="mt-3 mb-0" id="successModalText"></p>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="btn btn-success px-5" data-bs-dismiss="modal" id="successModalOkBtn">
                    OK
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Error Modal -->
<div class="modal fade" id="errorModal" tabindex="-1" role="dialog" aria-labelledby="errorModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 bg-danger text-white">
                <h5 class="modal-title d-flex align-items-center" id="errorModalLabel">
                    <i class="fas fa-exclamation-circle me-2 fs-4"></i> Ralat
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4" id="errorModalBody">
                <!-- Content will be inserted here dynamically -->
                <i class="fas fa-exclamation-triangle text-danger" style="font-size: 4rem;"></i>
                <p class="mt-3 mb-0" id="errorModalText"></p>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <button type="button" class="btn btn-danger px-5" data-bs-dismiss="modal">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
/**
 * Show success modal with animation
 * Usage: showSuccessModal(message, onClose)
 */
function showSuccessModal(message, onClose) {
    const modal = document.getElementById('successModal');
    const modalText = document.getElementById('successModalText');
    const okBtn = document.getElementById('successModalOkBtn');
    
    if (!modal || !modalText) {
        console.error('Success modal not found');
        if (onClose) onClose();
        return;
    }
    
    modalText.textContent = message;
    
    // Remove existing event listeners
    const newOkBtn = okBtn.cloneNode(true);
    okBtn.parentNode.replaceChild(newOkBtn, okBtn);
    
    // Add click handler
    newOkBtn.addEventListener('click', function() {
        const bootstrapModal = bootstrap.Modal.getInstance(modal);
        if (bootstrapModal) {
            bootstrapModal.hide();
        }
        if (onClose) onClose();
    });
    
    // Show modal
    const bootstrapModal = new bootstrap.Modal(modal);
    bootstrapModal.show();
}

/**
 * Show error modal
 * Usage: showErrorModal(message, onClose)
 */
function showErrorModal(message, onClose) {
    const modal = document.getElementById('errorModal');
    const modalText = document.getElementById('errorModalText');
    
    if (!modal || !modalText) {
        console.error('Error modal not found');
        if (onClose) onClose();
        return;
    }
    
    modalText.textContent = message;
    
    // Show modal
    const bootstrapModal = new bootstrap.Modal(modal);
    bootstrapModal.show();
}

/**
 * Reusable Bootstrap confirmation modal function for SSD Stock Management
 * Usage: showConfirmationModal(summary, callback, options)
 */
function showConfirmationModal(summary, callback, options = {}) {
    const modal = document.getElementById('confirmModal');
    const modalBody = document.getElementById('confirmModalBody');
    const modalTitle = document.getElementById('confirmModalLabel');
    const yesBtn = document.getElementById('confirmModalYesBtn');
    
    if (!modal || !modalBody) {
        console.error('Confirmation modal not found');
        callback();
        return;
    }
    
    // Set content
    modalBody.innerHTML = summary;
    modalTitle.textContent = options.title || 'Adakah anda pasti?';
    yesBtn.innerHTML = `<i class="fas fa-check me-2"></i> ${options.confirmButtonText || 'Ya, Hantar'}`;
    
    // Remove existing event listeners
    const newYesBtn = yesBtn.cloneNode(true);
    yesBtn.parentNode.replaceChild(newYesBtn, yesBtn);
    
    // Add click handler
    newYesBtn.addEventListener('click', function() {
        const bootstrapModal = bootstrap.Modal.getInstance(modal);
        if (bootstrapModal) {
            bootstrapModal.hide();
        }
        callback();
    });
    
    // Show modal using Bootstrap 5
    const bootstrapModal = new bootstrap.Modal(modal);
    bootstrapModal.show();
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
                    // Default success handler - show modal then reload
                    const message = response.message || 'Tindakan telah dihantar';
                    showSuccessModal(message, function() {
                        location.reload();
                    });
                }
            } else {
                const errorMsg = response.message || 'Terdapat masalah semasa menghantar tindakan';
                showErrorModal(errorMsg);
                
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
            
            showErrorModal(errorMessage);
            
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
    showConfirmationModal(summary, function() {
        submitWithAjax(url, data, successCallback, errorCallback);
    });
}
</script>
