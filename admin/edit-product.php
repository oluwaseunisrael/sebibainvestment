<?php
include('include/header.php');
include "../config/conn.php"; // Database connection

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $sale_price = mysqli_real_escape_string($conn, $_POST['sale_price']);
    $variant = mysqli_real_escape_string($conn, $_POST['variant']);
    $sold = isset($_POST['sold']) ? 1 : 0;

    // Check if a new image was uploaded
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . $_FILES['image']['name'];
        $imagePath = "../uploads/" . $imageName;

        // Move the uploaded file to the uploads directory
        if (move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
            // Update query with new image
            $query = "UPDATE products SET name='$name', description='$description', price='$price', quantity='$quantity', 
                      sale_price='$sale_price', variant='$variant', sold='$sold', images='$imageName' WHERE id=$id";
        } else {
            $_SESSION['status'] = "Image upload failed.";
            header('Location: edit-product.php?id=' . $id);
            exit();
        }
    } else {
        // Update query without changing the image
        $query = "UPDATE products SET name='$name', description='$description', price='$price', quantity='$quantity', 
                  sale_price='$sale_price', variant='$variant', sold='$sold' WHERE id=$id";
    }

    if (mysqli_query($conn, $query)) {
        $_SESSION['status'] = "Product updated successfully.";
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
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1 class="mb-4">Edit Product</h1>
    <?php if (isset($_SESSION['status'])): ?>
        <div class="alert alert-info"><?= $_SESSION['status']; unset($_SESSION['status']); ?></div>
    <?php endif; ?>
    
    <form method="POST" enctype="multipart/form-data" class="border p-4 rounded">
        <input type="hidden" name="id" value="<?= $product['id'] ?>">
        
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="<?= $product['name'] ?>" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" required><?= $product['description'] ?></textarea>
        </div>
        
        <div class="mb-3">
            <label class="form-label">New Price (₦)</label>
            <input type="number" name="price" class="form-control" step="0.01" value="<?= $product['price'] ?>" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" class="form-control" value="<?= $product['quantity'] ?>" required>
        </div>
        
        <div class="mb-3">
            <label class="form-label">Old Price (₦)</label>
            <input type="number" name="sale_price" class="form-control" step="0.01" value="<?= $product['sale_price'] ?>">
        </div>
        
        <div class="mb-3">
            <label class="form-label">Variant</label>
            <input type="text" name="variant" class="form-control" value="<?= $product['variant'] ?>">
        </div>
        
        <div class="mb-3">
            <label class="form-label">Current Image</label><br>
            <img src="../uploads/<?= $product['images'] ?>" width="100">
        </div>
        
        <div class="mb-3">
            <label class="form-label">Upload New Image</label>
            <input type="file" name="image" class="form-control">
        </div>
        
        <div class="mb-3 form-check">
            <input type="checkbox" name="sold" class="form-check-input" <?= $product['sold'] ? 'checked' : '' ?>>
            <label class="form-check-label">Sold</label>
        </div>
        
        <button type="submit" class="btn btn-primary">Update Product</button>
    </form>
</div>
</body>
</html>
