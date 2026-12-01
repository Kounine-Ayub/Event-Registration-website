
$(document).ready(function() {

    $("#eventForm").submit(function(event) {

        let name = $("#name").val().trim();
        let email = $("#email").val().trim();
        let phone = $("#phone").val().trim();
        let college = $("#college").val().trim();
        let event = $("#event").val();

        if (
            name === "" ||
            email === "" ||
            phone === "" ||
            college === "" ||
            event === ""
        ) {
            alert("Please fill all the required fields.");
            event.preventDefault();
            return;
        }

        if (!/^[0-9]{10}$/.test(phone)) {
            alert("Enter a valid 10-digit phone number.");
            event.preventDefault();
            return;
        }

        if (!$("input[name='gender']:checked").val()) {
            alert("Please select your gender.");
            event.preventDefault();
            return;
        }

        alert("Your registration is being submitted!");

    });

});
