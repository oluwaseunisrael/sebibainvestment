<?php
session_start();
include('include/header.php');
include "../config/conn.php"; // Database connection

if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // Delete product
    $query = "DELETE FROM products WHERE id = '$id'";
    if (mysqli_query($conn, $query)) {
        $_SESSION['status'] = "Product deleted successfully.";
    } else {
        $_SESSION['status'] = "Database error: " . mysqli_error($conn);
    }
    header('Location: views-product.php');
    exit();
} else {
    $_SESSION['status'] = "Invalid request.";
    header('Location: views-product.php');
    exit();
}
?>
