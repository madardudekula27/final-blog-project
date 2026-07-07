<?php
include("../config/db.php");
include("../auth/session.php");

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT posts.*, users.name
FROM posts
JOIN users ON posts.user_id = users.id
WHERE posts.id=?");

$stmt->bind_param("i",$id);
$stmt->execute();

$result=$stmt->get_result();
$post=$result->fetch_assoc();

if(!$post){
die("Post Not Found");
}
?>

<!DOCTYPE html>
<html>

<head>

<title>View Post</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>

<body>

<div class="container">

<div class="card">

<h1><?php echo htmlspecialchars($post['title']); ?></h1>

<p>

<b>Author :</b>

<?php echo htmlspecialchars($post['name']); ?>

</p>

<hr>

<p>

<?php echo nl2br(htmlspecialchars($post['content'])); ?>

</p>

<br>

<a href="../index.php" class="btn btn-primary">

Back

</a>

<?php
if($_SESSION['role']=="admin" || $_SESSION['user_id']==$post['user_id'])
{
?>

<a
href="edit.php?id=<?php echo $post['id'];?>"
class="btn btn-success">

Edit

</a>

<a
href="delete.php?id=<?php echo $post['id'];?>"
class="btn btn-danger"
onclick="return confirm('Delete this post?')">

Delete

</a>

<?php
}
?>

</div>

</div>

</body>

</html>