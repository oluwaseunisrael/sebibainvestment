<?php
ob_start();
include "config/conn.php";  // Make sure this file contains your database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the posted data
    $property_id = $_POST['property_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    $comment_time = date('Y-m-d H:i:s'); // Current time for the comment

    // Insert the comment into the database
    $query = "INSERT INTO comments (property_id, user_name, email, comment_text, comment_time) 
              VALUES ('$property_id', '$name', '$email', '$comment', '$comment_time')";

    // Check if the query executed successfully
    if (mysqli_query($conn, $query)) {
        // Redirect to the single property page with the property_id after the comment is inserted
        header("Location: single-property.php?id=$property_id");
        exit(); // Ensure the script stops executing after the redirect
    } else {
        // If the query fails, display an error message
        echo "Error: " . mysqli_error($conn);
    }
}
?>
