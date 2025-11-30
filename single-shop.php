<?php
// Include database connection
include "config/conn.php"; 

// Fetch the product details based on the ID passed in the URL
if (isset($_GET['id'])) {
    $product_id = $_GET['id'];
    $query = "SELECT id, name, description, price, quantity, sale_price, variant, sold, images FROM products WHERE id = $product_id";
    $result = mysqli_query($conn, $query);

    // Check for errors in query execution
    if (!$result) {
        die('Query failed: ' . mysqli_error($conn));
    }

    // Fetch the product
    $product = mysqli_fetch_assoc($result);
} else {
    // Redirect to home page if ID is not provided
    header('Location: shop.php');
    exit;
}

include('include/header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> - Modern Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .container {
            margin: 0 6%;
        }

        .product-detail {
            display: flex;
            padding: 50px 0;
        }

        .product-image {
            width: 50%;
            padding-right: 30px;
        }

        .product-description {
            width: 50%;
        }

        .product-description h2 {
            margin: 0 0 10px;
            font-size: 2em;
        }

        .product-description .price {
            font-size: 1.5em;
            color: #333;
        }

        .product-description .sale-price {
            color: #3b82f6;
            font-weight: bold;
        }

        .product-description .original-price {
            text-decoration: line-through;
            color: #333;
            margin-left: 10px;
        }

        .product-description p {
            font-size: 1.1em;
            margin: 15px 0;
        }

        .product-description .quantity {
            font-weight: bold;
        }

        .buy-button {
            background-color: #3b82f6;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.2em;
        }

        .buy-button:hover {
            background-color: #3b82f6;
        }

        .quantity-form {
            margin-top: 15px;
        }

        .quantity-form label {
            font-weight: bold;
        }

        .quantity-form select {
            padding: 5px;
            font-size: 1em;
            margin-top: 10px;
        }
        @media (max-width: 768px) {
            .buy-button {
           
            font-size: 1rem;
        }
 .product-description h2 {
            margin: 0 0 10px;
            font-size: 1rem;
        }

        .product-description .price {
            font-size: 1rem;
            color: #333;
        }

            
        }
    </style>
</head>
<body>

<div class="container">
    <section class="product-detail">
        <div class="product-image">
            <img src="uploads/<?php echo $product['images']; ?>" alt="<?php echo $product['name']; ?>" style="width: 100%;">
        </div>
        <div class="product-description">
            <h2><?php echo $product['name']; ?></h2>
            <p class="price">
                <?php if ($product['sale_price'] < $product['price']): ?>
                    <span class="sale-price">₦<?php echo number_format($product['price'], 2); ?></span>
                    <span class="original-price">₦<?php echo number_format($product['sale_price'], 2); ?></span>
                <?php else: ?>
                    <span class="sale-price">₦<?php echo number_format($product['price'], 2); ?></span>
                <?php endif; ?>
            </p>
            <p class="quantity">In Stock: <?php echo $product['quantity']; ?> left</p>
            <p><?php echo nl2br($product['description']); ?></p>

            <!-- Quantity form -->
            <div class="quantity-form">
                <form action="checkout.php" method="POST" class="buy-now-form">
                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                    <label for="quantity">Quantity:</label>
                    <select name="quantity" id="quantity">
                        <?php for ($i = 1; $i <= $product['quantity']; $i++) { ?>
                            <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                        <?php } ?>
                    </select>
                    <button type="submit" class="buy-button">Buy Now</button>
                </form>
            </div>
        </div>
    </section>
</div>

<?php
// Close the database connection
mysqli_free_result($result);
mysqli_close($conn);
include('include/footer.php');
?>

</body>
</html>
