<?php
// Include database connection
include('config/conn.php');

// Start the session
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $job_id = mysqli_real_escape_string($conn, $_POST['job_id']);
    $cover_letter = isset($_POST['cover_letter']) ? mysqli_real_escape_string($conn, $_POST['cover_letter']) : '';

    // Handle file upload
    $resume_dir = "uploads/";
    $resume_file = $resume_dir . basename($_FILES["resume"]["name"]);
    $upload_ok = 1;
    $file_type = strtolower(pathinfo($resume_file, PATHINFO_EXTENSION));
    $max_file_size = 2 * 1024 * 1024; // 2MB in bytes

    // Check if the file is within size limit
    if ($_FILES["resume"]["size"] > $max_file_size) {
        $upload_ok = 0;
        $_SESSION['status'] = 'failure';
        $_SESSION['message'] = 'The file size exceeds the 2MB limit.';
        header('Location: job_application_form.php');
        exit();
    }

    // Check file type
    if ($file_type != "pdf" && $file_type != "doc" && $file_type != "docx") {
        $upload_ok = 0;
        $_SESSION['status'] = 'failure';
        $_SESSION['message'] = 'Only PDF, DOC, and DOCX files are allowed for resumes.';
        header('Location: job_application_form.php');
        exit();
    }

    // Move the uploaded file
    if ($upload_ok && move_uploaded_file($_FILES["resume"]["tmp_name"], $resume_file)) {
        // Insert data into the database
        $query = "INSERT INTO job_applications (full_name, email, phone, job_id, resume_path, cover_letter) 
                  VALUES ('$full_name', '$email', '$phone', '$job_id', '$resume_file', '$cover_letter')";

        if (mysqli_query($conn, $query)) {
            $_SESSION['status'] = 'success';
            $_SESSION['message'] = 'Application submitted successfully!';
        } else {
            $_SESSION['status'] = 'failure';
            $_SESSION['message'] = 'Error submitting application: ' . mysqli_error($conn);
        }
    } else {
        $_SESSION['status'] = 'failure';
        $_SESSION['message'] = 'Error uploading resume.';
    }
} else {
    $_SESSION['status'] = 'failure';
    $_SESSION['message'] = 'Invalid request.';
}

// Redirect back to the form
header('Location: job_application_form.php');
exit();
?>
