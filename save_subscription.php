<?php
include "config/conn.php"; // Include database connection

// Check if the form is submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Validate email format
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Insert the email into the database
        $sql = "INSERT INTO subscribers (email) VALUES ('$email')";

        if (mysqli_query($conn, $sql)) {
            echo "<p style='color:#3b82f6;'>Thank you for subscribing!</p>";
        } else {
            echo "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
        }
    } else {
        echo "<p style='color:red;'>Invalid email address.</p>";
    }

    mysqli_close($conn); // Close the database connection
}
?>
