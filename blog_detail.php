<?php
include "config/conn.php"; // Database connection

// Fetch the blog details based on the ID passed in the URL
$blog_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$sql = "SELECT id, title, description, image, created_at FROM blog_posts WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $blog_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$blog = mysqli_fetch_assoc($result);

// Fetch next and previous blog
$prev_sql = "SELECT id, title FROM blog_posts WHERE id < ? ORDER BY id DESC LIMIT 1";
$next_sql = "SELECT id, title FROM blog_posts WHERE id > ? ORDER BY id ASC LIMIT 1";

$prev_stmt = mysqli_prepare($conn, $prev_sql);
mysqli_stmt_bind_param($prev_stmt, "i", $blog_id);
mysqli_stmt_execute($prev_stmt);
$prev_result = mysqli_stmt_get_result($prev_stmt);
$prev_blog = mysqli_fetch_assoc($prev_result);

$next_stmt = mysqli_prepare($conn, $next_sql);
mysqli_stmt_bind_param($next_stmt, "i", $blog_id);
mysqli_stmt_execute($next_stmt);
$next_result = mysqli_stmt_get_result($next_stmt);
$next_blog = mysqli_fetch_assoc($next_result);

// Fetch comments for the blog
$comments_sql = "SELECT name, comment, created_at FROM commentss WHERE blog_id = ? ORDER BY created_at DESC";
$comments_stmt = mysqli_prepare($conn, $comments_sql);
mysqli_stmt_bind_param($comments_stmt, "i", $blog_id);
mysqli_stmt_execute($comments_stmt);
$comments_result = mysqli_stmt_get_result($comments_stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blog Details</title>
   <link rel="stylesheet" type="text/css" href="css/blog-detail.css">
</head>
<body>
<div class="containerss">
    <div class="main">
        <?php if ($blog): ?>
            <div class="container-one">
                <h1><?php echo htmlspecialchars($blog['title']); ?></h1>
                <span>
                    <?php echo date('d F Y', strtotime($blog['created_at'])); ?> / Admin
                </span>
                <img src="uploads/<?php echo htmlspecialchars($blog['image']); ?>" alt="<?php echo htmlspecialchars($blog['title']); ?>">
                <p>
                    <?php echo nl2br(htmlspecialchars($blog['description'])); ?>
                </p>
            </div>

            <div class="icon-slider">
                <?php if ($prev_blog): ?>
                    <a href="blog_detail.php?id=<?php echo $prev_blog['id']; ?>">← <?php echo htmlspecialchars($prev_blog['title']); ?></a>
                <?php endif; ?>
                <?php if ($next_blog): ?>
                    <a href="blog_detail.php?id=<?php echo $next_blog['id']; ?>"><?php echo htmlspecialchars($next_blog['title']); ?> →</a>
                <?php endif; ?>
            </div>

            <div class="comment-section">
                <h2>Comments</h2>
                <?php if (mysqli_num_rows($comments_result) > 0): ?>
                    <?php while ($comment = mysqli_fetch_assoc($comments_result)): ?>
                        <div class="comment">
                            <h3><?php echo htmlspecialchars($comment['name']); ?></h3>
                            <p><?php echo nl2br(htmlspecialchars($comment['comment'])); ?></p>
                            <span><?php echo date('d F Y, h:i A', strtotime($comment['created_at'])); ?></span>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>No comments yet. Be the first to comment!</p>
                <?php endif; ?>

                <h2>Leave a Comment</h2>
                <form action="submit_comments.php" method="POST">
                    <input type="hidden" name="blog_id" value="<?php echo $blog['id']; ?>">
                    <div class="form-group">
                        <label for="comment">Your Comment</label>
                        <textarea id="comment" name="comment" placeholder="Type your comment here..." required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="name">Name*</label>
                        <input type="text" id="name" name="name" placeholder="Enter your name" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email*</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>

                   

                    <input type="submit" value="Submit Comment">
                </form>
            </div>
        <?php else: ?>
            <p>Blog not found!</p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
