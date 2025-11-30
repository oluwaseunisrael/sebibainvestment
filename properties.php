<?php
include('include/header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Property Listing</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
	<link rel="stylesheet" type="text/css" href="css/property.css">
	<style>
	    .intro{ 
	        background-color:#F5EFE7;
	        padding:50px 6%;
	        font-size:24px;
	    }
	    #avail{
	        font-size:25px;
	         padding:0px 6%
	       
	    }
	</style>
</head>
<body>
	<div class="header-service-each">
		<h1>Property List</h1>
	</div>
<?php
include "config/conn.php";

// Define the number of results per page
$results_per_page = 10;

// Fetch unique property statuses
$statusQuery = "SELECT DISTINCT status FROM properties";
$statusResult = mysqli_query($conn, $statusQuery);
$statuses = mysqli_fetch_all($statusResult, MYSQLI_ASSOC);

// Fetch unique property types
$typeQuery = "SELECT DISTINCT property_type FROM properties";
$typeResult = mysqli_query($conn, $typeQuery);
$types = mysqli_fetch_all($typeResult, MYSQLI_ASSOC);

// Fetch unique locations (cities)
$locationQuery = "SELECT DISTINCT city FROM properties";
$locationResult = mysqli_query($conn, $locationQuery);
$locations = mysqli_fetch_all($locationResult, MYSQLI_ASSOC);

// Fetch unique bedrooms
$bedQuery = "SELECT DISTINCT bedrooms FROM properties";
$bedResult = mysqli_query($conn, $bedQuery);
$bedrooms = mysqli_fetch_all($bedResult, MYSQLI_ASSOC);

// Fetch unique areas (lot sizes)
$areaQuery = "SELECT DISTINCT lot_size FROM properties";
$areaResult = mysqli_query($conn, $areaQuery);
$areas = mysqli_fetch_all($areaResult, MYSQLI_ASSOC);

// Handle search filters
$conditions = [];
if (!empty($_GET['status'])) {
    $status = mysqli_real_escape_string($conn, $_GET['status']);
    $conditions[] = "status = '$status'";
}
if (!empty($_GET['property_type'])) {
    $type = mysqli_real_escape_string($conn, $_GET['property_type']);
    $conditions[] = "property_type = '$type'";
}
if (!empty($_GET['city'])) {
    $city = mysqli_real_escape_string($conn, $_GET['city']);
    $conditions[] = "city = '$city'";
}
if (!empty($_GET['bedrooms'])) {
    $bedrooms = mysqli_real_escape_string($conn, $_GET['bedrooms']);
    $conditions[] = "bedrooms = '$bedrooms'";
}
if (!empty($_GET['lot_size'])) {
    $lot_size = mysqli_real_escape_string($conn, $_GET['lot_size']);
    $conditions[] = "lot_size = '$lot_size'";
}

// Construct base query
$filterQuery = "SELECT * FROM properties";
if (count($conditions) > 0) {
    $filterQuery .= " WHERE " . implode(' AND ', $conditions);
}

// Get the total number of results
$totalResultsQuery = "SELECT COUNT(*) AS total FROM properties";
if (count($conditions) > 0) {
    $totalResultsQuery .= " WHERE " . implode(' AND ', $conditions);
}
$totalResultsResult = mysqli_query($conn, $totalResultsQuery);
$total_results_row = mysqli_fetch_assoc($totalResultsResult);
$total_results = $total_results_row['total'];

// Determine the total number of pages
$total_pages = ceil($total_results / $results_per_page);

// Determine the current page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$page = max(1, min($page, $total_pages)); // Ensure page is within the valid range

// Calculate the starting limit for the results on the current page
$start_limit = ($page - 1) * $results_per_page;

// Add the LIMIT clause to the query
$filterQuery .= " ORDER BY id DESC LIMIT $start_limit, $results_per_page";

// Execute the filtered and paginated query
$result = mysqli_query($conn, $filterQuery);
?>

<div class="intro">
<p><strong>Sebiba Investement</strong> is a renowned firm of estate surveyors and valuers with an office in Lekki phase 1, Lagos. As a giant in real estate business, we quite appreciate the huge amount invested in property development considering the
present economic situation and we are poised to maximize return on investments.</p>
<br>

<p>We have a list of properties that suits your personality and status.</p>

</div>
<!-- HTML Search Form -->
<div class="search-property">
    <form method="GET" action="">
        <div class="search-property-divider">
            <!-- Property Status Dropdown -->
            <select name="status">
                <option value="">Property Status</option>
                <?php foreach ($statuses as $status): ?>
                    <option value="<?php echo $status['status']; ?>" <?php if (isset($_GET['status']) && $_GET['status'] == $status['status']) echo 'selected'; ?>>
                        <?php echo $status['status']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- Property Type Dropdown -->
            <select name="property_type">
                <option value="">Property Type</option>
                <?php foreach ($types as $type): ?>
                    <option value="<?php echo $type['property_type']; ?>" <?php if (isset($_GET['property_type']) && $_GET['property_type'] == $type['property_type']) echo 'selected'; ?>>
                        <?php echo $type['property_type']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- Location (City) Dropdown -->
            <select name="city">
                <option value="">Location</option>
                <?php foreach ($locations as $location): ?>
                    <option value="<?php echo $location['city']; ?>" <?php if (isset($_GET['city']) && $_GET['city'] == $location['city']) echo 'selected'; ?>>
                        <?php echo $location['city']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- Bedrooms Dropdown -->
            <select name="bedrooms">
                <option value="">Bedroom</option>
                <?php foreach ($bedrooms as $bedroom): ?>
                    <option value="<?php echo $bedroom['bedrooms']; ?>" <?php if (isset($_GET['bedrooms']) && $_GET['bedrooms'] == $bedroom['bedrooms']) echo 'selected'; ?>>
                        <?php echo $bedroom['bedrooms']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- Area (Lot Size) Dropdown -->
            <select name="lot_size">
                <option value="">Area</option>
                <?php foreach ($areas as $area): ?>
                    <option value="<?php echo $area['lot_size']; ?>" <?php if (isset($_GET['lot_size']) && $_GET['lot_size'] == $area['lot_size']) echo 'selected'; ?>>
                        <?php echo $area['lot_size']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="button-1">Search</button>
        </div>
    </form>
</div>

<!-- Display Search Results -->

<h1 id="avail">Available Properties</h1>
<?php
if (mysqli_num_rows($result) > 0) {
    echo '<div class="property-list-divider">';
    while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <div class="property-list-box">
            <div class="img">
                  <a href="single-property.php?id=<?php echo $row['id']; ?>" style="color: black; text-decoration: none;">   <img src="uploads/<?php echo $row['image1']; ?>" alt="Property Image">
                </a>
                
            </div>
            <div class="box-1">
                <span><a href="single-property?id=<?php echo $row['id']; ?>" style="color: black; text-decoration: none;"><?php echo $row['title']; ?></a></span>
                <span><?php echo $row['price']; ?></span>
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
    echo '</div>'; // Close property list divider

    // Pagination
    echo '<div class="pagination">';
    if ($total_pages > 1) {
        // Base URL with filters
        $base_url = '?' . http_build_query(array_merge($_GET, ['page' => null]));

        // Previous page link
        if ($page > 1) {
            echo '<a href="' . $base_url . '&page=' . ($page - 1) . '" class="prev">Previous</a>';
        }

        // Page numbers
        for ($i = 1; $i <= $total_pages; $i++) {
            if ($i == $page) {
                echo '<span class="current">' . $i . '</span>';
            } else {
                echo '<a href="' . $base_url . '&page=' . $i . '">' . $i . '</a>';
            }
        }

        // Next page link
        if ($page < $total_pages) {
            echo '<a href="' . $base_url . '&page=' . ($page + 1) . '" class="next">Next</a>';
        }
    }
    echo '</div>';
} else {
    echo '<p>No properties found.</p>';
}

mysqli_close($conn);
?>

<?php include('include/footer.php'); ?>


</body>
</html>
