<?php
include "../config/conn.php";
include('include/header.php');

// Fetch property details based on property_id from URL
if (isset($_GET['id'])) {
    $property_id = $_GET['id'];
    $query = "SELECT * FROM properties WHERE id = '$property_id'";
    $result = mysqli_query($conn, $query);
    $property = mysqli_fetch_assoc($result);

    // Fetch categories from the database
    $category_query = "SELECT * FROM categories";
    $category_result = mysqli_query($conn, $category_query);
    $categories = [];
    while ($row = mysqli_fetch_assoc($category_result)) {
        $categories[] = $row;
    }

    if (!$property) {
        echo "Property not found!";
        exit;
    }
} else {
    echo "No property selected!";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $subtitle = mysqli_real_escape_string($conn, $_POST['subtitle']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $sub_description = mysqli_real_escape_string($conn, $_POST['sub_description']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $features = isset($_POST['features']) ? mysqli_real_escape_string($conn, implode(',', $_POST['features'])) : ''; // Handle if features are not selected
    $lot_size = mysqli_real_escape_string($conn, $_POST['lot_size']);
    $sold = mysqli_real_escape_string($conn, $_POST['sold']);
    $land_area = mysqli_real_escape_string($conn, $_POST['land_area']);
    $property_type = mysqli_real_escape_string($conn, $_POST['property_type']);
    $bathrooms = (int) $_POST['bathrooms'];
    $bedrooms = (int) $_POST['bedrooms'];
    $year_built = (int) $_POST['year_built'];
    $available_from = mysqli_real_escape_string($conn, $_POST['available_from']);
    $garages = (int) $_POST['garages'];
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $parking = mysqli_real_escape_string($conn, $_POST['parking']);
    $owner = mysqli_real_escape_string($conn, $_POST['owner']);
    $zip_code = mysqli_real_escape_string($conn, $_POST['zip_code']);
    $category_id = (int) $_POST['category_id'];

    // Update images and video if new files are uploaded
    $image_updates = [];
    for ($i = 1; $i <= 5; $i++) {
        if (isset($_FILES["image$i"]) && $_FILES["image$i"]['name'] != '') {
            $image_name = mysqli_real_escape_string($conn, $_FILES["image$i"]['name']);
            move_uploaded_file($_FILES["image$i"]['tmp_name'], "../uploads/$image_name");
            $image_updates[] = "image$i = '$image_name'";
        }
    }

    if (isset($_FILES['video']) && $_FILES['video']['name'] != '') {
        $video_name = mysqli_real_escape_string($conn, $_FILES['video']['name']);
        move_uploaded_file($_FILES['video']['tmp_name'], "../uploads/$video_name");
        $image_updates[] = "video = '$video_name'";
    }

    if (isset($_FILES['floor_plan_image']) && $_FILES['floor_plan_image']['name'] != '') {
        $floor_image_name = mysqli_real_escape_string($conn, $_FILES['floor_plan_image']['name']);
        move_uploaded_file($_FILES['floor_plan_image']['tmp_name'], "../uploads/$floor_image_name");
        $image_updates[] = "floor_plan_image = '$floor_image_name'";
    }

    // Build the update query
    $image_sql = !empty($image_updates) ? implode(", ", $image_updates) : '';
    $sql = "UPDATE properties SET 
            title = '$title',
            subtitle = '$subtitle',
            description = '$description',
            sub_description = '$sub_description',
            address = '$address',
            price = '$price',
            status = '$status',
            features = '$features',
            lot_size = '$lot_size',
            sold = '$sold',
            land_area = '$land_area',
            property_type = '$property_type',
            bathrooms = $bathrooms,
            bedrooms = $bedrooms,
            year_built = $year_built,
            available_from = '$available_from',
            garages = $garages,
            city = '$city',
            parking = '$parking',
            owner = '$owner',
            zip_code = '$zip_code',
            category_id = '$category_id' 
            " . ($image_sql ? ", $image_sql" : "") . " 
            WHERE id = '$property_id'";

    if (mysqli_query($conn, $sql)) {
        $_SESSION['status'] = "Property updated successfully!";
        $_SESSION['status_type'] = "success";
        header("Location: edit-property.php?id=$property_id");
        exit();
    } else {
        $_SESSION['status'] = "Error: " . mysqli_error($conn);
        $_SESSION['status_type'] = "danger";
    }
}
?>

    <?php
        // Display status messages
        if (isset($_SESSION['status'])) {
            echo "<div class='alert alert-{$_SESSION['status_type']}'>{$_SESSION['status']}</div>";
            unset($_SESSION['status']);
            unset($_SESSION['status_type']);
        }
    ?>
    <div class="container mt-5">
        <h1>Edit Property</h1>
        <form action="edit-property.php?id=<?= $property_id; ?>" method="POST" enctype="multipart/form-data">
            <!-- Title -->
            <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" value="<?= $property['title']; ?>">
            </div>

            <!-- Subtitle -->
            <div class="mb-3">
                <label for="subtitle" class="form-label">Subtitle</label>
                <input type="text" class="form-control" id="subtitle" name="subtitle" value="<?= $property['subtitle']; ?>">
            </div>

            <!-- Description -->
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="4"><?= $property['description']; ?></textarea>
            </div>

            <!-- Sub Description -->
            <div class="mb-3">
                <label for="sub_description" class="form-label">Sub Description</label>
                <textarea class="form-control" id="sub_description" name="sub_description" rows="3"><?= $property['sub_description']; ?></textarea>
            </div>

            <!-- Address -->
            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <input type="text" class="form-control" id="address" name="address" value="<?= $property['address']; ?>">
            </div>

            <!-- Price -->
            <div class="mb-3">
                <label for="price" class="form-label">Price</label>
                <input type="text" class="form-control" id="price" name="price" value="<?= $property['price']; ?>">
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
                <?php
                $features = ['Air Conditioning', 'Balcony', 'Pool', 'Room Service', 'Gym', 'Wifi', 'Parking', 'Double Bed', 'Home Theater', 'Electric', 'Telephone', 'Jacuzzi', 'Alarm', 'Garage', 'Security'];
                $property_features = explode(',', $property['features']); // Convert to array
                foreach ($features as $feature) {
                    $checked = in_array($feature, $property_features) ? 'checked' : '';
                    echo "<input type='checkbox' name='features[]' value='$feature' $checked> $feature<br>";
                }
                ?>
            </div>

            <!-- Sold Status -->
            <div class="mb-3">
                <label for="sold" class="form-label">Property Sold</label>
                <select class="form-select" id="sold" name="sold">
                    <option value="Yes" <?= $property['sold'] == 'Yes' ? 'selected' : ''; ?>>Yes</option>
                    <option value="No" <?= $property['sold'] == 'No' ? 'selected' : ''; ?>>No</option>
                </select>
            </div>

            <!-- Available From -->
            <div class="mb-3">
                <label for="available_from" class="form-label">Available From</label>
                <input type="date" class="form-control" id="available_from" name="available_from" value="<?= $property['available_from']; ?>">
            </div>

            <!-- Garages -->
            <div class="mb-3">
                <label for="garages" class="form-label">Garages</label>
                <input type="number" class="form-control" id="garages" name="garages" value="<?= $property['garages']; ?>">
            </div>

            <!-- Parking -->
            <div class="mb-3">
                <label for="parking" class="form-label">Parking</label>
                <select class="form-select" id="parking" name="parking">
                    <option value="Yes" <?= $property['parking'] == 'Yes' ? 'selected' : ''; ?>>Yes</option>
                    <option value="No" <?= $property['parking'] == 'No' ? 'selected' : ''; ?>>No</option>
                </select>
            </div>

            <!-- Owner -->
            <div class="mb-3">
                <label for="owner" class="form-label">Owner</label>
                <input type="text" class="form-control" id="owner" name="owner" value="<?= $property['owner']; ?>">
            </div>

            <!-- Lot Size -->
            <div class="mb-3">
                <label for="lot_size" class="form-label">Lot Size</label>
                <input type="text" class="form-control" id="lot_size" name="lot_size" value="<?= $property['lot_size']; ?>">
            </div>

            <!-- Land Area -->
            <div class="mb-3">
                <label for="land_area" class="form-label">Land Area</label>
                <input type="text" class="form-control" id="land_area" name="land_area" value="<?= $property['land_area']; ?>">
            </div>

            <!-- Property Type -->
            <div class="mb-3">
                <label for="property_type" class="form-label">Property Type</label>
                <input type="text" class="form-control" id="property_type" name="property_type" value="<?= $property['property_type']; ?>">
            </div>

            <!-- Bathrooms -->
            <div class="mb-3">
                <label for="bathrooms" class="form-label">Bathrooms</label>
                <input type="number" class="form-control" id="bathrooms" name="bathrooms" value="<?= $property['bathrooms']; ?>">
            </div>

            <!-- Bedrooms -->
            <div class="mb-3">
                <label for="bedrooms" class="form-label">Bedrooms</label>
                <input type="number" class="form-control" id="bedrooms" name="bedrooms" value="<?= $property['bedrooms']; ?>">
            </div>

            <!-- Year Built -->
            <div class="mb-3">
                <label for="year_built" class="form-label">Year Built</label>
                <input type="text" class="form-control" id="year_built" name="year_built" value="<?= $property['year_built']; ?>">
            </div>

            <!-- City -->
            <div class="mb-3">
                <label for="city" class="form-label">City</label>
                <input type="text" class="form-control" id="city" name="city" value="<?= $property['city']; ?>">
            </div>

            <!-- Zip Code -->
            <div class="mb-3">
                <label for="zip_code" class="form-label">Zip Code</label>
                <input type="text" class="form-control" id="zip_code" name="zip_code" value="<?= $property['zip_code']; ?>">
            </div>

            <!-- Category -->
            <div class="mb-3">
                <label for="category_id" class="form-label">Category</label>
                <select class="form-control" id="category_id" name="category_id">
                    <?php foreach ($categories as $category) { ?>
                        <option value="<?= $category['id']; ?>" <?= $category['id'] == $property['category_id'] ? 'selected' : ''; ?>>
                            <?= $category['name']; ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <!-- Floor Plan Image -->
            <div class="mb-3">
                <label for="floor_plan_image" class="form-label">Floor Plan Image</label>
                <input type="file" class="form-control" id="floor_plan_image" name="floor_plan_image">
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

            <!-- Video Upload -->
            <div class="mb-3">
                <label for="video" class="form-label">Video</label>
                <input type="file" class="form-control" id="video" name="video">
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary">Update Property</button>
        </form>
    </div>
</body>
</html>