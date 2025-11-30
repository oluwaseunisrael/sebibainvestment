<?php
include "../config/conn.php";
if (isset($_GET['id'])) {
    $id = mysqli_real_escape_string($conn, $_GET['id']);
    $query = "DELETE FROM properties WHERE id = '$id'";
    if (mysqli_query($conn, $query)) {
        $_SESSION['status'] = "Property deleted successfully!";
        $_SESSION['status_type'] = "success";
    } else {
        $_SESSION['status'] = "Error: " . mysqli_error($conn);
        $_SESSION['status_type'] = "danger";
    }
}
header("Location: view-property.php");
exit();
?>
