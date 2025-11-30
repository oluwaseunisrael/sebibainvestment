 $(document).ready(function () {
        $("#subscribeForm").on("submit", function (e) {
            e.preventDefault(); // Prevent default form submission
            
            $.ajax({
                url: "save_subscription.php", // Endpoint to handle subscription
                type: "POST",
                data: $(this).serialize(),
                success: function (response) {
                    $("#subscribeResponse").html(response); // Display server response
                    $("#subscribeForm")[0].reset(); // Reset the form
                },
                error: function () {
                    $("#subscribeResponse").html("<p style='color:red;'>There was an error processing your request.</p>");
                }
            });
        });
    });



 