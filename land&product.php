<?php
include('include/header.php');
include "config/conn.php";

// Set the number of images per page
$images_per_page = 6;

// Get the current page number from the query string or default to 1
$current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$current_page = max(1, $current_page); // Ensure the page number is at least 1

// Calculate the offset for the SQL query
$offset = ($current_page - 1) * $images_per_page;

// Fetch the total number of images
$total_images_result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM images");
$total_images_row = mysqli_fetch_assoc($total_images_result);
$total_images = $total_images_row['total'];

// Fetch images for the current page
$images = mysqli_query($conn, "SELECT * FROM images ORDER BY id DESC LIMIT $offset, $images_per_page");

// Calculate total pages
$total_pages = ceil($total_images / $images_per_page);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Image Gallery</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        .row {
            display: grid!important;
            grid-template-columns:repeat(2, 1fr)!important ;
            gap: 2rem;
            margin-top: 20px;
            margin-bottom: 50px;

        }
        .image-container img {
            width: 100%;
            height: 100%;
            
        }
        /* About Us Section */
.about-section {
    background-color: #3b82f6; /* Background color */
    color: #fff; /* Text color for contrast */
    text-align: center; /* Center-align the text */
    padding: 150px 20px; /* Padding for spacing */
    
     /* Subtle shadow effect */
}

.about-section h1 {
    font-size: 40px; /* Large font size for heading */
    margin: 0; /* Remove default margin */
    font-weight: bold; /* Make the text bold */
    text-transform: uppercase; /* Uppercase text for emphasis */
    letter-spacing: 2px; /* Add spacing between letters */
}

/* Responsive Design */
@media (max-width: 768px) {
    .about-section h1 {
        font-size: 28px; /* Smaller font size for mobile */
    }
       .row {
            display: grid!important;
            grid-template-columns:repeat(1, 1fr)!important ;
            gap: 1rem;
            margin-top: 20px;
            margin-bottom: 50px;

        }
    .about-section {
        padding: 50px 15px; /* Adjust padding for smaller screens */
    }
}
    </style>
</head>
<body>
	<div class="about-section">
    <h1>Land  & Security Products For Sale</h1>
</div>
<div class="container mt-5">
   
    <div class="row">
        <?php while ($row = mysqli_fetch_assoc($images)): ?>
            <div class="">
                <div class="card">
                    <div class="image-container">
                        <img src="uploads/<?= $row['image_name']; ?>" alt="Image">
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <!-- Pagination -->
    <nav aria-label="Page navigation">
        <ul class="pagination justify-content-center">
            <?php if ($current_page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $current_page - 1; ?>" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?= $i === $current_page ? 'active' : ''; ?>">
                    <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
                </li>
            <?php endfor; ?>

            <?php if ($current_page < $total_pages): ?>
                <li class="page-item">
                    <a class="page-link" href="?page=<?= $current_page + 1; ?>" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </nav>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include('include/footer.php'); ?>
