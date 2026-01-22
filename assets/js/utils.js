/**
 * Common utility functions for Restologia
 */

function toggleForm(id) {
    const form = document.getElementById(id);
    if (!form) return;

    if (form.style.display === "none" || form.style.display === "") {
        form.style.display = "block";
        // Optionnel: focus sur le premier input
        const firstInput = form.querySelector('input, select, textarea');
        if (firstInput) firstInput.focus();
    } else {
        form.style.display = "none";
    }
}
