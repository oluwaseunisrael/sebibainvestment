<?php
// Include database connection
include "config/conn.php";

// Fetch product details (using $_POST or $_GET)
if (isset($_POST['product_id']) && isset($_POST['quantity'])) {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    // Query to get the product details from the database
    $query = "SELECT id, name, description, price, quantity, sale_price, variant, sold, images FROM products WHERE id = $product_id";
    $result = mysqli_query($conn, $query);

    // Check if product data is fetched successfully
    if ($result && mysqli_num_rows($result) > 0) {
        $product = mysqli_fetch_assoc($result);
    } else {
        // Handle case where the product is not found
        die('Product not found');
    }
} else {
    // Handle error if product data is missing
    die('Product ID or quantity is missing');
}
include('include/header.php');

// Free the result and close the database connection
mysqli_free_result($result);
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - <?php echo $product['name']; ?> - Modern Shop</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Your CSS styles */
        .container {
            margin: 0 6%;
        }
        .checkout-form {
            padding: 30px;
            border: 1px solid #ddd;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
        .checkout-form h2 {
            font-size: 2em;
            margin-bottom: 20px;
        }
        .checkout-form .order-summary {
            padding: 15px;
            border: 1px solid #ddd;
            background-color: #fff;
            margin-bottom: 20px;
        }
        .checkout-form .order-summary p {
            font-size: 1.2em;
            margin: 10px 0;
        }
        .checkout-form input, .checkout-form select, .checkout-form textarea {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .checkout-form button {
            background-color: #3b82f6;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.2em;
        }
        .checkout-form button:hover {
            background-color: #3b82f6;
        }
    </style>
</head>
<body>

<div class="container">
    <section class="checkout-form">
        <h2>Checkout</h2>

        <div class="order-summary">
            <h3>Order Summary</h3>
            <p><strong>Product:</strong> <?php echo $product['name']; ?></p>
            <p><strong>Quantity:</strong> <?php echo $quantity; ?></p>
            <p><strong>Total Price:</strong> ₦<?php echo number_format($product['price'] * $quantity, 2); ?></p>
        </div>

        <!-- Form submission action to checkouts.php -->
        <form action="checkouts.php" method="POST">
            <h3>Customer Information</h3>
            <label for="full_name">Full Name</label>
            <input type="text" id="full_name" name="full_name" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required>

            <label for="phone">Phone Number</label>
            <input type="text" id="phone" name="phone" required>

            <label for="address">Shipping Address</label>
            <textarea id="address" name="address" rows="4" required></textarea>

            <!-- Hidden Fields for Product Details -->
            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
            <input type="hidden" name="quantity" value="<?php echo $quantity; ?>">

            <button type="submit">Place Order</button>
        </form>
    </section>
</div>

</body>
</html>
<?php
include('include/footer.php');

?>