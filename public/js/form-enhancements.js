/**
 * Form Enhancement JavaScript
 * Handles form submissions with confirmation modals and validation
 */

document.addEventListener("DOMContentLoaded", function () {
    // Initialize form action handlers for buttons with data-form-action
    document.querySelectorAll("[data-form-action]").forEach(function (button) {
        button.addEventListener("click", function (e) {
            e.preventDefault();

            const action = this.getAttribute("data-form-action");
            const formId =
                this.closest("form")?.id || this.getAttribute("data-form-id");
            const skipValidation =
                this.getAttribute("data-skip-validation") === "1";
            const extraFields = this.getAttribute("data-extra-fields");

            if (!formId) {
                console.error("Form ID not found for action button");
                return;
            }

            const form = document.getElementById(formId);
            if (!form) {
                console.error("Form not found:", formId);
                return;
            }

            // Parse extra fields and add them to form
            if (extraFields) {
                try {
                    const fields = JSON.parse(extraFields);
                    fields.forEach((field) => {
                        // Remove existing field if any
                        const existing = form.querySelector(
                            `input[name="${field.name}"]`
                        );
                        if (existing && existing.type === "hidden") {
                            existing.remove();
                        }

                        // Add new hidden field
                        const input = document.createElement("input");
                        input.type = "hidden";
                        input.name = field.name;
                        input.value = field.value;
                        form.appendChild(input);
                    });
                } catch (e) {
                    console.error("Error parsing extra fields:", e);
                }
            }

            // Validate form if not skipping validation
            if (!skipValidation) {
                const validationResult = validateForm(form);
                if (!validationResult.isValid) {
                    showValidationError(validationResult.errors, form);
                    return;
                }
            }

            // Show confirmation modal or submit directly
            if (action === "save") {
                showSaveConfirmation(form);
            } else if (action === "submit") {
                showSubmitConfirmation(form);
            } else {
                // Direct form submission for other actions
                form.submit();
            }
        });
    });

    // Handle modal confirmation buttons
    document
        .querySelectorAll(".modal-confirm-save, .modal-confirm-submit")
        .forEach(function (button) {
            button.addEventListener("click", function () {
                const formId = this.getAttribute("data-form-id");
                const form = document.getElementById(formId);

                if (form) {
                    // Close modal first
                    const modal = this.closest(".modal");
                    if (modal) {
                        const bsModal = bootstrap.Modal.getInstance(modal);
                        if (bsModal) {
                            bsModal.hide();
                        }
                    }

                    // Submit form
                    form.submit();
                }
            });
        });
});

/**
 * Validate form fields
 */
function validateForm(form) {
    const errors = [];
    const processedRadio = new Set();

    // Find all required fields
    const requiredFields = form.querySelectorAll(
        'input[required], select[required], textarea[required], [data-required="true"]'
    );

    requiredFields.forEach((field) => {
        if (field.disabled || field.closest('[data-skip-validation="true"]')) {
            return;
        }

        const fieldLabel =
            field.getAttribute("data-field-label") || field.name || field.id;

        if (field.type === "radio") {
            if (processedRadio.has(field.name)) return;
            processedRadio.add(field.name);

            const radioGroup = form.querySelectorAll(
                `input[type="radio"][name="${field.name}"]`
            );
            const isChecked = Array.from(radioGroup).some(
                (radio) => radio.checked
            );

            if (!isChecked) {
                errors.push(fieldLabel);
            }
        } else if (field.type === "checkbox") {
            if (!field.checked) {
                errors.push(fieldLabel);
            }
        } else {
            if (!field.value || field.value.trim() === "") {
                errors.push(fieldLabel);
            }
        }
    });

    return {
        isValid: errors.length === 0,
        errors: errors,
    };
}

/**
 * Show validation error modal
 */
function showValidationError(errors, form) {
    const formContainer = form.closest("[data-form-id]") || document;
    const modalPrefix = getModalPrefix(form);
    const failureModal = document.getElementById(
        `${modalPrefix}-failure-modal`
    );

    if (failureModal) {
        const messageElement = failureModal.querySelector(
            ".modal-failure-text"
        );
        if (messageElement) {
            const listHtml = `<strong>Sila lengkapkan medan wajib berikut:</strong><ul class="mb-0 mt-2">${errors
                .map((error) => `<li>${error}</li>`)
                .join("")}</ul>`;
            messageElement.innerHTML = listHtml;
        }

        const modal = new bootstrap.Modal(failureModal);
        modal.show();
    } else {
        // Fallback to alert
        alert("Sila lengkapkan medan wajib:\n" + errors.join("\n"));
    }
}

/**
 * Show save confirmation modal
 */
function showSaveConfirmation(form) {
    const modalPrefix = getModalPrefix(form);
    const saveModal = document.getElementById(`${modalPrefix}-save-modal`);

    if (saveModal) {
        const modal = new bootstrap.Modal(saveModal);
        modal.show();
    } else {
        // Direct submit if no modal
        form.submit();
    }
}

/**
 * Show submit confirmation modal
 */
function showSubmitConfirmation(form) {
    const modalPrefix = getModalPrefix(form);
    const submitModal = document.getElementById(`${modalPrefix}-submit-modal`);

    if (submitModal) {
        const modal = new bootstrap.Modal(submitModal);
        modal.show();
    } else {
        // Direct submit if no modal
        form.submit();
    }
}

/**
 * Get modal prefix for the form
 */
function getModalPrefix(form) {
    const formContainer = form.closest("[data-modal-prefix]");
    if (formContainer) {
        return formContainer.getAttribute("data-modal-prefix");
    }

    // Fallback to form ID
    return form.id || "form";
}
