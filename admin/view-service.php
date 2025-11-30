<?php

include "../config/conn.php";
include('include/header.php');
$services = mysqli_query($conn, "SELECT * FROM services ORDER BY id desc ");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>View Services</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>View Services</h1>
        <!-- Add Service Button -->
        <a href="add-service.php" class="btn btn-primary">Add Service</a>
    </div>
    
    <?php if (isset($_SESSION['status'])): ?>
        <div class="alert alert-info"><?= $_SESSION['status']; unset($_SESSION['status']); ?></div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Image</th>
                <th>Title</th>
                <th>Subdescription</th>
               
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($service = mysqli_fetch_assoc($services)) : ?>
                <tr>
                    <td><img src="../uploads/<?= $service['image'] ?>" width="100"></td>
                    <td><?= $service['title'] ?></td>
                    <td><?= $service['subdescription'] ?></td>
                  
                    <td>
                        <a href="edit-service.php?id=<?= $service['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <a href="delete-service.php?id=<?= $service['id'] ?>" class="btn btn-sm btn-danger">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
