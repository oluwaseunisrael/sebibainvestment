<?php
// Include database connection
include "config/conn.php"; 

// Fetch products from the database
$query = "SELECT id, name, description, price, quantity, sale_price, variant, sold, images FROM products WHERE quantity > 0";
$result = mysqli_query($conn, $query);

// Check for errors in query execution
if (!$result) {
    die('Query failed: ' . mysqli_error($conn));
}

include('include/header.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* General Styles */
     

        .container {
            margin: 0 6%;
        }

        /* Product Grid Styles */
        .products {
            padding: 50px 0;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .product-card {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            transition: transform 0.3s ease;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-10px);
        }

        .product-card img {
            width: 100%;
            height: auto;
        }

        .product-card h3 {
            margin: 15px 0 10px;
            font-size: 1.1em;
        }
        .product-card h3 a{
            color: #3b82f6;
        }

        .product-card .price {
            font-size: 1.2em;
            color: #3b82f6;
        }

        .product-card .sale-price {
            color: #3b82f6;
            font-weight: bold;
        }

        .product-card .original-price {
            text-decoration: line-through;
            color: #555;
            margin-left: 10px;
        }

        .product-card .sale-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #3b82f6;
            color: #fff;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.9em;
        }

        @media (max-width: 798px) {
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }
              .product-card h3 {
            margin: 15px 0 10px;
            font-size: 1rem;
        }
        .product-card .price {
            font-size: 1rem;
            color: #3b82f6;
        }
       
        }
        .containers{
            background: url(img/1221.jpg);
            background-size: cover;
            background-repeat: no-repeat;
            height: 200px;
            max-width:100%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 0%;
            background-position: bottom ;
        }
        .containers h1{
            color :white;
        }
        .search-form {
        text-align: center;
        margin-bottom: 20px;
    }
    .search-form input {
        padding: 10px;
        width: 60%;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    .search-form button {
        padding: 10px 15px;
        background-color: #3b82f6;
        color: #fff;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    .pagination {
        text-align: center;
        margin-top: 20px;
    }
    .pagination a {
        padding: 10px 15px;
        text-decoration: none;
        background-color: #3b82f6;
        color: white;
        border-radius: 5px;
        margin: 5px;
    }
    .pagination a:hover {
        background-color: #2563eb;
    }
    </style>
</head>
<body>
    <header>
        <div class="containers">
            <h1>online-stores</h1>
        </div>
    </header>

  <?php



// Pagination settings
$limit = 10; // Number of products per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Search functionality
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$whereClause = $search ? "WHERE name LIKE '%$search%'" : '';

// Fetch products with pagination
$query = "SELECT * FROM products $whereClause LIMIT $start, $limit";
$result = mysqli_query($conn, $query);

// Get total number of products for pagination
$totalQuery = "SELECT COUNT(id) AS total FROM products $whereClause";
$totalResult = mysqli_query($conn, $totalQuery);
$totalRow = mysqli_fetch_assoc($totalResult);
$total = $totalRow['total'];
$pages = ceil($total / $limit);
?>

<section class="products">
    <div class="container">
        <!-- Search Form -->
        <form method="GET" action="" class="search-form">
            <input type="text" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit">Search</button>
        </form>

        <div class="product-grid">
            <?php while ($product = mysqli_fetch_assoc($result)): ?>
                <div class="product-card">
                    <?php if ($product['sold'] > 0): ?>
                        <div class="sale-badge">Sale!</div>
                    <?php endif; ?>
                    <img src="uploads/<?php echo $product['images']; ?>" alt="<?php echo $product['name']; ?>">
                    <h3>
                        <a href="single-shop?id=<?php echo $product['id']; ?>">
                            <?php echo $product['name']; ?>
                        </a>
                    </h3>
                    <p class="price">
                        <?php if ($product['sale_price'] < $product['price']): ?>
                            <span class="sale-price">₦<?php echo number_format($product['price'], 2); ?></span>
                            <span class="original-price">₦<?php echo number_format($product['sale_price'], 2); ?></span>
                        <?php else: ?>
                            <span class="sale-price">₦<?php echo number_format($product['price'], 2); ?></span>
                        <?php endif; ?>
                    </p>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Pagination -->
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>" class="prev">&laquo; Previous</a>
            <?php endif; ?>
            <?php if ($page < $pages): ?>
                <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>" class="next">Next &raquo;</a>
            <?php endif; ?>
        </div>
    </div>
</section>
    <?php
    // Close the database connection
    mysqli_free_result($result);
    mysqli_close($conn);
    include('include/footer.php');
    ?>
</body>
</html>
