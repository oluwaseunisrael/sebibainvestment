<?php
session_start();
include "../config/conn.php"; // Database connection

// Check if the ID is set
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Fetch the service details to get the image file name
    $result = mysqli_query($conn, "SELECT image FROM services WHERE id = $id");
    $service = mysqli_fetch_assoc($result);

    if ($service) {
        // Delete the image file from the uploads folder
        $imagePath = 'uploads/' . $service['image'];
        if (file_exists($imagePath)) {
            unlink($imagePath); // Remove the file
        }

        // Delete the service entry from the database
        $query = "DELETE FROM services WHERE id = $id";
        if (mysqli_query($conn, $query)) {
            $_SESSION['status'] = "Service deleted successfully.";
        } else {
            $_SESSION['status'] = "Error deleting service: " . mysqli_error($conn);
        }
    } else {
        $_SESSION['status'] = "Service not found.";
    }
} else {
    $_SESSION['status'] = "Invalid request.";
}

// Redirect back to the view-services page
header('Location: view-service.php');
exit();
?>
