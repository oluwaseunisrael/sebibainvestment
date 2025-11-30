<?php
session_start();
ob_start(); // Start output buffering

// Include the database connection
include "../config/conn.php";
include('include/header.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $sql = "INSERT INTO categories (name) VALUES ('$name')";
    if (mysqli_query($conn, $sql)) {
        $_SESSION['status'] = "Category added successfully!";
        $_SESSION['status_type'] = "success";
        header("Location: add_category.php");
        exit();
    } else {
        $_SESSION['status'] = "Error adding category: " . mysqli_error($conn);
        $_SESSION['status_type'] = "danger";
        header("Location: add_category.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Category</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        
        .container { max-width: 500px; margin: 50px auto; }
        input[type="text"], button {
            margin-top: 10px;
        }
        .btn-primary { background-color: #3b82f6; border: none; }
        .btn-primary:hover { background-color: #1d4ed8; }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center mb-4">Add Category</h2>

        <!-- Display Status Message -->
        <?php if (isset($_SESSION['status'])): ?>
            <div class="alert alert-<?php echo $_SESSION['status_type']; ?> alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['status']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['status'], $_SESSION['status_type']); ?>
        <?php endif; ?>

        <!-- Add Category Form -->
        <form method="POST">
            <div class="mb-3">
                <label for="name" class="form-label">Category Name</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Enter category name" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Add Category</button>
        </form>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php include('include/footer.php') ?>

<?php
ob_flush(); // Flush output buffer
?>
