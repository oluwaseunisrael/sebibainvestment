<?php

// Include the database connection
include "../config/conn.php";
include('include/header.php');
$result = mysqli_query($conn, "SELECT * FROM categories");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Categories</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>

        .table { margin: 20px auto; width: 80%; }
        .table th { background-color: #3b82f6; color: #fff; }
        a { text-decoration: none; color: #3b82f6; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Category List</h2>
        
        <!-- Display Session Status Message -->
        <?php if (isset($_SESSION['status'])): ?>
            <div class="alert alert-success">
                <?php 
                    echo $_SESSION['status']; 
                    unset($_SESSION['status']); // Clear the message after displaying
                ?>
            </div>
        <?php endif; ?>

        <!-- Add Category Button -->
        <div class="text-end mb-3">
            <a href="add_category.php" class="btn btn-success">Add Category</a>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row["id"]; ?></td>
                    <td><?php echo $row["name"]; ?></td>
                    <td>
                        <a href="edit_category.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm btn-primary">Edit</a>
                        <a href="delete_category.php?id=<?php echo $row["id"]; ?>" 
                           class="btn btn-sm btn-danger" 
                           onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <?php include('include/footer.php') ?>
</body>
</html>
