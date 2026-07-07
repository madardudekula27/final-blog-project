<?php
include("config/db.php");

$sql = "SELECT * FROM posts ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog Management</title>
</head>
<body>

<h1>Blog Posts</h1>

<a href="posts/create.php">Create New Post</a>
<hr>

<?php
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
?>
        <h2><?php echo htmlspecialchars($row['title']); ?></h2>

        <p><?php echo nl2br(htmlspecialchars($row['content'])); ?></p>

        <small><?php echo $row['created_at']; ?></small>

        <br><br>

        <a href="posts/view.php?id=<?php echo $row['id']; ?>">View</a> |
        <a href="posts/edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
        <a href="posts/delete.php?id=<?php echo $row['id']; ?>">Delete</a>

        <hr>
<?php
    }
} else {
    echo "<h3>No posts found.</h3>";
}
?>

</body>
</html>