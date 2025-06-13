<?php
session_start();
include "db.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: displaypost.php?msg=deleted");
    } else {
        echo "Error deleting post: " . $stmt->error;
    }

    $stmt->close();
} else {
    echo "No post ID specified.";
}
?>
