<?php
include "../config/conn.php";
include('include/header.php');

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $category_id = mysqli_real_escape_string($conn, $_POST['category_id']);

    // Insert property into the database
    $query = "INSERT INTO properties (title, price, category_id) VALUES ('$title', '$price', '$category_id')";
    if (mysqli_query($conn, $query)) {
        echo "<div class='alert alert-success'>Property added successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// Fetch categories for the dropdown
$category_query = "SELECT * FROM categories";
$category_result = mysqli_query($conn, $category_query);

if (!$category_result) {
    die("Category Query Failed: " . mysqli_error($conn));
}
?>



   

<div class="container mt-5">
    <h2 class="mb-4">Properties List</h2>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Price</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetch and display properties
            $query = "SELECT p.id, p.title, p.price, c.name AS category_name 
                      FROM properties p 
                      LEFT JOIN categories c ON p.category_id = c.id";
            $result = mysqli_query($conn, $query);
            $counter = 1;

            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $counter++ . "</td>";
                echo "<td>" . htmlspecialchars($row['title']) . "</td>";
                echo "<td>" . htmlspecialchars($row['price']) . "</td>";
                echo "<td>" . htmlspecialchars($row['category_name']) . "</td>";
                echo "<td>
                        <a href='views-property.php?id=" . $row['id'] . "' class='btn btn-info btn-sm'>View</a>
                        <a href='edit-property.php?id=" . $row['id'] . "' class='btn btn-warning btn-sm'>Edit</a>
                        <a href='delete-property.php?id=" . $row['id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Are you sure you want to delete this property?\");'>Delete</a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
    <button type="submit" class="btn btn-primary"><a href ="add_property.php" style="color: white;">Add Property</a></button>
</div>

<?php include('include/footer.php'); ?>
