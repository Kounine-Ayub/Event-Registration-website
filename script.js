
document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("eventForm");

    // Registration form validation
    if (form) {

        form.addEventListener("submit", function (e) {

            const name = document.getElementById("name").value.trim();
            const email = document.getElementById("email").value.trim();
            const phone = document.getElementById("phone").value.trim();
            const college = document.getElementById("college").value.trim();
            const selectedEvent = document.getElementById("event").value;

            const gender = document.querySelector(
                "input[name='gender']:checked"
            );

            if (
                name === "" ||
                email === "" ||
                phone === "" ||
                college === "" ||
                selectedEvent === "" ||
                !gender
            ) {

                alert("Please fill all the required fields.");
                e.preventDefault();
                return;

            }

            if (!/^[a-zA-Z ]{2,60}$/.test(name)) {

                alert("Please enter a valid name.");
                e.preventDefault();
                return;

            }

            if (!/^[0-9]{10}$/.test(phone)) {

                alert("Please enter a valid 10-digit phone number.");
                e.preventDefault();
                return;

            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {

                alert("Please enter a valid email address.");
                e.preventDefault();
                return;

            }

            // Allow valid form submission to PHP.
            const submitButton = document.getElementById("submitBtn");

            submitButton.disabled = true;
            submitButton.textContent = "Submitting...";

        });

        // Reset button confirmation
        form.addEventListener("reset", function (e) {

            const confirmReset = confirm(
                "Are you sure you want to clear the form?"
            );

            if (!confirmReset) {
                e.preventDefault();
            }

        });

    }

});
