<?php
include('include/header.php');
?>

<?php

include "config/conn.php"; // Include your database connection file

// Fetch job data
$query = "SELECT * FROM jobs ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Listings</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="css/job.css">
    <style>
        .containerss{
            margin: 0 4%;
        }
         .apply-button:hover {
            background-color: #3b82f6!important;
        }
         .job-card {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 10px;
            margin-top: 0;
            margin-bottom: 30px;
            transition: transform 0.2s ease;
        }
        .intro{
         margin-bottom:40px;
        }
        #job{
            
        }
    </style>
</head>
<body>
    
    <?php
function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime();
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = [
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    ];
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}
?>

<div class="containerss">
    <div class="container" style="margin-top:50px">
        <div class="intro">
        <h1 id="job">Job Vacancies</h1>
        <p id="apply">Apply for jobs that can give you secured and constitent income.</p>
    </div>
        <?php if (isset($_SESSION['status'])): ?>
            <p><?php echo $_SESSION['status']; unset($_SESSION['status']); ?></p>
        <?php endif; ?>
        <div class="grid">
            <?php while ($job = mysqli_fetch_assoc($result)): ?>
                <div class="job-card">
                    <h3><?php echo htmlspecialchars($job['job_title']); ?></h3>
                   

                    <span class="badge"><?php echo htmlspecialchars($job['job_type']); ?></span>
                    <span class="salary"><?php echo htmlspecialchars($job['salary_range']); ?></span>
                    <div class="company-name"><?php echo htmlspecialchars($job['company_name']); ?></div>
                    <div class="location"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($job['location']); ?></div>
                    <a href="job_application_form?job_id=<?php echo $job['id']; ?>" class="apply-button">Apply for Job</a>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>
</body>
</html>
<?php
include('include/footer.php');
?>