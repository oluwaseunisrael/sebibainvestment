<?php
include('include/header.php');
include "../config/conn.php"; // Database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $sale_price = mysqli_real_escape_string($conn, $_POST['sale_price']);
    $variant = mysqli_real_escape_string($conn, $_POST['variant']);
    $sold = isset($_POST['sold']) ? 1 : 0;

    // For handling the image upload
    $imageName = '';
    if (!empty($_FILES['image']['name'])) {
        $image = $_FILES['image'];
        $imageName = $image['name'];
        $imageTmpName = $image['tmp_name'];
        $imageSize = $image['size'];
        $imageExt = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));

        // Check file type and size
        if (in_array($imageExt, ['jpg', 'jpeg', 'png']) && $imageSize <= 10485760) {
            $newImageName = uniqid() . '.' . $imageExt;
            $imageUploadPath = '../uploads/' . $newImageName;
            move_uploaded_file($imageTmpName, $imageUploadPath);
        } else {
            $_SESSION['status'] = "Only JPG, JPEG, PNG files under 10MB are allowed.";
            header('Location: add-product.php');
            exit();
        }
    }

    // Insert data into database
    $query = "INSERT INTO products (name, description, price, quantity, sale_price, variant, sold, images) 
              VALUES ('$name', '$description', '$price', '$quantity', '$sale_price', '$variant', '$sold', '$newImageName')";
    if (mysqli_query($conn, $query)) {
        $_SESSION['status'] = "Product added successfully.";
        header('Location: views-product.php');
        exit();
    } else {
        $_SESSION['status'] = "Database error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1 class="mb-4">Add Product</h1>
    <?php if (isset($_SESSION['status'])): ?>
        <div class="alert alert-info"><?= $_SESSION['status']; unset($_SESSION['status']); ?></div>
    <?php endif; ?>
    <form method="POST" enctype="multipart/form-data" class="border p-4 rounded">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">New Price (₦)</label>
            <input type="number" name="price" class="form-control" step="0.01" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Old Price (₦)</label>
            <input type="number" name="sale_price" class="form-control" step="0.01">
        </div>
        <div class="mb-3">
            <label class="form-label">Variant</label>
            <input type="text" name="variant" class="form-control">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" name="sold" class="form-check-input">
            <label class="form-check-label">Sold</label>
        </div>
        <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png">
        </div>
        <button type="submit" class="btn btn-primary">Add Product</button>
    </form>
</div>
</body>
</html>
