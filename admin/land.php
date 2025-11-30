<?php

include "../config/conn.php";
include('include/header.php');

// Pagination Settings
$limit = 5; // Number of images per page
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Fetch Total Images Count
$total_images_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM images");
$total_images = mysqli_fetch_assoc($total_images_result)['total'];
$total_pages = ceil($total_images / $limit);

// Fetch Images with Pagination and Order by DESC
$images = mysqli_query($conn, "SELECT * FROM images ORDER BY id DESC LIMIT $limit OFFSET $offset");

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Define the max file size (5MB in bytes)
    $max_file_size = 5 * 1024 * 1024;

    // File upload handling
    if (isset($_FILES['image']) && $_FILES['image']['size'] <= $max_file_size) {
        $image_name = $_FILES['image']['name'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_target_path = "../uploads/" . $image_name;

        if (move_uploaded_file($image_tmp_name, $image_target_path)) {
            // Add Image to Database
            $sql = "INSERT INTO images (image_name) VALUES ('$image_name')";
            if (mysqli_query($conn, $sql)) {
                $_SESSION['message'] = "Image uploaded successfully!";
            } else {
                $_SESSION['error'] = "Error uploading image: " . mysqli_error($conn);
            }
        } else {
            $_SESSION['error'] = "Failed to move uploaded file.";
        }
    } else {
        $_SESSION['error'] = "Invalid file or file size exceeds 5MB.";
    }
}

// Delete Image
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $result = mysqli_query($conn, "SELECT image_name FROM images WHERE id = $id");
    $image = mysqli_fetch_assoc($result);

    if ($image) {
        $image_path = "uploads/" . $image['image_name'];
        if (file_exists($image_path)) {
            unlink($image_path); // Remove file from server
        }
        mysqli_query($conn, "DELETE FROM images WHERE id = $id");
        $_SESSION['message'] = "Image deleted successfully!";
    } else {
        $_SESSION['error'] = "Image not found!";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Upload Management</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h1 class="text-center">Manage Images</h1>

    <!-- Display Messages -->
    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success"><?= $_SESSION['message']; unset($_SESSION['message']); ?></div>
    <?php elseif (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <!-- Upload Form -->
    <form action="" method="POST" enctype="multipart/form-data" class="mb-4">
        <div class="mb-3">
            <label for="image" class="form-label">Select Image:</label>
            <input type="file" name="image" id="image" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary">Upload Image</button>
    </form>

    <!-- Images Table -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($images)): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><img src="uploads/<?= $row['image_name']; ?>" alt="Image" width="100"></td>
                <td>
                    <a href="?delete=<?= $row['id']; ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Are you sure you want to delete this image?')">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Pagination Links -->
    <nav>
        <ul class="pagination justify-content-center">
            <?php if ($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $page - 1; ?>">Previous</a>
                </li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= $i == $page ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
                </li>
            <?php endfor; ?>

            <?php if ($page < $total_pages): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $page + 1; ?>">Next</a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
</div>
</body>
</html>
