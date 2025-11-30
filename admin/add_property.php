<?php
include "../config/conn.php";
include('include/header.php');

// Fetch categories from the database
$query = "SELECT * FROM categories";
$result = mysqli_query($conn, $query);
$categories = [];
while ($row = mysqli_fetch_assoc($result)) {
    $categories[] = $row;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $subtitle = $_POST['subtitle'];
    $description = $_POST['description'];
    $sub_description = $_POST['sub_description'];
    $address = $_POST['address'];
    $price = $_POST['price'];
    $status = $_POST['status'];
    
    // Check if 'features' is set and is an array
    $features = isset($_POST['features']) && is_array($_POST['features']) ? implode(',', $_POST['features']) : '';
    
    $property_id = $_POST['property_id'];
    $lot_size = $_POST['lot_size'];
    $sold = $_POST['sold'];
    $land_area = $_POST['land_area'];
    $property_type = $_POST['property_type'];
    $bathrooms = $_POST['bathrooms'];
    $bedrooms = $_POST['bedrooms'];
    $year_built = $_POST['year_built'];
    $available_from = $_POST['available_from'];
    $garages = $_POST['garages'];
    $city = $_POST['city'];
    $parking = $_POST['parking'];
    $owner = $_POST['owner'];
    $zip_code = $_POST['zip_code'];
    $category_id = $_POST['category_id']; // Selected category

    // File Uploads for images
    $images = [];
    for ($i = 1; $i <= 5; $i++) {
        if (isset($_FILES["image$i"]) && !empty($_FILES["image$i"]['name'])) {
            $image_name = $_FILES["image$i"]['name'];
            move_uploaded_file($_FILES["image$i"]['tmp_name'], "../uploads/$image_name");
            $images[] = $image_name;
        } else {
            $images[] = null; // Use null for missing images
        }
    }

    // File Upload for Video
    $video = !empty($_FILES['video']['name']) ? $_FILES['video']['name'] : null;
    if ($video) {
        move_uploaded_file($_FILES['video']['tmp_name'], "../uploads/$video");
    }

    // File Upload for Floor Image (new feature)
    $floor_image_name = null;
    if (isset($_FILES['floor_plan_image']) && !empty($_FILES['floor_plan_image']['name'])) {
        $floor_image_name = $_FILES['floor_plan_image']['name'];
        move_uploaded_file($_FILES['floor_plan_image']['tmp_name'], "../uploads/$floor_image_name");
    }

    // Insert property data into database using prepared statements
    $sql = "INSERT INTO properties (
        title, subtitle, description, sub_description, address, price, status, features, 
        property_id, lot_size, sold, land_area, property_type, bathrooms, bedrooms, 
        year_built, available_from, garages, city, parking, owner, zip_code, category_id, 
        video, floor_plan_image, image1, image2, image3, image4, image5
    ) VALUES (
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
    )";

    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        // Bind parameters
        mysqli_stmt_bind_param(
            $stmt,
            'ssssssssssssssssssssssssssssss',
            $title, $subtitle, $description, $sub_description, $address, $price, $status, $features,
            $property_id, $lot_size, $sold, $land_area, $property_type, $bathrooms, $bedrooms,
            $year_built, $available_from, $garages, $city, $parking, $owner, $zip_code, $category_id,
            $video, $floor_image_name, $images[0], $images[1], $images[2], $images[3], $images[4]
        );

        // Execute the statement
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['status'] = "Property added successfully!";
            $_SESSION['status_type'] = "success";
            header("Location: add_property.php");
            exit();
        } else {
            $_SESSION['status'] = "Error: " . mysqli_error($conn);
            $_SESSION['status_type'] = "danger";
            header("Location: add_property.php");
            exit();
        }
    } else {
        $_SESSION['status'] = "Error: " . mysqli_error($conn);
        $_SESSION['status_type'] = "danger";
        header("Location: add_property.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Property</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Add Property</h1>

        <?php
        // Display status messages
        if (isset($_SESSION['status'])) {
            echo "<div class='alert alert-{$_SESSION['status_type']}'>{$_SESSION['status']}</div>";
            unset($_SESSION['status']);
            unset($_SESSION['status_type']);
        }
        ?>

        <!-- Property Form -->
        <form action="add_property.php" method="POST" enctype="multipart/form-data">
            
            <!-- Property ID -->
            <div class="mb-3">
                <label for="property_id" class="form-label">Property ID</label>
                <input type="text" class="form-control" id="property_id" name="property_id" >
            </div>

            <!-- Title -->
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" >
            </div>

            <!-- Subtitle -->
            <div class="mb-3">
                <label for="subtitle" class="form-label">Subtitle</label>
                <input type="text" class="form-control" id="subtitle" name="subtitle" >
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" ></textarea>
            </div>

            <!-- Sub Description -->
            <div class="mb-3">
                <label for="sub_description" class="form-label">Sub Description</label>
                <textarea class="form-control" id="sub_description" name="sub_description"></textarea>
            </div>

            <!-- Address -->
            <div class="mb-3">
                <label for="address" class="form-label">Property Address</label>
                <textarea class="form-control" id="address" name="address"></textarea>
            </div>

            <!-- Price -->
            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="text" class="form-control" id="price" name="price" >
            </div>

            <!-- Status -->
            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" >
                    <option value="For Sale">For Sale</option>
                    <option value="For Rent">For Rent</option>
                    <option value="Not Available">Not Available</option>
                </select>
            </div>

            <!-- Features -->
            <div class="mb-3">
                <label class="form-label">Features</label><br>
                <input type="checkbox" name="features[]" value="Air Conditioning"> Air Conditioning<br>
                <input type="checkbox" name="features[]" value="Balcony"> Balcony<br>
                <input type="checkbox" name="features[]" value="Pool"> Pool<br>
                <input type="checkbox" name="features[]" value="Room Service"> Room Service<br>
                <input type="checkbox" name="features[]" value="Gym"> Gym<br>
                <input type="checkbox" name="features[]" value="Wifi"> Wifi<br>
                <input type="checkbox" name="features[]" value="Parking"> Parking<br>
                <input type="checkbox" name="features[]" value="Double Bed"> Double Bed<br>
                <input type="checkbox" name="features[]" value="Home Theater"> Home Theater<br>
                <input type="checkbox" name="features[]" value="Electric"> Electric<br>
                <input type="checkbox" name="features[]" value="Telephone"> Telephone<br>
                <input type="checkbox" name="features[]" value="Jacuzzi"> Jacuzzi<br>
                <input type="checkbox" name="features[]" value="Alarm"> Alarm<br>
                <input type="checkbox" name="features[]" value="Garage"> Garage<br>
                <input type="checkbox" name="features[]" value="Security"> Security<br>
            </div>

            <!-- Category Dropdown -->
            <div class="mb-3">
                <label for="category_id" class="form-label">Category</label>
                <select class="form-select" id="category_id" name="category_id" >
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id']; ?>"><?= $category['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Lot Size -->
            <div class="mb-3">
                <label for="lot_size" class="form-label">Lot Size (ft²)</label>
                <input type="number" class="form-control" id="lot_size" name="lot_size" >
            </div>

            <!-- Sold Status -->
            <div class="mb-3">
                <label for="sold" class="form-label">Property Sold</label>
                <select class="form-select" id="sold" name="sold" >
                    <option value="">Select Property Sold Status</option>
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div>

            <!-- Land Area -->
            <div class="mb-3">
                <label for="land_area" class="form-label">Land Area (ft²)</label>
                <input type="number" class="form-control" id="land_area" name="land_area" >
            </div>

            <!-- Property Type -->
            <div class="mb-3">
                <label for="property_type" class="form-label">Property Type</label>
                <input type="text" class="form-control" id="property_type" name="property_type" >
            </div>

            <!-- Bathrooms -->
            <div class="mb-3">
                <label for="bathrooms" class="form-label">Bathrooms</label>
                <input type="number" class="form-control" id="bathrooms" name="bathrooms" >
            </div>

            <!-- Bedrooms -->
            <div class="mb-3">
                <label for="bedrooms" class="form-label">Bedrooms</label>
                <input type="number" class="form-control" id="bedrooms" name="bedrooms" >
            </div>

            <!-- Year Built -->
            <div class="mb-3">
                <label for="year_built" class="form-label">Year Built</label>
                <input type="number" class="form-control" id="year_built" name="year_built" >
            </div>

            <!-- Available From -->
            <div class="mb-3">
                <label for="available_from" class="form-label">Available From</label>
                <input type="date" class="form-control" id="available_from" name="available_from" >
            </div>

            <!-- Garages -->
            <div class="mb-3">
                <label for="garages" class="form-label">Garages</label>
                <input type="number" class="form-control" id="garages" name="garages" >
            </div>

            <!-- City -->
            <div class="mb-3">
                <label for="city" class="form-label">City</label>
                <input type="text" class="form-control" id="city" name="city" >
            </div>

            <!-- Parking -->
            <div class="mb-3">
                <label for="parking" class="form-label">Parking</label>
                <select class="form-select" id="parking" name="parking" >
                    <option value="">Select Parking Availability</option>
                    <option value="Yes">Yes</option>
                    <option value="No">No</option>
                </select>
            </div>

            <!-- Owner -->
            <div class="mb-3">
                <label for="owner" class="form-label">Owner</label>
                <input type="text" class="form-control" id="owner" name="owner" >
            </div>

            <!-- Zip Code -->
            <div class="mb-3">
                <label for="zip_code" class="form-label">Zip Code</label>
                <input type="text" class="form-control" id="zip_code" name="zip_code" >
            </div>

            <!-- Floor Plan Image -->
            <div class="mb-3">
                <label for="floor_plan_image" class="form-label">Floor Plan Image</label>
                <input type="file" class="form-control" id="floor_plan_image" name="floor_plan_image" >
            </div>

            <!-- Property Images -->
            <div class="mb-3">
                <label for="image1" class="form-label">Image 1</label>
                <input type="file" class="form-control" id="image1" name="image1">
            </div>
            <div class="mb-3">
                <label for="image2" class="form-label">Image 2</label>
                <input type="file" class="form-control" id="image2" name="image2">
            </div>
            <div class="mb-3">
                <label for="image3" class="form-label">Image 3</label>
                <input type="file" class="form-control" id="image3" name="image3">
            </div>
            <div class="mb-3">
                <label for="image4" class="form-label">Image 4</label>
                <input type="file" class="form-control" id="image4" name="image4">
            </div>
            <div class="mb-3">
                <label for="image5" class="form-label">Image 5</label>
                <input type="file" class="form-control" id="image5" name="image5">
            </div>

            <!-- Video -->
            <div class="mb-3">
                <label for="video" class="form-label">Video</label>
                <input type="file" class="form-control" id="video" name="video">
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary">Add Property</button>
        </form>
    </div>

    <!-- Bootstrap JS and Popper.js -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>
</body>
</html>
