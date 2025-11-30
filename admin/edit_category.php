<?php
session_start();

include '../config/conn.php';

$id = $_GET["id"];
$result = mysqli_query($conn, "SELECT * FROM categories WHERE id = $id");
$row = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $sql = "UPDATE categories SET name = '$name' WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        $_SESSION["status"] = "Category updated successfully";
        header("Location: view_categories.php");
        exit();
    } else {
        $_SESSION["status"] = "Error: " . mysqli_error($conn);
        header("Location: edit_category.php?id=$id");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Category</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f3f4f6; color: #333; }
        .form-container { width: 400px; margin: 50px auto; }
        .btn-primary { background-color: #3b82f6; border-color: #3b82f6; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Edit Category</h2>

        <!-- Session Message -->
        <?php if (isset($_SESSION["status"])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_SESSION["status"]; unset($_SESSION["status"]); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="form-container">
            <form method="POST" class="p-4 bg-white shadow rounded">
                <div class="mb-3">
                    <label for="name" class="form-label">Category Name</label>
                    <input type="text" name="name" id="name" class="form-control" value="<?php echo $row['name']; ?>" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Update Category</button>
            </form>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
