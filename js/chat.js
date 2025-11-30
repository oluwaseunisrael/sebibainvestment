$(document).ready(function () {
        $("#bookingForm").on("submit", function (e) {
            e.preventDefault(); // Prevent the default form submission
            
            $.ajax({
                url: "save_booking.php",
                type: "POST",
                data: $(this).serialize(),
                success: function (response) {
                    $("#response").html(response); // Display server response
                    $("#bookingForm")[0].reset(); // Reset the form
                },
                error: function () {
                    $("#response").html("<p style='color:red;'>There was an error processing your request.</p>");
                }
            });
        });
    });