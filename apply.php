<?php
// Include database connection
include('config/conn.php');

include('include/header.php');

// Start the session
session_start();

// Fetch services from the database
$query = "SELECT * FROM services";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Service  Form</title>
    <style>
        
        * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
     font-family: 'Poppins', Arial, sans-serif; /* Primary: Poppins, Fallback: Arial, sans-serif */
}
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .form-container h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form-group textarea {
            resize: vertical;
        }
        .form-button {
            text-align: center;
        }
        .form-button button {
            padding: 10px 20px;
            background-color: #007BFF;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .form-button button:hover {
            background-color: #0056b3;
        }
        .status-message {
            text-align: center;
            margin-bottom: 20px;
            padding: 10px;
            border-radius: 5px;
        }
        .status-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .status-failure {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Apply For Security Service Today</h1>
        <?php
        if (isset($_SESSION['status'])) {
            $status_class = $_SESSION['status'] === 'success' ? 'status-success' : 'status-failure';
            echo "<div class='status-message $status_class'>" . $_SESSION['message'] . "</div>";
            unset($_SESSION['status']);
            unset($_SESSION['message']);
        }
        ?>
        <form action="applys.php" method="POST">
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="service">Security to Order</label>
                <select id="service" name="service" required>
                    <option value="">Select a Service</option>
                    <?php
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<option value='" . htmlspecialchars($row['id']) . "'>" . htmlspecialchars($row['title']) . "</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="city">City</label>
                <input type="text" id="city" name="city" required>
            </div>
            <div class="form-group">
                <label for="location">Location</label>
                <input type="text" id="location" name="location" required>
            </div>
            <div class="form-group">
                <label for="service_date">Date of Security Needed</label>
                <input type="date" id="service_date" name="service_date" required>
            </div>
            <div class="form-group">
                <label for="additional_info">Additional Information (Optional)</label>
                <textarea id="additional_info" name="additional_info" rows="4"></textarea>
            </div>
            <div class="form-button">
                <button type="submit">Submit </button>
            </div>
        </form>
    </div>
</body>
</html>
<?php
include('include/footer.php');
?>