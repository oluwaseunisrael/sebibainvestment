<?php
include('include/header.php');
include "config/conn.php";

// Retrieve category name from the database based on category_id in the URL
$category_id = isset($_GET['category_id']) ? $_GET['category_id'] : null;

// Check if category_id is valid
if ($category_id) {
    $categoryQuery = "SELECT name FROM categories WHERE id = '" . mysqli_real_escape_string($conn, $category_id) . "'";
    $categoryResult = mysqli_query($conn, $categoryQuery);

    if (mysqli_num_rows($categoryResult) > 0) {
        $categoryData = mysqli_fetch_assoc($categoryResult);
        $category_name = $categoryData['name'];
    } else {
        $category_name = 'Unknown Category';
    }

    $categoryCondition = "WHERE p.category_id = '" . mysqli_real_escape_string($conn, $category_id) . "'";
} else {
    $category_name = 'All Properties';
    $categoryCondition = '';
}

// Fetch property categories
$statusQuery = "SELECT DISTINCT status FROM properties";
$statusResult = mysqli_query($conn, $statusQuery);
$statuses = mysqli_fetch_all($statusResult, MYSQLI_ASSOC);

$typeQuery = "SELECT DISTINCT property_type FROM properties";
$typeResult = mysqli_query($conn, $typeQuery);
$types = mysqli_fetch_all($typeResult, MYSQLI_ASSOC);

$locationQuery = "SELECT DISTINCT city FROM properties";
$locationResult = mysqli_query($conn, $locationQuery);
$locations = mysqli_fetch_all($locationResult, MYSQLI_ASSOC);

$bedQuery = "SELECT DISTINCT bedrooms FROM properties";
$bedResult = mysqli_query($conn, $bedQuery);
$bedrooms = mysqli_fetch_all($bedResult, MYSQLI_ASSOC);

$areaQuery = "SELECT DISTINCT lot_size FROM properties";
$areaResult = mysqli_query($conn, $areaQuery);
$areas = mysqli_fetch_all($areaResult, MYSQLI_ASSOC);

// Handle filters and pagination
$conditions = [];
if (!empty($_GET['status'])) { $conditions[] = "status = '" . mysqli_real_escape_string($conn, $_GET['status']) . "'"; }
if (!empty($_GET['property_type'])) { $conditions[] = "property_type = '" . mysqli_real_escape_string($conn, $_GET['property_type']) . "'"; }
if (!empty($_GET['city'])) { $conditions[] = "city = '" . mysqli_real_escape_string($conn, $_GET['city']) . "'"; }
if (!empty($_GET['bedrooms'])) { $conditions[] = "bedrooms = '" . mysqli_real_escape_string($conn, $_GET['bedrooms']) . "'"; }
if (!empty($_GET['lot_size'])) { $conditions[] = "lot_size = '" . mysqli_real_escape_string($conn, $_GET['lot_size']) . "'"; }

$filterQuery = "SELECT * FROM properties p $categoryCondition";
if (count($conditions) > 0) { 
    $filterQuery .= (empty($categoryCondition) ? " WHERE " : " AND ") . implode(' AND ', $conditions); 
}

$totalQuery = "SELECT COUNT(*) AS total FROM properties p $categoryCondition";
if (count($conditions) > 0) { 
    $totalQuery .= (empty($categoryCondition) ? " WHERE " : " AND ") . implode(' AND ', $conditions); 
}

$totalResult = mysqli_query($conn, $totalQuery);
$totalRow = mysqli_fetch_assoc($totalResult);
$total_records = $totalRow['total'];

// Pagination settings
$results_per_page = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, $page); // Ensure page is at least 1
$start_from = ($page - 1) * $results_per_page;
$filterQuery .= " LIMIT $start_from, $results_per_page";

// Fetch paginated properties
$result = mysqli_query($conn, $filterQuery);
$total_pages = ceil($total_records / $results_per_page);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($category_name); ?> - Property Categories</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
   <link rel="stylesheet" type="text/css" href="css/category.css">
</head>
<body>

<div class="header-service-each">
    <h1>Properties in Category: <?php echo htmlspecialchars($category_name); ?></h1>
</div>



<!-- Search Filters -->
<div class="search-property">
    <form method="GET" action="">
        <input type="hidden" name="category_id" value="<?php echo $category_id; ?>">
        <div class="search-property-divider">
            <select name="status">
                <option value="">Property Status</option>
                <?php foreach ($statuses as $status): ?>
                    <option value="<?php echo $status['status']; ?>" <?php if(isset($_GET['status']) && $_GET['status'] == $status['status']) echo 'selected'; ?>>
                        <?php echo $status['status']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="property_type">
                <option value="">Property Type</option>
                <?php foreach ($types as $type): ?>
                    <option value="<?php echo $type['property_type']; ?>" <?php if(isset($_GET['property_type']) && $_GET['property_type'] == $type['property_type']) echo 'selected'; ?>>
                        <?php echo $type['property_type']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="city">
                <option value="">Location</option>
                <?php foreach ($locations as $location): ?>
                    <option value="<?php echo $location['city']; ?>" <?php if(isset($_GET['city']) && $_GET['city'] == $location['city']) echo 'selected'; ?>>
                        <?php echo $location['city']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="bedrooms">
                <option value="">Bedroom</option>
                <?php foreach ($bedrooms as $bedroom): ?>
                    <option value="<?php echo $bedroom['bedrooms']; ?>" <?php if(isset($_GET['bedrooms']) && $_GET['bedrooms'] == $bedroom['bedrooms']) echo 'selected'; ?>>
                        <?php echo $bedroom['bedrooms']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="lot_size">
                <option value="">Area</option>
                <?php foreach ($areas as $area): ?>
                    <option value="<?php echo $area['lot_size']; ?>" <?php if(isset($_GET['lot_size']) && $_GET['lot_size'] == $area['lot_size']) echo 'selected'; ?>>
                        <?php echo $area['lot_size']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="button-1">Search</button>
        </div>
    </form>
</div>

<!-- Property Listings -->
<?php
if (mysqli_num_rows($result) > 0) {
    echo '<div class="property-list-divider">';
    while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <div class="property-list-box">
            <div class="img">
                <img src="uploads/<?php echo $row['image1']; ?>" alt="Property Image">
                <span><?php echo $row['status']; ?></span>
            </div>
            <div class="box-1">
                <span><a href="single-property.php?id=<?php echo $row['id']; ?>" style="color: black; text-decoration: none;"><?php echo $row['title']; ?></a></span>
                <span>$<?php echo number_format($row['price']); ?></span>
            </div>
            <h4><?php echo $row['property_type']; ?></h4>
            <p><?php echo $row['sub_description']; ?></p>
            <div class="arae">
                <span><i class="fa fa-arrows-alt"></i> <?php echo $row['lot_size']; ?> sqft</span>
                <div class="bed">
                    <span><i class="fa fa-bed"></i> <?php echo $row['bedrooms']; ?> Beds</span>
                    <span><i class="fa fa-car"></i> <?php echo $row['garages']; ?> Car</span>
                </div>
            </div>
        </div>
        <?php
    }
    echo '</div>';
} else {
    echo "No properties found in this category.";
}

// Pagination
echo '<div class="pagination">';
$base_url = '?' . http_build_query(array_merge($_GET, ['page' => null]));

 if ($page > 1) {
            echo '<a href="' . $base_url . '&page=' . ($page - 1) . '" class="prev">Previous</a>';
        }

for ($i = 1; $i <= $total_pages; $i++) {
    if ($i == $page) {
        echo '<a href="#" class="active">' . $i . '</a>';
    } else {
        echo '<a href="' . $base_url . '&page=' . $i . '">' . $i . '</a>';
    }
}
 // Next page link
        if ($page < $total_pages) {
            echo '<a href="' . $base_url . '&page=' . ($page + 1) . '" class="next">Next</a>';
        }
echo '</div>';

mysqli_close($conn);
?>

<?php include('include/footer.php'); ?>
</body>
</html>
