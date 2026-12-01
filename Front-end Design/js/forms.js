/* Group 6 | Final Project Part I | 2026-12-01
 * He Chenghao (25528590)
 * Xu Ka Ho (25530339)
 * Wong Wa yeung (25530751)
 * Qiu Zekai (24520711)
 */

// Attach validation to each static form before enabling its submit button.
const forms = document.querySelectorAll(".preview-form");

for (const form of forms) {
    const status = form.querySelector(".form-status");
    const submitButton = form.querySelector('button[type="submit"]');

    // Clear feedback when the user edits the form.
    form.addEventListener("input", function () {
        status.textContent = "";
        status.classList.remove("is-error");
    });

    // Check the preview locally and report its status without sending field values.
    form.addEventListener("submit", function (event) {
        event.preventDefault();

        for (const field of form.querySelectorAll("[required]")) {
            if (field.value.trim() === "") {
                showFormError(status, field, "Please complete each field.");
                return;
            }
        }

        const gmail = form.querySelector("[data-gmail]");
        if (gmail && !gmail.value.trim().toLowerCase().endsWith("@gmail.com")) {
            showFormError(status, gmail, "Enter a Gmail address ending in @gmail.com.");
            return;
        }

        const password = form.querySelector('[name="password"]');
        const confirmation = form.querySelector('[name="confirm-password"]');
        if (confirmation && password.value !== confirmation.value) {
            showFormError(status, confirmation, "The two passwords must match.");
            return;
        }

        status.classList.remove("is-error");
        status.textContent = form.dataset.preview;
    });

    submitButton.disabled = false;
}

// Place the error in the form status and focus the field to correct.
function showFormError(status, field, message) {
    status.classList.add("is-error");
    status.textContent = message;
    field.focus();
}
