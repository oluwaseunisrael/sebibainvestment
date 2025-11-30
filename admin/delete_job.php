<?php
session_start();
include "../config/conn.php";

$id = $_GET['id'];
$query = "DELETE FROM jobs WHERE id = $id";

if (mysqli_query($conn, $query)) {
    $_SESSION['status'] = "Job deleted successfully!";
} else {
    $_SESSION['status'] = "Failed to delete job!";
}

header("Location: view_jobs.php");
exit;
?>
