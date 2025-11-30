<?php
session_start();
include('include/header.php');
include "../config/conn.php"; // Database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $subdescription = mysqli_real_escape_string($conn, $_POST['subdescription']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $benefit = mysqli_real_escape_string($conn, $_POST['benefit']);

    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image'];
        $imageName = $image['name'];
        $imageTmpName = $image['tmp_name'];
        $imageSize = $image['size'];
        $imageExt = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));

        if ($imageExt == 'jpg' && $imageSize <= 10485760) { // Check .jpg and 10MB max
            $newImageName = uniqid() . '.' . $imageExt;
            $imageUploadPath = '../uploads/' . $newImageName;
            move_uploaded_file($imageTmpName, $imageUploadPath);

            $query = "INSERT INTO services (image, title, subdescription, description, benefit) 
                      VALUES ('$newImageName', '$title', '$subdescription', '$description', '$benefit')";
            if (mysqli_query($conn, $query)) {
                $_SESSION['status'] = "Service added successfully.";
                header('Location: view-service.php');
                exit();
            } else {
                $_SESSION['status'] = "Database error: " . mysqli_error($conn);
            }
        } else {
            $_SESSION['status'] = "Only JPG files under 10MB are allowed.";
        }
    } else {
        $_SESSION['status'] = "Image is required.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1 class="mb-4">Add Service</h1>
    <?php if (isset($_SESSION['status'])): ?>
        <div class="alert alert-info"><?= $_SESSION['status']; unset($_SESSION['status']); ?></div>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data" class="border p-4 rounded">
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Subdescription</label>
            <textarea name="subdescription" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Benefit</label>
            <textarea name="benefit" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control" accept=".jpg" required>
        </div>
        <button type="submit" class="btn btn-primary">Add Service</button>
    </form>
</div>
</body>
</html>
