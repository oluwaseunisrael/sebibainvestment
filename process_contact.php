<?php
include "config/conn.php";  // Include your database connection file

// Check if the form data was sent via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize inputs to prevent SQL injection
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $subject = mysqli_real_escape_string($conn, $_POST['subject']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    // Check if any field is empty
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        echo '<p style="color:red;">All fields are required!</p>';
    } else {
        // Prepare the SQL query to insert the data into the database
        $query = "INSERT INTO contact_messages (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')";
        
        if (mysqli_query($conn, $query)) {
            echo '<p style="color:green;">Thank you for your message! We will get back to you shortly.</p>';
        } else {
            echo '<p style="color:red;">Error: Could not submit your message. Please try again later.</p>';
        }
    }
} else {
    echo '<p style="color:red;">Invalid request.</p>';
}

// Close the database connection
mysqli_close($conn);
?>
