/* Group 6 | Final Project Part II | 2026-12-02
 * He Chenghao (25528590)
 * Xu Ka Ho (25530339)
 * Wong Wa yeung (25530751)
 * Qiu Zekai (24520711)
 */

// Attach validation to Omail forms and enable the static preview buttons.
const forms = document.querySelectorAll(".preview-form");

for (const form of forms) {
    const status = form.querySelector(".form-status");
    const submitButton = form.querySelector('button[type="submit"]');

    // Clear feedback when the user edits the form.
    form.addEventListener("input", function () {
        status.textContent = "";
        status.classList.remove("is-error");
    });

    // Keep previews local and let valid PHP account forms reach the server.
    form.addEventListener("submit", function (event) {
        const serverForm = form.getAttribute("data-server") !== null;
        if (!serverForm) {
            event.preventDefault();
        }

        for (const field of form.querySelectorAll("[required]")) {
            if (field.value.trim() === "") {
                event.preventDefault();
                showFormError(status, field, "Please complete each field.");
                return;
            }
        }

        const gmail = form.querySelector("[data-gmail]");
        if (gmail) {
            const address = gmail.value.trim().toLowerCase();
            if (address.slice(-10) !== "@gmail.com") {
                event.preventDefault();
                showFormError(status, gmail, "Enter a Gmail address ending in @gmail.com.");
                return;
            }
        }

        const password = form.querySelector('[name="password"]');
        if (password && password.getAttribute("data-password-rules") !== null && !validPassword(password.value)) {
            event.preventDefault();
            showFormError(status, password, "Use at least 8 characters, with an uppercase letter, a lowercase letter and a digit.");
            return;
        }
        const confirmation = form.querySelector('[name="confirm-password"]');
        if (confirmation && password.value !== confirmation.value) {
            event.preventDefault();
            showFormError(status, confirmation, "The two passwords must match.");
            return;
        }

        status.classList.remove("is-error");
        if (serverForm) {
            status.textContent = "";
        } else {
            status.textContent = form.getAttribute("data-preview");
        }
    });

    submitButton.disabled = false;
}

// Check password length and character types. PHP checks the hash byte limit.
function validPassword(password) {
    let length = 0;
    let hasUppercase = false;
    let hasLowercase = false;
    let hasDigit = false;

    for (const character of password) {
        length++;
        if (character >= "A" && character <= "Z") {
            hasUppercase = true;
        } else if (character >= "a" && character <= "z") {
            hasLowercase = true;
        } else if (character >= "0" && character <= "9") {
            hasDigit = true;
        }
    }

    return length >= 8 && hasUppercase && hasLowercase && hasDigit;
}

// Place the error in the form status and focus the field to correct.
function showFormError(status, field, message) {
    status.classList.add("is-error");
    status.textContent = message;
    field.focus();
}
