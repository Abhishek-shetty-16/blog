<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $post_id = $_POST['post_id'] ?? null;
    $user_id = $_SESSION['user_id'] ?? null;
    $comment = trim($_POST['comment'] ?? '');

    if (!$post_id || !$user_id || empty($comment)) {
        die("Invalid request. Missing fields.");
    }

    // Insert comment
    $stmt = $conn->prepare("INSERT INTO comments (post_id, user_id, comment, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("iis", $post_id, $user_id, $comment);

    if ($stmt->execute()) {
        header("Location: comments.php?post_id=$post_id");
        exit();
    } else {
        echo "Error inserting comment: " . $stmt->error;
    }
} else {
    echo "Invalid request.";
}
?>
