<?php
session_start();
require_once("../config/db.php");

// Check if ID is provided
if (!isset($_GET['id'])) {
    die("Post ID not found.");
}

$id = (int)$_GET['id'];

// Delete the post
$stmt = $conn->prepare("DELETE FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo "<script>
            alert('Post deleted successfully!');
            window.location='../index.php';
          </script>";
    exit();
} else {
    echo "Error deleting post: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>