<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
include('config/conn.php');
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $service_id = mysqli_real_escape_string($conn, $_POST['service']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $service_date = mysqli_real_escape_string($conn, $_POST['service_date']);
    $additional_info = mysqli_real_escape_string($conn, $_POST['additional_info']);


    // Fetch service name (title) from the database
    $service_query = "SELECT title FROM services WHERE id = '$service_id'";
    $service_result = mysqli_query($conn, $service_query);
    $service_name = 'Unknown Service'; // Default if not found

    if ($service_result && mysqli_num_rows($service_result) > 0) {
        $service_row = mysqli_fetch_assoc($service_result);
        $service_name = $service_row['title']; // Update to use 'title' column
    }

    // Insert order into the database
    $query = "INSERT INTO service_orders (full_name, email, service_id, city, location, service_date, additional_info) 
              VALUES ('$full_name', '$email', '$service_id', '$city', '$location', '$service_date', '$additional_info')";

    if (mysqli_query($conn, $query)) {
        // Email Sending Logic
        $business_email = "sebibainvestment@gmail.com";

        try {
            $mail = new PHPMailer(true);

            // SMTP configuration
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = $business_email;
            $mail->Password = "lgvx zbvr zina epen"; // Secure the password in environment variables
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = 465;

            // Customer Email
            $mail->setFrom($business_email, 'Sebiba Investment Company');
            $mail->addAddress($email, $full_name);
            $mail->isHTML(true);
            $mail->Subject = 'Service Request Confirmation';
            $mail->Body = "
                <p>Dear $full_name,</p>
                <p>Thank you for requesting our services. Here are the details of your request:</p>
                <ul>
                    <li><strong>Service:</strong> $service_name</li>
                    <li><strong>City:</strong> $city</li>
                    <li><strong>Location:</strong> $location</li>
                    <li><strong>Date:</strong> $service_date</li>
                    <li><strong>Additional Info:</strong> $additional_info</li>
                </ul>
                <p>We will contact you shortly!</p>
            ";
            $mail->send();

            // WhatsApp message text
            $whatsapp_message = "New Service Request: \n" .
                                "Service: $service_name\n" .
                                "Name: $full_name\n" .
                                "Email: $email\n" .
                                "City: $city\n" .
                                "Location: $location\n" .
                                "Service Date: $service_date\n" .
                                "Additional Info: $additional_info\n";

            // If there's an image URL, include it in the message
            if ($image_url) {
                $whatsapp_message .= "Image: $image_url\n";
            }

            // WhatsApp API URL
            $business_whatsapp = '2348023362306'; // Replace with the business WhatsApp number
            $whatsapp_api_url = "https://wa.me/$business_whatsapp?text=" . urlencode($whatsapp_message);

            // Redirect to the WhatsApp API with the message
            header("Location: $whatsapp_api_url");
            exit;

        } catch (Exception $e) {
            $_SESSION['status'] = "Service request submitted, but email could not be sent. Error: {$mail->ErrorInfo}";
        }
    } else {
        $_SESSION['status'] = 'error';
        $_SESSION['message'] = 'Failed to place the order. Please try again.' . mysqli_error($conn);
    }

    // Redirect back to the form
    header('Location: apply.php');
    exit();
}
?>
