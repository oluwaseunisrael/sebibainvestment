<?php
// Include database connection
include('config/conn.php');
include('include/header.php');

// Start the session
session_start();

// Fetch available jobs from the database
$query = "SELECT `id`, `job_title`, `company_name`, `location`, `salary_range`, `job_type`, `posted_date`, `logo_path` FROM `jobs`";
$job_result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Application Form</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', Arial, sans-serif;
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
        <h1>Job Application Form</h1>
        <?php
        if (isset($_SESSION['status'])) {
            $status_class = $_SESSION['status'] === 'success' ? 'status-success' : 'status-failure';
            echo "<div class='status-message $status_class'>" . $_SESSION['message'] . "</div>";
            unset($_SESSION['status']);
            unset($_SESSION['message']);
        }
        ?>
        <form action="job_application_submit.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone" required>
            </div>
            <div class="form-group">
                <label for="job_id">Position Applied For</label>
                <select id="job_id" name="job_id" required>
                    <option value="">Select a Job</option>
                    <?php
                    if (mysqli_num_rows($job_result) > 0) {
                        while ($job = mysqli_fetch_assoc($job_result)) {
                            echo "<option value='" . htmlspecialchars($job['id']) . "'>";
                            echo htmlspecialchars($job['job_title']) . " at " . htmlspecialchars($job['company_name']) . 
                                 " (" . htmlspecialchars($job['location']) . ")";
                            echo "</option>";
                        }
                    } else {
                        echo "<option value=''>No jobs available</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="resume">Upload Resume</label>
                <input type="file" id="resume" name="resume" accept=".pdf, .doc, .docx" required>
            </div>
            <div class="form-group">
                <label for="cover_letter">Cover Letter (Optional)</label>
                <textarea id="cover_letter" name="cover_letter" rows="4"></textarea>
            </div>
            <div class="form-button">
                <button type="submit">Submit Application</button>
            </div>
        </form>
    </div>
</body>
</html>
<?php
include('include/footer.php');
?>
