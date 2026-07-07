<?php
include("config/db.php");
include("auth/session.php");
include("includes/header.php");

$search = "";

if(isset($_GET['search']))
{
$search = trim($_GET['search']);

$stmt = $conn->prepare("
SELECT posts.*, users.name
FROM posts
JOIN users
ON posts.user_id = users.id
WHERE title LIKE ?
OR content LIKE ?
");

$keyword = "%".$search."%";

$stmt->bind_param("ss",$keyword,$keyword);

$stmt->execute();

$result = $stmt->get_result();
}
?>

<h2>Search Results</h2>

<form method="GET">

<input
type="text"
name="search"
class="search-box"
placeholder="Search..."
value="<?php echo htmlspecialchars($search); ?>">

<button class="btn btn-primary">
Search
</button>

<a href="index.php" class="btn btn-success">
Home
</a>

</form>

<br>

<?php

if(isset($result))
{

while($row=$result->fetch_assoc())
{

?>

<div class="card">

<h3><?php echo htmlspecialchars($row['title']); ?></h3>

<p>

<?php echo substr(htmlspecialchars($row['content']),0,150); ?>

...

</p>

<a
href="posts/view.php?id=<?php echo $row['id'];?>"
class="btn btn-primary">

View

</a>

</div>

<?php

}

}

include("includes/footer.php");

?>