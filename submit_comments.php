<?php
include "config/conn.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $blog_id = intval($_POST['blog_id']);
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $website = htmlspecialchars(trim($_POST['website']));
    $comment = htmlspecialchars(trim($_POST['comment']));

    $sql = "INSERT INTO commentss (blog_id, name, email, website, comment) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "issss", $blog_id, $name, $email, $website, $comment);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: blog_detail.php?id=$blog_id&comment=success");
    } else {
        echo "Error: Could not submit the comment.";
    }
}
?>
