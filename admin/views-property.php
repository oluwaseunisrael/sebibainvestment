<?php
include "../config/conn.php";
include('include/header.php');

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Fetch the specific property with its category
$query = "SELECT properties.*, categories.name AS category_name 
          FROM properties 
          LEFT JOIN categories ON properties.category_id = categories.id 
          WHERE properties.id = '$id'";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $property = mysqli_fetch_assoc($result);
} else {
    $_SESSION['status'] = "Property not found!";
    $_SESSION['status_type'] = "warning";
    header("Location: properties-list.php");
    exit();
}

// Fetch all categories for the dropdown
$categoryQuery = "SELECT * FROM categories";
$categoryResult = mysqli_query($conn, $categoryQuery);
?>


<div class="container mt-4">
    <h2>Property Details</h2>
    <table class="table table-bordered">
        <?php foreach ($property as $key => $value): ?>
            <tr>
                <th><?php echo ucfirst(str_replace('_', ' ', $key)); ?></th>
                <td><?php echo htmlspecialchars($value); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <a href="view-property.php" class="btn btn-secondary">Back to List</a>
</div>

<?php include('include/footer.php'); ?>
