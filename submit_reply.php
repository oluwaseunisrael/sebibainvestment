<?php
// Ensure your database connection is included here
ob_start();
include "config/conn.php"; 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $property_id = $_POST['property_id'];
    $parent_comment_id = $_POST['parent_comment_id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);

    // Insert the reply into the database
    $query = "INSERT INTO comments (property_id, user_name, email, comment_text, parent_comment_id) 
              VALUES ('$property_id', '$name', '$email', '$comment', '$parent_comment_id')";
    
    if (mysqli_query($conn, $query)) {
        // Redirect back to the property page with a success message
        header("Location: property_details.php?id=$property_id&comment=success");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
