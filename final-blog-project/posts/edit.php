<?php
session_start();
require_once("../config/db.php");

if (!isset($_GET['id'])) {
    die("Post ID not found.");
}

$id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Post not found.");
}

$post = $result->fetch_assoc();

if (isset($_POST['update'])) {

    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    $update = $conn->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
    $update->bind_param("ssi", $title, $content, $id);

    if ($update->execute()) {
        echo "<script>
                alert('Post updated successfully!');
                window.location='../index.php';
              </script>";
        exit();
    } else {
        echo "Error: " . $update->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Post</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>Edit Blog Post</h2>

<form method="POST">

    <label>Title</label><br>
    <input type="text" name="title"
           value="<?php echo htmlspecialchars($post['title']); ?>" required>

    <br><br>

    <label>Content</label><br>
    <textarea name="content" rows="8" cols="50" required><?php echo htmlspecialchars($post['content']); ?></textarea>

    <br><br>

    <button type="submit" name="update">Update Post</button>

</form>

<br>

<a href="../index.php">← Back to Home</a>

</body>
</html>