const form = document.getElementById("accountForm");
const status = document.getElementById("formStatus");
const password = document.getElementById("password");
const confirmation = document.getElementById("passwordConfirmation");

for (const toggle of form.querySelectorAll(".password-toggle")) {
    const input = document.getElementById(toggle.getAttribute("aria-controls"));
    const label = toggle.getAttribute("aria-label");
    toggle.hidden = false;
    toggle.addEventListener("click", () => {
        const show = input.type === "password";
        input.type = show ? "text" : "password";
        toggle.setAttribute("aria-label", show ? label.replace("anzeigen", "verbergen") : label);
    });
}

form.addEventListener("input", () => {
    status.textContent = "";
    if (confirmation) {
        const mismatch = confirmation.value !== "" && confirmation.value !== password.value;
        confirmation.setCustomValidity(mismatch ? "Passwords do not match." : "");
    }
});

// Preview only. Enable the button once native submission is blocked.
form.addEventListener("submit", (event) => {
    event.preventDefault();
    status.textContent = confirmation
        ? "Eingaben geprüft. In der Vorschau wird kein Konto erstellt."
        : "Eingaben geprüft. Die Anmeldung ist in der Vorschau noch nicht möglich.";
});
form.querySelector('[type="submit"]').disabled = false;
