<?php
// Include database connection
include "config/conn.php";

// Check if the request method is POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if all POST values exist
    $full_name = isset($_POST['full_name']) ? $_POST['full_name'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $phone = isset($_POST['phone']) ? $_POST['phone'] : '';
    $address = isset($_POST['address']) ? $_POST['address'] : '';

    // Fetch the product details based on the ID passed in the POST request
    if (isset($_POST['product_id']) && isset($_POST['quantity'])) {
        $product_id = $_POST['product_id'];
        $quantity = $_POST['quantity'];
        $query = "SELECT id, name, description, price, quantity, sale_price, variant, sold, images FROM products WHERE id = $product_id";
        $result = mysqli_query($conn, $query);

        // Check for errors in query execution
        if (!$result) {
            die('Query failed: ' . mysqli_error($conn));
        }

        // Fetch the product
        $product = mysqli_fetch_assoc($result);
    } else {
        // Redirect to home page if no product data is received
        header('Location: shop.php');
        exit;
    }

    // Handle form submission for order processing
    // Get order details from POST data
    $total_price = $product['sale_price'] * $quantity;

    // Insert order into the database
    $order_query = "INSERT INTO orders (product_id, quantity, total_price, full_name, email, phone, address, order_date)
                    VALUES ('$product_id', '$quantity', '$total_price', '$full_name', '$email', '$phone', '$address', NOW())";

    if (mysqli_query($conn, $order_query)) {
        // Send WhatsApp message
        $whatsapp_message = "New Product Order: \n" . 
                            "Product: " . $product['name'] . "\n" . 
                            "Quantity: $quantity\n" . 
                            "Total Price: $" . number_format($total_price, 2) . "\n" . 
                            "Customer: $full_name\n" . 
                            "Email: $email\n" . 
                            "Phone: $phone\n" . 
                            "Address: $address\n";

        // WhatsApp API URL
        $business_whatsapp = '2349028622243'; // Replace with the business WhatsApp number
        $whatsapp_api_url = "https://wa.me/$business_whatsapp?text=" . urlencode($whatsapp_message);

        // Redirect to WhatsApp API
        header("Location: $whatsapp_api_url");
        exit;
    } else {
        $_SESSION['status'] = 'error';
        $_SESSION['message'] = 'Failed to place the order. Please try again.' . mysqli_error($conn);
        header('Location: checkout.php');
        exit;
    }
}
?>
