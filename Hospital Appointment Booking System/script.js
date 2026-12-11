
$(document).ready(function() {

    // Prevent past appointment dates
    let today = new Date().toISOString().split("T")[0];
    $('input[name="date"]').attr("min", today);

    $("#bookingForm").submit(function(event) {

        let name = $("#name").val().trim();

        if (name.length < 3) {
            alert("Please enter a valid patient name!");
            event.preventDefault();
            return;
        }

        alert("Submitting your appointment request!");

    });

});
