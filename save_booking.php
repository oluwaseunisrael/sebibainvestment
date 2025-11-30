<?php
include "config/conn.php";

// Check if the form is submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $visit_type = mysqli_real_escape_string($conn, $_POST['visit-type']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Insert the data into the database
    $sql = "INSERT INTO bookings (name, email, phone, visit_type, message) 
            VALUES ('$name', '$email', '$phone', '$visit_type', '$message')";

    if (mysqli_query($conn, $sql)) {
        echo "<p style='color:#3b82f6;'>Your booking has been submitted successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . mysqli_error($conn) . "</p>";
    }

    mysqli_close($conn); // Close the database connection
}
?>
