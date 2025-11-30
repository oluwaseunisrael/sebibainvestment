<?php
session_start();
include "../config/conn.php";

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM jobs WHERE id = $id");
$job = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $job_title = $_POST['job_title'];
    $company_name = $_POST['company_name'];
    $location = $_POST['location'];
    $salary_range = $_POST['salary_range'];
    $job_type = $_POST['job_type'];

    $query = "UPDATE jobs SET job_title='$job_title', company_name='$company_name', location='$location', 
              salary_range='$salary_range', job_type='$job_type' WHERE id = $id";
    if (mysqli_query($conn, $query)) {
        $_SESSION['status'] = "Job updated successfully!";
        header("Location: view_jobs.php");
        exit;
    } else {
        $_SESSION['status'] = "Failed to update job!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Job</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-4">Edit Job</h1>

        <?php if (isset($_SESSION['status'])): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <?php echo $_SESSION['status']; unset($_SESSION['status']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="shadow p-4 rounded bg-light">
            <div class="mb-3">
                <label for="job_title" class="form-label">Job Title</label>
                <input type="text" name="job_title" id="job_title" class="form-control" value="<?php echo $job['job_title']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="company_name" class="form-label">Company Name</label>
                <input type="text" name="company_name" id="company_name" class="form-control" value="<?php echo $job['company_name']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="location" class="form-label">Location</label>
                <input type="text" name="location" id="location" class="form-control" value="<?php echo $job['location']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="salary_range" class="form-label">Salary Range</label>
                <input type="text" name="salary_range" id="salary_range" class="form-control" value="<?php echo $job['salary_range']; ?>" required>
            </div>
            <div class="mb-3">
                <label for="job_type" class="form-label">Job Type</label>
                <select name="job_type" id="job_type" class="form-select" required>
                    <option value="Remote" <?php echo $job['job_type'] === 'Remote' ? 'selected' : ''; ?>>Remote</option>
                    <option value="On-site" <?php echo $job['job_type'] === 'On-site' ? 'selected' : ''; ?>>On-site</option>
                    <option value="Hybrid" <?php echo $job['job_type'] === 'Hybrid' ? 'selected' : ''; ?>>Hybrid</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update Job</button>
            <a href="view_jobs.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
